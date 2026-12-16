<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Transaction;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBarang = Item::count();

        $stokMenipis = Item::with('category')
            ->whereColumn('stok', '<=', 'stok_minimum')
            ->orderBy('stok')
            ->get();

        $transaksiTerbaru = Transaction::with(['user', 'supplier'])
            ->withCount('details')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact('totalBarang', 'stokMenipis', 'transaksiTerbaru'));
    }
}