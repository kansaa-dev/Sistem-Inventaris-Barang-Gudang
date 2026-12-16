<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>{{ $judul }}</title></head>
<body>
    <p><a href="{{ route($prefix . '.index') }}">&laquo; Kembali</a></p>
    <h1>{{ $judul }}</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li><strong>{{ $error }}</strong></li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route($prefix . '.store') }}">
        @csrf

        <p>
            <label>Tanggal</label><br>
            <input type="date" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" required>
        </p>

        @if ($tipe === 'masuk')
            <p>
                <label>Supplier</label><br>
                <select name="supplier_id" required>
                    <option value="">-- pilih supplier --</option>
                    @foreach ($suppliers as $s)
                        <option value="{{ $s->id }}" @selected(old('supplier_id') == $s->id)>{{ $s->nama }}</option>
                    @endforeach
                </select>
            </p>
        @endif

        <p>
            <label>Catatan (opsional)</label><br>
            <input type="text" name="catatan" value="{{ old('catatan') }}" size="40">
        </p>

        <h3>Daftar Barang</h3>
        <table border="1" cellpadding="4" id="tabel-barang">
            <tr><th>Barang</th><th>Jumlah</th><th>Aksi</th></tr>
        </table>
        <p><button type="button" onclick="tambahBaris()">+ Tambah baris</button></p>

        <button type="submit">Simpan</button>
    </form>

    <script>
        const items = @json($items->map(fn ($i) => [
            'id'    => $i->id,
            'label' => "{$i->kode} - {$i->nama} (stok {$i->stok} {$i->satuan})",
        ]));

        let indeks = 0;

        function tambahBaris() {
            const opsi = items.map(i => `<option value="${i.id}">${i.label}</option>`).join('');
            const baris = document.createElement('tr');
            baris.innerHTML = `
                <td><select name="items[${indeks}][item_id]" required>
                    <option value="">-- pilih barang --</option>${opsi}</select></td>
                <td><input type="number" name="items[${indeks}][jumlah]" min="1" required></td>
                <td><button type="button" onclick="this.closest('tr').remove()">Hapus</button></td>`;
            document.getElementById('tabel-barang').appendChild(baris);
            indeks++;
        }

        tambahBaris();
    </script>
</body>
</html>