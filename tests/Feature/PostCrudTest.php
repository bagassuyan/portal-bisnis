<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PostCrudTest extends TestCase
{
    use RefreshDatabase;

    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Pelatihan Kewirausahaan Mahasiswa Baru 2027',
            'category' => 'Inkubator',
            'excerpt' => 'Pelatihan intensif kewirausahaan untuk mahasiswa baru STBN.',
            'content' => "Paragraf pembuka pelatihan kewirausahaan.\n\nParagraf kedua dengan detail kegiatan.",
            'is_published' => 1,
        ], $overrides);
    }

    public function test_tamu_dialihkan_ke_login_pada_seluruh_aksi_admin_berita(): void
    {
        $post = Post::factory()->create();

        $this->get(route('admin.posts.index'))->assertRedirect(route('login'));
        $this->get(route('admin.posts.create'))->assertRedirect(route('login'));
        $this->get(route('admin.posts.show', $post))->assertRedirect(route('login'));
        $this->get(route('admin.posts.edit', $post))->assertRedirect(route('login'));
        $this->post(route('admin.posts.store'), $this->validPayload())->assertRedirect(route('login'));
        $this->put(route('admin.posts.update', $post), ['title' => 'Ubah Judul'])->assertRedirect(route('login'));
        $this->patch(route('admin.posts.update', $post), ['title' => 'Ubah Judul'])->assertRedirect(route('login'));
        $this->delete(route('admin.posts.destroy', $post))->assertRedirect(route('login'));

        $this->assertSame(1, Post::count());
        $this->assertNotSame('Ubah Judul', $post->fresh()->title);
    }

    public function test_admin_dan_editor_dapat_melakukan_crud_berita_lengkap(): void
    {
        foreach ([User::ROLE_ADMIN, User::ROLE_EDITOR] as $role) {
            $user = User::factory()->create(['role' => $role]);
            $suffix = $role === User::ROLE_ADMIN ? 'Admin' : 'Editor';
            $this->actingAs($user);

            $this->get(route('admin.posts.index'))->assertOk()->assertSee('Kelola Berita', false);
            $this->get(route('admin.posts.create'))->assertOk()->assertSee('Tambah Berita', false);

            $storeResponse = $this->post(route('admin.posts.store'), $this->validPayload([
                'title' => "Berita Dibuat {$suffix} Unggulan",
            ]));

            $storeResponse->assertSessionHasNoErrors()
                ->assertRedirect(route('admin.posts.index'))
                ->assertSessionHas('status');

            $post = Post::where('slug', 'berita-dibuat-'.strtolower($suffix).'-unggulan')->firstOrFail();
            $this->assertSame($user->id, $post->user_id);
            $this->assertTrue($post->is_published);
            $this->assertNotNull($post->published_at);

            $this->get(route('admin.posts.show', $post))->assertOk()->assertSee($post->title);
            $this->get(route('admin.posts.edit', $post))->assertOk()->assertSee($post->title);
            $this->get(route('admin.posts.index'))->assertOk()->assertSee($post->title);

            $this->put(route('admin.posts.update', $post), [
                'title' => "Berita Diperbarui {$suffix}",
                'excerpt' => 'Ringkasan hasil pembaruan.',
                'content' => 'Isi berita sudah diperbarui sepenuhnya.',
            ])->assertSessionHasNoErrors()->assertRedirect(route('admin.posts.index'));

            $post->refresh();
            $this->assertSame("Berita Diperbarui {$suffix}", $post->title);
            $this->assertSame('Ringkasan hasil pembaruan.', $post->excerpt);
            $this->assertSame('Isi berita sudah diperbarui sepenuhnya.', $post->content);

            $this->delete(route('admin.posts.destroy', $post))
                ->assertRedirect(route('admin.posts.index'))
                ->assertSessionHas('status');

            $this->assertDatabaseMissing('posts', ['id' => $post->id]);
        }
    }

    public function test_validasi_field_wajib_tipe_dan_ukuran_gambar_maksimal_2_mb(): void
    {
        $editor = User::factory()->create(['role' => User::ROLE_EDITOR]);
        Storage::fake(config('filesystems.default'));
        $this->actingAs($editor);

        $this->post(route('admin.posts.store'), [
            'is_published' => 1,
        ])->assertSessionHasErrors([
            'title' => 'Judul berita wajib diisi.',
            'category' => 'Kategori berita wajib diisi.',
            'excerpt' => 'Ringkasan berita wajib diisi.',
            'content' => 'Isi berita wajib diisi.',
        ]);

        $this->post(route('admin.posts.store'), $this->validPayload([
            'title' => str_repeat('a', 256),
            'published_at' => 'bukan-tanggal',
        ]))->assertSessionHasErrors(['title', 'published_at']);

        $this->post(route('admin.posts.store'), $this->validPayload([
            'title' => 'Berita Dengan Gambar Pas 2 MB',
            'image' => UploadedFile::fake()->image('pas.jpg')->size(2048),
        ]))->assertSessionHasNoErrors()->assertRedirect(route('admin.posts.index'));

        $this->post(route('admin.posts.store'), $this->validPayload([
            'title' => 'Berita Dengan Gambar Terlalu Besar',
            'image' => UploadedFile::fake()->image('besar.jpg')->size(2049),
        ]))->assertSessionHasErrors(['image' => 'Ukuran gambar maksimal 2 MB.']);

        $this->post(route('admin.posts.store'), $this->validPayload([
            'image' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
        ]))->assertSessionHasErrors(['image' => 'File gambar berita harus berupa gambar.']);

        $this->assertDatabaseMissing('posts', ['title' => 'Berita Dengan Gambar Terlalu Besar']);
        $this->assertSame(1, Post::count());
    }

    public function test_slug_unik_otomatis_dan_mengabaikan_diri_sendiri_saat_update(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        $this->post(route('admin.posts.store'), $this->validPayload([
            'title' => 'Kolaborasi Startup & UMKM Nusantara 2027!',
            'slug' => '',
        ]))->assertSessionHasNoErrors();

        $created = Post::where('slug', 'kolaborasi-startup-umkm-nusantara-2027')->firstOrFail();
        $this->assertNotNull($created);

        Post::factory()->create([
            'title' => 'Berita Pembanding',
            'slug' => 'slug-sudah-terpakai',
        ]);

        $this->post(route('admin.posts.store'), $this->validPayload([
            'slug' => 'Slug Sudah Terpakai',
        ]))->assertSessionHasErrors(['slug' => 'Slug berita sudah digunakan.']);

        $this->post(route('admin.posts.store'), $this->validPayload([
            'title' => 'Kolaborasi Startup & UMKM Nusantara 2027!',
        ]))->assertSessionHasErrors('slug');

        $this->put(route('admin.posts.update', $created), [
            'slug' => 'kolaborasi-startup-umkm-nusantara-2027',
        ])->assertSessionHasNoErrors();

        $this->put(route('admin.posts.update', $created), [
            'slug' => 'slug-sudah-terpakai',
        ])->assertSessionHasErrors('slug');

        $this->patch(route('admin.posts.update', $created), [
            'title' => 'Judul Diganti Tanpa Mengubah Slug',
        ])->assertSessionHasNoErrors();

        $created->refresh();
        $this->assertSame('Judul Diganti Tanpa Mengubah Slug', $created->title);
        $this->assertSame('kolaborasi-startup-umkm-nusantara-2027', $created->slug);
    }

    public function test_paginasi_dan_pencarian_di_halaman_admin_dan_publik(): void
    {
        $admin = User::factory()->admin()->create();

        Post::factory()->count(9)->create([
            'user_id' => $admin->id,
            'category' => 'Prestasi',
            'published_at' => now()->subDays(2),
        ]);

        $this->actingAs($admin);

        $this->get(route('admin.posts.index'))
            ->assertOk()
            ->assertSee('Menampilkan 1&ndash;8 dari 9', false)
            ->assertSee('page=2', false);

        $this->get(route('admin.posts.index', ['page' => 2]))
            ->assertOk()
            ->assertSee('Menampilkan 9&ndash;9 dari 9', false);

        $this->get(route('admin.posts.index', ['page' => 0]))->assertSessionHasErrors('page');
        $this->get(route('admin.posts.index', ['q' => str_repeat('x', 101)]))->assertSessionHasErrors('q');

        $khusus = Post::factory()->create([
            'user_id' => $admin->id,
            'title' => 'Berita Kunci Rahasia Pencarian Admin',
            'slug' => 'berita-kunci-rahasia-pencarian-admin',
        ]);

        $this->get(route('admin.posts.index', ['q' => 'Pencarian Admin']))
            ->assertOk()
            ->assertSee($khusus->title)
            ->assertDontSee('Menampilkan 1&ndash;8 dari 9', false);

        Post::query()->whereKeyNot($khusus->id)->update(['published_at' => now()->subDays(3)]);

        $publicFirst = $this->get(route('berita.index'));
        $publicFirst->assertOk()
            ->assertSee('Menampilkan <span class="font-semibold text-biru-tua">1&ndash;6</span> dari <span class="font-semibold text-biru-tua">10</span>', false)
            ->assertSee('page=2', false);

        $this->get(route('berita.index', ['page' => 2]))
            ->assertOk()
            ->assertSee('Menampilkan <span class="font-semibold text-biru-tua">7&ndash;10</span> dari <span class="font-semibold text-biru-tua">10</span>', false);

        $this->get(route('berita.index', ['q' => 'Rahasia Pencarian', 'page' => 1]))
            ->assertOk()
            ->assertSee($khusus->title)
            ->assertDontSee('Menampilkan 1&ndash;8 dari 9', false);

        $this->get(route('berita.index', ['kategori' => 'Prestasi', 'page' => 2]))
            ->assertOk();

        $this->get(route('berita.index', ['page' => 0]))->assertSessionHasErrors('page');
        $this->get(route('berita.index', ['q' => str_repeat('z', 101)]))->assertSessionHasErrors('q');
        $this->get(route('berita.index', ['kategori' => 'KategoriNgawur']))->assertSessionHasErrors('kategori');
    }

    public function test_upload_gambar_di_disk_default_dan_ditampilkan_dengan_storage_url(): void
    {
        $editor = User::factory()->create(['role' => User::ROLE_EDITOR]);
        $disk = config('filesystems.default');
        Storage::fake($disk);

        $this->actingAs($editor)->post(route('admin.posts.store'), $this->validPayload([
            'title' => 'Berita Dengan Foto Dokumentasi Asli',
            'image_alt' => 'Dokumentasi acara foto berita',
            'image' => UploadedFile::fake()->image('dokumentasi.jpg', 800, 600)->size(500),
        ]))->assertSessionHasNoErrors()->assertRedirect(route('admin.posts.index'));

        $post = Post::where('slug', 'berita-dengan-foto-dokumentasi-asli')->firstOrFail();
        $this->assertNotNull($post->image);
        $this->assertStringStartsWith('posts/', $post->image);
        Storage::disk($disk)->assertExists($post->image);
        Storage::assertExists($post->image);

        $imageUrl = Storage::url($post->image);
        $this->assertNotEmpty($imageUrl);

        $this->get(route('berita.index'))
            ->assertOk()
            ->assertSee($post->title)
            ->assertSee($imageUrl, false);

        $this->get(route('berita.show', $post->slug))
            ->assertOk()
            ->assertSee($post->title)
            ->assertSee('Dokumentasi acara foto berita')
            ->assertSee('Paragraf pembuka pelatihan kewirausahaan.')
            ->assertSee('Paragraf kedua dengan detail kegiatan.')
            ->assertSee($imageUrl, false);

        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee($post->title)
            ->assertSee($imageUrl, false);

        $this->actingAs($editor)->get(route('admin.posts.show', $post))
            ->assertOk()
            ->assertSee($imageUrl, false);
    }

    public function test_gambar_lama_tetap_diganti_dan_dihapus_dari_storage_saat_update_atau_destroy(): void
    {
        $admin = User::factory()->admin()->create();
        Storage::fake(config('filesystems.default'));
        $this->actingAs($admin);

        $this->post(route('admin.posts.store'), $this->validPayload([
            'image' => UploadedFile::fake()->image('gambar-awal.jpg')->size(300),
        ]))->assertSessionHasNoErrors();

        $post = Post::where('slug', 'pelatihan-kewirausahaan-mahasiswa-baru-2027')->firstOrFail();
        $oldImage = $post->image;
        Storage::assertExists($oldImage);

        $this->put(route('admin.posts.update', $post), [
            'excerpt' => 'Perubahan ringkasan saja tanpa ganti gambar.',
        ])->assertSessionHasNoErrors();

        $post->refresh();
        $this->assertSame($oldImage, $post->image);
        Storage::assertExists($oldImage);

        $this->put(route('admin.posts.update', $post), [
            'image' => UploadedFile::fake()->image('gambar-baru.png')->size(400),
        ])->assertSessionHasNoErrors();

        $post->refresh();
        $this->assertNotSame($oldImage, $post->image);
        Storage::assertMissing($oldImage);
        Storage::assertExists($post->image);

        $staticPost = Post::factory()->create([
            'user_id' => $admin->id,
            'image' => 'images/berita-demo-day.svg',
        ]);

        $this->delete(route('admin.posts.destroy', $staticPost))->assertSessionHasNoErrors();
        $this->assertFileExists(public_path('images/berita-demo-day.svg'));

        $currentImage = $post->image;
        $slug = $post->slug;
        $this->delete(route('admin.posts.destroy', $post))
            ->assertRedirect(route('admin.posts.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
        Storage::assertMissing($currentImage);
        $this->get(route('berita.show', $slug))->assertNotFound();
    }

    public function test_beranda_dan_halaman_publik_berita_hanya_menampilkan_yang_published(): void
    {
        $admin = User::factory()->admin()->create();

        $published = Post::factory()->create([
            'user_id' => $admin->id,
            'title' => 'Berita Utama Yang Sedang Tayang',
            'slug' => 'berita-utama-yang-sedang-tayang',
            'is_published' => true,
            'published_at' => now()->subMinute(),
        ]);
        $draft = Post::factory()->unpublished()->create([
            'user_id' => $admin->id,
            'title' => 'Draf Berita Rahasia Belum Siap',
            'slug' => 'draf-berita-rahasia-belum-siap',
        ]);
        $draftWithDate = Post::factory()->create([
            'user_id' => $admin->id,
            'title' => 'Draf Berita Berlabel Tanggal Lalu',
            'slug' => 'draf-berita-berlabel-tanggal-lalu',
            'is_published' => false,
            'published_at' => now()->subDay(),
        ]);
        $scheduled = Post::factory()->create([
            'user_id' => $admin->id,
            'title' => 'Berita Terjadwal Masa Depan Jauh',
            'slug' => 'berita-terjadwal-masa-depan-jauh',
            'is_published' => true,
            'published_at' => now()->addDays(3),
        ]);
        $nullDate = Post::factory()->create([
            'user_id' => $admin->id,
            'title' => 'Berita Tanpa Tanggal Terbit Sama Sekali',
            'slug' => 'berita-tanpa-tanggal-terbit-sama-sekali',
            'is_published' => true,
            'published_at' => null,
        ]);

        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee($published->title)
            ->assertDontSee($draft->title)
            ->assertDontSee($draftWithDate->title)
            ->assertDontSee($scheduled->title)
            ->assertDontSee($nullDate->title);

        $this->get(route('berita.index'))
            ->assertOk()
            ->assertSee($published->title)
            ->assertDontSee($draft->title)
            ->assertDontSee($draftWithDate->title)
            ->assertDontSee($scheduled->title)
            ->assertDontSee($nullDate->title);

        $this->get(route('berita.show', $published->slug))->assertOk()->assertSee($published->title);
        $this->get(route('berita.show', $draft->slug))->assertNotFound();
        $this->get(route('berita.show', $draftWithDate->slug))->assertNotFound();
        $this->get(route('berita.show', $scheduled->slug))->assertNotFound();
        $this->get(route('berita.show', $nullDate->slug))->assertNotFound();

        $this->actingAs($admin);
        $this->get(route('admin.posts.index'))
            ->assertOk()
            ->assertSee($draft->title)
            ->assertSee($scheduled->title);

        $this->put(route('admin.posts.update', $published), ['is_published' => 0])
            ->assertSessionHasNoErrors();

        $this->assertFalse($published->fresh()->is_published);
        $this->get(route('berita.show', $published->slug))->assertNotFound();
        $this->get(route('beranda'))->assertOk()->assertDontSee($published->title);

        $this->put(route('admin.posts.update', $draft), ['is_published' => 1])
            ->assertSessionHasNoErrors();

        $draft->refresh();
        $this->assertTrue($draft->is_published);
        $this->assertNotNull($draft->published_at);
        $this->get(route('berita.show', $draft->slug))->assertOk()->assertSee($draft->title);
    }
}
