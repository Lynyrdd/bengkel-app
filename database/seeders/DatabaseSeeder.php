<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Tampilkan semua user yang sudah ada di terminal
        $users = DB::table('users')->get();
        foreach ($users as $u) {
            echo "ID: {$u->id} | Role: {$u->role} | Email: {$u->email} | Name: {$u->name}\n";
        }

        // Buat / pastikan 4 akun lengkap tersedia di koneksi yang sama
        $akun = [
            ['email' => 'kasir@gmail.com',     'name' => 'Kasir Utama',     'pw' => 'kasir123',     'role' => 'kasir'],
            ['email' => 'manajer@gmail.com',   'name' => 'Manajer Bengkel', 'pw' => 'manajer123',   'role' => 'manajer'],
            ['email' => 'mekanik@gmail.com',   'name' => 'Mekanik Utama',   'pw' => 'mekanik123',   'role' => 'mekanik'],
            ['email' => 'pelanggan@gmail.com', 'name' => 'Pelanggan Demo',  'pw' => 'pelanggan123', 'role' => 'pelanggan'],
        ];

        foreach ($akun as $a) {
            DB::table('users')->updateOrInsert(
                ['email' => $a['email']],
                [
                    'name'       => $a['name'],
                    'password'   => Hash::make($a['pw']),
                    'role'       => $a['role'],
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }
}