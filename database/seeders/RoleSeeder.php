<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin (akses penuh)
        User::firstOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrator',
                'email' => 'admin@example.com',
                'password' => 'password', // otomatis di-hash lewat cast 'hashed' di Model User
                'role' => 'admin',
            ]
        );

        // Akun petugas (akses terbatas: kelola data customer)
        User::firstOrCreate(
            ['username' => 'petugas1'],
            [
                'name' => 'Petugas Layanan',
                'email' => 'petugas1@example.com',
                'password' => 'password',
                'role' => 'petugas',
            ]
        );
    }
}
