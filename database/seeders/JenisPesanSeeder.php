<?php

namespace Database\Seeders;

use App\Models\JenisPesan\JenisPesan;
use Illuminate\Database\Seeder;

class JenisPesanSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['informasi', 'pengumuman', 'permintaan'] as $nama) {
            JenisPesan::firstOrCreate(['nama' => $nama]);
        }
    }
}