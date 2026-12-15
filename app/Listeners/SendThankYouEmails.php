<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Events\EventWrappedUp;
use App\Mail\ThankYouMail;
use App\Models\Donation;
use App\Support\Events\EventFigures;

use function Illuminate\Support\defer;

use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Emails the thank-you to the people the host chose and to everyone who only donated.
 */
class SendThankYouEmails
{
    public function handle(EventWrappedUp $wrappedUp): void
    {
        $event = $wrappedUp->event;

        /** @var array<string, ThankYouMail> $mails */
        $mails = [];

        foreach ($event->participants()->where('gets_thank_you', true)->get() as $participant) {
            $mails[mb_strtolower($participant->email)] ??= new ThankYouMail($event, $participant->name, $participant->status->tookPart() ? 'joined' : 'signed-up');
        }

        $donations = $event->donations()->where('status', 'paid')->with('user')->get();

        foreach (EventFigures::for($event)->otherDonorEmails as $email) {
            $donation = $donations->first(fn (Donation $donation): bool => mb_strtolower($donation->donor_email ?? $donation->user->email ?? '') === $email);
            $name = $donation === null || $donation->is_anonymous ? null : ($donation->donor_name ?? $donation->user?->first_name);

            $mails[$email] ??= new ThankYouMail($event, $name, 'donated');
        }

        // After the response, so the host does not wait for the mail server and needs no queue worker.
        defer(function () use ($mails): void {
            foreach ($mails as $email => $mail) {
                try {
                    Mail::to($email)->send($mail);
                } catch (Throwable $exception) {
                    // One address that fails should not stop the rest.
                    report($exception);
                }
            }
        });
    }
}
