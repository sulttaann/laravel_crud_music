<h1>Edit Lagu</h1>

<form action="{{ route('musics.update', $music->id) }}" method="POST">
    @csrf
    @method('PUT')

    <input type="text" name="title" value="{{ $music->title }}">
    <input type="text" name="artist" value="{{ $music->artist }}">
    <input type="text" name="genre" value="{{ $music->genre }}">
    <input type="number" name="release_year" value="{{ $music->release_year }}">

    <button type="submit">Update</button>
</form>