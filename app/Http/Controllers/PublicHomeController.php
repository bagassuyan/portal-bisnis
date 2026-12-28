<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\Post;
use App\Models\Product;
use App\Models\Startup;
use App\Models\StudyProgram;
use App\Support\SiteContent;
use Illuminate\View\View;

class PublicHomeController extends Controller
{
    public function index(): View
    {
        $settings = SiteContent::values();
        $sambutanParagraphs = SiteContent::paragraphs($settings, 'sambutan_body');

        $stats = [
            ['label' => 'Startup Terinkubasi', 'value' => (string) Startup::query()->published()->count(), 'note' => 'Tersedia di direktori publik'],
            ['label' => 'Produk Inovasi', 'value' => (string) Product::query()
                ->published()
                ->whereHas('startup', fn ($query) => $query->published())
                ->count(), 'note' => 'Produk binaan siap pakai'],
            ['label' => 'Program Studi', 'value' => (string) StudyProgram::count(), 'note' => 'Jenjang pendidikan bisnis'],
            ['label' => 'Fasilitas Kampus', 'value' => (string) Facility::count(), 'note' => 'Pendukung akademik & inkubator'],
        ];

        return view('pages.beranda', [
            'site' => [
                'name' => SiteContent::get($settings, 'site_name'),
                'short_name' => SiteContent::get($settings, 'site_short_name'),
                'tagline' => SiteContent::get($settings, 'site_tagline'),
                'address' => SiteContent::get($settings, 'site_address'),
                'email' => SiteContent::get($settings, 'site_email'),
                'phone' => SiteContent::get($settings, 'site_phone'),
                'hero_title' => SiteContent::get($settings, 'hero_title'),
                'hero_subtitle' => SiteContent::get($settings, 'hero_subtitle'),
            ],
            'stats' => $stats,
            'sambutan' => [
                'name' => SiteContent::get($settings, 'sambutan_name'),
                'role' => SiteContent::get($settings, 'sambutan_role'),
                'image' => 'images/sambutan-ketua.svg',
                'quote' => SiteContent::get($settings, 'sambutan_quote'),
                'paragraphs' => $sambutanParagraphs,
            ],
            'visionMission' => [
                'vision' => SiteContent::get($settings, 'vision'),
                'missions' => SiteContent::lines($settings, 'missions'),
            ],
            'studyPrograms' => StudyProgram::query()->orderBy('name')->get(),
            'facilities' => Facility::query()->orderBy('sort_order')->orderBy('name')->get(),
            'announcements' => Announcement::query()
                ->published()
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->take(4)
                ->get(),
            'posts' => Post::query()
                ->published()
                ->with('author')
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->take(3)
                ->get(),
            'startups' => Startup::query()
                ->published()
                ->orderByDesc('featured')
                ->orderBy('id')
                ->take(3)
                ->get(),
            'products' => Product::query()
                ->published()
                ->whereHas('startup', fn ($query) => $query->published())
                ->with('startup')
                ->orderBy('id')
                ->take(4)
                ->get(),
        ]);
    }
}
