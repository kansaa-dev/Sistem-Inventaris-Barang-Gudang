<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>{{ $judul }}</title></head>
<body>
    <p><a href="{{ route('dashboard') }}">Dashboard</a></p>
    <h1>{{ $judul }}</h1>

    @if (session('success'))
        <p><strong>{{ session('success') }}</strong></p>
    @endif

    <p><a href="{{ route($prefix . '.create') }}">+ Tambah</a></p>

    <table border="1" cellpadding="4">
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
</body>
</html>