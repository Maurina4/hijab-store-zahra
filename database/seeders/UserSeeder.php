<?php

namespace Database\Seeders;

use App\Models\Pelanggan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Admin Zahra',
            'email'    => 'admin@zahra.com',
            'password' => Hash::make('admin123'),
            'role'     => 'admin',
        ]);

        $userPelanggan = User::create([
            'name'     => 'Siti Nurhaliza',
            'email'    => 'pelanggan@zahra.com',
            'password' => Hash::make('pelanggan123'),
            'role'     => 'pelanggan',
        ]);

        Pelanggan::create([
            'nama'    => 'Siti Nurhaliza',
            'alamat'  => 'Jl. Ahmad Yani No. 10, Banjarbaru',
            'telepon' => '081234567890',
            'email'   => 'pelanggan@zahra.com',
            'user_id' => $userPelanggan->id,
        ]);
    }
}