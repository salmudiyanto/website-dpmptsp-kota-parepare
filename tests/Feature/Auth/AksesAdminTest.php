<?php

namespace Tests\Feature\Auth;

use Tests\TestCase;

/**
 * Matriks hak akses: setiap menu admin x setiap role.
 * Superadmin selalu boleh. Role lain hanya boleh pada grupnya sendiri.
 */
class AksesAdminTest extends TestCase
{
    private static $roles = ['superadmin', 'pengaduan', 'perizinan', 'penanaman_modal', 'editor'];

    /** url index => role (selain superadmin) yang diizinkan; null = hanya superadmin */
    private static $menu = [
        '/admin/complaints' => 'pengaduan',
        '/admin/service-apps' => 'perizinan',
        '/admin/permit-steps' => 'perizinan',
        '/admin/opds' => 'perizinan',
        '/admin/permits' => 'perizinan',
        '/admin/downloads' => 'perizinan',
        '/admin/investment-factors' => 'penanaman_modal',
        '/admin/investment-projects' => 'penanaman_modal',
        '/admin/settings' => null,
        '/admin/about' => null,
        '/admin/key-metrics' => null,
        '/admin/announcements' => 'editor',
        '/admin/news' => 'editor',
        '/admin/galleries' => 'editor',
        '/admin/faqs' => 'editor',
        '/admin/partners' => null,
        '/admin/subscribers' => null,
        '/admin/users' => null,
    ];

    public function providerMenuDanRole()
    {
        $data = [];
        foreach (self::$menu as $url => $roleMenu) {
            foreach (self::$roles as $role) {
                $boleh = $role === 'superadmin' || $role === $roleMenu;
                $data["$role ke $url"] = [$url, $role, $boleh];
            }
        }
        return $data;
    }

    /** @dataProvider providerMenuDanRole */
    public function test_hak_akses_menu($url, $role, $boleh)
    {
        $this->loginSebagai($role);
        $response = $this->get($url);

        if ($boleh) {
            $response->assertOk();
        } else {
            $response->assertRedirect(route('admin.dashboard'));
            $response->assertSessionHas('error');
        }
    }

    public function providerMenu()
    {
        $data = [];
        foreach (array_keys(self::$menu) as $url) {
            $data[$url] = [$url];
        }
        return $data;
    }

    /** @dataProvider providerMenu */
    public function test_tamu_diarahkan_ke_login($url)
    {
        $this->get($url)->assertRedirect(route('admin.login'));
    }

    public function providerRole()
    {
        $data = [];
        foreach (self::$roles as $role) {
            $data[$role] = [$role];
        }
        return $data;
    }

    /** @dataProvider providerRole */
    public function test_dashboard_bisa_dibuka_semua_role_dengan_data_kosong($role)
    {
        $this->loginSebagai($role);
        $this->get('/admin/dashboard')->assertOk();
    }

    public function test_sidebar_editor_hanya_menampilkan_menu_konten()
    {
        $this->loginSebagai('editor');
        $this->get('/admin/dashboard')
            ->assertOk()
            ->assertSee(route('admin.news.index'))
            ->assertSee(route('admin.galleries.index'))
            ->assertSee(route('admin.announcements.index'))
            ->assertSee(route('admin.faqs.index'))
            ->assertDontSee(route('admin.partners.index'))
            ->assertDontSee(route('admin.subscribers.index'))
            ->assertDontSee(route('admin.settings.index'))
            ->assertDontSee(route('admin.users.index'));
    }

    public function test_editor_bisa_menyimpan_berita_dan_ditolak_menyimpan_mitra()
    {
        $this->loginSebagai('editor');
        $this->post('/admin/faqs', ['pertanyaan' => 'Apa?', 'jawaban' => 'Begini.'])
            ->assertSessionHasNoErrors();
        $this->post('/admin/partners', ['nama' => 'Mitra X'])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertDatabaseMissing('partners', ['nama' => 'Mitra X']);
    }

    public function test_role_ditolak_untuk_aksi_tulis()
    {
        $this->loginSebagai('perizinan');
        $this->post('/admin/users', ['name' => 'x', 'email' => 'x@y.id', 'password' => 'secret1', 'role' => 'superadmin'])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertDatabaseMissing('users', ['email' => 'x@y.id']);
    }
}
