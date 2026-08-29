<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Konversi data lama 'user' menjadi 'customer' dulu, supaya tidak ada data
        // yang "hilang" nilainya saat enum diubah
        DB::table('users')->where('role', 'user')->update(['role' => 'customer']);

        // Ubah kolom enum role: admin, petugas, customer (default customer)
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin','petugas','customer') NOT NULL DEFAULT 'customer'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin','user') NOT NULL DEFAULT 'user'");
    }
};
