<?php

namespace Database\Seeders;

use App\Models\Lembur\Lembur;
use App\Models\Proyek\Proyek;
use App\Models\UserProfile\UserProfile;
use Illuminate\Database\Seeder;

class LemburSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([['NRP001', 'PRJ001', '2026-02-07'], ['NRP002', 'PRJ002', '2026-02-14']] as [$nrp, $kodeProyek, $tanggal]) {
            $profile = UserProfile::where('nrp', $nrp)->firstOrFail();
            $proyek = Proyek::where('kode', $kodeProyek)->firstOrFail();

            Lembur::firstOrCreate([
                'user_profile_id' => $profile->id,
                'proyek_id' => $proyek->id,
                'tanggal' => $tanggal,
            ]);
        }
    }
}