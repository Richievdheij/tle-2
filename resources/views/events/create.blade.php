<x-layouts.app title="Create event">
    <x-breadcrumb :crumbs="[['label' => 'Home', 'href' => route('home')], ['label' => 'Events', 'href' => route('events.index')], ['label' => 'Create']]" />

    <header>
        <h1>Create event draft</h1>
        <p>Create an event draft, then ask the support team for a review. Once your event is approved, it will be available to you.</p>
    </header>

    <div class="tw:mt-20 tw:flex tw:flex-col tw:justify-between tw:gap-5 tw:rounded-(--radius-sm) tw:bg-(--color-bg-surface) tw:p-5 tw:tablet:flex-row">
        <div class="tw:flex-3">
            <form class="tw:flex tw:flex-col tw:gap-3" action="{{ route('host.events.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <x-field name="title" label="Event name:" placeholder="For example: Beach clean-up" required />

                <div class="tw:grid tw:gap-3 tw:tablet:grid-cols-2">
                    <x-field name="date" type="date" label="Date:" :min="today()->format('Y-m-d')" required />
                    <x-field name="location" label="Location:" placeholder="For example: Beach Amsterdam" required />
                </div>

                <div class="tw:grid tw:gap-3 tw:tablet:grid-cols-2">
                    <x-field name="starts_at" type="time" label="Start time:" required />
                    <x-field name="ends_at" type="time" label="End time:" required />
                </div>

                <x-field name="capacity" type="number" label="Maximum participants:" placeholder="For example: 20" hint="Leave empty for no limit." min="1" />

                <div @class(['field', 'field--invalid' => $errors->has('tags.*')])>
                    <label class="field__label" for="tags">Tags:</label>
                    <select class="field__control" name="tags[]" id="tags" multiple>
                        @foreach ($tags as $tag)
                            <option value="{{ $tag->id }}" @selected(in_array($tag->id, (array) old('tags', [])))>{{ $tag->name }}</option>
                        @endforeach
                    </select>
                    @error('tags.*')
                        <p class="field__error">{{ $message }}</p>
                    @enderror
                </div>

                <div @class(['field', 'field--invalid' => $errors->has('img_link')])>
                    <label class="field__label" for="img_link">Upload Image:</label>
                    <div class="tw:relative tw:flex tw:min-h-20 tw:items-center tw:justify-center tw:rounded-(--radius-xs) tw:border tw:border-(--color-border-strong) tw:bg-(--color-bg-input)">
                        <p aria-hidden="true" data-image-label>Upload cover image</p>
                        <input class="tw:absolute tw:inset-0 tw:cursor-pointer tw:opacity-0" type="file" name="img_link" id="img_link" accept="image/*" data-image-preview="image_in_input" aria-describedby="img_link-hint">
                    </div>
                    @error('img_link')
                        <p class="field__error">{{ $message }}</p>
                    @enderror
                    <p class="field__hint" id="img_link-hint">Optional. Without one, we show a standard photo.</p>
                </div>

                <x-field name="goal" label="Goal:" placeholder="For example: collect 20 kg of plastic waste" required />

                <x-field name="impact" label="Impact:" maxlength="500" placeholder="For example: cleaner oceans for underwater animals" required />

                <x-button class="tw:w-fit" arrow variant="accent" type="submit">Request Review</x-button>
            </form>
        </div>
        <div class="tw:flex tw:flex-2 tw:flex-col tw:gap-5">
            <div>
                <p class="tw:text-center">Cover image preview</p>
                <img class="tw:mx-auto tw:rounded-(--radius-sm)" id="image_in_input" alt="Your chosen cover image." hidden>
            </div>
            <div class="tw:flex tw:flex-col tw:gap-5 tw:rounded-(--radius-sm) tw:border tw:border-(--color-border-subtle) tw:p-2">
                <p class="tw:font-semibold">Review process:</p>
                <div class="tw:flex tw:flex-col tw:gap-2">
                    <p class="tw:font-medium">Step 1: Requesting a review</p>
                    <p>When making a new event, you have to request a review from an administrator</p>
                </div>
                <div class="tw:flex tw:flex-col tw:gap-2">
                    <p class="tw:font-medium">Step 2: The review itself</p>
                    <p>Support reviews your event within 72 hours to check that it follows the guidelines</p>
                </div>
                <div class="tw:flex tw:flex-col tw:gap-2">
                    <p class="tw:font-medium">Step 3: The result</p>
                    <p>You see the result on your dashboard. An approved event goes on the events page right away.</p>
                </div>
            </div>
            <div class="tw:ml-auto tw:flex tw:items-end tw:gap-3">
                <p class="tw:my-auto tw:font-semibold">Need inspiration?</p>
                <x-button arrow :href="route('events.index')">View other events</x-button>
            </div>
        </div>
    </div>
</x-layouts.app>
