<?php

namespace Database\Factories;

use App\Models\SiteSetting;
use Database\Factories\Concerns\IndonesianText;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SiteSetting>
 */
class SiteSettingFactory extends Factory
{
    use IndonesianText;

    public function definition(): array
    {
        return [
            'key' => 'pengaturan_'.fake()->unique()->numberBetween(1000, 99999),
            'group' => fake()->randomElement(['site', 'hero', 'sambutan', 'vision_mission', 'footer']),
            'value' => $this->kalimat(2),
        ];
    }
}
