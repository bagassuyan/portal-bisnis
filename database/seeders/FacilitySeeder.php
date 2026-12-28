<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        $facilities = [
            [
                'name' => 'Inkubator & Co-working Space',
                'icon' => 'rocket_launch',
                'description' => 'Ruang kerja bersama modern dengan area rapat tim, ruang privat mentor, dan panggung presentasi Demo Day.',
                'sort_order' => 1,
            ],
            [
                'name' => 'Laboratorium Analitik Bisnis',
                'icon' => 'monitoring',
                'description' => 'Laboratorium komputer dengan perangkat lunak pemodelan keuangan, riset pasar, dan analitik data.',
                'sort_order' => 2,
            ],
            [
                'name' => 'Perpustakaan Bisnis Terpadu',
                'icon' => 'menu_book',
                'description' => 'Koleksi jurnal manajemen, studi kasus bisnis lokal, dan akses literasi digital ilmiah nasional.',
                'sort_order' => 3,
            ],
            [
                'name' => 'Auditorium & Ruang Seminar',
                'icon' => 'podium',
                'description' => 'Ruang presentasi berkapasitas 350 orang untuk kuliah tamu, pitching, dan konferensi tahunan.',
                'sort_order' => 4,
            ],
            [
                'name' => 'Studio Kreatif & Produksi',
                'icon' => 'photo_camera',
                'description' => 'Fasilitas foto produk, perekaman video pemasaran, dan desain kemasan bagi produk binaan.',
                'sort_order' => 5,
            ],
            [
                'name' => 'Pusat Konsultasi Bisnis',
                'icon' => 'handshake',
                'description' => 'Klinik konsultasi hukum usaha, perpajakan, sertifikasi produk, dan persiapan investasi bersama praktisi.',
                'sort_order' => 6,
            ],
        ];

        foreach ($facilities as $facility) {
            Facility::updateOrCreate(['name' => $facility['name']], $facility);
        }
    }
}
