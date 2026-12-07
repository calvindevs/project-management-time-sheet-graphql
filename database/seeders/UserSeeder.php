<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'name' => 'Calvin',
                'email' => 'calvin@email.com',
                'password' => Hash::make('password'),
            ],
            [
                'name' => 'test',
                'email' => 'test@email.com',
                'password' => Hash::make('password'),
            ],
            [
                'name' => 'user',
                'email' => 'user@email.com',
                'password' => Hash::make('password'),
            ],
            [
                'name' => 'karyawan',
                'email' => 'karyawan@email.com',
                'password' => Hash::make('password'),
            ],
        ];

        foreach ($data as $namaUser) {
            User::updateOrCreate(['email' => $namaUser['email']], $namaUser);
        }
    }
}
