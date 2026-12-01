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

{{--    <div>--}}
{{--        <label for="name">Name</label>--}}
{{--        <input type="text" id="name" name="name" value="{{ old('name') }}">--}}
{{--        @error('name')--}}
{{--        <span>{{ $message }}</span>--}}
{{--        @enderror--}}
{{--    </div>--}}

{{--    <div>--}}
{{--        <label for="creators">Creators</label>--}}
{{--        <input type="text" id="creators" name="creators" value="{{ old('creators') }}">--}}
{{--        @error('creators')--}}
{{--        <span>{{ $message }}</span>--}}
{{--        @enderror--}}
{{--    </div>--}}

{{--    <div>--}}
{{--        <label for="seasons">Season amt.</label>--}}
{{--        <input type="number" id="seasons" name="seasons" value="{{ old('seasons') }}">--}}
{{--        @error('seasons')--}}
{{--        <span>{{ $message }}</span>--}}
{{--        @enderror--}}
{{--    </div>--}}

{{--    <div>--}}
{{--        <label for="avg_episode_length">Avg. episode length</label>--}}
{{--        <input type="number" id="avg_episode_length" name="avg_episode_length" value="{{ old('avg_episode_length') }}">--}}
{{--        @error('avg_episode_length')--}}
{{--        <span>{{ $message }}</span>--}}
{{--        @enderror--}}
{{--    </div>--}}

{{--    <div>--}}
{{--        <label for="age_rating">Age rating</label>--}}
{{--        <input type="number" id="age_rating" name="age_rating" value="{{ old('age_rating') }}">--}}
{{--        +--}}
{{--        @error('age_rating')--}}
{{--        <span>{{ $message }}</span>--}}
{{--        @enderror--}}
{{--    </div>--}}

{{--    <div>--}}
{{--        <label for="release_date">Release Date</label>--}}
{{--        <input type="date" id="release_date" name="release_date" value="{{ old('release_date') }}">--}}
{{--        @error('release_date')--}}
{{--        <span>{{ $message }}</span>--}}
{{--        @enderror--}}
{{--    </div>--}}

{{--    <div>--}}
{{--        <label for="finale_date">Series End</label>--}}
{{--        <input type="date" id="finale_date" name="finale_date" value="{{ old('finale_date') }}">--}}
{{--        @error('finale_date')--}}
{{--        <span>{{ $message }}</span>--}}
{{--        @enderror--}}
{{--    </div>--}}

{{--    <div>--}}
{{--        <label for="description">Description</label>--}}
{{--        <input type="text" id="description" name="description" value="{{ old('description') }}">--}}
{{--        @error('description')--}}
{{--        <span>{{ $message }}</span>--}}
{{--        @enderror--}}
{{--    </div>--}}

{{--    <div>--}}
{{--        <label for="tags">Tags</label>--}}
{{--        <select name="tags[]" id="tags" multiple>--}}
{{--            @foreach($tags as $tag)--}}
{{--                <option value="{{ $tag->id }}">{{ $tag->name }}</option>--}}
{{--            @endforeach--}}
{{--        </select>--}}
{{--    </div>--}}

{{--    <div>--}}
{{--        <label for="img_link">Upload Image</label>--}}
{{--        <input type="file" name="img_link" id="img_link">--}}
{{--        @error('img_link')--}}
{{--        <span>{{ $message }}</span>--}}
{{--        @enderror--}}
{{--    </div>--}}



{{--    <button type="submit" name="submit">Save</button>--}}
</form>

</body>
</html>
