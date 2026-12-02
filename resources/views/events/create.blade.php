<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>

{{--<h1>Create Entree</h1>--}}


<form action="{{ route('events.store') }}" method="post" enctype="multipart/form-data">

    <div>
        <label for="title">Event name</label>
        <input type="text" id="title" name="title" value="{{ old('title') }}">
        @error('title')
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

    <div>
        <label for="date">Date</label>
        <input type="date" id="date" name="date" value="{{ old('date') }}">
        @error('date')
        <span>{{ $message }}</span>
        @enderror
    </div>

    <div>
        <label for="starts_at">Starts at</label>
        <input type="time" id="starts_at" name="starts_at" value="{{ old('starts_at') }}">
        @error('starts_at')
        <span>{{ $message }}</span>
        @enderror
    </div>

    <div>
        <label for="ends_at">Ends at</label>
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

    <button type="submit" name="submit">Save</button>
</form>

</body>
</html>
