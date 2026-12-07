<?php

namespace Database\Seeders;

use App\Models\StatusJamKerja\StatusJamKerja;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StatusJamKerjaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            "aktif",
            "nonaktif",
        ];

        foreach ($data as $namaStatusJamKerja) {
            StatusJamKerja::firstOrCreate([
                'nama' => $namaStatusJamKerja
            ]);
        }
    }
}
