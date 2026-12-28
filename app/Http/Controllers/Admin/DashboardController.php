<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\Post;
use App\Models\Product;
use App\Models\SiteSetting;
use App\Models\Startup;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'cards' => [
                ['label' => 'Berita', 'count' => Post::count(), 'route' => route('admin.posts.index')],
                ['label' => 'Pengumuman', 'count' => Announcement::count(), 'route' => route('admin.announcements.index')],
                ['label' => 'Startup', 'count' => Startup::count(), 'route' => route('admin.startups.index')],
                ['label' => 'Produk', 'count' => Product::count(), 'route' => route('admin.products.index')],
                ['label' => 'Program Studi', 'count' => StudyProgram::count(), 'route' => route('admin.study-programs.index')],
                ['label' => 'Fasilitas', 'count' => Facility::count(), 'route' => route('admin.facilities.index')],
                ['label' => 'Pengaturan Situs', 'count' => SiteSetting::count(), 'route' => route('admin.settings.index')],
                ['label' => 'Pengguna', 'count' => User::count(), 'route' => route('admin.users.index')],
            ],
            'latestPosts' => Post::query()
                ->with('author')
                ->latest('published_at')
                ->take(5)
                ->get(),
            'latestAnnouncements' => Announcement::query()
                ->with('author')
                ->latest('published_at')
                ->take(5)
                ->get(),
        ]);
    }
}
