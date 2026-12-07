<?php

namespace Database\Seeders;

use App\Models\JenisPesan\JenisPesan;
use App\Models\Pesan\Pesan;
use Illuminate\Database\Seeder;

class PesanSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['informasi', 'Calvin', 'Andi', 'Data jam kerja sudah diperbarui.', '2026-02-02 08:00:00'],
            ['pengumuman', 'Calvin', 'Semua karyawan', 'Mohon lengkapi catatan proyek minggu ini.', '2026-02-03 09:00:00'],
            ['permintaan', 'Andi', 'Calvin', 'Mohon tinjau laporan proyek PRJ001.', '2026-02-04 10:30:00'],
        ];

        foreach ($data as [$namaJenis, $pengirim, $penerima, $isi, $tanggalPesan]) {
            $jenis = JenisPesan::where('nama', $namaJenis)->firstOrFail();

            Pesan::firstOrCreate([
                'jenis_pesan_id' => $jenis->id,
                'pengirim' => $pengirim,
                'penerima' => $penerima,
                'isi' => $isi,
                'tanggal_pesan' => $tanggalPesan,
            ]);
        }
    }
}