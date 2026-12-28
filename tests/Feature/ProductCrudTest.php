<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Startup;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductCrudTest extends TestCase
{
    use RefreshDatabase;

    private function validPayload(array $overrides = []): array
    {
        $startup = Startup::first() ?? Startup::factory()->create();

        return array_merge([
            'startup_id' => $startup->id,
            'name' => 'Paket Kopi Robusta Spesial',
            'description' => 'Kopi robusta pilihan yang dipanggang segar setiap pekan.',
            'price' => 125000,
            'unit' => '/paket',
        ], $overrides);
    }

    public function test_tamu_dialihkan_ke_login_dan_editor_ditolak_403_untuk_seluruh_aksi_crud_produk(): void
    {
        $startup = Startup::factory()->create();
        $product = Product::factory()->create(['startup_id' => $startup->id, 'price' => 75000]);

        $this->get(route('admin.products.index'))->assertRedirect(route('login'));
        $this->get(route('admin.products.create'))->assertRedirect(route('login'));
        $this->get(route('admin.products.show', $product))->assertRedirect(route('login'));
        $this->get(route('admin.products.edit', $product))->assertRedirect(route('login'));
        $this->post(route('admin.products.store'), $this->validPayload())->assertRedirect(route('login'));
        $this->put(route('admin.products.update', $product), ['price' => 1000])->assertRedirect(route('login'));
        $this->delete(route('admin.products.destroy', $product))->assertRedirect(route('login'));

        $editor = User::factory()->create(['role' => User::ROLE_EDITOR]);
        $this->actingAs($editor);

        $this->get(route('admin.products.index'))->assertForbidden();
        $this->get(route('admin.products.create'))->assertForbidden();
        $this->get(route('admin.products.show', $product))->assertForbidden();
        $this->get(route('admin.products.edit', $product))->assertForbidden();
        $this->post(route('admin.products.store'), $this->validPayload())->assertForbidden();
        $this->put(route('admin.products.update', $product), ['price' => 1000])->assertForbidden();
        $this->patch(route('admin.products.update', $product), ['price' => 1000])->assertForbidden();
        $this->delete(route('admin.products.destroy', $product))->assertForbidden();

        $this->assertSame(1, Product::count());
        $this->assertSame(75000, (int) $product->fresh()->price);
    }

    public function test_admin_dapat_membuka_index_create_show_edit_dan_paginasi_produk(): void
    {
        $admin = User::factory()->admin()->create();
        $startup = Startup::factory()->create(['name' => 'Startup Sumber Kopi']);

        Product::factory()->count(12)->create(['startup_id' => $startup->id]);
        $special = Product::factory()->create([
            'startup_id' => $startup->id,
            'name' => 'Produk Eksklusif Nusantara 99',
            'slug' => 'produk-eksklusif-nusantara-99',
        ]);

        $this->actingAs($admin);

        $this->get(route('admin.products.index'))
            ->assertOk()
            ->assertSee('Kelola Produk', false)
            ->assertSee('Menampilkan 1&ndash;10 dari 13', false)
            ->assertSee('page=2', false);

        $this->get(route('admin.products.index', ['page' => 2]))->assertOk();

        $this->get(route('admin.products.index', ['q' => 'Eksklusif Nusantara 99']))
            ->assertOk()
            ->assertSee('Produk Eksklusif Nusantara 99');

        $this->get(route('admin.products.index', ['q' => 'Sumber Kopi']))
            ->assertOk()
            ->assertSee('Menampilkan 1&ndash;10 dari 13', false);

        $this->get(route('admin.products.index', ['page' => 0]))->assertSessionHasErrors('page');
        $this->get(route('admin.products.index', ['q' => str_repeat('x', 101)]))->assertSessionHasErrors('q');

        $this->get(route('admin.products.create'))->assertOk()->assertSee('Tambah Produk', false);
        $this->get(route('admin.products.show', $special))->assertOk()->assertSee('Produk Eksklusif Nusantara 99');
        $this->get(route('admin.products.edit', $special))->assertOk()->assertSee('Produk Eksklusif Nusantara 99');
    }

    public function test_admin_menyimpan_produk_dengan_slug_otomatis_upload_gambar_disk_default_dan_url_storage(): void
    {
        $admin = User::factory()->admin()->create();
        $startup = Startup::factory()->create();
        Storage::fake(config('filesystems.default'));

        $response = $this->actingAs($admin)->post(route('admin.products.store'), $this->validPayload([
            'startup_id' => $startup->id,
            'image' => UploadedFile::fake()->image('produk.jpg')->size(1200),
        ]));

        $response->assertRedirect(route('admin.products.index'))->assertSessionHas('status');

        $product = Product::where('slug', 'paket-kopi-robusta-spesial')->firstOrFail();
        $this->assertSame(125000, (int) $product->price);
        $this->assertTrue($product->is_published);
        $this->assertNotNull($product->image);
        $this->assertStringStartsWith('products/', $product->image);
        Storage::assertExists($product->image);

        $imageUrl = Storage::url($product->image);

        $this->get(route('produk.index'))
            ->assertOk()
            ->assertSee($product->name)
            ->assertSee($imageUrl, false);

        $this->get(route('produk.show', $product->slug))
            ->assertOk()
            ->assertSee($product->name)
            ->assertSee('Rp 125.000', false)
            ->assertSee($imageUrl, false);

        $this->get(route('startup.show', $startup->slug))
            ->assertOk()
            ->assertSee($product->name)
            ->assertSee($imageUrl, false);

        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee($product->name)
            ->assertSee($imageUrl, false);

        $this->actingAs($admin)->get(route('admin.products.show', $product))
            ->assertOk()
            ->assertSee($imageUrl, false);
    }

    public function test_slug_produk_unik_mengabaikan_diri_sendiri_dan_partial_update_mempertahankan_slug(): void
    {
        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create([
            'name' => 'Produk Alpha',
            'slug' => 'produk-alpha',
            'price' => 50000,
        ]);
        $other = Product::factory()->create([
            'name' => 'Produk Beta',
            'slug' => 'produk-beta',
        ]);

        $this->actingAs($admin);

        $this->post(route('admin.products.store'), $this->validPayload(['slug' => 'produk-alpha']))
            ->assertSessionHasErrors(['slug' => 'Slug produk sudah digunakan.']);

        $this->post(route('admin.products.store'), $this->validPayload(['name' => 'Produk Alpha']))
            ->assertSessionHasErrors('slug');

        $this->assertSame(2, Product::count());

        $this->put(route('admin.products.update', $product), [
            'slug' => 'produk-alpha',
            'price' => 65000,
        ])->assertSessionHasNoErrors()->assertRedirect(route('admin.products.index'));

        $product->refresh();
        $this->assertSame('produk-alpha', $product->slug);
        $this->assertSame(65000, (int) $product->price);
        $this->assertSame('Produk Alpha', $product->name);

        $this->patch(route('admin.products.update', $product), [
            'name' => 'Nama Produk Diubah Tanpa Slug',
        ])->assertSessionHasNoErrors();

        $this->assertSame('produk-alpha', $product->fresh()->slug);
        $this->assertSame('Nama Produk Diubah Tanpa Slug', $product->fresh()->name);

        $this->put(route('admin.products.update', $product), [
            'slug' => 'produk-alpha-diubah',
        ])->assertSessionHasNoErrors();
        $this->assertSame('produk-alpha-diubah', $product->fresh()->slug);

        $this->put(route('admin.products.update', $other), [
            'slug' => 'produk-alpha-diubah',
        ])->assertSessionHasErrors('slug');

        $this->put(route('admin.products.update', $product), [
            'slug' => 'produk-alpha-diubah',
        ])->assertSessionHasNoErrors();
    }

    public function test_validasi_gambar_2_mb_harga_dan_relasi_startup(): void
    {
        $admin = User::factory()->admin()->create();
        Storage::fake(config('filesystems.default'));
        $this->actingAs($admin);

        $this->post(route('admin.products.store'), $this->validPayload([
            'name' => 'Produk Ukuran Pas Dua Mega',
            'image' => UploadedFile::fake()->image('pas.png')->size(2048),
        ]))->assertRedirect(route('admin.products.index'))->assertSessionHasNoErrors();

        $this->post(route('admin.products.store'), $this->validPayload([
            'name' => 'Produk Lewat Dua Mega',
            'image' => UploadedFile::fake()->image('lebih.jpg')->size(2049),
        ]))->assertSessionHasErrors(['image' => 'Ukuran gambar maksimal 2 MB.']);

        $this->post(route('admin.products.store'), $this->validPayload([
            'image' => UploadedFile::fake()->create('file-txt.txt', 50, 'text/plain'),
        ]))->assertSessionHasErrors('image');

        $this->post(route('admin.products.store'), [
            'startup_id' => 999999,
            'price' => -100,
        ])->assertSessionHasErrors(['startup_id', 'name', 'description', 'price']);

        $this->assertDatabaseMissing('products', ['name' => 'Produk Lewat Dua Mega']);
    }

    public function test_update_gambar_menghapus_file_lama_dan_destroy_menghapus_file_dari_storage(): void
    {
        $admin = User::factory()->admin()->create();
        Storage::fake(config('filesystems.default'));

        $this->actingAs($admin)->post(route('admin.products.store'), $this->validPayload([
            'image' => UploadedFile::fake()->image('awal.jpg')->size(300),
        ]))->assertSessionHasNoErrors();

        $product = Product::where('slug', 'paket-kopi-robusta-spesial')->firstOrFail();
        $oldImage = $product->image;
        Storage::assertExists($oldImage);

        $this->put(route('admin.products.update', $product), [
            'price' => 175000,
        ])->assertSessionHasNoErrors();

        $product->refresh();
        $this->assertSame($oldImage, $product->image);
        Storage::assertExists($oldImage);

        $this->put(route('admin.products.update', $product), [
            'image' => UploadedFile::fake()->image('baru.jpg')->size(400),
        ])->assertSessionHasNoErrors();

        $product->refresh();
        $this->assertNotSame($oldImage, $product->image);
        Storage::assertMissing($oldImage);
        Storage::assertExists($product->image);

        $this->delete(route('admin.products.destroy', $product))
            ->assertRedirect(route('admin.products.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        Storage::assertMissing($product->image);
        $this->get(route('produk.show', $product->slug))->assertNotFound();
    }

    public function test_halaman_publik_produk_dan_beranda_hanya_menampilkan_produk_published_dari_startup_published(): void
    {
        $activeStartup = Startup::factory()->create([
            'name' => 'Startup Aktif Ternama',
            'slug' => 'startup-aktif-ternama',
            'is_published' => true,
        ]);
        $inactiveStartup = Startup::factory()->unpublished()->create([
            'name' => 'Startup Nonaktif Rahasia',
            'slug' => 'startup-nonaktif-rahasia',
            'is_published' => false,
        ]);

        $publishedProduct = Product::factory()->published()->create([
            'startup_id' => $activeStartup->id,
            'name' => 'Kopi Publik Terdepan',
            'slug' => 'kopi-publik-terdepan',
        ]);
        $draftProduct = Product::factory()->unpublished()->create([
            'startup_id' => $activeStartup->id,
            'name' => 'Draf Produk Belum Rilis',
            'slug' => 'draf-produk-belum-rilis',
        ]);
        $hiddenStartupProduct = Product::factory()->published()->create([
            'startup_id' => $inactiveStartup->id,
            'name' => 'Produk Startup Nonaktif',
            'slug' => 'produk-startup-nonaktif',
        ]);

        $this->get(route('produk.index'))
            ->assertOk()
            ->assertSee($publishedProduct->name)
            ->assertSee('Startup Aktif Ternama')
            ->assertDontSee($draftProduct->name)
            ->assertDontSee($hiddenStartupProduct->name)
            ->assertDontSee('Startup Nonaktif Rahasia');

        $this->get(route('produk.show', $publishedProduct->slug))
            ->assertOk()
            ->assertSee($publishedProduct->name)
            ->assertSee('Startup Aktif Ternama')
            ->assertDontSee($draftProduct->name);

        $this->get(route('produk.show', $draftProduct->slug))->assertNotFound();
        $this->get(route('produk.show', $hiddenStartupProduct->slug))->assertNotFound();

        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee($publishedProduct->name)
            ->assertDontSee($draftProduct->name)
            ->assertDontSee($hiddenStartupProduct->name);

        $this->get(route('startup.show', $activeStartup->slug))
            ->assertOk()
            ->assertSee($publishedProduct->name)
            ->assertDontSee($draftProduct->name);

        $this->get(route('produk.index', ['q' => 'Kopi Publik']))
            ->assertOk()
            ->assertSee($publishedProduct->name)
            ->assertDontSee($draftProduct->name);

        $this->get(route('produk.index', ['page' => 0]))
            ->assertRedirect(route('produk.index'))
            ->assertSessionHasErrors('page');

        $this->get(route('produk.index', ['q' => str_repeat('z', 101)]))
            ->assertRedirect(route('produk.index'))
            ->assertSessionHasErrors('q');
    }

    public function test_admin_dapat_mengubah_status_publikasi_produk_melalui_checkbox(): void
    {
        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create(['is_published' => true, 'slug' => 'produk-status']);

        $this->actingAs($admin)->put(route('admin.products.update', $product), [
            'is_published' => 0,
        ])->assertSessionHasNoErrors();

        $this->assertFalse($product->fresh()->is_published);
        $this->get(route('produk.show', 'produk-status'))->assertNotFound();

        $this->put(route('admin.products.update', $product), [
            'is_published' => 1,
        ])->assertSessionHasNoErrors();

        $this->assertTrue($product->fresh()->is_published);
        $this->get(route('produk.show', 'produk-status'))->assertOk();
    }
}
