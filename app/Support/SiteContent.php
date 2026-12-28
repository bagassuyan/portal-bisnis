<?php

namespace App\Support;

use App\Models\SiteSetting;
use Illuminate\Support\Collection;

class SiteContent
{
    public const DEFAULTS = [
        'site_name' => 'Sekolah Tinggi Bisnis Nusantara',
        'site_short_name' => 'STBN',
        'site_tagline' => 'Portal Akademik & Inkubator Startup',
        'site_address' => 'Jl. Jenderal Sudirman Kav. 45, Jakarta Selatan 12930',
        'site_email' => 'inkubator@stbn.ac.id',
        'site_phone' => '(021) 5790-4412',
        'hero_title' => 'Pendidikan Bisnis Modern & Inkubator Startup Mahasiswa',
        'hero_subtitle' => 'Program Sarjana dan Magister STBN memadukan kurikulum bisnis praktis, bimbingan mentor industri, dan akses pendanaan awal agar mahasiswa mampu meluncurkan produk digital siap pasar.',
        'sambutan_name' => 'Dr. Bambang Wijaya, M.M.',
        'sambutan_role' => 'Ketua Sekolah Tinggi Bisnis Nusantara',
        'sambutan_quote' => 'Kami percaya bisnis terbaik lahir dari masalah nyata di sekitar kita, dibimbing ilmu manajemen yang kuat dan keberanian mencoba.',
        'sambutan_body' => "Selamat datang di Portal Sekolah Tinggi Bisnis Nusantara.\n\nJelajahi kabar terbaru kampus, direktori startup binaan, serta ragam produk inovatif hasil riset dan praktik kewirausahaan sivitas akademika STBN.",
        'vision' => 'Menjadi sekolah tinggi bisnis terdepan dalam mencetak lulusan profesional, wirausaha berintegritas, dan pendorong inovasi ekonomi digital berbasis riset.',
        'missions' => "Menyelenggarakan pendidikan manajemen dan bisnis praktis.\nMembina kewirausahaan mahasiswa melalui inkubasi bisnis.\nMendorong riset terapan dan pengabdian masyarakat.\nMembangun kemitraan strategis dengan dunia usaha.",
        'footer_note' => 'Portal resmi Sekolah Tinggi Bisnis Nusantara untuk informasi akademik, pengumuman, dan ekosistem inkubator bisnis mahasiswa.',
    ];

    public static function values(): Collection
    {
        return SiteSetting::query()->pluck('value', 'key');
    }

    public static function get(Collection $values, string $key): string
    {
        $value = $values->get($key);

        return filled($value) ? (string) $value : (self::DEFAULTS[$key] ?? '');
    }

    public static function lines(Collection $values, string $key): array
    {
        return array_values(array_filter(
            array_map('trim', preg_split('/\R/', self::get($values, $key)) ?: []),
            fn (string $line): bool => $line !== ''
        ));
    }

    public static function paragraphs(Collection $values, string $key): array
    {
        return array_values(array_filter(
            array_map('trim', preg_split('/\R\R+/', self::get($values, $key)) ?: []),
            fn (string $paragraph): bool => $paragraph !== ''
        ));
    }
}
