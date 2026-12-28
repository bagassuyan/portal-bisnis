<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AnnouncementSeeder extends Seeder
{
    public function run(): void
    {
        $editorId = User::where('email', config('portal.accounts.editor.email'))->firstOrFail()->id;

        $announcements = [
            [
                'title' => 'Pendaftaran Inkubator Batch VI Dibuka hingga 31 Januari 2027',
                'category' => 'Inkubator',
                'published_at' => '2026-12-26 08:00:00',
                'summary' => 'Terbuka untuk mahasiswa aktif semester 3 ke atas dari seluruh program studi STBN.',
            ],
            [
                'title' => 'Jadwal Seleksi Beasiswa Kewirausahaan Semester Genap 2026/2027',
                'category' => 'Beasiswa',
                'published_at' => '2026-12-20 08:00:00',
                'summary' => 'Seleksi berkas dilakukan tanggal 11–16 Januari, dilanjutkan wawancara proposal usaha.',
            ],
            [
                'title' => 'Pendaftaran Ulang Mahasiswa Baru Gelombang I Tahun Akademik 2026/2027',
                'category' => 'Akademik',
                'published_at' => '2026-12-15 08:00:00',
                'summary' => 'Calon mahasiswa diterima Gelombang I wajib menyelesaikan administrasi sebelum 22 Januari 2027.',
            ],
            [
                'title' => 'Pemanggilan Tim Binaan untuk Pendampingan Sertifikasi Halal & HKI',
                'category' => 'Pendampingan',
                'published_at' => '2026-12-08 08:00:00',
                'summary' => 'Klinik pendaftaran sertifikasi produk pangan dan kekayaan intelektual gratis bagi startup aktif.',
            ],
        ];

        foreach ($announcements as $announcement) {
            Announcement::updateOrCreate(
                ['slug' => Str::slug($announcement['title'])],
                [...$announcement, 'user_id' => $editorId, 'is_published' => true]
            );
        }
    }
}
