<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            BagianSeeder::class,
            LevelSeeder::class,
            StatusSeeder::class,
            UserProfileSeeder::class,
            ProyekSeeder::class,
            ModeJamKerjaSeeder::class,
            StatusJamKerjaSeeder::class,
            JenisPesanSeeder::class,
            AktivitasSeeder::class,
            ProyekUserSeeder::class,
            LemburSeeder::class,
            JamKerjaSeeder::class,
            KeteranganSeeder::class,
            JamPerTanggalSeeder::class,
            PesanSeeder::class
        ]);
    }
}
