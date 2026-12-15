<?php

declare(strict_types=1);

use App\Mail\ThankYouMail;
use App\Models\Donation;
use App\Models\Event;
use App\Models\EventParticipant;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

use function Pest\Laravel\actingAs;

it('emails the thank-you once, to the chosen people and everyone who only donated', function (): void {
    Mail::fake();
    $event = Event::factory()->for(User::factory(), 'host')->create([
        'status' => 'published',
        'starts_at' => now()->subDays(2),
        'ends_at' => now()->subDays(2)->addHours(3),
    ]);
    $chosen = EventParticipant::factory()->for($event)->create(['gets_thank_you' => true]);
    $leftOut = EventParticipant::factory()->for($event)->create();
    Donation::factory()->for($event)->create(['donor_email' => mb_strtoupper($leftOut->email)]);
    Donation::factory()->count(2)->for($event)->create(['donor_email' => 'visitor@example.com']);
    Donation::factory()->for($event)->create(['donor_email' => 'unpaid@example.com', 'status' => 'pending']);
    $url = route('host.events.wrap-up.update', $event);
    $input = ['summary' => 'We cleared the beach.', 'message' => 'Thank you all!', 'recipients' => [$chosen->id]];

    actingAs($event->host)->put($url, ['action' => 'draft', ...$input]);
    actingAs($event->host)->put($url, ['action' => 'publish', ...$input]);
    Mail::assertNothingSent();

    actingAs($event->host)->put($url, ['action' => 'confirm', ...$input])->assertRedirect(route('events.impact', $event));
    actingAs($event->host)->put($url, ['action' => 'publish', ...$input, 'summary' => 'A small correction.']);

    Mail::assertSentCount(2);
    Mail::assertSent(ThankYouMail::class, fn (ThankYouMail $mail): bool => $mail->hasTo($chosen->email) && $mail->event->is($event) && $mail->role === 'joined');
    Mail::assertSent(ThankYouMail::class, fn (ThankYouMail $mail): bool => $mail->hasTo('visitor@example.com') && $mail->role === 'donated');
});

it('puts what the host just wrote in the mail, not an older draft', function (): void {
    Mail::fake();
    $event = Event::factory()->for(User::factory(), 'host')->create([
        'status' => 'published',
        'starts_at' => now()->subDays(2),
        'ends_at' => now()->subDays(2)->addHours(3),
    ]);
    $participant = EventParticipant::factory()->for($event)->create();
    $url = route('host.events.wrap-up.update', $event);

    actingAs($event->host)->put($url, ['action' => 'draft', 'message' => 'An old draft.']);
    actingAs($event->host)->put($url, [
        'action' => 'confirm',
        'summary' => 'We cleared the beach.',
        'message' => 'Thank you all for a wonderful morning on the beach!',
        'recipients' => [$participant->id],
    ]);

    Mail::assertSent(ThankYouMail::class, function (ThankYouMail $mail): bool {
        $text = data_get($mail->content()->with, 'teaser.text');

        return is_string($text) && str_starts_with($text, 'Thank you all');
    });
});
