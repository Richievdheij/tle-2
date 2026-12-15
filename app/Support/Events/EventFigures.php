<?php

declare(strict_types=1);

namespace App\Support\Events;

use App\Models\Donation;
use App\Models\Event;
use App\Models\EventParticipant;

/**
 * The results of an event that follow from its sign-ups, donations and times.
 */
final readonly class EventFigures
{
    /**
     * @param  list<string>  $otherDonorEmails
     */
    private function __construct(
        public int $tookPart,
        public float $hours,
        public int $donationCount,
        public float $raisedByParticipants,
        public float $raisedByVisitors,
        public int $otherDonors,
        public array $otherDonorEmails,
    ) {}

    public static function for(Event $event): self
    {
        $participants = $event->participants;
        $emails = $participants->map(fn (EventParticipant $participant): string => mb_strtolower($participant->email))->all();
        $donations = $event->donations()->where('status', 'paid')->with('user')->get();

        $isFromParticipant = fn (Donation $donation): bool => in_array(self::emailOf($donation), $emails, true)
            || ($donation->user_id !== null && $participants->contains('user_id', $donation->user_id));
        $amount = fn (Donation $donation): float => (float) $donation->amount;

        $fromParticipants = $donations->filter($isFromParticipant);
        $fromVisitors = $donations->reject($isFromParticipant);
        $otherDonorEmails = array_values($fromVisitors->map(self::emailOf(...))->filter()->unique()->all());

        return new self(
            tookPart: $participants->filter(fn (EventParticipant $participant): bool => $participant->status->tookPart())->count(),
            hours: $event->ends_at ? round($event->starts_at->diffInHours($event->ends_at), 1) : 0.0,
            donationCount: $donations->count(),
            raisedByParticipants: round($fromParticipants->sum($amount), 2),
            raisedByVisitors: round($fromVisitors->sum($amount), 2),
            otherDonors: count($otherDonorEmails),
            otherDonorEmails: $otherDonorEmails,
        );
    }

    public function raised(): float
    {
        return $this->raisedByParticipants + $this->raisedByVisitors;
    }

    public function volunteerHours(): float
    {
        return round($this->tookPart * $this->hours, 1);
    }

    private static function emailOf(Donation $donation): string
    {
        return mb_strtolower($donation->donor_email ?? $donation->user->email ?? '');
    }
}
