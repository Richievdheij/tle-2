<?php

declare(strict_types=1);

namespace App\Http\Controllers\Host;

use App\Http\Controllers\Controller;
use App\Http\Requests\RecipientsRequest;
use App\Models\Event;
use Illuminate\Http\Response;

class RecipientController extends Controller
{
    /**
     * Saves the choice on its own, so it is kept before the draft is.
     */
    public function update(RecipientsRequest $request, Event $event): Response
    {
        $event->chooseRecipients($request->array('recipients'));
        $event->results()->updateOrCreate([], ['recipients_chosen_at' => now()]);

        return response()->noContent();
    }
}
