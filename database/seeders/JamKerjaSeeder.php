<?php

namespace Database\Seeders;

use App\Models\Aktivitas\Aktivitas;
use App\Models\JamKerja\JamKerja;
use App\Models\ModeJamKerja\ModeJamKerja;
use App\Models\Proyek\Proyek;
use App\Models\StatusJamKerja\StatusJamKerja;
use App\Models\UserProfile\UserProfile;
use Illuminate\Database\Seeder;

class JamKerjaSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['NRP001', 'PRJ001', 'WBS-IT-001', '2026-02-02', 4.00, 'Analisis kebutuhan awal'],
            ['NRP002', 'PRJ001', 'WBS-IT-002', '2026-02-03', 6.50, 'Pengembangan modul data'],
            ['NRP003', 'PRJ002', 'WBS-FIN-001', '2026-02-04', 3.50, 'Pemeriksaan laporan'],
        ];

        $modeId = ModeJamKerja::where('nama', 'reguler')->value('id');
        $statusId = StatusJamKerja::where('nama', 'aktif')->value('id');

        foreach ($data as [$nrp, $kodeProyek, $noWbs, $tanggal, $jumlahJam, $keterangan]) {
            $profile = UserProfile::where('nrp', $nrp)->firstOrFail();
            $proyek = Proyek::where('kode', $kodeProyek)->firstOrFail();
            $aktivitas = Aktivitas::where('no_wbs', $noWbs)->firstOrFail();

            JamKerja::updateOrCreate(
                [
                    'user_profile_id' => $profile->id,
                    'aktivitas_id' => $aktivitas->id,
                    'tanggal' => $tanggal,
                ],
                [
                    'no_wbs' => $noWbs,
                    'kode_proyek' => $kodeProyek,
                    'proyek_id' => $proyek->id,
                    'jumlah_jam' => $jumlahJam,
                    'keterangan' => $keterangan,
                    'status_jam_kerja_id' => $statusId,
                    'mode_id' => $modeId,
                ],
            );
        }
    }
}