<?php

namespace Database\Seeders;

use App\Models\Bagian\Bagian;
use App\Models\Level\Level;
use App\Models\Status\Status;
use App\Models\User;
use App\Models\UserProfile\UserProfile;
use Illuminate\Database\Seeder;

class UserProfileSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['email' => 'calvin@email.com', 'nama_lengkap' => 'Calvin', 'nrp' => 'NRP001', 'alamat' => 'Batam', 'foto' => null, 'bagian' => 'IT', 'level' => 'CEO', 'status' => 'Selesai'],
            ['email' => 'test@email.com', 'nama_lengkap' => 'Andi', 'nrp' => 'NRP002', 'alamat' => 'Batu Aji', 'foto' => null, 'bagian' => 'Human Resource', 'level' => 'Director', 'status' => 'Dalam Pengerjaan'],
            ['email' => 'user@email.com', 'nama_lengkap' => 'Budi', 'nrp' => 'NRP003', 'alamat' => null, 'foto' => null, 'bagian' => 'IT', 'level' => 'Director', 'status' => 'Menunggu'],
            ['email' => 'karyawan@email.com', 'nama_lengkap' => 'Dimas', 'nrp' => 'NRP004', 'alamat' => 'Sekupang', 'foto' => null, 'bagian' => 'Human Resource', 'level' => 'CEO', 'status' => 'Selesai'],
        ];

        foreach ($data as $profile) {
            $user = User::where('email', $profile['email'])->firstOrFail();
            $bagian = Bagian::where('nama', $profile['bagian'])->firstOrFail();
            $level = Level::where('nama', $profile['level'])->firstOrFail();
            $status = Status::where('nama', $profile['status'])->firstOrFail();

            unset($profile['email'], $profile['bagian'], $profile['level'], $profile['status']);
            $profile['user_id'] = $user->id;
            $profile['bagian_id'] = $bagian->id;
            $profile['level_id'] = $level->id;
            $profile['status_id'] = $status->id;

            UserProfile::updateOrCreate(['user_id' => $user->id], $profile);
        }
    }
}