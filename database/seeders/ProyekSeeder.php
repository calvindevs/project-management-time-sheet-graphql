<?php

namespace Database\Seeders;

use App\Models\Proyek\Proyek;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProyekSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'kode' => 'PRJ001',
                'nama' => 'Sistem Informasi Pengelolaan Database',
                'tanggal' => '2026-01-15',
                'nama_sekolah' => 'SMK Advent Batam',
            ],
            [
                'kode' => 'PRJ002',
                'nama' => 'Sistem Informasi Manajemen Absensi',
                'tanggal' => '2026-02-01',
                'nama_sekolah' => 'SMK Al-Azhar Batam',
            ],
            [
                'kode' => 'PRJ003',
                'nama' => 'Sistem Informasi Perpustakaan',
                'tanggal' => '2026-02-15',
                'nama_sekolah' => 'SMK Multi High School Batam',
            ],
            [
                'kode' => 'PRJ004',
                'nama' => 'Website Profil Sekolah',
                'tanggal' => '2026-03-01',
                'nama_sekolah' => 'SMK Globe Batam',
            ],
            [
                'kode' => 'PRJ005',
                'nama' => 'Sistem Informasi Manajemen Nilai',
                'tanggal' => '2026-03-15',
                'nama_sekolah' => 'SMK 5 Batam',
            ],
        ];

        foreach ($data as $proyek) {
            Proyek::updateOrCreate(['kode' => $proyek['kode']], $proyek);
        }
    }
}
