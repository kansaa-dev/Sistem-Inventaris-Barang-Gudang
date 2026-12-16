<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Supplier;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BarangMasukController extends Controller
{
    public function index()
    {
        $transaksi = Transaction::with(['user', 'supplier'])
            ->withCount('details')
            ->where('tipe', 'masuk')
            ->latest()
            ->paginate(5);

        return view('transaksi.index', [
            'judul'     => 'Barang Masuk',
            'prefix'    => 'barang-masuk',
            'tipe'      => 'masuk',
            'transaksi' => $transaksi,
        ]);
    }

    public function create()
    {
        return view('transaksi.create', [
            'judul'     => 'Tambah Barang Masuk',
            'prefix'    => 'barang-masuk',
            'tipe'      => 'masuk',
            'items'     => Item::orderBy('nama')->get(),
            'suppliers' => Supplier::orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'supplier_id'     => 'required|exists:suppliers,id',
            'tanggal'         => 'required|date',
            'catatan'         => 'nullable|string|max:500',
            'items'           => 'required|array|min:1',
            'items.*.item_id' => 'required|exists:items,id',
            'items.*.jumlah'  => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($request) {
            $trx = Transaction::create([
                'user_id'     => auth()->id(),
                'supplier_id' => $request->supplier_id,
                'tipe'        => 'masuk',
                'tanggal'     => $request->tanggal,
                'catatan'     => $request->catatan,
            ]);

            foreach ($request->items as $row) {
                $trx->details()->create([
                    'item_id' => $row['item_id'],
                    'jumlah'  => $row['jumlah'],
                ]);

                Item::whereKey($row['item_id'])->increment('stok', $row['jumlah']);
            }
        });

        return redirect()->route('barang-masuk.index')
            ->with('success', 'Barang masuk berhasil dicatat dan stok bertambah.');
    }

    public function show(Transaction $transaction)
    {
        abort_if($transaction->tipe !== 'masuk', 404);

        $transaction->load(['user', 'supplier', 'details.item']);

        return view('transaksi.show', [
            'judul'  => 'Detail Barang Masuk',
            'prefix' => 'barang-masuk',
            'trx'    => $transaction,
        ]);
    }
}