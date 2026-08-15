<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            // 1. Akun Super Admin Utama
            User::updateOrCreate(
                ['username' => 'admin'],
                [
                    'name'         => 'Administrator Klinik',
                    'email'        => 'admin@klinik.com',
                    'phone_number' => '6282257481032',
                    'password'     => Hash::make('password123'),
                    'role'         => 'super_admin',
                ]
            );

            // 2. Akun Admin / Dokter (Gunakan role yang diizinkan database)
            User::updateOrCreate(
                ['username' => 'dokter_budi'],
                [
                    'name'         => 'dr. Budi Santoso',
                    'email'        => 'budi@klinik.com',
                    'phone_number' => '628987654321',
                    'password'     => Hash::make('password123'),
                    'role'         => 'admin', // Diubah dari 'dokter' ke 'admin'
                ]
            );
        });
    }
}