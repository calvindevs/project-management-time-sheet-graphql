<?php

namespace Database\Seeders;

use App\Models\Status\Status;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
           'Tidak Selesai',
           'Menunggu',
           'Dalam Pengerjaan',
           'Selesai'
        ];

        foreach ($data as $namaStatus) {
            Status::firstOrCreate([
                'nama' => $namaStatus,
            ]);
        }
    }
}
