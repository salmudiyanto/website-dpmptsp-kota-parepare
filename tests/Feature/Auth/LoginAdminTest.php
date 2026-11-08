<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LoginAdminTest extends TestCase
{
    private function buatUser(array $atribut = [])
    {
        return User::factory()->create(array_merge(['password' => Hash::make('rahasia123')], $atribut));
    }

    public function test_tamu_melihat_form_login()
    {
        $this->get('/admin/login')->assertOk();
    }

    public function test_user_yang_sudah_login_diarahkan_ke_dashboard()
    {
        $this->loginSebagai('superadmin');
        $this->get('/admin/login')->assertRedirect(route('admin.dashboard'));
    }

    public function test_login_dengan_email_benar()
    {
        $user = $this->buatUser();
        $this->post('/admin/login', ['email' => $user->email, 'password' => 'rahasia123'])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_dengan_username_nama()
    {
        $user = $this->buatUser(['name' => 'operator1']);
        $this->post('/admin/login', ['email' => 'operator1', 'password' => 'rahasia123'])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_dengan_username_awalan_email()
    {
        $user = $this->buatUser(['email' => 'budi@pareparekota.go.id']);
        $this->post('/admin/login', ['email' => 'budi', 'password' => 'rahasia123'])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_password_salah_ditolak()
    {
        $user = $this->buatUser();
        $this->from('/admin/login')
            ->post('/admin/login', ['email' => $user->email, 'password' => 'salah'])
            ->assertRedirect('/admin/login')
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_user_nonaktif_ditolak()
    {
        $user = $this->buatUser(['is_active' => false]);
        $this->post('/admin/login', ['email' => $user->email, 'password' => 'rahasia123'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_field_kosong_ditolak()
    {
        $this->post('/admin/login', [])->assertSessionHasErrors(['email', 'password']);
    }

    public function test_lebih_dari_lima_percobaan_per_menit_diblokir()
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/admin/login', ['email' => 'x@y.id', 'password' => 'salah'])->assertStatus(302);
        }
        $this->post('/admin/login', ['email' => 'x@y.id', 'password' => 'salah'])->assertStatus(429);
    }

    public function test_logout_mengakhiri_sesi()
    {
        $this->loginSebagai('superadmin');
        $this->post('/admin/logout')
            ->assertRedirect(route('admin.login'))
            ->assertSessionHas('success');
        $this->assertGuest();
    }

    public function test_admin_redirect_ke_dashboard()
    {
        $this->loginSebagai('superadmin');
        $this->get('/admin')->assertRedirect(route('admin.dashboard'));
    }

    public function test_tamu_diarahkan_ke_login_bukan_error_route_login()
    {
        $this->get('/admin/dashboard')->assertRedirect(route('admin.login'));
        $this->get('/admin/users')->assertRedirect(route('admin.login'));
    }
}
