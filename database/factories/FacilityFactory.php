<?php

namespace Database\Factories;

use App\Models\Facility;
use Database\Factories\Concerns\IndonesianText;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Facility>
 */
class FacilityFactory extends Factory
{
    use IndonesianText;

    private const FACILITIES = [
        'Ruang Mentoring Startup',
        'Lab Prototipe Produk Digital',
        'Ruang Kolaborasi Mahasiswa',
        'Klinik Hukum Bisnis',
        'Studio Podcast Kewirausahaan',
        'Ruang Presentasi Investor',
        'Pusat Inkubasi Pangan',
        'Lab Riset Pemasaran',
        'Ruang Kerja Bersama Mahasiswa',
        'Layanan Sertifikasi Produk',
        'Ruang Pelatihan Kewirausahaan',
        'Pusat Dokumentasi Bisnis',
    ];

    public function definition(): array
    {
        return [
            'name' => fake('id_ID')->unique()->randomElement(self::FACILITIES),
            'icon' => fake()->randomElement(['rocket_launch', 'monitoring', 'menu_book', 'podium', 'photo_camera', 'handshake']),
            'description' => $this->kalimat(2),
            'sort_order' => fake()->numberBetween(1, 100),
        ];
    }
}
