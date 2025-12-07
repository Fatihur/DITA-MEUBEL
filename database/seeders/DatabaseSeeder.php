<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Barang;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Pemilik
        User::create([
            'name' => 'Pemilik Toko',
            'email' => 'pemilik@tokodita.com',
            'password' => Hash::make('password'),
            'role' => 'pemilik',
            'is_active' => true,
        ]);

        // Create Kasir
        User::create([
            'name' => 'Kasir 1',
            'email' => 'kasir@tokodita.com',
            'password' => Hash::make('password'),
            'role' => 'kasir',
            'is_active' => true,
        ]);

        // Create Barang (kode_barang auto-generated)
        Barang::create([
            'nama_barang' => 'TV LED 32 inch',
            'harga_beli' => 1500000,
            'harga_jual' => 1800000,
            'satuan' => 'unit',
            'stok' => 10,
            'stok_minimum' => 3,
        ]);

        Barang::create([
            'nama_barang' => 'Kulkas 2 Pintu',
            'harga_beli' => 3000000,
            'harga_jual' => 3500000,
            'satuan' => 'unit',
            'stok' => 5,
            'stok_minimum' => 2,
        ]);

        Barang::create([
            'nama_barang' => 'Mesin Cuci 8 Kg',
            'harga_beli' => 2500000,
            'harga_jual' => 3000000,
            'satuan' => 'unit',
            'stok' => 3,
            'stok_minimum' => 2,
        ]);

        Barang::create([
            'nama_barang' => 'Rice Cooker 1.8 Liter',
            'harga_beli' => 300000,
            'harga_jual' => 400000,
            'satuan' => 'unit',
            'stok' => 15,
            'stok_minimum' => 5,
        ]);

        Barang::create([
            'nama_barang' => 'Kipas Angin Berdiri',
            'harga_beli' => 200000,
            'harga_jual' => 280000,
            'satuan' => 'unit',
            'stok' => 2,
            'stok_minimum' => 5,
        ]);

        Barang::create([
            'nama_barang' => 'Lemari Pakaian 3 Pintu',
            'harga_beli' => 1800000,
            'harga_jual' => 2200000,
            'satuan' => 'unit',
            'stok' => 4,
            'stok_minimum' => 2,
        ]);

        Barang::create([
            'nama_barang' => 'Meja Makan Set 6 Kursi',
            'harga_beli' => 2500000,
            'harga_jual' => 3200000,
            'satuan' => 'set',
            'stok' => 2,
            'stok_minimum' => 1,
        ]);

        Barang::create([
            'nama_barang' => 'Tempat Tidur Double',
            'harga_beli' => 2000000,
            'harga_jual' => 2500000,
            'satuan' => 'unit',
            'stok' => 0,
            'stok_minimum' => 2,
        ]);

        Barang::create([
            'nama_barang' => 'Stop Kontak 4 Lubang',
            'harga_beli' => 25000,
            'harga_jual' => 35000,
            'satuan' => 'pcs',
            'stok' => 50,
            'stok_minimum' => 10,
        ]);

        Barang::create([
            'nama_barang' => 'Lampu LED 12 Watt',
            'harga_beli' => 15000,
            'harga_jual' => 25000,
            'satuan' => 'pcs',
            'stok' => 100,
            'stok_minimum' => 20,
        ]);
    }
}
