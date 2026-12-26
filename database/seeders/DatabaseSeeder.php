<?php

namespace Database\Seeders;

use App\Models\Dosen;
use App\Models\Inventori;
use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Mengisi akun default dan seluruh data contoh Modul 1-5 sesuai laporan praktikum.
     */
    public function run(): void
    {
        // Akun default Modul 1 & Modul 2 (Gambar 1.2, 1.3, 2.2)
        User::updateOrCreate(
            ['username' => 'cathryne_si6'],
            [
                'name' => 'Cathryne',
                'email' => 'cathryne@uinsu.ac.id',
                'password' => Hash::make('password123'),
            ]
        );

        // Data Inventori Barang Modul 3 (Gambar 3.2) -> Kode berikut otomatis: KDB-0005
        $dataInventori = [
            [
                'kode_barang' => 'KDB-0001',
                'nama_barang' => 'Laptop HP ProBook 440 G10',
                'kategori' => 'Komputer & Laptop',
                'stok' => 8,
                'harga' => 12400000,
            ],
            [
                'kode_barang' => 'KDB-0002',
                'nama_barang' => 'Proyektor ViewSonic PA503S',
                'kategori' => 'Multimedia',
                'stok' => 5,
                'harga' => 5350000,
            ],
            [
                'kode_barang' => 'KDB-0003',
                'nama_barang' => 'Router Cisco RV340 Dual WAN',
                'kategori' => 'Jaringan',
                'stok' => 6,
                'harga' => 4600000,
            ],
            [
                'kode_barang' => 'KDB-0004',
                'nama_barang' => 'Monitor Samsung S24R350',
                'kategori' => 'Monitor & Display',
                'stok' => 18,
                'harga' => 1890000,
            ],
        ];

        foreach ($dataInventori as $item) {
            Inventori::updateOrCreate(
                ['kode_barang' => $item['kode_barang']],
                $item
            );
        }

        // Data Mahasiswa Modul 4 (Gambar 4.2 — kelas SI-6)
        $dataMahasiswa = [
            [
                'nim' => '0702241051',
                'nama' => 'Cathryne',
                'kelas' => 'SI-6',
                'prodi' => 'Sistem Informasi',
            ],
            [
                'nim' => '0702241034',
                'nama' => 'Aurel Salsabila Ritonga',
                'kelas' => 'SI-6',
                'prodi' => 'Sistem Informasi',
            ],
            [
                'nim' => '0702241062',
                'nama' => 'Fadhil Akbar Matondang',
                'kelas' => 'SI-6',
                'prodi' => 'Sistem Informasi',
            ],
            [
                'nim' => '0702241078',
                'nama' => 'Tiara Anindya Tambunan',
                'kelas' => 'SI-6',
                'prodi' => 'Sistem Informasi',
            ],
        ];

        foreach ($dataMahasiswa as $mhs) {
            Mahasiswa::updateOrCreate(
                ['nim' => $mhs['nim']],
                $mhs
            );
        }

        // Data Dosen Tetap Modul 5 (Gambar 5.2)
        $dataDosen = [
            [
                'nidn' => '2015048801',
                'nama' => 'Ardiansyah, M.Kom',
                'prodi' => 'Sistem Informasi',
                'alamat' => 'Jl. Willem Iskandar Psr V, Medan',
            ],
            [
                'nidn' => '2012068304',
                'nama' => 'Dr. M. Alda, S.Kom., M.Kom',
                'prodi' => 'Sistem Informasi',
                'alamat' => 'Jl. Pasar III Datuk Kabu, Medan',
            ],
            [
                'nidn' => '2018099006',
                'nama' => 'Aninda Muliani Harahap, M.Kom',
                'prodi' => 'Sistem Informasi',
                'alamat' => 'Jl. Halat Kompleks Bumi, Medan',
            ],
            [
                'nidn' => '2016048802',
                'nama' => 'Ali Ikhwan, M.Kom',
                'prodi' => 'Sistem Informasi',
                'alamat' => 'Jl. HM. Joni No. 41, Medan Area',
            ],
        ];

        foreach ($dataDosen as $dsn) {
            Dosen::updateOrCreate(
                ['nidn' => $dsn['nidn']],
                $dsn
            );
        }
    }
}
