<?php

declare(strict_types=1);

namespace App\Actions;

use App\Events\EventWrappedUp;
use App\Models\Event;
use Illuminate\Support\Facades\DB;

class WrapUpEvent
{
    /**
     * @param  array<string, mixed>  $attributes
     * @param  array<mixed>  $recipients
     */
    public function handle(Event $event, array $attributes, array $recipients, int $cover, bool $publish): void
    {
        DB::transaction(function () use ($event, $attributes, $recipients, $cover, $publish): void {
            $result = $event->results()->firstOrNew()->fill($attributes);

            $isFirstPublication = $publish && $result->published_at === null;

            if ($isFirstPublication) {
                $result->published_at = now();
                $event->update(['status' => 'ended', 'ends_at' => $event->isOngoing() ? now() : $event->ends_at]);
            }

            $result->save();
            $result->chooseCover($cover);

            $event->chooseRecipients($recipients);

            if ($isFirstPublication) {
                event(new EventWrappedUp($event));
            }
        });
    }
}
