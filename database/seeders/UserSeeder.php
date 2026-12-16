<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['admin@example.test',   'Admin Gudang',   'admin'],
            ['petugas@example.test', 'Petugas Gudang', 'petugas'],
        ];

        foreach ($users as [$email, $nama, $role]) {
            User::updateOrCreate(
                ['email' => $email],
                
                [
                    'name'     => $nama,
                    'password' => Hash::make('Password123!'),
                    'role'     => $role,
                ]
            );
        }
    }
}