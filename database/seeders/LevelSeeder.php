<?php

namespace Database\Seeders;

use App\Models\Level\Level;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LevelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            'CEO',
            'Director',
            'General Manager',
            'Manager',
            'HR',
            'Supervisor',
            'Staff'
        ];

        foreach ($data as $namaLevel) {
            Level::firstOrCreate([
                'nama' => $namaLevel,
            ]);
        }
    }
}
