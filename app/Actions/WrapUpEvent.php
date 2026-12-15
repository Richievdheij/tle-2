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
            // Two wrap-ups of the same event wait for each other, so the second one reads what the first one saved.
            Event::query()->whereKey($event->getKey())->lockForUpdate()->first();

            $result = $event->results()->lockForUpdate()->firstOrNew()->fill($attributes);
            $result->save();

            // Publishing is one atomic update, so only one request ever announces the first publication.
            $isFirstPublication = $publish && $result->publishOnce();

            if ($isFirstPublication) {
                $event->update(['status' => 'ended', 'ends_at' => $event->isOngoing() ? now() : $event->ends_at]);
            }

            $result->chooseCover($cover);

            $event->chooseRecipients($recipients);

            if ($isFirstPublication) {
                event(new EventWrappedUp($event));
            }
        });
    }
}
