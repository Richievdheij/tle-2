{{-- photo-crop.js fills in the title, the text and the buttons for new photos or a photo that is already added. --}}
<x-modal
    class="photo-crop"
    name="photo-crop"
    title="Choose what to show"
    closedby="closerequest"
    fit
    stack
>
    <p class="photo-crop__text" data-crop-text></p>

    <ul class="photo-crop__photos" role="list" aria-label="Your new photos" data-crop-photos hidden></ul>

    <canvas class="photo-crop__frame" width="1500" height="1000" tabindex="0" role="img" aria-label="Your photo, with the part people will see in the box. Move the photo with the arrow keys, zoom with plus and minus." data-crop-canvas></canvas>

    <label class="photo-crop__zoom">
        Zoom
        <input class="photo-crop__range" type="range" min="1" max="3" step="0.01" value="1" data-crop-zoom>
    </label>

    <p class="photo-crop__small" data-crop-small>This part is small, so it can look blurry on a large screen.</p>

    <div class="photo-crop__cover" data-crop-cover hidden>
        <x-checkbox name="crop-cover" id="crop-cover" label="Use as cover photo" data-crop-cover-input />
    </div>

    <x-slot:actions>
        <x-button class="photo-crop__remove" variant="ghost" icon="trash" icon-position="start" data-crop-remove hidden>Remove photo</x-button>
        <x-button variant="secondary" command="close" commandfor="photo-crop">Cancel</x-button>
        <x-button variant="secondary" data-crop-all hidden>Add all</x-button>
        <x-button variant="primary" data-crop-done>Add photo</x-button>
    </x-slot:actions>
</x-modal>

<x-modal name="remove-photos" stack title="Remove all photos?" text="This removes every photo you added to this event. You cannot undo it.">
    <x-slot:actions>
        <x-button variant="secondary" command="close" commandfor="remove-photos">Cancel</x-button>
        <x-button variant="danger" icon="trash" type="submit" form="photo-remove-all">Remove all</x-button>
    </x-slot:actions>
</x-modal>
