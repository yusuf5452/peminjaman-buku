<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Bikin Akun Admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@perpus.com',
            'username' => 'admin123',
            'password' => Hash::make('password123'), // Passwordnya: password123
            'role' => 'admin',
            // Kolom spesifik siswa dikosongkan (null)
            'nis' => null,
            'kelas' => null,
            'status_anggota' => null,
            'tgl_daftar' => null,
        ]);

        // 2. Bikin Akun Siswa
        User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@siswa.com',
            'username' => 'budisantoso',
            'password' => Hash::make('password123'), // Passwordnya: password123
            'role' => 'siswa',
            // Kolom spesifik siswa diisi
            'nis' => '12345678',
            'kelas' => 'XII RPL 1',
            'status_anggota' => 'aktif',
            'tgl_daftar' => Carbon::now()->format('Y-m-d'),
        ]);
    }
}
