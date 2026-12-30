<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
</head>
<body>
    <h1>Dashboard</h1>

    <p>
        Login sebagai: {{ auth()->user()->name }}
        ({{ auth()->user()->role }})
    </p>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Logout</button>
    </form>

    <p>
    <a href="{{ url('/barang') }}">Data Barang</a> |
    @if (auth()->user()->isAdmin())
            <a href="{{ route('kategori.index') }}">Kategori</a> |
            <a href="{{ route('supplier.index') }}">Supplier</a> |
        @endif
        <a href="{{ route('barang-masuk.index') }}">Barang Masuk</a> |
    <a href="{{ route('barang-keluar.index') }}">Barang Keluar</a>
</p>

    <hr>

    <h2>Total Barang: {{ $totalBarang }}</h2>

    <h2>Stok Menipis ({{ $stokMenipis->count() }})</h2>
    @if ($stokMenipis->isEmpty())
        <p>Tidak ada barang dengan stok menipis.</p>
    @else
        <table border="1" cellpadding="4">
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
        <table border="1" cellpadding="4">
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
</body>
</html>