@extends('layouts.app')

@section('title', 'Data Kategori')

@section('content')
    <h1>Data Kategori</h1>

    @if (session('success'))
        <p><strong>{{ session('success') }}</strong></p>
    @endif
    @foreach ($errors->all() as $error)
        <p><strong>{{ $error }}</strong></p>
    @endforeach

    <p><a class="btn" href="{{ route('kategori.create') }}">+ Tambah kategori</a></p>

    <table>
        <tr><th>Nama</th><th>Jumlah Barang</th><th>Aksi</th></tr>
        @forelse ($rows as $row)
            <tr>
                <td>{{ $row->nama ?? '-' }}</td>
                <td>{{ $row->items_count }}</td>
                <td>
                    <a href="{{ route('kategori.edit', $row) }}">Edit</a>
                    <form method="POST" action="{{ route('kategori.destroy', $row) }}" style="display:inline"
                          onsubmit="return confirm('Hapus data ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="3">Belum ada data.</td></tr>
        @endforelse
    </table>

    <p>
        @if ($rows->previousPageUrl())
            <a href="{{ $rows->previousPageUrl() }}">&laquo; Sebelumnya</a>
        @endif
        Halaman {{ $rows->currentPage() }} dari {{ $rows->lastPage() }}
        @if ($rows->nextPageUrl())
            <a href="{{ $rows->nextPageUrl() }}">Berikutnya &raquo;</a>
        @endif
    </p>
@endsection
