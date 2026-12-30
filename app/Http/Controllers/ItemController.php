<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $items = Item::with('category')
            ->when($request->filled('q'), function ($query) use ($request) {
                $query->where(function ($sub) use ($request) {
                    $sub->where('nama', 'like', '%' . $request->q . '%')
                        ->orWhere('kode', 'like', '%' . $request->q . '%');
                });
            })
            ->when($request->filled('category_id'), function ($query) use ($request) {
                $query->where('category_id', $request->category_id);
            })
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        $categories = Category::orderBy('nama')->get();

        return view('barang.index', compact('items', 'categories'));
    }

    public function create()
    {
        return $this->form(new Item(['satuan' => 'pcs', 'stok' => 0, 'stok_minimum' => 5]));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('barang', 'public');
        }

        Item::create($data);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan.');
    }

    public function edit(Item $item)
    {
        return $this->form($item);
    }

    public function update(Request $request, Item $item)
    {
        $data = $this->validated($request, $item);

        if ($request->hasFile('foto')) {
            if ($item->foto) {
                Storage::disk('public')->delete($item->foto);
            }
            $data['foto'] = $request->file('foto')->store('barang', 'public');
        }

        $item->update($data);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil diubah.');
    }

    public function destroy(Item $item)
    {
        // barang yang punya riwayat transaksi tidak boleh dihapus
        if ($item->details()->exists()) {
            return back()->withErrors(['hapus' => "{$item->nama} sudah punya riwayat transaksi."]);
        }

        if ($item->foto) {
            Storage::disk('public')->delete($item->foto);
        }
        $item->delete();

        return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus.');
    }

    private function form(Item $item)
    {
        return view('barang.form', [
            'item'       => $item,
            'categories' => Category::orderBy('nama')->get(),
        ]);
    }

    private function validated(Request $request, ?Item $item = null): array
    {
        $rules = [
            'kode'         => ['required', 'string', 'max:30', Rule::unique('items')->ignore($item)],
            'nama'         => 'required|string|max:100',
            'category_id'  => 'nullable|exists:categories,id',
            'satuan'       => 'required|string|max:20',
            'stok_minimum' => 'required|integer|min:0',
            'foto'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];

        // stok awal hanya saat tambah; setelah itu berubah lewat transaksi
        if (! $item) {
            $rules['stok'] = 'required|integer|min:0';
        }

        return $request->validate($rules);
    }
}
