@extends('layouts.app')

@section('title', 'Data Supplier')

@section('content')
    <h1>Data Supplier</h1>

    @if (session('success'))
        <p><strong>{{ session('success') }}</strong></p>
    @endif
    @foreach ($errors->all() as $error)
        <p><strong>{{ $error }}</strong></p>
    @endforeach

    <p><a class="btn" href="{{ route('supplier.create') }}">+ Tambah supplier</a></p>

    <table>
        <tr><th>Nama</th><th>Telepon</th><th>Alamat</th><th>Jumlah Transaksi</th><th>Aksi</th></tr>
        @forelse ($rows as $row)
            <tr>
                <td>{{ $row->nama ?? '-' }}</td>
                <td>{{ $row->telepon ?? '-' }}</td>
                <td>{{ $row->alamat ?? '-' }}</td>
                <td>{{ $row->transactions_count }}</td>
                <td>
                    <a href="{{ route('supplier.edit', $row) }}">Edit</a>
                    <form method="POST" action="{{ route('supplier.destroy', $row) }}" style="display:inline"
                          onsubmit="return confirm('Hapus data ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5">Belum ada data.</td></tr>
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
