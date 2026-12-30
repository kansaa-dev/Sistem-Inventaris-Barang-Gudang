@extends('layouts.app')

@section('title', $judul)

@section('content')
    <h1>{{ $judul }}</h1>

    @if (session('success'))
        <p><strong>{{ session('success') }}</strong></p>
    @endif

    <p><a class="btn" href="{{ route($prefix . '.create') }}">+ Tambah</a></p>

    <table>
        <tr>
            <th>Tanggal</th>
            <th>Petugas</th>
            @if ($tipe === 'masuk') <th>Supplier</th> @endif
            <th>Jenis Barang</th>
            <th>Catatan</th>
            <th>Aksi</th>
        </tr>
        @forelse ($transaksi as $trx)
            <tr>
                <td>{{ $trx->tanggal->format('d-m-Y') }}</td>
                <td>{{ $trx->user->name }}</td>
                @if ($tipe === 'masuk') <td>{{ $trx->supplier->nama ?? '-' }}</td> @endif
                <td>{{ $trx->details_count }}</td>
                <td>{{ $trx->catatan ?? '-' }}</td>
                <td><a href="{{ route($prefix . '.show', $trx) }}">Detail</a></td>
            </tr>
        @empty
            <tr><td colspan="6">Belum ada data.</td></tr>
        @endforelse
    </table>

    <p>
        @if ($transaksi->previousPageUrl())
            <a href="{{ $transaksi->previousPageUrl() }}">&laquo; Sebelumnya</a>
        @endif
        Halaman {{ $transaksi->currentPage() }} dari {{ $transaksi->lastPage() }}
        @if ($transaksi->nextPageUrl())
            <a href="{{ $transaksi->nextPageUrl() }}">Berikutnya &raquo;</a>
        @endif
    </p>
@endsection
