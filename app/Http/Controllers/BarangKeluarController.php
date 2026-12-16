<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BarangKeluarController extends Controller
{
    public function index()
    {
        $transaksi = Transaction::with(['user', 'supplier'])
            ->withCount('details')
            ->where('tipe', 'keluar')
            ->latest()
            ->paginate(5);

        return view('transaksi.index', [
            'judul'     => 'Barang Keluar',
            'prefix'    => 'barang-keluar',
            'tipe'      => 'keluar',
            'transaksi' => $transaksi,
        ]);
    }

    public function create()
    {
        return view('transaksi.create', [
            'judul'     => 'Tambah Barang Keluar',
            'prefix'    => 'barang-keluar',
            'tipe'      => 'keluar',
            'items'     => Item::orderBy('nama')->get(),
            'suppliers' => collect(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal'         => 'required|date',
            'catatan'         => 'nullable|string|max:500',
            'items'           => 'required|array|min:1',
            'items.*.item_id' => 'required|exists:items,id',
            'items.*.jumlah'  => 'required|integer|min:1',
        ]);

        try {
            DB::transaction(function () use ($request) {
                $trx = Transaction::create([
                    'user_id' => auth()->id(),
                    'tipe'    => 'keluar',
                    'tanggal' => $request->tanggal,
                    'catatan' => $request->catatan,
                ]);

                foreach ($request->items as $row) {
                    // lockForUpdate mencegah dua transaksi mengurangi stok yang sama bersamaan
                    $item = Item::lockForUpdate()->findOrFail($row['item_id']);

                    if ($item->stok < $row['jumlah']) {
                        throw new \RuntimeException(
                            "Stok {$item->nama} tidak cukup (sisa {$item->stok} {$item->satuan})."
                        );
                    }

                    $trx->details()->create([
                        'item_id' => $item->id,
                        'jumlah'  => $row['jumlah'],
                    ]);

                    $item->decrement('stok', $row['jumlah']);
                }
            });
        } catch (\RuntimeException $e) {
            // DB::transaction otomatis rollback, jadi transaksi dan stok tidak berubah
            return back()->withInput()->withErrors(['items' => $e->getMessage()]);
        }

        return redirect()->route('barang-keluar.index')
            ->with('success', 'Barang keluar berhasil dicatat dan stok berkurang.');
    }

    public function show(Transaction $transaction)
    {
        abort_if($transaction->tipe !== 'keluar', 404);

        $transaction->load(['user', 'details.item']);

        return view('transaksi.show', [
            'judul'  => 'Detail Barang Keluar',
            'prefix' => 'barang-keluar',
            'trx'    => $transaction,
        ]);
    }
}