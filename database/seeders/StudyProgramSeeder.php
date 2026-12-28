<?php

namespace Database\Seeders;

use App\Models\StudyProgram;
use Illuminate\Database\Seeder;

class StudyProgramSeeder extends Seeder
{
    public function run(): void
    {
        $programs = [
            [
                'name' => 'S1 Manajemen',
                'degree' => 'Sarjana (S1)',
                'duration' => '8 Semester',
                'icon' => 'business_center',
                'description' => 'Membekali mahasiswa kemampuan strategi bisnis, keuangan, pemasaran, dan kepemimpinan organisasi modern.',
            ],
            [
                'name' => 'S1 Bisnis Digital',
                'degree' => 'Sarjana (S1)',
                'duration' => '8 Semester',
                'icon' => 'monitoring',
                'description' => 'Memadukan konsep bisnis dengan analitik data, teknologi digital, dan pengembangan produk berbasis platform.',
            ],
            [
                'name' => 'Magister Manajemen',
                'degree' => 'Magister (S2)',
                'duration' => '4 Semester',
                'icon' => 'school',
                'description' => 'Program pascasarjana untuk pemimpin bisnis, konsultan, dan investor yang berfokus pada strategi pertumbuhan.',
            ],
        ];

        foreach ($programs as $program) {
            StudyProgram::updateOrCreate(['name' => $program['name']], $program);
        }
    }
}
