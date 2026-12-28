<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\SiteSetting;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminCmsCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_dialihkan_dan_editor_mendapat_403_untuk_seluruh_aksi_keempat_modul(): void
    {
        $program = StudyProgram::factory()->create();
        $facility = Facility::factory()->create();
        $setting = SiteSetting::factory()->create();
        $editorTarget = User::factory()->create(['role' => User::ROLE_EDITOR]);

        $routes = [
            'admin.study-programs' => [$program, ['name' => 'Program Baru']],
            'admin.facilities' => [$facility, ['name' => 'Fasilitas Baru', 'description' => 'Deskripsi baru.']],
            'admin.settings' => [$setting, ['key' => 'kunci_baru', 'group' => 'site', 'value' => 'Nilai baru']],
            'admin.users' => [$editorTarget, [
                'name' => 'Pengguna Baru',
                'email' => 'baru@stbn.test',
                'password' => 'rahasia123',
                'password_confirmation' => 'rahasia123',
                'role' => User::ROLE_EDITOR,
            ]],
        ];

        foreach ($routes as $prefix => [$model, $payload]) {
            $this->get(route($prefix.'.index'))->assertRedirect(route('login'));
            $this->get(route($prefix.'.create'))->assertRedirect(route('login'));
            $this->get(route($prefix.'.show', $model))->assertRedirect(route('login'));
            $this->get(route($prefix.'.edit', $model))->assertRedirect(route('login'));
            $this->post(route($prefix.'.store'), $payload)->assertRedirect(route('login'));
            $this->put(route($prefix.'.update', $model), $payload)->assertRedirect(route('login'));
            $this->delete(route($prefix.'.destroy', $model))->assertRedirect(route('login'));
        }

        $editor = User::factory()->create(['role' => User::ROLE_EDITOR]);
        $this->actingAs($editor);

        $this->get('/admin/pengguna')->assertForbidden();

        foreach ($routes as $prefix => [$model, $payload]) {
            $this->get(route($prefix.'.index'))->assertForbidden();
            $this->get(route($prefix.'.create'))->assertForbidden();
            $this->get(route($prefix.'.show', $model))->assertForbidden();
            $this->get(route($prefix.'.edit', $model))->assertForbidden();
            $this->post(route($prefix.'.store'), $payload)->assertForbidden();
            $this->put(route($prefix.'.update', $model), $payload)->assertForbidden();
            $this->delete(route($prefix.'.destroy', $model))->assertForbidden();
        }

        $this->assertSame(1, StudyProgram::count());
        $this->assertSame(1, Facility::count());
        $this->assertSame(1, SiteSetting::count());
        $this->assertDatabaseHas('users', ['id' => $editorTarget->id]);
    }

    public function test_crud_program_studi_dengan_paginasi_pencarian_validasi_dan_beranda(): void
    {
        $admin = User::factory()->admin()->create();
        StudyProgram::factory()->count(11)->create();
        $target = StudyProgram::factory()->create(['name' => 'S1 Teknologi Bisnis']);

        $this->actingAs($admin);

        $this->get(route('admin.study-programs.index'))
            ->assertOk()
            ->assertSee('Menampilkan 1&ndash;10 dari 12', false)
            ->assertSee('page=2', false);
        $this->get(route('admin.study-programs.index', ['page' => 2]))->assertOk();
        $this->get(route('admin.study-programs.index', ['q' => 'Teknologi Bisnis']))
            ->assertOk()
            ->assertSee('S1 Teknologi Bisnis');
        $this->get(route('admin.study-programs.index', ['page' => 0]))->assertSessionHasErrors('page');
        $this->get(route('admin.study-programs.index', ['q' => str_repeat('a', 101)]))->assertSessionHasErrors('q');

        $this->get(route('admin.study-programs.create'))->assertOk()->assertSee('Tambah Program Studi', false);
        $this->get(route('admin.study-programs.show', $target))->assertOk()->assertSee('S1 Teknologi Bisnis');
        $this->get(route('admin.study-programs.edit', $target))->assertOk()->assertSee('S1 Teknologi Bisnis');

        $this->post(route('admin.study-programs.store'), [])
            ->assertSessionHasErrors('name');
        $this->post(route('admin.study-programs.store'), [
            'name' => 'S1 Teknologi Bisnis',
            'degree' => 'Sarjana (S1)',
            'duration' => '8 Semester',
            'icon' => 'school',
            'description' => 'Program studi baru untuk beranda.',
        ])->assertSessionHasErrors('name');

        $this->post(route('admin.study-programs.store'), [
            'name' => 'S2 Inovasi Bisnis',
            'degree' => 'Magister (S2)',
            'duration' => '4 Semester',
            'icon' => 'business_center',
            'description' => 'Fokus pada inovasi model bisnis digital.',
        ])->assertRedirect(route('admin.study-programs.index'))->assertSessionHasNoErrors();

        $created = StudyProgram::where('name', 'S2 Inovasi Bisnis')->firstOrFail();
        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee('S2 Inovasi Bisnis')
            ->assertSee('Fokus pada inovasi model bisnis digital.');

        $this->put(route('admin.study-programs.update', $created), [
            'name' => 'S2 Inovasi Bisnis',
            'description' => 'Deskripsi diperbarui.',
        ])->assertSessionHasNoErrors();
        $this->assertSame('Deskripsi diperbarui.', $created->fresh()->description);

        $this->put(route('admin.study-programs.update', $created), ['name' => 'S1 Teknologi Bisnis'])
            ->assertSessionHasErrors('name');

        $this->delete(route('admin.study-programs.destroy', $created))
            ->assertRedirect(route('admin.study-programs.index'))
            ->assertSessionHas('status');
        $this->assertDatabaseMissing('study_programs', ['id' => $created->id]);
        $this->get(route('beranda'))->assertOk()->assertDontSee('S2 Inovasi Bisnis');
    }

    public function test_crud_fasilitas_dengan_paginasi_validasi_urutan_dan_beranda(): void
    {
        $admin = User::factory()->admin()->create();
        Facility::factory()->count(11)->create();
        $target = Facility::factory()->create(['name' => 'Ruang Inkubasi Utama', 'sort_order' => 1]);

        $this->actingAs($admin);

        $this->get(route('admin.facilities.index'))
            ->assertOk()
            ->assertSee('Menampilkan 1&ndash;10 dari 12', false)
            ->assertSee('page=2', false);
        $this->get(route('admin.facilities.index', ['page' => 2]))->assertOk();
        $this->get(route('admin.facilities.index', ['q' => 'Inkubasi Utama']))
            ->assertOk()
            ->assertSee('Ruang Inkubasi Utama');
        $this->get(route('admin.facilities.index', ['page' => 0]))->assertSessionHasErrors('page');
        $this->get(route('admin.facilities.index', ['q' => str_repeat('b', 101)]))->assertSessionHasErrors('q');

        $this->get(route('admin.facilities.create'))->assertOk()->assertSee('Tambah Fasilitas', false);
        $this->get(route('admin.facilities.show', $target))->assertOk()->assertSee('Ruang Inkubasi Utama');
        $this->get(route('admin.facilities.edit', $target))->assertOk()->assertSee('Ruang Inkubasi Utama');

        $this->post(route('admin.facilities.store'), ['name' => 'Fasilitas Tanpa Deskripsi'])
            ->assertSessionHasErrors('description');
        $this->post(route('admin.facilities.store'), [
            'name' => 'Fasilitas Ikon Salah',
            'description' => 'Deskripsi fasilitas.',
            'icon' => 'Ikon Tidak Valid',
        ])->assertSessionHasErrors('icon');
        $this->post(route('admin.facilities.store'), [
            'name' => 'Fasilitas Urutan Negatif',
            'description' => 'Deskripsi fasilitas.',
            'sort_order' => -1,
        ])->assertSessionHasErrors('sort_order');
        $this->post(route('admin.facilities.store'), [
            'name' => 'Ruang Inkubasi Utama',
            'description' => 'Deskripsi duplikat.',
        ])->assertSessionHasErrors('name');

        $this->post(route('admin.facilities.store'), [
            'name' => 'Laboratorium Pemasaran Digital',
            'description' => 'Fasilitas praktik riset konsumen dan iklan digital.',
            'icon' => 'monitoring',
            'sort_order' => 0,
        ])->assertRedirect(route('admin.facilities.index'))->assertSessionHasNoErrors();

        $created = Facility::where('name', 'Laboratorium Pemasaran Digital')->firstOrFail();
        $this->assertSame(0, $created->sort_order);
        $this->get(route('beranda'))->assertOk()->assertSee('Laboratorium Pemasaran Digital');

        $this->put(route('admin.facilities.update', $created), [
            'sort_order' => 3,
            'description' => 'Deskripsi fasilitas diperbarui.',
        ])->assertSessionHasNoErrors();
        $created->refresh();
        $this->assertSame(3, $created->sort_order);
        $this->assertSame('Deskripsi fasilitas diperbarui.', $created->description);

        $this->delete(route('admin.facilities.destroy', $created))
            ->assertRedirect(route('admin.facilities.index'))
            ->assertSessionHas('status');
        $this->assertDatabaseMissing('facilities', ['id' => $created->id]);
    }

    public function test_crud_pengaturan_situs_dengan_paginasi_validasi_dan_perubahan_beranda(): void
    {
        $admin = User::factory()->admin()->create();
        SiteSetting::factory()->count(11)->create();
        $target = SiteSetting::factory()->create([
            'key' => 'site_name',
            'group' => 'site',
            'value' => 'Sekolah Tinggi Bisnis Nusantara',
        ]);

        $this->actingAs($admin);

        $this->get(route('admin.settings.index'))
            ->assertOk()
            ->assertSee('Menampilkan 1&ndash;10 dari 12', false)
            ->assertSee('page=2', false);
        $this->get(route('admin.settings.index', ['page' => 2]))->assertOk();
        $this->get(route('admin.settings.index', ['q' => 'site_name']))->assertOk()->assertSee('site_name');
        $this->get(route('admin.settings.index', ['page' => 0]))->assertSessionHasErrors('page');
        $this->get(route('admin.settings.index', ['q' => str_repeat('c', 101)]))->assertSessionHasErrors('q');

        $this->get(route('admin.settings.create'))->assertOk()->assertSee('Tambah Pengaturan Situs', false);
        $this->get(route('admin.settings.show', $target))->assertOk()->assertSee('site_name');
        $this->get(route('admin.settings.edit', $target))->assertOk()->assertSee('site_name');

        $this->post(route('admin.settings.store'), [])->assertSessionHasErrors(['key', 'group']);
        $this->post(route('admin.settings.store'), [
            'key' => 'Kunci Tidak Valid',
            'group' => 'site',
        ])->assertSessionHasErrors('key');
        $this->post(route('admin.settings.store'), [
            'key' => 'site_name',
            'group' => 'site',
        ])->assertSessionHasErrors('key');

        $this->post(route('admin.settings.store'), [
            'key' => 'hero_title',
            'group' => 'hero',
            'value' => 'Kampus Bisnis Berbasis Inovasi',
        ])->assertRedirect(route('admin.settings.index'))->assertSessionHasNoErrors();
        $created = SiteSetting::where('key', 'hero_title')->firstOrFail();

        $this->get(route('beranda'))->assertOk()->assertSee('Kampus Bisnis Berbasis Inovasi');

        $this->put(route('admin.settings.update', $target), [
            'value' => 'STBN Nusantara',
        ])->assertSessionHasNoErrors();
        $this->assertSame('STBN Nusantara', $target->fresh()->value);
        $this->get(route('beranda'))->assertOk()->assertSee('STBN Nusantara');

        $this->put(route('admin.settings.update', $created), ['key' => 'site_name'])
            ->assertSessionHasErrors('key');

        $this->delete(route('admin.settings.destroy', $created))
            ->assertRedirect(route('admin.settings.index'))
            ->assertSessionHas('status');
        $this->assertDatabaseMissing('site_settings', ['id' => $created->id]);
    }

    public function test_crud_pengguna_dengan_paginasi_validasi_kata_sandi_dan_pengaman_akun(): void
    {
        $admin = User::factory()->admin()->create(['name' => 'Admin Utama']);
        User::factory()->count(11)->create();
        $target = User::factory()->create([
            'name' => 'Editor Nusantara',
            'email' => 'editor.nusantara@stbn.test',
            'role' => User::ROLE_EDITOR,
        ]);

        $this->actingAs($admin);

        $this->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('Menampilkan 1&ndash;10 dari 13', false)
            ->assertSee('page=2', false);
        $this->get(route('admin.users.index', ['page' => 2]))->assertOk();
        $this->get(route('admin.users.index', ['q' => 'Editor Nusantara']))
            ->assertOk()
            ->assertSee('Editor Nusantara');
        $this->get(route('admin.users.index', ['page' => 0]))->assertSessionHasErrors('page');
        $this->get(route('admin.users.index', ['q' => str_repeat('d', 101)]))->assertSessionHasErrors('q');

        $this->get(route('admin.users.create'))->assertOk()->assertSee('Tambah Pengguna', false);
        $this->get(route('admin.users.show', $target))->assertOk()->assertSee('Editor Nusantara');
        $this->get(route('admin.users.edit', $target))->assertOk()->assertSee('Editor Nusantara');

        $this->post(route('admin.users.store'), [])->assertSessionHasErrors(['name', 'email', 'password', 'role']);
        $this->post(route('admin.users.store'), [
            'name' => 'Email Duplikat',
            'email' => 'editor.nusantara@stbn.test',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'role' => 'editor',
        ])->assertSessionHasErrors('email');
        $this->post(route('admin.users.store'), [
            'name' => 'Peran Salah',
            'email' => 'peran.salah@stbn.test',
            'password' => 'pendek',
            'password_confirmation' => 'berbeda',
            'role' => 'superadmin',
        ])->assertSessionHasErrors(['password', 'role']);

        $this->post(route('admin.users.store'), [
            'name' => 'Admin Kedua',
            'email' => 'admin.kedua@stbn.test',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'role' => User::ROLE_ADMIN,
        ])->assertRedirect(route('admin.users.index'))->assertSessionHasNoErrors();

        $created = User::where('email', 'admin.kedua@stbn.test')->firstOrFail();
        $this->assertTrue($created->isAdmin());
        $this->assertTrue(Hash::check('rahasia123', $created->password));
        $this->assertArrayNotHasKey('password', $created->toArray());

        $oldHash = $target->password;
        $this->put(route('admin.users.update', $target), [
            'name' => 'Editor Diperbarui',
            'email' => 'editor.nusantara@stbn.test',
            'role' => User::ROLE_EDITOR,
        ])->assertSessionHasNoErrors();
        $target->refresh();
        $this->assertSame('Editor Diperbarui', $target->name);
        $this->assertSame($oldHash, $target->password);

        $this->put(route('admin.users.update', $target), [
            'password' => 'katasandi123',
            'password_confirmation' => 'katasandi123',
        ])->assertSessionHasNoErrors();
        $this->assertNotSame($oldHash, $target->fresh()->password);
        $this->assertTrue(Hash::check('katasandi123', $target->fresh()->password));

        $this->put(route('admin.users.update', $target), [
            'email' => 'admin.kedua@stbn.test',
        ])->assertSessionHasErrors('email');

        $this->delete(route('admin.users.destroy', $admin))
            ->assertSessionHasErrors('user');
        $this->assertDatabaseHas('users', ['id' => $admin->id]);

        $this->delete(route('admin.users.destroy', $created))
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('status');
        $this->assertDatabaseMissing('users', ['id' => $created->id]);

        $this->actingAs($admin)->delete(route('admin.users.destroy', $admin))
            ->assertSessionHasErrors('user');
        $this->assertSame(1, User::where('role', User::ROLE_ADMIN)->count());
    }
}
