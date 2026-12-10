<?php

declare(strict_types=1);

namespace App\Http\Controllers\Host;

use App\Actions\CropEventPhoto;
use App\Actions\StoreEventPhoto;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEventPhotoRequest;
use App\Http\Requests\UpdateEventPhotoRequest;
use App\Models\Event;
use App\Models\EventResultImage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class EventPhotoController extends Controller
{
    /**
     * Returns the new photos as HTML for photo-upload.js, or redirects when JavaScript is off.
     */
    public function store(StoreEventPhotoRequest $request, Event $event, StoreEventPhoto $storePhoto): JsonResponse|RedirectResponse
    {
        $html = '';

        foreach ($request->photos() as $index => $file) {
            $photo = $storePhoto->handle($event, $file, $request->crop($index));
            $html .= view('host.wrap-up.partials.photo', ['event' => $event, 'photo' => $photo])->render();
        }

        return $request->expectsJson()
            ? response()->json(['html' => $html], 201)
            : to_route('host.events.wrap-up.edit', $event)->with('status', 'Your photos are added.');
    }

    /**
     * Shows another part of the photo, cut from the original again, and can make it the cover.
     */
    public function update(UpdateEventPhotoRequest $request, Event $event, EventResultImage $photo, CropEventPhoto $cropPhoto): JsonResponse|RedirectResponse
    {
        $photo = $cropPhoto->handle($photo, $request->crop());

        if ($request->boolean('cover')) {
            $photo->result()->firstOrFail()->chooseCover($photo->id);
        }

        return $request->expectsJson()
            ? response()->json(['html' => view('host.wrap-up.partials.photo', ['event' => $event, 'photo' => $photo])->render()])
            : to_route('host.events.wrap-up.edit', $event)->with('status', 'The photo is changed.');
    }

    public function destroy(Request $request, Event $event, EventResultImage $photo): Response|RedirectResponse
    {
        $photo->delete();

        return $this->removed($request, $event, 'The photo is removed.');
    }

    public function destroyAll(Request $request, Event $event): Response|RedirectResponse
    {
        $event->photos->each(fn (EventResultImage $photo): ?bool => $photo->delete());

        return $this->removed($request, $event, 'All photos are removed.');
    }

    private function removed(Request $request, Event $event, string $status): Response|RedirectResponse
    {
        return $request->expectsJson()
            ? response()->noContent()
            : to_route('host.events.wrap-up.edit', $event)->with('status', $status);
    }
}
