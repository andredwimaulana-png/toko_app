<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun testing (password semua: password)
        foreach ([
            ['Admin',           'admin@gmail.com',   'admin',   0],
            ['Petugas',         'petugas@gmail.com', 'petugas', 0],
            ['Pelanggan Setia', 'user@gmail.com',    'user',    5000000],
        ] as [$name, $email, $role, $saldo]) {
            User::forceCreate([
                'name'              => $name,
                'email'             => $email,
                'email_verified_at' => now(),
                'password'          => Hash::make('password'),
                'role'              => $role,
                'saldo'             => $saldo,
            ]);
        }

        // Buku
        foreach ([
            ['Kambing Jantan',          'Raditya Dika', 65000, 20, 'Komedi'],
            ['Cinta Brontosaurus',      'Raditya Dika', 65000, 15, 'Komedi'],
            ['Manusia Setengah Salmon', 'Raditya Dika', 70000, 15, 'Komedi'],
            ['Marmut Merah Jambu',      'Raditya Dika', 68000, 10, 'Komedi'],
        ] as [$judul, $penulis, $harga, $stok, $kategori]) {
            Product::forceCreate([
                'judul'    => $judul,
                'penulis'  => $penulis,
                'harga'    => $harga,
                'stok'     => $stok,
                'kategori' => $kategori,
            ]);
        }
    }
}