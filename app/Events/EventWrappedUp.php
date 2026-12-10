<?php

declare(strict_types=1);

namespace App\Events;

use App\Models\Event;
use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;

/**
 * The host published the results for the first time. US-12 listens to this to email the thank-you.
 */
class EventWrappedUp implements ShouldDispatchAfterCommit
{
    public function __construct(public readonly Event $event) {}
}
