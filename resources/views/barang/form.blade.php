<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>{{ $item->exists ? 'Edit' : 'Tambah' }} Barang</title></head>
<body>
    <p><a href="{{ route('barang.index') }}">&laquo; Kembali</a></p>
    <h1>{{ $item->exists ? 'Edit' : 'Tambah' }} Barang</h1>

    @foreach ($errors->all() as $error)
        <p><strong>{{ $error }}</strong></p>
    @endforeach

    <form method="POST" enctype="multipart/form-data"
          action="{{ $item->exists ? route('barang.update', $item) : route('barang.store') }}">
        @csrf
        @if ($item->exists)
            @method('PUT')
        @endif

        <p><label>Kode<br><input name="kode" value="{{ old('kode', $item->kode) }}" required></label></p>
        <p><label>Nama<br><input name="nama" value="{{ old('nama', $item->nama) }}" required></label></p>
        <p><label>Kategori<br>
            <select name="category_id">
                <option value="">-- tanpa kategori --</option>
                @foreach ($categories as $c)
                    <option value="{{ $c->id }}" @selected(old('category_id', $item->category_id) == $c->id)>{{ $c->nama }}</option>
                @endforeach
            </select>
        </label></p>
        <p><label>Satuan<br><input name="satuan" value="{{ old('satuan', $item->satuan) }}" required></label></p>
        @unless ($item->exists)
            <p><label>Stok awal<br><input type="number" name="stok" min="0" value="{{ old('stok', $item->stok) }}" required></label></p>
        @endunless
        <p><label>Stok minimum<br><input type="number" name="stok_minimum" min="0" value="{{ old('stok_minimum', $item->stok_minimum) }}" required></label></p>
        <p><label>Foto (jpg/png/webp, maks. 2 MB)<br><input type="file" name="foto" accept="image/*"></label></p>
        @if ($item->foto)
            <p><img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama }}" width="120"></p>
        @endif

        <button type="submit">Simpan</button>
    </form>
</body>
</html>
