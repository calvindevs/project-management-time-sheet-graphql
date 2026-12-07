<?php

namespace Database\Seeders;

use App\Models\Bagian\Bagian;
use App\Models\Keterangan\Keterangan;
use App\Models\Proyek\Proyek;
use Illuminate\Database\Seeder;

class KeteranganSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([['IT', 'PRJ001', '2026-02-02'], ['Finance', 'PRJ002', '2026-02-04']] as [$namaBagian, $kodeProyek, $tanggal]) {
            $bagian = Bagian::where('nama', $namaBagian)->firstOrFail();
            $proyek = Proyek::where('kode', $kodeProyek)->firstOrFail();

            Keterangan::updateOrCreate(
                ['bagian_id' => $bagian->id, 'proyek_id' => $proyek->id, 'tanggal' => $tanggal],
                [],
            );
        }
    }
}
