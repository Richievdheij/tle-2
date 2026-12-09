@vite(['resources/scss/main.scss', 'resources/css/tailwind.css', 'resources/js/app.js'])

<x-layouts.app>
    <x-breadcrumb :crumbs="[['label' => 'Home', 'href' => route('home')], ['label' => 'Events', 'href' => route('dashboard')], ['label' => 'Create', 'href' => route('events.create')]]" />

    <header>
        <h1>Create event draft</h1>
        <p>Create an event draft, then ask the support team for a review. Once your event is approved, it will be available to you.</p>
    </header>

    <div class="bg-white rounded-md mt-20 p-5 flex justify-between gap-5 flex-col md:flex-row">
        <div class="flex-3">
            <form class="flex flex-col gap-3" action="{{ route('events.store') }}" method="post" enctype="multipart/form-data">

                <div class="flex flex-col">
                    <label for="title">Event name:</label>
                    <input type="text" id="title" name="title" placeholder="Beach clean-up" value="{{ old('title') }}">
                    @error('title')
                    <span>{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex justify-between gap-3">
                    <div class="flex flex-col w-full flex-1">
                        <label for="date">Date:</label>
                        <input class="w-full" type="date" id="date" name="date" value="{{ old('date') }}">
                        @error('date')
                        <span>{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="flex flex-col w-full flex-1">
                        <label for="location">Location:</label>
                        <input class="w-full" type="text" id="location" name="location" placeholder="Beach Amsterdam" value="{{ old('location') }}">
                        @error('location')
                        <span>{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="flex justify-between gap-3">
                    <div class="flex flex-col w-fit flex-1">
                        <label for="starts_at">Time:</label>
                        <div class="flex border rounded-sm p-0.5 w-fill">
                            <input class="border-0" type="time" id="starts_at" name="starts_at" value="{{ old('starts_at') }}">
                            @error('starts_at')
                            <span>{{ $message }}</span>
                            @enderror

                            <p>&nbsp;&nbsp;-&nbsp;&nbsp;</p>

                            <input class="border-0" type="time" id="ends_at" name="ends_at" value="{{ old('ends_at') }}">
                            @error('ends_at')
                            <span>{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="flex flex-col w-fit flex-1">
                        <label for="tags">Tags:</label>
                        <select class="max-h-8" name="tags[]" id="tags" multiple>
                            @foreach($tags as $tag)
                                <option value="{{ $tag->id }}">{{ $tag->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="flex flex-col">
                    <label for="img_link">Upload Image:</label>
                    <div class="min-h-20 rounded-sm border">
                        <input class="w-full opacity-0 bg-gray-100 min-h-20" type="file" name="img_link" id="img_link">
                    </div>
                    <p class="-translate-y-12.5 mx-auto">Upload cover image</p>
                    @error('img_link')
                    <span>{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex flex-col">
                    <label for="goal">Goal:</label>
                    <input type="text" id="goal" name="goal" placeholder="Collect 20KG’s plastic waste" value="{{ old('goal') }}">
                    @error('goal')
                    <span>{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex flex-col">
                    <label for="impact">Impact:</label>
                    <input class="pb-15 resize-y" type="text" id="impact" name="impact" maxlength="500" oninput="document.getElementById('char-count').textContent = this.value.length + '/500'" placeholder="Cleaner oceans that give underwater animals better living conditions." value="{{ old('impact') }}">
                    <span class="self-end" id="char-count">0/500</span>
                    @error('impact')
                    <span>{{ $message }}</span>
                    @enderror
                </div>
                <x-button class="min-w-45 w-1/4" :arrow="true" variant="accent" type="submit">Request Review</x-button>
            </form>
        </div>
        <div class="flex-2 flex flex-col gap-5">
            <div>
                <p class="text-center">Cover image preview</p>
{{--                Shows image in input field--}}
                <script lang="js">
                    function readURL(input) {
                        if (input.files && input.files[0]) {
                            const reader = new FileReader();

                            reader.onload = function (e) {
                                document.getElementById('image_in_input').src = e.target.result;
                            };

                            reader.readAsDataURL(input.files[0]);
                        }
                    }

                    document.getElementById('img_link').addEventListener('change', function () {
                        readURL(this);
                    });
                </script>
                <img class="mx-auto" id="image_in_input" src="" alt="Your image in input." />
            </div>
            <div class="border rounded-md p-2 flex flex-col gap-5">
                <p class="font-semibold">Review process:</p>
                <div class="flex flex-col gap-2">
                    <p class="font-medium">Step 1: Requesting  a review</p>
                    <p>When making a new event, you have to request a review from an adminstrator</p>
                </div>
                <div class="flex flex-col gap-2">
                    <p class="font-medium">Step 2: The review itself</p>
                    <p>An administrator will review your event within 4 days to check if it complies with all the guidelines</p>
                </div>
                <div class="flex flex-col gap-2">
                    <p class="font-medium">Step 3: The result</p>
                    <p>When the review is complete, you will get a message. Either the event is approved, rejected or changes are suggested.</p>
                </div>
            </div>
            <div class="flex items-end gap-3 ml-auto">
                <p class="my-auto font-semibold">Need inspiration?</p>
                <x-button class="min-w-60" :arrow="true">View other events</x-button>
            </div>
        </div>
    </div>

</x-layouts.app>
