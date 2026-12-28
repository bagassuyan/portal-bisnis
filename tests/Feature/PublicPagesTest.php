<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\StudyProgram;
use Database\Seeders\AnnouncementSeeder;
use Database\Seeders\FacilitySeeder;
use Database\Seeders\PostSeeder;
use Database\Seeders\ProductSeeder;
use Database\Seeders\SiteSettingSeeder;
use Database\Seeders\StartupSeeder;
use Database\Seeders\StudyProgramSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    private array $dummy;

    protected function setUp(): void
    {
        parent::setUp();

        $this->dummy = config('dummy');
    }

    private function seedStartupCatalog(): void
    {
        $this->seed([
            StudyProgramSeeder::class,
            FacilitySeeder::class,
            SiteSettingSeeder::class,
            StartupSeeder::class,
            ProductSeeder::class,
        ]);
    }

    private function seedContent(): void
    {
        $this->seed([
            UserSeeder::class,
            PostSeeder::class,
            AnnouncementSeeder::class,
        ]);
    }

    public function test_beranda_menampilkan_seluruh_modul_publik_dari_database_dan_menu_mobile(): void
    {
        $this->seedStartupCatalog();
        $this->seedContent();

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Pendidikan Bisnis Modern', false);
        $response->assertSee('Inkubator Startup Mahasiswa', false);
        $response->assertSee('Sambutan, Visi, dan Misi', false);
        $response->assertSee('Sambutan Ketua', false);
        $response->assertSee('Visi Kami', false);
        $response->assertSee('Misi Utama', false);
        $response->assertSee('Program Studi Unggulan', false);
        $response->assertSee('Fasilitas Penunjang Bisnis', false);
        $response->assertSee('Berita &amp; Agenda Kampus', false);
        $response->assertSee('Pengumuman Kampus', false);
        $response->assertSee('Startup Binaan Unggulan', false);
        $response->assertSee('Produk Unggulan Binaan', false);
        $response->assertSee('id="menu-mobile"', false);
        $response->assertSee('x-data="{ mobileOpen: false }"', false);
        $response->assertSee('Lihat Produk', false);

        foreach (StudyProgram::pluck('name') as $name) {
            $response->assertSee($name);
        }
        foreach (Facility::pluck('name') as $name) {
            $response->assertSee($name);
        }
        foreach (Announcement::pluck('title') as $title) {
            $response->assertSee($title);
        }

        $response->assertSee('>8<', false);
        $response->assertSee('>3<', false);
        $response->assertSee('>6<', false);
        $response->assertDontSee('Rp 6,4 M', false);
        $response->assertDontSee('1.840', false);
        $response->assertDontSee('Aktif di 6 sektor industri', false);
    }

    public function test_daftar_berita_terpaginasi_enam_item_dan_query_string_terjaga(): void
    {
        $this->seedContent();

        $response = $this->get('/berita');

        $response->assertOk();
        $response->assertSee('Menampilkan <span class="font-semibold text-biru-tua">1&ndash;6</span> dari <span class="font-semibold text-biru-tua">9</span>', false);
        $response->assertSee('page=2', false);

        $pageTwo = $this->get('/berita?page=2');
        $pageTwo->assertOk();
        $pageTwo->assertSee('Menampilkan <span class="font-semibold text-biru-tua">7&ndash;9</span> dari <span class="font-semibold text-biru-tua">9</span>', false);

        $filtered = $this->get('/berita?kategori=Inkubator');
        $filtered->assertOk();
        $filtered->assertSee('kategori=Inkubator', false);

        $this->get('/berita?page=0')->assertSessionHasErrors('page');
    }

    public function test_filter_berita_dan_validasi_parameter(): void
    {
        $this->seedContent();

        $response = $this->get('/berita?kategori=Inkubator');

        $response->assertOk();
        foreach ($this->dummy['posts'] as $post) {
            if ($post['category'] === 'Inkubator') {
                $response->assertSee($post['title']);
            } else {
                $response->assertDontSee($post['title']);
            }
        }

        $search = $this->get('/berita?q=Demo+Day');
        $search->assertOk();
        $search->assertSee('STBN Gelar Demo Day Batch IV', false);
        $search->assertSee('kata kunci', false);

        $empty = $this->get('/berita?q=Zxqwerty+Tidak+Ada');
        $empty->assertOk();
        $empty->assertSee('Berita tidak ditemukan', false);

        $this->get('/berita?kategori=TidakAda')
            ->assertRedirect(route('berita.index'))
            ->assertSessionHasErrors('kategori');

        $this->followingRedirects()
            ->get('/berita?kategori=TidakAda')
            ->assertOk()
            ->assertSee('Kategori berita yang dipilih tidak valid.', false);

        $this->get('/berita?'.http_build_query(['q' => str_repeat('a', 101)]))->assertSessionHasErrors('q');
    }

    public function test_detail_berita_terbuka_dan_slug_tidak_dikenal_404(): void
    {
        $this->seedContent();

        $post = $this->dummy['posts'][0];

        $response = $this->get('/berita/'.$post['slug']);

        $response->assertOk();
        $response->assertSee($post['title']);
        $response->assertSee('isi-berita', false);
        $response->assertSee('Berita Terkait', false);
        foreach ($post['content'] as $paragraph) {
            $response->assertSee(e($paragraph), false);
        }

        $this->get('/berita/slug-berita-yang-tidak-ada')->assertNotFound();
    }

    public function test_daftar_startup_revisi_dua_paginasi_dan_filter_tahap(): void
    {
        $this->seedStartupCatalog();

        $response = $this->get('/startup');

        $response->assertOk();
        $response->assertSee('Menampilkan <span class="font-semibold text-biru-tua">1&ndash;6</span> dari <span class="font-semibold text-biru-tua">8</span>', false);
        $response->assertSee('Lihat Produk', false);
        $response->assertSee('Pra-Inkubasi', false);

        foreach ($this->dummy['startups'] as $startup) {
            if (! $startup['is_published']) {
                $response->assertDontSee($startup['slug']);
            }
        }

        $this->get('/startup?page=2')->assertOk();

        $inkubasi = $this->get('/startup?tahap='.urlencode('Siap Ekspor'));
        $inkubasi->assertOk();
        foreach ($this->dummy['startups'] as $startup) {
            if (! $startup['is_published']) {
                continue;
            }
            if ($startup['stage'] === 'Siap Ekspor') {
                $inkubasi->assertSee($startup['name']);
            } else {
                $inkubasi->assertDontSee($startup['name']);
            }
        }

        $produkSearch = $this->get('/startup?q='.urlencode('Paket Kasir Koperasi NusaPay'));
        $produkSearch->assertOk();
        $produkSearch->assertSee('NusaPay Agritech', false);

        $this->get('/startup?tahap=TahapNgawur')
            ->assertRedirect(route('startup.index'))
            ->assertSessionHasErrors('tahap');

        $this->followingRedirects()
            ->get('/startup?tahap=TahapNgawur')
            ->assertOk()
            ->assertSee('Tahap inkubasi yang dipilih tidak valid.', false);

        $this->get('/startup?'.http_build_query(['q' => str_repeat('b', 101)]))->assertSessionHasErrors('q');
    }

    public function test_detail_startup_menampilkan_produknya_sendiri_dan_filter_unpublished(): void
    {
        $this->seedStartupCatalog();

        $startup = $this->dummy['startups'][0];

        $response = $this->get('/startup/'.$startup['slug']);

        $response->assertOk();
        $response->assertSee($startup['name']);
        $response->assertSee('id="produk"', false);
        $response->assertSee($startup['stage'], false);

        $expectedNames = array_values(array_map(
            fn (array $product) => e($product['name']),
            array_filter($this->dummy['products'], fn (array $product) => $product['startup_id'] === $startup['id'])
        ));
        $this->assertCount(2, $expectedNames);

        $otherProductNames = array_values(array_map(
            fn (array $product) => $product['name'],
            array_filter($this->dummy['products'], fn (array $product) => $product['startup_id'] !== $startup['id'])
        ));

        $response->assertSeeInOrder(array_merge(['id="produk"'], $expectedNames), false);
        foreach ($otherProductNames as $otherName) {
            $response->assertDontSee($otherName);
        }

        $this->get('/startup/proyek-internal-terbatas')->assertNotFound();
        $this->get('/startup/startup-tidak-terdaftar')->assertNotFound();
    }

    public function test_slug_unik_dan_seluruh_gambar_dummy_adalah_svg_lokal_yang_valid(): void
    {
        foreach (['posts', 'startups', 'products'] as $key) {
            $slugs = array_column($this->dummy[$key], 'slug');
            $this->assertCount(count($slugs), array_unique($slugs), "Slug {$key} harus unik.");
        }

        $images = array_merge(
            array_column($this->dummy['posts'], 'image'),
            array_column($this->dummy['startups'], 'logo'),
            array_column($this->dummy['products'], 'image'),
            ['images/sambutan-ketua.svg', 'images/hero-kampus.svg', 'images/favicon.svg']
        );

        foreach ($images as $image) {
            $this->assertStringNotContainsString('http', $image);
            $path = public_path($image);
            $this->assertFileExists($path, "File {$image} harus ada di public/.");

            libxml_use_internal_errors(true);
            $xml = simplexml_load_string((string) file_get_contents($path));
            $this->assertNotFalse($xml, "SVG {$image} harus valid.");
        }
    }

    public function test_halaman_publik_startup_dan_produk_membaca_database_dan_menyaring_unpublished(): void
    {
        $this->seedStartupCatalog();

        $this->get('/')->assertOk()
            ->assertSee('NusaPay Agritech', false)
            ->assertSee('Paket Kasir Koperasi NusaPay', false)
            ->assertDontSee('Proyek Internal Terbatas', false);

        $this->get('/produk')->assertOk()
            ->assertSee('Paket Kasir Koperasi NusaPay', false)
            ->assertSee('Paket Kain Batik Tulis Premium', false);

        $this->get('/produk/paket-kasir-koperasi-nusapay')->assertOk()
            ->assertSee('Paket Kasir Koperasi NusaPay', false)
            ->assertSee('NusaPay Agritech', false);

        $this->seedContent();
        $this->get('/berita')->assertOk()->assertSee('STBN Gelar Demo Day Batch IV', false);
        $this->get('/berita/'.$this->dummy['posts'][0]['slug'])->assertOk();
        $this->get('/pengumuman')->assertOk()->assertSee('Pendaftaran Inkubator Batch VI', false);
    }
}
