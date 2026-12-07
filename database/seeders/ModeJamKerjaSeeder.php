<?php

namespace Database\Seeders;

use App\Models\ModeJamKerja\ModeJamKerja;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ModeJamKerjaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            "reguler",
            "shift",
            "fleksibel"
        ];

        foreach ($data as $namaMode) {
            ModeJamKerja::firstOrCreate([
                'nama' => $namaMode
            ]);
        }
    }
}
