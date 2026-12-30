<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BarangKeluarController;
use App\Http\Controllers\BarangMasukController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('barang', ItemController::class)
    ->parameters(['barang' => 'item'])
    ->except('show');

Route::resource('kategori', CategoryController::class)
    ->parameters(['kategori' => 'category'])
    ->except('show');

Route::resource('supplier', SupplierController::class)
    ->except('show');

Route::resource('barang-masuk', BarangMasukController::class)
    ->parameters(['barang-masuk' => 'transaction'])
    ->only(['index', 'create', 'store', 'show']);

Route::resource('barang-keluar', BarangKeluarController::class)
    ->parameters(['barang-keluar' => 'transaction'])
    ->only(['index', 'create', 'store', 'show']);
});