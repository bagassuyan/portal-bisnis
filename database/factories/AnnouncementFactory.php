<?php

namespace Database\Factories;

use App\Models\Announcement;
use App\Models\User;
use Database\Factories\Concerns\IndonesianText;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Announcement>
 */
class AnnouncementFactory extends Factory
{
    use IndonesianText;

    private const TOPICS = [
        'Pendaftaran Inkubator Bisnis Mahasiswa',
        'Jadwal Seleksi Beasiswa Kewirausahaan',
        'Pendaftaran Ulang Mahasiswa Baru',
        'Pemanggilan Tim Binaan Untuk Pendampingan',
        'Pengumuman Jadwal Demo Day',
        'Klinik Konsultasi Sertifikasi Halal',
    ];

    public function definition(): array
    {
        $title = fake('id_ID')->randomElement(self::TOPICS);

        return [
            'user_id' => User::factory(),
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(1000, 99999),
            'category' => fake()->randomElement(['Inkubator', 'Beasiswa', 'Akademik', 'Pendampingan']),
            'summary' => $this->kalimat(2),
            'published_at' => fake()->dateTimeBetween('-6 months', 'now'),
        ];
    }
}
