<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\User;
use Database\Factories\Concerns\IndonesianText;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    use IndonesianText;

    private const TOPICS = [
        'Inovasi Inkubator Bisnis Mahasiswa',
        'Peluncuran Kurikulum Ekonomi Digital',
        'Kolaborasi UMKM Kreatif Nusantara',
        'Pendampingan Sertifikasi Produk Binaan',
        'Demo Day Startup Batch Terbaru',
        'Kuliah Tamu Strategi Pemasaran Digital',
        'Bimbingan Unit Economics Untuk Startup Awal',
        'Kemitraan Industri Dan Akses Pendanaan',
    ];

    public function definition(): array
    {
        $title = fake('id_ID')->randomElement(self::TOPICS);

        return [
            'user_id' => User::factory(),
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(1000, 99999),
            'category' => fake()->randomElement(['Inkubator', 'Akademik', 'Kemitraan', 'Prestasi']),
            'excerpt' => $this->kalimat(2),
            'content' => $this->paragraf(3),
            'image' => 'images/berita-demo-day.svg',
            'image_alt' => 'Ilustrasi kegiatan Sekolah Tinggi Bisnis Nusantara',
            'published_at' => fake()->dateTimeBetween('-1 year', 'now'),
            'is_published' => true,
        ];
    }

    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => true,
            'published_at' => $attributes['published_at'] ?? fake()->dateTimeBetween('-1 year', 'now'),
        ]);
    }

    public function unpublished(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => false,
            'published_at' => null,
        ]);
    }
}
