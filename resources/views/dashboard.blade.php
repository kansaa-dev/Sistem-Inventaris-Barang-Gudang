@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h1>Dashboard</h1>

    <h2>Total Barang: {{ $totalBarang }}</h2>

    <h2>Stok Menipis ({{ $stokMenipis->count() }})</h2>
    @if ($stokMenipis->isEmpty())
        <p>Tidak ada barang dengan stok menipis.</p>
    @else
        <table>
            <tr>
                <th>Kode</th>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Stok Minimum</th>
            </tr>
            @foreach ($stokMenipis as $item)
                <tr>
                    <td>{{ $item->kode }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->category->nama ?? '-' }}</td>
                    <td>{{ $item->stok }}</td>
                    <td>{{ $item->stok_minimum }}</td>
                </tr>
            @endforeach
        </table>
    @endif

    <h2>Transaksi Terbaru</h2>
    @if ($transaksiTerbaru->isEmpty())
        <p>Belum ada transaksi.</p>
    @else
        <table>
            <tr>
                <th>Tanggal</th>
                <th>Tipe</th>
                <th>Petugas</th>
                <th>Supplier</th>
                <th>Jumlah Jenis Barang</th>
            </tr>
            @foreach ($transaksiTerbaru as $trx)
                <tr>
                    <td>{{ $trx->tanggal->format('d-m-Y') }}</td>
                    <td>{{ $trx->tipe }}</td>
                    <td>{{ $trx->user->name }}</td>
                    <td>{{ $trx->supplier->nama ?? '-' }}</td>
                    <td>{{ $trx->details_count }}</td>
                </tr>
            @endforeach
        </table>
    @endif
@endsection
