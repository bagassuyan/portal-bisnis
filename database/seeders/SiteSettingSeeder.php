<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['group' => 'site', 'key' => 'site_name', 'value' => 'Sekolah Tinggi Bisnis Nusantara'],
            ['group' => 'site', 'key' => 'site_short_name', 'value' => 'STBN'],
            ['group' => 'site', 'key' => 'site_tagline', 'value' => 'Portal Akademik & Inkubator Startup'],
            ['group' => 'site', 'key' => 'site_address', 'value' => 'Jl. Jenderal Sudirman Kav. 45, Jakarta Selatan 12930'],
            ['group' => 'site', 'key' => 'site_email', 'value' => 'inkubator@stbn.ac.id'],
            ['group' => 'site', 'key' => 'site_phone', 'value' => '(021) 5790-4412'],
            ['group' => 'hero', 'key' => 'hero_title', 'value' => 'Pendidikan Bisnis Modern & Inkubator Startup Mahasiswa'],
            ['group' => 'hero', 'key' => 'hero_subtitle', 'value' => 'Membentuk wirausaha berintegritas yang lahir dari riset, kolaborasi industri, dan solusi bagi masalah nyata masyarakat.'],
            ['group' => 'sambutan', 'key' => 'sambutan_name', 'value' => 'Dr. Bambang Wijaya, M.M.'],
            ['group' => 'sambutan', 'key' => 'sambutan_role', 'value' => 'Ketua Sekolah Tinggi Bisnis Nusantara'],
            ['group' => 'sambutan', 'key' => 'sambutan_quote', 'value' => 'Kami percaya bisnis terbaik lahir dari masalah nyata di sekitar kita, dibimbing ilmu manajemen yang kuat dan keberanian mencoba.'],
            ['group' => 'sambutan', 'key' => 'sambutan_body', 'value' => "Selamat datang di Portal Sekolah Tinggi Bisnis Nusantara. Melalui Inkubator Bisnis Mahasiswa, STBN menyediakan ruang kolaborasi, pendampingan mentor industri, serta akses jaringan investor agar ide karya mahasiswa berkembang menjadi produk yang layak pasar.\n\nJelajahi kabar terbaru kampus, direktori startup binaan, serta ragam produk inovatif hasil riset dan praktik kewirausahaan sivitas akademika STBN."],
            ['group' => 'vision_mission', 'key' => 'vision', 'value' => 'Menjadi sekolah tinggi bisnis terdepan dalam mencetak lulusan profesional, wirausaha berintegritas, dan pendorong inovasi ekonomi digital berbasis riset pada tahun 2035.'],
            ['group' => 'vision_mission', 'key' => 'missions', 'value' => "Menyelenggarakan pendidikan manajemen dan bisnis praktis yang relevan dengan perkembangan industri nasional dan global.\nMembina kewirausahaan mahasiswa melalui inkubasi bisnis, mentoring intensif, dan akses pendanaan awal.\nMendorong riset terapan dan pengabdian masyarakat yang memperkuat daya saing UMKM dan industri kreatif.\nMembangun kemitraan strategis dengan dunia usaha, pemerintah, dan komunitas investasi."],
            ['group' => 'footer', 'key' => 'footer_note', 'value' => 'Portal resmi Sekolah Tinggi Bisnis Nusantara untuk informasi akademik, pengumuman, dan ekosistem inkubator bisnis mahasiswa.'],
        ];

        foreach ($settings as $setting) {
            SiteSetting::updateOrCreate(
                ['key' => $setting['key']],
                ['group' => $setting['group'], 'value' => $setting['value']]
            );
        }
    }
}
