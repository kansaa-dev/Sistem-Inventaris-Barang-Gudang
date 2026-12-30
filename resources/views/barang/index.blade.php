<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Data Barang</title></head>
<body>
    <p><a href="{{ route('dashboard') }}">Dashboard</a></p>
    <h1>Data Barang</h1>

    @if (session('success'))
        <p><strong>{{ session('success') }}</strong></p>
    @endif
    @foreach ($errors->all() as $error)
        <p><strong>{{ $error }}</strong></p>
    @endforeach

    @if (auth()->user()->isAdmin())
        <p><a href="{{ route('barang.create') }}">+ Tambah barang</a></p>
    @endif

    <form method="GET" action="{{ route('barang.index') }}">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kode / nama">
        <select name="category_id">
            <option value="">Semua kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->nama }}</option>
            @endforeach
        </select>
        <button type="submit">Cari</button>
        <a href="{{ route('barang.index') }}">Reset</a>
    </form>
    <br>

    <table border="1" cellpadding="4">
        <tr><th>Foto</th><th>Kode</th><th>Nama</th><th>Kategori</th><th>Stok</th>@if (auth()->user()->isAdmin())<th>Aksi</th>@endif</tr>
        @forelse ($items as $item)
            <tr>
                <td>
                    @if ($item->foto)
                        <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama }}" width="60">
                    @else
                        -
                    @endif
                </td>
                <td>{{ $item->kode }}</td>
                <td>{{ $item->nama }}</td>
                <td>{{ $item->category->nama ?? '-' }}</td>
                <td>{{ $item->stok }} {{ $item->satuan }}</td>
                @if (auth()->user()->isAdmin())
                <td>
                    <a href="{{ route('barang.edit', $item) }}">Edit</a>
                    <form method="POST" action="{{ route('barang.destroy', $item) }}" style="display:inline"
                          onsubmit="return confirm('Hapus barang ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Hapus</button>
                    </form>
                </td>
                @endif
            </tr>
        @empty
            <tr><td colspan="6">Tidak ada barang.</td></tr>
        @endforelse
    </table>

    <p>
        @if ($items->previousPageUrl())
            <a href="{{ $items->previousPageUrl() }}">&laquo; Sebelumnya</a>
        @endif
        Halaman {{ $items->currentPage() }} dari {{ $items->lastPage() }}
        @if ($items->nextPageUrl())
            <a href="{{ $items->nextPageUrl() }}">Berikutnya &raquo;</a>
        @endif
    </p>
</body>
</html>
