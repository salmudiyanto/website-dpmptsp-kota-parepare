<?php

namespace Tests\Feature\Admin;

use App\Models\Complaint;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ComplaintAdminTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->loginSebagai('pengaduan');
        Mail::fake();
    }

    private function aturGateway()
    {
        SiteSetting::factory()->create(['key' => 'wa_gateway_url', 'value' => 'https://wa.example.test/send']);
        SiteSetting::factory()->create(['key' => 'wa_gateway_api_key', 'value' => 'kunci']);
    }

    public function test_index_kosong_dan_berisi()
    {
        $this->get('/admin/complaints')->assertOk();
        Complaint::factory()->create(['nama_lengkap' => 'PelaporXyz']);
        $this->get('/admin/complaints')->assertSee('PelaporXyz');
    }

    public function test_filter_status()
    {
        Complaint::factory()->create(['nama_lengkap' => 'MenungguXyz']);
        Complaint::factory()->dijawab()->create(['nama_lengkap' => 'DijawabXyz']);

        $this->get('/admin/complaints?status=menunggu')->assertSee('MenungguXyz')->assertDontSee('DijawabXyz');
        $this->get('/admin/complaints?status=dijawab')->assertSee('DijawabXyz')->assertDontSee('MenungguXyz');
    }

    public function test_pencarian_kata_kunci()
    {
        Complaint::factory()->create(['nama_lengkap' => 'BudiSantosoXyz']);
        Complaint::factory()->create(['nama_lengkap' => 'SitiAminahXyz']);

        $this->get('/admin/complaints?search=Santoso')->assertSee('BudiSantosoXyz')->assertDontSee('SitiAminahXyz');
    }

    public function test_detail_tampil_dan_id_tidak_ada_404()
    {
        $c = Complaint::factory()->create(['isi_aduan' => 'IsiAduanDetailXyz']);
        $this->get('/admin/complaints/' . $c->id)->assertOk()->assertSee('IsiAduanDetailXyz');
        $this->get('/admin/complaints/99999')->assertNotFound();
    }

    public function test_balas_menyimpan_jawaban_dan_mengubah_status_serta_mengirim_email()
    {
        $c = Complaint::factory()->create(['email' => 'pelapor@example.com', 'whatsapp' => null]);

        $this->post("/admin/complaints/{$c->id}/reply", ['jawaban' => 'Terima kasih, akan kami tindak lanjuti.'])
            ->assertRedirect(route('admin.complaints.show', $c->id));

        $c->refresh();
        $this->assertSame('dijawab', $c->status);
        $this->assertSame('Terima kasih, akan kami tindak lanjuti.', $c->jawaban);
        $this->assertNotNull($c->dijawab_pada);
        $this->assertStringContainsString('Email otomatis terkirim ke pelapor@example.com', $c->notifikasi_status);
    }

    public function test_balas_mengirim_whatsapp_jika_gateway_diisi()
    {
        Http::fake(['*' => Http::response(['ok' => true], 200)]);
        $this->aturGateway();
        $c = Complaint::factory()->create(['email' => null, 'whatsapp' => '081234567890']);

        $this->post("/admin/complaints/{$c->id}/reply", ['jawaban' => 'Jawaban resmi untuk WA.']);

        Http::assertSent(function ($request) {
            return strpos($request->url(), 'wa.example.test') !== false;
        });
        $this->assertSame('dijawab', $c->fresh()->status);
    }

    public function test_balas_tanpa_gateway_tidak_mengirim_wa_dan_tidak_error()
    {
        Http::fake();
        $c = Complaint::factory()->create(['email' => null, 'whatsapp' => '081234567890']);

        $this->post("/admin/complaints/{$c->id}/reply", ['jawaban' => 'Jawaban tanpa gateway.'])->assertRedirect();

        Http::assertNothingSent();
        $this->assertSame('dijawab', $c->fresh()->status);
    }

    public function test_gateway_error_tetap_menyimpan_jawaban()
    {
        Http::fake(['*' => Http::response('error', 500)]);
        $this->aturGateway();
        $c = Complaint::factory()->create(['email' => null, 'whatsapp' => '081234567890']);

        $this->post("/admin/complaints/{$c->id}/reply", ['jawaban' => 'Jawaban saat gateway error.'])->assertRedirect();

        $c->refresh();
        $this->assertSame('dijawab', $c->status);
        $this->assertStringContainsString('500', $c->notifikasi_status);
    }

    public function test_gateway_timeout_tetap_menyimpan_jawaban()
    {
        Http::fake(function () {
            throw new \Exception('timeout');
        });
        $this->aturGateway();
        $c = Complaint::factory()->create(['email' => null, 'whatsapp' => '081234567890']);

        $this->post("/admin/complaints/{$c->id}/reply", ['jawaban' => 'Jawaban saat timeout.'])->assertRedirect();

        $this->assertSame('dijawab', $c->fresh()->status);
    }

    public function test_jawaban_kurang_dari_5_karakter_ditolak()
    {
        $c = Complaint::factory()->create();
        $this->post("/admin/complaints/{$c->id}/reply", ['jawaban' => 'ya'])->assertSessionHasErrors('jawaban');
        $this->assertSame('menunggu', $c->fresh()->status);
    }

    public function test_hapus()
    {
        $c = Complaint::factory()->create();
        $this->delete('/admin/complaints/' . $c->id)->assertRedirect(route('admin.complaints.index'));
        $this->assertDatabaseMissing('complaints', ['id' => $c->id]);
        $this->delete('/admin/complaints/99999')->assertNotFound();
    }

    public function test_role_perizinan_ditolak()
    {
        $this->loginSebagai('perizinan');
        $c = Complaint::factory()->create();
        $this->post("/admin/complaints/{$c->id}/reply", ['jawaban' => 'Tidak boleh.'])->assertRedirect(route('admin.dashboard'));
        $this->assertSame('menunggu', $c->fresh()->status);
    }

    public function test_balas_via_fonnte_memakai_header_authorization()
    {
        SiteSetting::factory()->create(['key' => 'wa_gateway_url', 'value' => 'https://api.fonnte.com/send']);
        SiteSetting::factory()->create(['key' => 'wa_gateway_api_key', 'value' => 'tokenfonnte']);
        Http::fake(['api.fonnte.com/*' => Http::response(['status' => true, 'detail' => 'success! message in queue'], 200)]);
        $c = Complaint::factory()->create(['email' => null, 'whatsapp' => '081234567890']);

        $this->post("/admin/complaints/{$c->id}/reply", ['jawaban' => 'Jawaban via Fonnte.'])->assertRedirect();

        Http::assertSent(function ($request) {
            return $request->hasHeader('Authorization', 'tokenfonnte')
                && $request['target'] === '6281234567890'
                && strpos($request['message'], 'Jawaban via Fonnte.') !== false;
        });
        $this->assertSame('dijawab', $c->fresh()->status);
    }

    public function test_fonnte_status_false_dicatat_sebagai_gagal()
    {
        SiteSetting::factory()->create(['key' => 'wa_gateway_url', 'value' => 'https://api.fonnte.com/send']);
        SiteSetting::factory()->create(['key' => 'wa_gateway_api_key', 'value' => 'salah']);
        Http::fake(['api.fonnte.com/*' => Http::response(['status' => false, 'reason' => 'invalid token'], 200)]);
        $c = Complaint::factory()->create(['email' => null, 'whatsapp' => '081234567890']);

        $this->post("/admin/complaints/{$c->id}/reply", ['jawaban' => 'Jawaban token salah.'])->assertRedirect();

        $this->assertStringContainsString('invalid token', $c->fresh()->notifikasi_status);
    }
}
