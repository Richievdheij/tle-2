<x-layouts.app>
    <x-breadcrumb :crumbs="[['label' => 'Home', 'href' => route('home')], ['label' => 'Events', 'href' => route('dashboard')], ['label' => 'Create', 'href' => route('events.create')]]" />

    <header>
        <h1>Create event draft</h1>
        <p>Create an event draft, then ask the support team for a review. Once your event is approved, it will be available to you.</p>
    </header>

    <div class="bg-white">
        <div>
            <form action="{{ route('events.store') }}" method="post" enctype="multipart/form-data">

                <div>
                    <label for="title">Event name</label>
                    <input type="text" id="title" name="title" value="{{ old('title') }}">
                    @error('title')
                    <span>{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <div>
                        <label for="date">Date</label>
                        <input type="date" id="date" name="date" value="{{ old('date') }}">
                        @error('date')
                        <span>{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="location">Location</label>
                        <input type="text" id="location" name="location" value="{{ old('location') }}">
                        @error('location')
                        <span>{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="starts_at">Time</label>
                    <input type="time" id="starts_at" name="starts_at" value="{{ old('starts_at') }}">
                    @error('starts_at')
                    <span>{{ $message }}</span>
                    @enderror

                    -

                    <input type="time" id="ends_at" name="ends_at" value="{{ old('ends_at') }}">
                    @error('ends_at')
                    <span>{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="tags">Tags</label>
                    <select name="tags[]" id="tags" multiple>
                        @foreach($tags as $tag)
                            <option value="{{ $tag->id }}">{{ $tag->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="img_link">Upload Image</label>
                    <input type="file" name="img_link" id="img_link">
                    @error('img_link')
                    <span>{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="goal">Goal</label>
                    <input type="text" id="goal" name="goal" value="{{ old('goal') }}">
                    @error('goal')
                    <span>{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="impact">Impact</label>
                    <input type="text" id="impact" name="impact" value="{{ old('impact') }}">
                    @error('impact')
                    <span>{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" name="submit">Request review</button>
            </form>
        </div>
        <div>
            <div>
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
                <img id="image_in_input" src="" alt="your image in input." />
            </div>
            <div>
                <p>Review process:</p>
                <div>
                    <p>Step 1: Requesting  a review</p>
                    <p>When making a new event, you have to request a review from an adminstrator</p>
                </div>
                <div>
                    <p>Step 2: The review itself</p>
                    <p>An administrator will review your event within 4 days to check if it complies with all the guidelines</p>
                </div>
                <div>
                    <p>Step 3: The result</p>
                    <p>When the review is complete, you will get a message. Either the event is approved, rejected or changes are suggested.</p>
                </div>
            </div>
            <div>
                <p>need inspiration?</p>
                <button>View other events</button>
            </div>
        </div>
    </div>

</x-layouts.app>

