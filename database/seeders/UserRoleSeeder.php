<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserRoleSeeder extends Seeder
{
    // Membuat dua akun contoh untuk menguji role Admin dan Kasir.
    public function run(): void
    {
        DB::table('users')->updateOrInsert(
            ['email' => 'admin@tokoku.test'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        DB::table('users')->updateOrInsert(
            ['email' => 'kasir@tokoku.test'],
            [
                'name' => 'Kasir Toko',
                'password' => Hash::make('password123'),
                'role' => 'kasir',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}
