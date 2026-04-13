<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'username' => 'admin',
                'password' => Hash::make('admin123'),
                'nama' => 'Administrator',
                'email' => 'admin@example.com',
                'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'username' => 'petugas1',
                'password' => Hash::make('petugas123'),
                'nama' => 'Petugas Satu',
                'email' => 'petugas1@example.com',
                'role' => 'petugas',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'username' => 'petugas2',
                'password' => Hash::make('petugas123'),
                'nama' => 'Petugas Dua',
                'email' => 'petugas2@example.com',
                'role' => 'petugas',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}