<?php

namespace Database\Seeders;

use App\Models\{User, Category, Supplier, Item};
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::create([
            'name'     => 'Admin Gudang',
            'email'    => 'admin@example.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);
        User::create([
            'name'     => 'Petugas Gudang',
            'email'    => 'petugas@example.com',
            'password' => Hash::make('password'),
            'role'     => 'petugas',
        ]);

        $beras   = Category::create(['nama' => 'Beras & Tepung']);
        $minyak  = Category::create(['nama' => 'Minyak & Bumbu']);
        $minuman = Category::create(['nama' => 'Minuman']);

        Supplier::create(['nama' => 'CV Sumber Pangan', 'telepon' => '081234567890', 'alamat' => 'Madiun']);
        Supplier::create(['nama' => 'UD Makmur Jaya',   'telepon' => '082345678901', 'alamat' => 'Surabaya']);

        Item::create(['category_id' => $beras->id,   'kode' => 'BRS-001', 'nama' => 'Beras Premium 5kg', 'satuan' => 'sak',   'stok' => 40, 'stok_minimum' => 10]);
        Item::create(['category_id' => $beras->id,   'kode' => 'TPG-001', 'nama' => 'Tepung Terigu 1kg',  'satuan' => 'pack',  'stok' => 8,  'stok_minimum' => 10]);
        Item::create(['category_id' => $minyak->id,  'kode' => 'MYK-001', 'nama' => 'Minyak Goreng 2L',   'satuan' => 'botol', 'stok' => 25, 'stok_minimum' => 8]);
        Item::create(['category_id' => $minyak->id,  'kode' => 'GLA-001', 'nama' => 'Gula Pasir 1kg',     'satuan' => 'kg',    'stok' => 3,  'stok_minimum' => 10]);
        Item::create(['category_id' => $minuman->id, 'kode' => 'TEH-001', 'nama' => 'Teh Celup (25 pcs)', 'satuan' => 'dus',   'stok' => 30, 'stok_minimum' => 5]);
    }
}