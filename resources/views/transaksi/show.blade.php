<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>{{ $judul }}</title></head>
<body>
    <p><a href="{{ route($prefix . '.index') }}">&laquo; Kembali</a></p>
    <h1>{{ $judul }}</h1>

    <p>Tanggal: {{ $trx->tanggal->format('d-m-Y') }}</p>
    <p>Petugas: {{ $trx->user->name }}</p>
    @if ($trx->tipe === 'masuk')
        <p>Supplier: {{ $trx->supplier->nama ?? '-' }}</p>
    @endif
    <p>Catatan: {{ $trx->catatan ?? '-' }}</p>

    <table border="1" cellpadding="4">
        <tr><th>Kode</th><th>Nama</th><th>Jumlah</th><th>Satuan</th></tr>
        @foreach ($trx->details as $d)
            <tr>
                <td>{{ $d->item->kode }}</td>
                <td>{{ $d->item->nama }}</td>
                <td>{{ $d->jumlah }}</td>
                <td>{{ $d->item->satuan }}</td>
            </tr>
        @endforeach
    </table>
</body>
</html>