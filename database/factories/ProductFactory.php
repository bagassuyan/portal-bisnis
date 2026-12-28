<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\Startup;
use Database\Factories\Concerns\IndonesianText;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    use IndonesianText;

    private const NAMES = [
        'Paket Kasir Koperasi Digital',
        'Dasbor Analitik Pembiayaan Panen',
        'Paket Kain Batik Tulis Premium',
        'Kemeja Batik Korporat Custom',
        'Kopi Arabika Petani Mitra',
        'Kelas Daring Strategi Pemasaran',
        'Toolkit Perencanaan Bisnis UMKM',
        'Sensor Kualitas Air Budidaya Laut',
        'Aplikasi Manajemen Apotek & Klinik',
        'Paket Camilan Renyah Nusantara',
    ];

    public function definition(): array
    {
        $name = fake('id_ID')->randomElement(self::NAMES);

        return [
            'startup_id' => Startup::factory(),
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(1000, 99999),
            'description' => $this->kalimat(2),
            'price' => fake()->randomElement([32000, 68000, 95000, 175000, 299000, 450000, 850000, 1250000, 2400000]),
            'unit' => fake()->randomElement(['/pcs', '/paket', '/bulan', '/kemasan', '/unit']),
            'image' => 'images/produk-kasir.svg',
            'is_published' => true,
        ];
    }

    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => true,
        ]);
    }

    public function unpublished(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => false,
        ]);
    }
}
