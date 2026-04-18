<h1>Tambah Lagu</h1>

<form action="{{ route('musics.store') }}" method="POST">
    @csrf
    <input type="text" name="title" placeholder="Judul">
    <input type="text" name="artist" placeholder="Artist">
    <input type="text" name="genre" placeholder="Genre">
    <input type="number" name="release_year" placeholder="Tahun">


    <button type="submit">Simpan Data</button>