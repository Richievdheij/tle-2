<li
    class="photo-picker__item"
    data-photo
    data-original="{{ $photo->original_url }}"
    data-crop='@json($photo->crop)'
    data-update="{{ route('host.events.wrap-up.photos.update', [$event, $photo]) }}"
>
    <label class="photo-picker__choice">
        <input class="sr-only" type="radio" name="cover" value="{{ $photo->id }}" @checked($isCover ?? false)>
        <img class="photo-picker__image" src="{{ $photo->url }}" alt="Photo of the event" loading="lazy" draggable="false">
        <span class="photo-picker__badge photo-picker__badge--cover"><x-icon name="check" size="12" /> Cover photo</span>
    </label>

    <button class="photo-picker__edit" type="button" data-photo-edit hidden>
        <span class="photo-picker__badge photo-picker__badge--edit"><x-icon name="edit" size="12" /> Edit<span class="sr-only"> photo</span></span>
    </button>

    <button
        class="photo-picker__remove"
        type="submit"
        form="photo-remove"
        formaction="{{ route('host.events.wrap-up.photos.destroy', [$event, $photo]) }}"
        formnovalidate
        data-photo-remove
    >
        <x-icon name="close" size="10" label="Remove photo" />
    </button>
</li>
