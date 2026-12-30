<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Kategori</title></head>
<body>
    <h1>{{ $category->exists ? 'Edit' : 'Tambah' }} Kategori</h1>

    @foreach ($errors->all() as $error)
        <p><strong>{{ $error }}</strong></p>
    @endforeach

    <form method="POST" action="{{ $category->exists ? route('kategori.update', $category) : route('kategori.store') }}">
        @csrf
        @if ($category->exists)
            @method('PUT')
        @endif
        <p>Nama<br><input type="text" name="nama" value="{{ old('nama', $category->nama) }}"></p>
        <button type="submit">Simpan</button>
        <a href="{{ route('kategori.index') }}">Batal</a>
    </form>
</body>
</html>
