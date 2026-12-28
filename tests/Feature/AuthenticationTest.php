<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_tombol_masuk_portal_mengarah_ke_login_dan_tidak_ada_registrasi_publik(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Masuk Portal', false);
        $response->assertSee('href="'.route('login').'"', false);

        $this->get('/login')->assertOk()->assertSee('Masuk Portal', false);
        $this->get('/register')->assertNotFound();
        $this->post('/register')->assertNotFound();
    }

    public function test_login_session_admin_berhasil_dan_mengarah_ke_dashboard(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);

        $this->get('/admin')
            ->assertOk()
            ->assertSee('Dashboard Admin', false)
            ->assertSee($admin->name);
    }

    public function test_login_dengan_kredensi_invalid_atau_kosong_gagal_dan_tidak_menyimpan_session(): void
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'salah',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
        $this->assertFalse(session()->has('_old_input.password'));
        $this->assertSame($user->email, session('_old_input.email'));

        $this->post('/login', [])
            ->assertSessionHasErrors(['email', 'password']);

        $this->assertGuest();
    }

    public function test_percobaan_login_dibatasi_setelah_lima_kali_gagal(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'email' => 'admin@stbn.test',
                'password' => 'salah',
            ])->assertSessionHasErrors('email');
        }

        $blocked = $this->post('/login', [
            'email' => 'admin@stbn.test',
            'password' => 'salah',
        ]);

        $blocked->assertStatus(429);
        $blocked->assertSee('Terlalu banyak percobaan', false);
        $blocked->assertHeader('Retry-After');
        $this->assertGuest();
    }

    public function test_logout_menghapus_session_dan_memblokir_akses_panel(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post('/logout')
            ->assertRedirect(route('login'))
            ->assertSessionHas('status');

        $this->assertGuest();
        $this->get('/admin')->assertRedirect(route('login'));
    }

    public function test_editor_hanya_dapat_mengakses_berita_dan_pengumuman_selain_itu_403(): void
    {
        $editor = User::factory()->create(['role' => User::ROLE_EDITOR]);

        $this->post('/login', [
            'email' => $editor->email,
            'password' => 'password',
        ])->assertRedirect(route('admin.posts.index'));

        $this->get('/admin/berita')->assertOk()->assertSee('Berita', false);
        $this->get('/admin/pengumuman')->assertOk()->assertSee('Pengumuman', false);
        $this->get('/admin/berita')->assertDontSee('Pengaturan Situs', false);

        foreach ([
            '/admin',
            '/admin/startup',
            '/admin/produk',
            '/admin/program-studi',
            '/admin/fasilitas',
            '/admin/pengaturan',
            '/admin/pengguna',
        ] as $url) {
            $this->get($url)->assertForbidden();
        }
    }

    public function test_editor_mendapat_403_di_admin_pengguna(): void
    {
        $editor = User::factory()->create(['role' => User::ROLE_EDITOR]);

        $this->actingAs($editor)->get('/admin/pengguna')->assertForbidden();
    }

    public function test_admin_dapat_mengakses_semua_modul_dengan_paginasi_dan_validasi_server(): void
    {
        $admin = User::factory()->admin()->create();
        Post::factory()->count(10)->create(['user_id' => $admin->id]);

        $this->actingAs($admin);

        foreach ([
            '/admin',
            '/admin/berita',
            '/admin/pengumuman',
            '/admin/startup',
            '/admin/produk',
            '/admin/program-studi',
            '/admin/fasilitas',
            '/admin/pengaturan',
            '/admin/pengguna',
        ] as $url) {
            $this->get($url)->assertOk();
        }

        $this->get('/admin/berita')
            ->assertSee('Menampilkan 1&ndash;8 dari 10', false)
            ->assertSee('page=2', false);

        $this->get('/admin/berita?page=2')->assertOk();
        $this->get('/admin/berita?page=0')->assertSessionHasErrors('page');
        $this->get('/admin/berita?q='.str_repeat('a', 101))->assertSessionHasErrors('q');
    }
}
