<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Startup;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StartupCrudTest extends TestCase
{
    use RefreshDatabase;

    private function validPayload(array $overrides = []): array
    {
        $program = StudyProgram::first() ?? StudyProgram::factory()->create();

        return array_merge([
            'name' => 'Kopi Senja Nusantara',
            'founder_name' => 'Budi Santoso',
            'study_program_id' => $program->id,
            'description' => 'Kopi specialty dengan catatan kualitas dari petani lokal.',
            'long_description' => "Paragraf pertama profil startup.\n\nParagraf kedua profil startup.",
            'stage' => 'Inkubasi',
            'sector' => 'Agribisnis',
            'batch' => 'Batch VI',
            'email' => 'halo@kopisenja.test',
            'phone' => '081234567890',
            'is_published' => 1,
            'featured' => 0,
        ], $overrides);
    }

    public function test_tamu_dialihkan_ke_login_dan_editor_mendapat_403_untuk_semua_aksi_crud(): void
    {
        $startup = Startup::factory()->create();
        $this->actingAsGuestRequests($startup);
        $this->assertDatabaseHas('startups', ['id' => $startup->id]);

        $editor = User::factory()->create(['role' => User::ROLE_EDITOR]);
        $this->actingAs($editor);

        $this->get(route('admin.startups.index'))->assertForbidden();
        $this->get(route('admin.startups.create'))->assertForbidden();
        $this->get(route('admin.startups.show', $startup))->assertForbidden();
        $this->get(route('admin.startups.edit', $startup))->assertForbidden();
        $this->post(route('admin.startups.store'), $this->validPayload())->assertForbidden();
        $this->put(route('admin.startups.update', $startup), ['name' => 'Ditolak'])->assertForbidden();
        $this->delete(route('admin.startups.destroy', $startup))->assertForbidden();

        $this->assertDatabaseMissing('startups', ['name' => 'Ditolak']);
        $this->assertDatabaseHas('startups', ['id' => $startup->id]);
    }

    private function actingAsGuestRequests(Startup $startup): void
    {
        $this->get(route('admin.startups.index'))->assertRedirect(route('login'));
        $this->get(route('admin.startups.create'))->assertRedirect(route('login'));
        $this->get(route('admin.startups.show', $startup))->assertRedirect(route('login'));
        $this->get(route('admin.startups.edit', $startup))->assertRedirect(route('login'));
        $this->post(route('admin.startups.store'), $this->validPayload())->assertRedirect(route('login'));
        $this->put(route('admin.startups.update', $startup), ['name' => 'Ditolak'])->assertRedirect(route('login'));
        $this->delete(route('admin.startups.destroy', $startup))->assertRedirect(route('login'));
    }

    public function test_admin_dapat_membuka_index_create_show_edit_dan_paginasi_pencarian(): void
    {
        $admin = User::factory()->admin()->create();
        $program = StudyProgram::factory()->create();

        Startup::factory()->count(12)->create([
            'study_program_id' => $program->id,
        ]);
        $target = Startup::factory()->create([
            'name' => 'Satria Digital UMKM',
            'study_program_id' => $program->id,
        ]);

        $this->actingAs($admin);

        $this->get(route('admin.startups.index'))
            ->assertOk()
            ->assertSee('Kelola Startup', false)
            ->assertSee('Menampilkan 1&ndash;10 dari 13', false)
            ->assertSee('page=2', false);

        $this->get(route('admin.startups.index', ['page' => 2]))->assertOk();
        $search = $this->get(route('admin.startups.index', ['q' => 'Satria Digital']));
        $search->assertOk()->assertSee('Satria Digital UMKM');
        foreach (Startup::query()->where('name', '!=', 'Satria Digital UMKM')->pluck('name') as $otherName) {
            $search->assertDontSee($otherName);
        }

        $this->get(route('admin.startups.index', ['page' => 0]))->assertSessionHasErrors('page');
        $this->get(route('admin.startups.index', ['q' => str_repeat('a', 101)]))->assertSessionHasErrors('q');

        $this->get(route('admin.startups.create'))->assertOk()->assertSee('Tambah Startup', false);
        $this->get(route('admin.startups.show', $target))->assertOk()->assertSee('Satria Digital UMKM');
        $this->get(route('admin.startups.edit', $target))->assertOk()->assertSee('Satria Digital UMKM');
    }

    public function test_admin_menyimpan_startup_dengan_slug_otomatis_upload_logo_disk_default_dan_tampil_publik(): void
    {
        $admin = User::factory()->admin()->create();
        Storage::fake(config('filesystems.default'));

        $response = $this->actingAs($admin)->post(route('admin.startups.store'), $this->validPayload([
            'logo' => UploadedFile::fake()->image('logo-startup.jpg')->size(1024),
        ]));

        $response->assertRedirect(route('admin.startups.index'))->assertSessionHas('status');

        $startup = Startup::where('slug', 'kopi-senja-nusantara')->firstOrFail();
        $this->assertTrue($startup->is_published);
        $this->assertNotNull($startup->logo);
        $this->assertStringStartsWith('startups/', $startup->logo);
        Storage::assertExists($startup->logo);

        $this->actingAs($admin)->get(route('admin.startups.show', $startup))
            ->assertOk()
            ->assertSee(Storage::url($startup->logo), false)
            ->assertSee($startup->name);

        $this->get(route('startup.show', $startup->slug))
            ->assertOk()
            ->assertSee($startup->name)
            ->assertSee(Storage::url($startup->logo), false);

        $this->get(route('startup.index'))
            ->assertOk()
            ->assertSee(Storage::url($startup->logo), false);
    }

    public function test_slug_unik_menolak_duplikat_dan_mengabaikan_diri_sendiri_serta_partial_update_aman(): void
    {
        $admin = User::factory()->admin()->create();
        $existing = Startup::factory()->create([
            'name' => 'NusaPay Lama',
            'slug' => 'slug-istimewa',
            'founder_name' => 'Pendiri Asli',
        ]);

        $this->actingAs($admin);

        $this->post(route('admin.startups.store'), $this->validPayload(['slug' => 'slug-istimewa']))
            ->assertRedirect()
            ->assertSessionHasErrors(['slug' => 'Slug startup sudah digunakan.']);

        $this->post(route('admin.startups.store'), $this->validPayload(['name' => 'Slug Istimewa']))
            ->assertSessionHasErrors('slug');

        $this->assertSame(1, Startup::count());

        $this->put(route('admin.startups.update', $existing), [
            'name' => 'NusaPay Diperbarui',
            'slug' => 'slug-istimewa',
            'founder_name' => 'Pendiri Baru',
        ])->assertRedirect(route('admin.startups.index'))->assertSessionHasNoErrors();

        $existing->refresh();
        $this->assertSame('NusaPay Diperbarui', $existing->name);
        $this->assertSame('slug-istimewa', $existing->slug);
        $this->assertSame('Pendiri Baru', $existing->founder_name);

        $this->put(route('admin.startups.update', $existing), [
            'description' => 'Hanya deskripsi yang berubah.',
        ])->assertSessionHasNoErrors();

        $existing->refresh();
        $this->assertSame('slug-istimewa', $existing->slug);
        $this->assertSame('NusaPay Diperbarui', $existing->name);
        $this->assertSame('Hanya deskripsi yang berubah.', $existing->description);

        $other = Startup::factory()->create(['slug' => 'slug-lain']);
        $this->put(route('admin.startups.update', $other), [
            'slug' => 'slug-istimewa',
        ])->assertSessionHasErrors('slug');

        $this->put(route('admin.startups.update', $other), [
            'slug' => 'slug-baru-sendiri',
        ])->assertSessionHasNoErrors();
        $this->assertSame('slug-baru-sendiri', $other->fresh()->slug);
    }

    public function test_validasi_logo_menerima_2_mb_dan_menolak_lebih_dari_2_mb_dan_non_gambar(): void
    {
        $admin = User::factory()->admin()->create();
        Storage::fake(config('filesystems.default'));
        $this->actingAs($admin);

        $this->post(route('admin.startups.store'), $this->validPayload([
            'name' => 'Startup Tepat Dua Mega',
            'logo' => UploadedFile::fake()->image('tepat.jpg')->size(2048),
        ]))->assertRedirect(route('admin.startups.index'))->assertSessionHasNoErrors();

        $this->post(route('admin.startups.store'), $this->validPayload([
            'name' => 'Startup Lebih Dari Dua Mega',
            'logo' => UploadedFile::fake()->image('besar.jpg')->size(2049),
        ]))->assertSessionHasErrors(['logo' => 'Ukuran logo maksimal 2 MB.']);

        $this->post(route('admin.startups.store'), $this->validPayload([
            'name' => 'Startup Dokumen PDF',
            'logo' => UploadedFile::fake()->create('dokumen.pdf', 120, 'application/pdf'),
        ]))->assertSessionHasErrors('logo');

        $this->assertDatabaseMissing('startups', ['name' => 'Startup Lebih Dari Dua Mega']);
        $this->assertDatabaseMissing('startups', ['name' => 'Startup Dokumen PDF']);

        $this->post(route('admin.startups.store'), [])
            ->assertSessionHasErrors(['name', 'founder_name', 'study_program_id', 'description', 'stage']);
    }

    public function test_update_logo_baru_menghapus_file_lama_dan_tanpa_upload_menjaga_file_lama(): void
    {
        $admin = User::factory()->admin()->create();
        Storage::fake(config('filesystems.default'));

        $this->actingAs($admin)->post(route('admin.startups.store'), $this->validPayload([
            'logo' => UploadedFile::fake()->image('logo-lama.jpg')->size(300),
        ]))->assertSessionHasNoErrors();

        $startup = Startup::where('slug', 'kopi-senja-nusantara')->firstOrFail();
        $oldLogo = $startup->logo;
        Storage::assertExists($oldLogo);

        $this->put(route('admin.startups.update', $startup), [
            'description' => 'Deskripsi diperbarui tanpa mengganti logo.',
        ])->assertSessionHasNoErrors();

        $startup->refresh();
        $this->assertSame($oldLogo, $startup->logo);
        Storage::assertExists($oldLogo);

        $this->put(route('admin.startups.update', $startup), [
            'slug' => 'kopi-senja-baru',
            'logo' => UploadedFile::fake()->image('logo-baru.png')->size(500),
        ])->assertRedirect(route('admin.startups.index'))->assertSessionHasNoErrors();

        $startup->refresh();
        $this->assertSame('kopi-senja-baru', $startup->slug);
        $this->assertNotSame($oldLogo, $startup->logo);
        Storage::assertMissing($oldLogo);
        Storage::assertExists($startup->logo);
        $this->assertFalse(is_file(public_path($startup->logo)));
    }

    public function test_hapus_startup_menghapus_database_dan_file_logo_serta_produk_terkait(): void
    {
        $admin = User::factory()->admin()->create();
        Storage::fake(config('filesystems.default'));

        $this->actingAs($admin)->post(route('admin.startups.store'), $this->validPayload([
            'logo' => UploadedFile::fake()->image('logo-hapus.jpg')->size(200),
        ]));

        $startup = Startup::where('slug', 'kopi-senja-nusantara')->firstOrFail();
        Storage::put('products/produk-terkait.jpg', 'gambar-produk');

        $product = Product::factory()->create([
            'startup_id' => $startup->id,
            'image' => 'products/produk-terkait.jpg',
        ]);

        $this->delete(route('admin.startups.destroy', $startup))
            ->assertRedirect(route('admin.startups.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('startups', ['id' => $startup->id]);
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        Storage::assertMissing($startup->logo);
        Storage::assertMissing('products/produk-terkait.jpg');
    }

    public function test_halaman_publik_hanya_menampilkan_startup_published_dan_produk_published(): void
    {
        $program = StudyProgram::factory()->create();

        $published = Startup::factory()->create([
            'name' => 'Startup Publik Prima',
            'slug' => 'startup-publik-prima',
            'study_program_id' => $program->id,
            'is_published' => true,
            'stage' => 'Pendanaan Awal',
        ]);
        $publishedProduct = Product::factory()->create([
            'startup_id' => $published->id,
            'name' => 'Produk Prima Terbuka',
            'slug' => 'produk-prima-terbuka',
            'is_published' => true,
        ]);
        $draftProduct = Product::factory()->unpublished()->create([
            'startup_id' => $published->id,
            'name' => 'Produk Draf Rahasia Sekali',
            'slug' => 'produk-draf-rahasia-sekali',
        ]);

        $draftStartup = Startup::factory()->unpublished()->create([
            'name' => 'Startup Internal Rahasia',
            'slug' => 'startup-internal-rahasia',
            'study_program_id' => $program->id,
            'stage' => 'Inkubasi',
        ]);
        Product::factory()->create([
            'startup_id' => $draftStartup->id,
            'name' => 'Produk Milik Startup Nonaktif',
            'slug' => 'produk-milik-startup-nonaktif',
            'is_published' => true,
        ]);

        $this->get(route('startup.index'))
            ->assertOk()
            ->assertSee('Startup Publik Prima')
            ->assertDontSee('Startup Internal Rahasia')
            ->assertDontSee('startup-internal-rahasia', false);

        $this->get(route('startup.show', $published->slug))
            ->assertOk()
            ->assertSee('id="produk"', false)
            ->assertSee($publishedProduct->name)
            ->assertDontSee($draftProduct->name)
            ->assertDontSee('Produk Milik Startup Nonaktif');

        $this->get(route('startup.show', $draftStartup->slug))->assertNotFound();
        $this->get('/startup/'.$draftStartup->slug)->assertNotFound();

        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee('Startup Publik Prima')
            ->assertDontSee('Startup Internal Rahasia')
            ->assertDontSee('Produk Draf Rahasia Sekali')
            ->assertDontSee('Produk Milik Startup Nonaktif');

        $this->get(route('produk.index'))
            ->assertOk()
            ->assertSee($publishedProduct->name)
            ->assertDontSee($draftProduct->name)
            ->assertDontSee('Produk Milik Startup Nonaktif');
    }
}
