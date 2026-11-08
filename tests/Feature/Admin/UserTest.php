<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserTest extends TestCase
{
    private $url = '/admin/users';
    private $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = $this->loginSebagai('superadmin');
    }

    private function data(array $ubah = [])
    {
        return array_merge([
            'name' => 'Operator Uji',
            'email' => 'operator@example.com',
            'password' => 'rahasia123',
            'role' => 'perizinan',
        ], $ubah);
    }

    public function test_index_menampilkan_user()
    {
        User::factory()->create(['name' => 'NamaTampilXyz']);
        $this->get($this->url)->assertOk()->assertSee('NamaTampilXyz');
    }

    public function test_form_tambah_dan_ubah_terbuka()
    {
        $this->get($this->url . '/create')->assertOk();
        $u = User::factory()->create();
        $this->get("{$this->url}/{$u->id}/edit")->assertOk();
        $this->get($this->url . '/99999/edit')->assertNotFound();
    }

    public function test_simpan_password_di_hash()
    {
        $this->post($this->url, $this->data())->assertRedirect($this->url)->assertSessionHas('success');
        $u = User::where('email', 'operator@example.com')->first();
        $this->assertNotNull($u);
        $this->assertNotSame('rahasia123', $u->password);
        $this->assertTrue(Hash::check('rahasia123', $u->password));
        $this->assertSame('perizinan', $u->role);
    }

    /** @dataProvider providerFieldWajib */
    public function test_field_wajib($field)
    {
        $this->post($this->url, $this->data([$field => '']))->assertSessionHasErrors($field);
    }

    public function providerFieldWajib()
    {
        return ['name' => ['name'], 'email' => ['email'], 'password' => ['password'], 'role' => ['role']];
    }

    public function test_email_harus_unik()
    {
        User::factory()->create(['email' => 'operator@example.com']);
        $this->post($this->url, $this->data())->assertSessionHasErrors('email');
    }

    public function test_password_minimal_6_karakter()
    {
        $this->post($this->url, $this->data(['password' => '12345']))->assertSessionHasErrors('password');
    }

    public function test_role_harus_salah_satu_dari_lima()
    {
        $this->post($this->url, $this->data(['role' => 'hacker']))->assertSessionHasErrors('role');
        foreach (['superadmin', 'pengaduan', 'perizinan', 'penanaman_modal', 'editor'] as $i => $role) {
            $this->post($this->url, $this->data(['role' => $role, 'email' => "u$i@example.com"]))->assertSessionHasNoErrors();
        }
    }

    public function test_checkbox_is_active()
    {
        $this->post($this->url, $this->data(['email' => 'a@example.com', 'is_active' => '1']));
        $this->post($this->url, $this->data(['email' => 'b@example.com']));
        $this->assertDatabaseHas('users', ['email' => 'a@example.com', 'is_active' => 1]);
        $this->assertDatabaseHas('users', ['email' => 'b@example.com', 'is_active' => 0]);
    }

    public function test_ubah_tanpa_password_mempertahankan_password_lama()
    {
        $u = User::factory()->create(['password' => Hash::make('lama12345')]);
        $this->put("{$this->url}/{$u->id}", $this->data(['email' => $u->email, 'password' => '', 'name' => 'BaruXyz']))->assertRedirect($this->url);

        $u->refresh();
        $this->assertSame('BaruXyz', $u->name);
        $this->assertTrue(Hash::check('lama12345', $u->password));
    }

    public function test_ubah_dengan_password_baru()
    {
        $u = User::factory()->create();
        $this->put("{$this->url}/{$u->id}", $this->data(['email' => $u->email, 'password' => 'baru12345']));
        $this->assertTrue(Hash::check('baru12345', $u->fresh()->password));
    }

    public function test_ubah_dengan_email_sendiri_tetap_boleh_tetapi_email_orang_lain_tidak()
    {
        $u = User::factory()->create(['email' => 'saya@example.com']);
        User::factory()->create(['email' => 'lain@example.com']);

        $this->put("{$this->url}/{$u->id}", $this->data(['email' => 'saya@example.com', 'password' => '']))->assertSessionHasNoErrors();
        $this->put("{$this->url}/{$u->id}", $this->data(['email' => 'lain@example.com', 'password' => '']))->assertSessionHasErrors('email');
    }

    public function test_hapus_user_lain()
    {
        $u = User::factory()->create();
        $this->delete("{$this->url}/{$u->id}")->assertRedirect($this->url)->assertSessionHas('success');
        $this->assertDatabaseMissing('users', ['id' => $u->id]);
        $this->delete($this->url . '/99999')->assertNotFound();
    }

    public function test_tidak_bisa_menghapus_akun_sendiri()
    {
        $this->delete("{$this->url}/{$this->admin->id}")->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $this->admin->id]);
    }

    public function test_simpan_hanya_dengan_field_wajib_tidak_error()
    {
        $this->post($this->url, $this->data())->assertRedirect($this->url)->assertSessionHasNoErrors();
        $this->assertDatabaseHas('users', ['email' => 'operator@example.com']);
    }

    public function test_ubah_dengan_password_kosong_tidak_mengubah_password()
    {
        $user = User::factory()->create(['password' => bcrypt('lama12345')]);
        $hashLama = $user->password;

        $this->put($this->url . '/' . $user->id, [
            'name' => 'NamaBaruXyz', 'email' => $user->email, 'role' => $user->role, 'password' => '',
        ])->assertRedirect($this->url);

        $user = $user->fresh();
        $this->assertSame('NamaBaruXyz', $user->name);
        $this->assertSame($hashLama, $user->password);
    }
}
