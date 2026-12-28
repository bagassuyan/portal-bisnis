<?php

use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\SiteSettingController;
use App\Http\Controllers\Admin\StartupController as AdminStartupController;
use App\Http\Controllers\Admin\StudyProgramController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AnnouncementController as PublicAnnouncementController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\PostController as PublicPostController;
use App\Http\Controllers\ProductController as PublicProductController;
use App\Http\Controllers\PublicHomeController;
use App\Http\Controllers\StartupController as PublicStartupController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicHomeController::class, 'index'])->name('beranda');

Route::get('/berita', [PublicPostController::class, 'index'])->name('berita.index');
Route::get('/berita/{slug}', [PublicPostController::class, 'show'])->name('berita.show');

Route::get('/pengumuman', [PublicAnnouncementController::class, 'index'])->name('pengumuman.index');
Route::get('/pengumuman/{slug}', [PublicAnnouncementController::class, 'show'])->name('pengumuman.show');

Route::get('/startup', [PublicStartupController::class, 'index'])->name('startup.index');
Route::get('/startup/{slug}', [PublicStartupController::class, 'show'])->name('startup.show');

Route::get('/produk', [PublicProductController::class, 'index'])->name('produk.index');
Route::get('/produk/{slug}', [PublicProductController::class, 'show'])->name('produk.show');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])
        ->middleware('throttle:5,2')
        ->name('login.attempt');
});

Route::middleware('auth')->post('/logout', [LogoutController::class, 'store'])->name('logout');

Route::middleware(['auth', 'role:admin,editor'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::resource('berita', AdminPostController::class)
        ->parameters(['berita' => 'post'])
        ->names('posts');
    Route::resource('pengumuman', AdminAnnouncementController::class)
        ->parameters(['pengumuman' => 'announcement'])
        ->names('announcements');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('startup', AdminStartupController::class)
        ->parameters(['startup' => 'startup'])
        ->names('startups');
    Route::resource('produk', AdminProductController::class)
        ->parameters(['produk' => 'product'])
        ->names('products');
    Route::resource('program-studi', StudyProgramController::class)
        ->parameters(['program-studi' => 'studyProgram'])
        ->names('study-programs');
    Route::resource('fasilitas', FacilityController::class)
        ->parameters(['fasilitas' => 'facility'])
        ->names('facilities');
    Route::resource('pengaturan', SiteSettingController::class)
        ->parameters(['pengaturan' => 'siteSetting'])
        ->names('settings');
    Route::resource('pengguna', UserController::class)
        ->parameters(['pengguna' => 'user'])
        ->names('users');
});
