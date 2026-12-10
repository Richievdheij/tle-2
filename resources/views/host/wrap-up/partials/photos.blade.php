@use('App\Models\EventResult')

@php
    $isFull = $event->photos->count() >= EventResult::MAX_PHOTOS;
@endphp

<div class="photo-picker" data-photo-picker data-max="{{ EventResult::MAX_PHOTOS }}">
    <div>
        <h2 class="wrap-up__title">Photos <span class="wrap-up__hint">(optional)</span></h2>
        <p class="wrap-up__hint">Only share photos that everyone in them is happy with.</p>
    </div>

    {{-- The label covers the whole zone, so a click beside a photo adds photos too. --}}
    <div class="photo-picker__zone" data-photo-drop>
        <x-wave-edge class="photo-picker__water" to="water" />

        <div class="photo-picker__summary">
            <p>Click a photo to choose what it shows or to make it the cover.</p>
            <p class="wrap-up__hint"><span data-photo-count>{{ $event->photos->count() }}</span> of {{ EventResult::MAX_PHOTOS }} photos</p>
            <x-button class="photo-picker__remove-all" variant="link" command="show-modal" commandfor="remove-photos">Remove all</x-button>
        </div>

        <div class="photo-picker__grid">
            <ul class="photo-picker__list" role="list" data-photo-list>
                @foreach ($event->photos as $photo)
                    @include('host.wrap-up.partials.photo', ['isCover' => (int) old('cover', $event->photos->first()->id) === $photo->id])
                @endforeach
            </ul>

            <label class="photo-picker__add">
                <input class="sr-only photo-picker__input" type="file" name="photos[]" form="photo-upload" accept="image/jpeg,image/png" multiple @disabled($isFull) data-photo-input>
                <span class="photo-picker__icon"><x-icon name="cloud-upload" size="24" /></span>
                <span class="photo-picker__more">Add photos</span>
                <span class="photo-picker__intro">
                    <strong class="photo-picker__title"><span class="photo-picker__drag">Drag your photos here or </span><span class="photo-picker__browse">choose photos</span></strong>
                    <span>JPG or PNG, up to 10 MB each</span>
                </span>
                <span class="photo-picker__intro">No photos yet? Then the impact page shows the cover photo of your event.</span>
            </label>
        </div>

        <p class="photo-picker__full">You have {{ EventResult::MAX_PHOTOS }} photos, the maximum. Remove one to add another.</p>
    </div>

    <div data-photo-fallback>
        <x-button variant="secondary" type="submit" form="photo-upload">Upload photos</x-button>
    </div>

    <p class="photo-picker__status" role="status" data-photo-status>{{ $errors->first('photos') ?: $errors->first('photos.*') }}</p>
</div>
