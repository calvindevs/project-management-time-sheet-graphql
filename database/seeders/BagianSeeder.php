<?php

namespace Database\Seeders;

use App\Models\Bagian\Bagian;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BagianSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            'IT',
            'Human Resource',
            'Finance',
            'Accounting',
            'Marketing',
            'Sales',
            'Operations',
            'General Affairs',
            'Purchasing',
            'Warehouse',
            'Production',
            'Quality Control',
            'Customer Service',
            'Legal',
            'Research and Development',
            'Project Management',
            'Administration',
            'Security',
            'Maintenance',
            'Public Relations',
        ];

        foreach ($data as $namaBagian) {
            Bagian::firstOrCreate([
                'nama' => $namaBagian,
            ]);
        }
    }
}
