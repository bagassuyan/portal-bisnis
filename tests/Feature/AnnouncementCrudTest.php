<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AnnouncementCrudTest extends TestCase
{
    use RefreshDatabase;

    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Pengumuman Jadwal Kuliah Tamu Semester Genap',
            'category' => 'Akademik',
            'summary' => 'Jadwal kuliah tamu semester genap telah ditetapkan.',
            'content' => "Pengumuman resmi disampaikan kepada seluruh mahasiswa.\n\nHarap hadir tepat waktu di auditorium.",
            'is_published' => 1,
        ], $overrides);
    }

    public function test_tamu_dialihkan_ke_login_pada_seluruh_aksi_admin_pengumuman(): void
    {
        $announcement = Announcement::factory()->create();

        $this->get(route('admin.announcements.index'))->assertRedirect(route('login'));
        $this->get(route('admin.announcements.create'))->assertRedirect(route('login'));
        $this->get(route('admin.announcements.show', $announcement))->assertRedirect(route('login'));
        $this->get(route('admin.announcements.edit', $announcement))->assertRedirect(route('login'));
        $this->post(route('admin.announcements.store'), $this->validPayload())->assertRedirect(route('login'));
        $this->put(route('admin.announcements.update', $announcement), ['title' => 'Ubah'])->assertRedirect(route('login'));
        $this->patch(route('admin.announcements.update', $announcement), ['title' => 'Ubah'])->assertRedirect(route('login'));
        $this->delete(route('admin.announcements.destroy', $announcement))->assertRedirect(route('login'));

        $this->assertSame(1, Announcement::count());
        $this->assertNotSame('Ubah', $announcement->fresh()->title);
    }

    public function test_admin_dan_editor_dapat_melakukan_crud_pengumuman_lengkap(): void
    {
        foreach ([User::ROLE_ADMIN, User::ROLE_EDITOR] as $role) {
            $user = User::factory()->create(['role' => $role]);
            $suffix = $role === User::ROLE_ADMIN ? 'Admin' : 'Editor';
            $this->actingAs($user);

            $this->get(route('admin.announcements.index'))->assertOk()->assertSee('Kelola Pengumuman', false);
            $this->get(route('admin.announcements.create'))->assertOk()->assertSee('Tambah Pengumuman', false);

            $this->post(route('admin.announcements.store'), $this->validPayload([
                'title' => "Pengumuman Resmi {$suffix} Beasiswa",
            ]))->assertSessionHasNoErrors()
                ->assertRedirect(route('admin.announcements.index'))
                ->assertSessionHas('status');

            $announcement = Announcement::where('slug', 'pengumuman-resmi-'.strtolower($suffix).'-beasiswa')->firstOrFail();
            $this->assertSame($user->id, $announcement->user_id);
            $this->assertTrue($announcement->is_published);
            $this->assertNotNull($announcement->published_at);

            $this->get(route('admin.announcements.show', $announcement))->assertOk()->assertSee($announcement->title);
            $this->get(route('admin.announcements.edit', $announcement))->assertOk()->assertSee($announcement->title);
            $this->get(route('admin.announcements.index'))->assertOk()->assertSee($announcement->title);

            $this->put(route('admin.announcements.update', $announcement), [
                'title' => "Pengumuman Diperbarui {$suffix}",
                'summary' => 'Ringkasan pengumuman terbaru.',
            ])->assertSessionHasNoErrors()->assertRedirect(route('admin.announcements.index'));

            $announcement->refresh();
            $this->assertSame("Pengumuman Diperbarui {$suffix}", $announcement->title);
            $this->assertSame('Ringkasan pengumuman terbaru.', $announcement->summary);
            $this->assertSame('Pengumuman resmi disampaikan kepada seluruh mahasiswa.'."\n\n".'Harap hadir tepat waktu di auditorium.', $announcement->content);

            $this->delete(route('admin.announcements.destroy', $announcement))
                ->assertRedirect(route('admin.announcements.index'))
                ->assertSessionHas('status');

            $this->assertDatabaseMissing('announcements', ['id' => $announcement->id]);
        }
    }

    public function test_validasi_field_wajib_dan_gambar_maksimal_2_mb(): void
    {
        $editor = User::factory()->create(['role' => User::ROLE_EDITOR]);
        Storage::fake(config('filesystems.default'));
        $this->actingAs($editor);

        $this->post(route('admin.announcements.store'), [])
            ->assertSessionHasErrors([
                'title' => 'Judul pengumuman wajib diisi.',
                'category' => 'Kategori pengumuman wajib diisi.',
                'summary' => 'Ringkasan pengumuman wajib diisi.',
            ]);

        $this->post(route('admin.announcements.store'), $this->validPayload([
            'title' => str_repeat('b', 256),
            'published_at' => 'tanggal-salah',
        ]))->assertSessionHasErrors(['title', 'published_at']);

        $this->post(route('admin.announcements.store'), $this->validPayload([
            'title' => 'Pengumuman Gambar Dua Mega Pas',
            'content' => null,
            'image' => UploadedFile::fake()->image('poster.png')->size(2048),
        ]))->assertSessionHasNoErrors();

        $this->post(route('admin.announcements.store'), $this->validPayload([
            'title' => 'Pengumuman Gambar Kelebihan',
            'image' => UploadedFile::fake()->image('besar.jpg')->size(2049),
        ]))->assertSessionHasErrors(['image' => 'Ukuran gambar maksimal 2 MB.']);

        $this->post(route('admin.announcements.store'), $this->validPayload([
            'image' => UploadedFile::fake()->create('arsip.zip', 200, 'application/zip'),
        ]))->assertSessionHasErrors('image');

        $this->assertDatabaseMissing('announcements', ['title' => 'Pengumuman Gambar Kelebihan']);
        $this->assertSame(1, Announcement::count());
    }

    public function test_slug_unik_otomatis_dan_mengabaikan_diri_sendiri_saat_update(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        $this->post(route('admin.announcements.store'), $this->validPayload([
            'title' => 'Pengumuman Libur Nasional & Cuti Bersama!',
        ]))->assertSessionHasNoErrors();

        $created = Announcement::where('slug', 'pengumuman-libur-nasional-cuti-bersama')->firstOrFail();
        $this->assertNotNull($created);

        Announcement::factory()->create([
            'title' => 'Pengumuman Lama',
            'slug' => 'slug-pengumuman-terpakai',
        ]);

        $this->post(route('admin.announcements.store'), $this->validPayload([
            'slug' => 'Slug Pengumuman Terpakai',
        ]))->assertSessionHasErrors(['slug' => 'Slug pengumuman sudah digunakan.']);

        $this->put(route('admin.announcements.update', $created), [
            'slug' => 'pengumuman-libur-nasional-cuti-bersama',
            'summary' => 'Ringkasan direvisi tanpa mengganti slug.',
        ])->assertSessionHasNoErrors();

        $this->put(route('admin.announcements.update', $created), [
            'slug' => 'slug-pengumuman-terpakai',
        ])->assertSessionHasErrors('slug');

        $this->patch(route('admin.announcements.update', $created), [
            'summary' => 'Hanya ringkasan diubah lewat patch.',
        ])->assertSessionHasNoErrors();

        $created->refresh();
        $this->assertSame('pengumuman-libur-nasional-cuti-bersama', $created->slug);
        $this->assertSame('Hanya ringkasan diubah lewat patch.', $created->summary);
    }

    public function test_paginasi_dan_pencarian_di_halaman_admin_dan_publik_pengumuman(): void
    {
        $admin = User::factory()->admin()->create();

        Announcement::factory()->count(10)->create([
            'user_id' => $admin->id,
            'published_at' => now()->subDays(2),
        ]);

        $this->actingAs($admin);

        $this->get(route('admin.announcements.index'))
            ->assertOk()
            ->assertSee('Menampilkan 1&ndash;8 dari 10', false)
            ->assertSee('page=2', false);

        $this->get(route('admin.announcements.index', ['page' => 2]))
            ->assertOk()
            ->assertSee('Menampilkan 9&ndash;10 dari 10', false);

        $this->get(route('admin.announcements.index', ['page' => 0]))->assertSessionHasErrors('page');
        $this->get(route('admin.announcements.index', ['q' => str_repeat('x', 101)]))->assertSessionHasErrors('q');

        $featured = Announcement::factory()->create([
            'user_id' => $admin->id,
            'title' => 'Pengumuman Beasiswa Prestasi Khusus 2027',
            'slug' => 'pengumuman-beasiswa-prestasi-khusus-2027',
            'published_at' => now()->subDay(),
        ]);

        $this->get(route('admin.announcements.index', ['q' => 'Prestasi Khusus']))
            ->assertOk()
            ->assertSee($featured->title)
            ->assertDontSee('Menampilkan 1&ndash;8 dari 11', false);

        $this->get(route('pengumuman.index'))
            ->assertOk()
            ->assertSee('Menampilkan <span class="font-semibold text-biru-tua">1&ndash;9</span> dari <span class="font-semibold text-biru-tua">11</span>', false)
            ->assertSee('page=2', false);

        $this->get(route('pengumuman.index', ['page' => 2]))
            ->assertOk()
            ->assertSee('Menampilkan <span class="font-semibold text-biru-tua">10&ndash;11</span> dari <span class="font-semibold text-biru-tua">11</span>', false);

        $this->get(route('pengumuman.index', ['q' => 'Beasiswa Prestasi']))
            ->assertOk()
            ->assertSee($featured->title)
            ->assertDontSee('Menampilkan <span class="font-semibold text-biru-tua">1&ndash;9</span>', false);

        $this->get(route('pengumuman.index', ['page' => 0]))->assertSessionHasErrors('page');
        $this->get(route('pengumuman.index', ['q' => str_repeat('z', 101)]))->assertSessionHasErrors('q');
    }

    public function test_upload_gambar_di_disk_default_dan_ditampilkan_dengan_storage_url(): void
    {
        $editor = User::factory()->create(['role' => User::ROLE_EDITOR]);
        $disk = config('filesystems.default');
        Storage::fake($disk);

        $this->actingAs($editor)->post(route('admin.announcements.store'), $this->validPayload([
            'title' => 'Pengumuman Dengan Poster Resmi Kampus',
            'image' => UploadedFile::fake()->image('poster.jpg', 1000, 700)->size(600),
        ]))->assertSessionHasNoErrors()->assertRedirect(route('admin.announcements.index'));

        $announcement = Announcement::where('slug', 'pengumuman-dengan-poster-resmi-kampus')->firstOrFail();
        $this->assertNotNull($announcement->image);
        $this->assertStringStartsWith('announcements/', $announcement->image);
        Storage::disk($disk)->assertExists($announcement->image);
        Storage::assertExists($announcement->image);

        $imageUrl = Storage::url($announcement->image);

        $this->get(route('pengumuman.index'))
            ->assertOk()
            ->assertSee($announcement->title)
            ->assertSee($imageUrl, false);

        $this->get(route('pengumuman.show', $announcement->slug))
            ->assertOk()
            ->assertSee($announcement->title)
            ->assertSee($announcement->summary)
            ->assertSee('Pengumuman resmi disampaikan kepada seluruh mahasiswa.')
            ->assertSee('Harap hadir tepat waktu di auditorium.')
            ->assertSee($imageUrl, false);

        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee($announcement->title)
            ->assertSee($announcement->summary);

        $this->actingAs($editor)->get(route('admin.announcements.show', $announcement))
            ->assertOk()
            ->assertSee($imageUrl, false);
    }

    public function test_gambar_lama_diganti_dan_dihapus_dari_storage_saat_update_atau_destroy(): void
    {
        $admin = User::factory()->admin()->create();
        Storage::fake(config('filesystems.default'));
        $this->actingAs($admin);

        $this->post(route('admin.announcements.store'), $this->validPayload([
            'image' => UploadedFile::fake()->image('lama.jpg')->size(250),
        ]))->assertSessionHasNoErrors();

        $announcement = Announcement::where('slug', 'pengumuman-jadwal-kuliah-tamu-semester-genap')->firstOrFail();
        $oldImage = $announcement->image;
        Storage::assertExists($oldImage);

        $this->put(route('admin.announcements.update', $announcement), [
            'category' => 'Beasiswa',
        ])->assertSessionHasNoErrors();

        $announcement->refresh();
        $this->assertSame($oldImage, $announcement->image);
        $this->assertSame('Beasiswa', $announcement->category);

        $this->put(route('admin.announcements.update', $announcement), [
            'image' => UploadedFile::fake()->image('baru.webp')->size(350),
        ])->assertSessionHasNoErrors();

        $announcement->refresh();
        $this->assertNotSame($oldImage, $announcement->image);
        Storage::assertMissing($oldImage);
        Storage::assertExists($announcement->image);

        $newImage = $announcement->image;
        $slug = $announcement->slug;
        $this->delete(route('admin.announcements.destroy', $announcement))
            ->assertRedirect(route('admin.announcements.index'));

        $this->assertDatabaseMissing('announcements', ['id' => $announcement->id]);
        Storage::assertMissing($newImage);
        $this->get(route('pengumuman.show', $slug))->assertNotFound();
    }

    public function test_beranda_dan_halaman_publik_pengumuman_hanya_menampilkan_yang_published(): void
    {
        $admin = User::factory()->admin()->create();

        $published = Announcement::factory()->create([
            'user_id' => $admin->id,
            'title' => 'Pengumuman Resmi Sedang Tayang Publik',
            'slug' => 'pengumuman-resmi-sedang-tayang-publik',
            'is_published' => true,
            'published_at' => now()->subMinutes(5),
        ]);
        $draft = Announcement::factory()->unpublished()->create([
            'user_id' => $admin->id,
            'title' => 'Draf Pengumuman Internal Rahasia',
            'slug' => 'draf-pengumuman-internal-rahasia',
        ]);
        $draftWithDate = Announcement::factory()->create([
            'user_id' => $admin->id,
            'title' => 'Draf Pengumuman Tanggal Kemarin Saja',
            'slug' => 'draf-pengumuman-tanggal-kemarin-saja',
            'is_published' => false,
            'published_at' => now()->subDay(),
        ]);
        $future = Announcement::factory()->create([
            'user_id' => $admin->id,
            'title' => 'Pengumuman Jadwal Terbit Bulan Depan',
            'slug' => 'pengumuman-jadwal-terbit-bulan-depan',
            'is_published' => true,
            'published_at' => now()->addMonth(),
        ]);
        $nullDate = Announcement::factory()->create([
            'user_id' => $admin->id,
            'title' => 'Pengumuman Belum Dijadwalkan Tanggalnya',
            'slug' => 'pengumuman-belum-dijadwalkan-tanggalnya',
            'is_published' => true,
            'published_at' => null,
        ]);

        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee($published->title)
            ->assertDontSee($draft->title)
            ->assertDontSee($draftWithDate->title)
            ->assertDontSee($future->title)
            ->assertDontSee($nullDate->title);

        $this->get(route('pengumuman.index'))
            ->assertOk()
            ->assertSee($published->title)
            ->assertDontSee($draft->title)
            ->assertDontSee($draftWithDate->title)
            ->assertDontSee($future->title)
            ->assertDontSee($nullDate->title);

        $this->get(route('pengumuman.show', $published->slug))->assertOk()->assertSee($published->title);
        $this->get(route('pengumuman.show', $draft->slug))->assertNotFound();
        $this->get(route('pengumuman.show', $draftWithDate->slug))->assertNotFound();
        $this->get(route('pengumuman.show', $future->slug))->assertNotFound();
        $this->get(route('pengumuman.show', $nullDate->slug))->assertNotFound();

        $this->actingAs($admin)->put(route('admin.announcements.update', $published), ['is_published' => 0])
            ->assertSessionHasNoErrors();

        $this->assertFalse($published->fresh()->is_published);
        $this->get(route('pengumuman.show', $published->slug))->assertNotFound();
        $this->get(route('pengumuman.index'))->assertOk()->assertDontSee($published->title);
        $this->get(route('beranda'))->assertOk()->assertDontSee($published->title);
    }
}
