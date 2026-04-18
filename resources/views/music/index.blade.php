<h1>Daftar Musik Favorite</h1>
<a href="{{ route('musics.create') }}">
    <button>Tambah Musik Baru</button>
</a>
<table border="1" cellpadding="10" cellspacing="0">
    <thead>
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Artis</th>
            <th>Genre</th>
            <th>Tahun Rilis</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($musics as $index => $music)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $music->title }}</td>
            <td>{{ $music->artist }}</td>
            <td>{{ $music->genre }}</td>
            <td>{{ $music->release_year }}</td>
            <td>
                <a href="{{ route('musics.edit', $music->id) }}">Edit</a> |
                <form action="{{ route('musics.destroy', $music->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>