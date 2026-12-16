<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $kategori = [
            'Beras & Tepung',
            'Minyak & Bumbu',
            'Minuman',
            'Gula & Pemanis',
        ];

        foreach ($kategori as $nama) {
            DB::table('categories')->updateOrInsert(
                ['nama' => $nama],
                ['created_at' => now(), 'updated_at' => now()]
            );
        }
    }
}