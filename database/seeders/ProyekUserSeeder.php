<?php

namespace Database\Seeders;

use App\Models\Proyek\Proyek;
use App\Models\ProyekUser\ProyekUser;
use App\Models\UserProfile\UserProfile;
use Illuminate\Database\Seeder;

class ProyekUserSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([['PRJ001', 'NRP001'], ['PRJ001', 'NRP002'], ['PRJ002', 'NRP003']] as [$kodeProyek, $nrp]) {
            $proyek = Proyek::where('kode', $kodeProyek)->firstOrFail();
            $profile = UserProfile::where('nrp', $nrp)->firstOrFail();

            ProyekUser::firstOrCreate([
                'proyek_id' => $proyek->id,
                'user_profile_id' => $profile->id,
            ]);
        }
    }
}