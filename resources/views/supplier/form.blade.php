<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Supplier</title></head>
<body>
    <h1>{{ $supplier->exists ? 'Edit' : 'Tambah' }} Supplier</h1>

    @foreach ($errors->all() as $error)
        <p><strong>{{ $error }}</strong></p>
    @endforeach

    <form method="POST" action="{{ $supplier->exists ? route('supplier.update', $supplier) : route('supplier.store') }}">
        @csrf
        @if ($supplier->exists)
            @method('PUT')
        @endif
        <p>Nama<br><input type="text" name="nama" value="{{ old('nama', $supplier->nama) }}"></p>
        <p>Telepon<br><input type="text" name="telepon" value="{{ old('telepon', $supplier->telepon) }}"></p>
        <p>Alamat<br><textarea name="alamat" rows="3">{{ old('alamat', $supplier->alamat) }}</textarea></p>
        <button type="submit">Simpan</button>
        <a href="{{ route('supplier.index') }}">Batal</a>
    </form>
</body>
</html>
