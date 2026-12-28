<?php

namespace Database\Factories;

use App\Models\StudyProgram;
use Database\Factories\Concerns\IndonesianText;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StudyProgram>
 */
class StudyProgramFactory extends Factory
{
    use IndonesianText;

    private const LEVELS = ['S1', 'D3', 'S2'];

    private const FIELDS = [
        'Manajemen Keuangan',
        'Bisnis Digital',
        'Kewirausahaan',
        'Pemasaran Digital',
        'Akuntansi Syariah',
        'Logistik Bisnis',
        'Manajemen Retail',
        'Analitik Bisnis',
        'Administrasi Perkantoran',
        'Ekonomi Kreatif',
        'Manajemen Rantai Pasok',
        'Sistem Informasi Manajemen',
        'Manajemen Pemasaran',
        'Bisnis Internasional',
    ];

    public function definition(): array
    {
        $level = fake('id_ID')->randomElement(self::LEVELS);
        $field = fake('id_ID')->unique()->randomElement(self::FIELDS);

        return [
            'name' => $level.' '.$field,
            'degree' => match ($level) {
                'S1' => 'Sarjana (S1)',
                'S2' => 'Magister (S2)',
                default => 'Diploma Tiga (D3)',
            },
            'duration' => fake()->randomElement(['8 Semester', '4 Semester', '6 Semester']),
            'icon' => fake()->randomElement(['business_center', 'monitoring', 'school']),
            'description' => $this->kalimat(2),
        ];
    }
}
