{{--
    Share dialog: a preview of the post, the apps to send it with, the link and a QR code.

    <x-button command="show-modal" commandfor="share-result">Share</x-button>
    <x-share-dialog name="share-result" title="Share the result" :share="$share" :image="$image" :qr="$qr" />

    Props: name (required; the dialog id), title (required), share (required; a ShareMessage), image (required; photo in the preview), qr (required; address of the QR image).
--}}
@props([
    'name',
    'title',
    'share',
    'image',
    'qr',
])

<x-modal class="share-dialog" :name="$name" :title="$title" fit>
    <button class="share-dialog__close" type="button" command="close" commandfor="{{ $name }}">
        <x-icon name="close" label="Close" />
    </button>

    <figure class="share-dialog__post">
        <img class="share-dialog__photo" src="{{ $image }}" alt="" loading="lazy">
        <figcaption class="share-dialog__text">
            <span class="share-dialog__intro">{{ $share->intro }}</span>
            <span class="share-dialog__caption">OceanCleanse | {{ parse_url($share->url, PHP_URL_HOST) }}</span>
        </figcaption>
    </figure>

    <x-share-links :share="$share" labelled>
        <li data-share-more hidden>
            <button class="share-links__link" type="button" data-share-title="{{ $share->title }}" data-share-text="{{ $share->text }}">
                <span class="share-links__icon"><x-icon name="more" size="24" /></span>
                <span>More<span class="sr-only"> ways to share</span></span>
            </button>
        </li>
    </x-share-links>

    <p class="share-dialog__caption">On Facebook and LinkedIn you paste the text yourself, we copy it for you.</p>

    <x-copy-field :id="$name.'-link'" label="Link to share" :value="$share->url" />

    <div class="share-dialog__qr">
        <img class="share-dialog__code" src="{{ $qr }}" alt="QR code that opens this page" width="112" height="112" loading="lazy">
        <div>
            <p class="share-dialog__qr-title">Let someone scan it</p>
            <p class="share-dialog__hint">Hold up your screen, or save the code for a poster or a slide.</p>
            <x-button variant="link" :href="$qr" download="">Download QR code</x-button>
        </div>
    </div>
</x-modal>
