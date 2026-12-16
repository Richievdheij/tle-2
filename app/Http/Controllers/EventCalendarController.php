<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Event;
use App\Support\Events\CalendarFile;
use Illuminate\Http\Response;

class EventCalendarController extends Controller
{
    /**
     * The event for someone's own calendar. Inline, so a phone can open it in the calendar app right away.
     */
    public function __invoke(Event $event): Response
    {
        abort_unless($event->isComingUp(), 404);

        return response(CalendarFile::for($event), 200, [
            'Content-Type' => 'text/calendar; charset=utf-8',
            'Content-Disposition' => 'inline; filename="oceancleanse-'.$event->id.'.ics"',
        ]);
    }
}
