<?php

namespace Database\Seeders;

use App\Models\UserProfile\UserProfile;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'id' => 1,
                'user_id' => 1,
                'nama_lengkap' => 'Calvin',
                'nrp' => 'NRP001',
                'alamat' => 'Batam',
                'foto' => null,
                'bagian_id' => 1,
                'level_id' => 1,
                'status_id' => 1,
            ],
            [
                'id' => 2,
                'user_id' => 2,
                'nama_lengkap' => 'Andi',
                'nrp' => 'NRP002',
                'alamat' => 'Batu Aji',
                'foto' => null,
                'bagian_id' => 2,
                'level_id' => 2,
                'status_id' => 1,
            ],
            [
                'id' => 3,
                'user_id' => 3,
                'nama_lengkap' => 'Budi',
                'nrp' => 'NRP003',
                'alamat' => null,
                'foto' => null,
                'bagian_id' => 1,
                'level_id' => 2,
                'status_id' => 2,
            ],
            [
                'id' => 4,
                'user_id' => 4,
                'nama_lengkap' => 'Dimas',
                'nrp' => 'NRP004',
                'alamat' => 'Sekupang',
                'foto' => null,
                'bagian_id' => 2,
                'level_id' => 1,
                'status_id' => 1,
            ],
        ];

        foreach ($data as $user) {
            UserProfile::create($user);
        }
    }
}
