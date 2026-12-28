<?php

namespace Database\Factories;

use App\Models\Startup;
use App\Models\StudyProgram;
use Database\Factories\Concerns\IndonesianText;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Startup>
 */
class StartupFactory extends Factory
{
    use IndonesianText;

    private const NAMES = [
        'NusaPay Agritech',
        'BatikCraft Digital',
        'AgroRantai Nusantara',
        'EduVenture Class',
        'BiruLaut Labs',
        'SehatUMKM',
        'KreasiPangan',
        'Aruna Logistik',
        'TaniCerdas Nusantara',
        'Wastra Kreatif Indonesia',
    ];

    public function definition(): array
    {
        $name = fake('id_ID')->randomElement(self::NAMES);

        return [
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(1000, 99999),
            'founder_name' => fake('id_ID')->name(),
            'study_program_id' => StudyProgram::factory(),
            'description' => $this->kalimat(2),
            'long_description' => $this->paragraf(2),
            'stage' => fake()->randomElement(['Pra-Inkubasi', 'Inkubasi', 'Pendanaan Awal', 'Siap Ekspor']),
            'sector' => fake()->randomElement(['Fintech', 'Agribisnis', 'Kreatif', 'Edtech', 'Foodtech', 'Logistik']),
            'batch' => fake()->randomElement(['Batch III', 'Batch IV', 'Batch V', 'Batch VI']),
            'logo' => 'images/logo-nusapay.svg',
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake('id_ID')->phoneNumber(),
            'is_published' => true,
            'featured' => false,
        ];
    }

    public function unpublished(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => false,
        ]);
    }
}
