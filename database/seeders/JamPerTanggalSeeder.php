<?php

namespace Database\Seeders;

use App\Models\JamPerTanggal\JamPerTanggal;
use App\Models\Proyek\Proyek;
use App\Models\UserProfile\UserProfile;
use Illuminate\Database\Seeder;

class JamPerTanggalSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['NRP001', 'PRJ001', '2026-02-02', 4.00],
            ['NRP002', 'PRJ001', '2026-02-03', 6.50],
            ['NRP003', 'PRJ002', '2026-02-04', 3.50],
        ];

        foreach ($data as [$nrp, $kodeProyek, $tanggal, $jam]) {
            $profile = UserProfile::where('nrp', $nrp)->firstOrFail();
            $proyek = Proyek::where('kode', $kodeProyek)->firstOrFail();

            JamPerTanggal::updateOrCreate(
                ['user_profile_id' => $profile->id, 'proyek_id' => $proyek->id, 'tanggal' => $tanggal],
                ['jam' => $jam],
            );
        }
    }
}