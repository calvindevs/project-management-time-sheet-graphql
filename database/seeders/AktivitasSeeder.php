<?php

namespace Database\Seeders;

use App\Models\Aktivitas\Aktivitas;
use App\Models\Bagian\Bagian;
use Illuminate\Database\Seeder;

class AktivitasSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['bagian' => 'IT', 'no_wbs' => 'WBS-IT-001', 'nama' => 'Analisis kebutuhan'],
            ['bagian' => 'IT', 'no_wbs' => 'WBS-IT-002', 'nama' => 'Pengembangan aplikasi'],
            ['bagian' => 'Finance', 'no_wbs' => 'WBS-FIN-001', 'nama' => 'Penyusunan laporan'],
        ];

        foreach ($data as $aktivitas) {
            $bagian = Bagian::where('nama', $aktivitas['bagian'])->firstOrFail();
            Aktivitas::updateOrCreate(
                ['no_wbs' => $aktivitas['no_wbs']],
                ['bagian_id' => $bagian->id, 'nama' => $aktivitas['nama']],
            );
        }
    }
}