<?php

namespace Tests\Feature\Publik;

use App\Models\InvestmentProject;
use App\Models\SiteSetting;
use Tests\TestCase;

class PetaPotensiTest extends TestCase
{
    private $halaman = ['/home', '/investasi'];

    private function namaDummy()
    {
        return ['Kawasan Industri & Logistik Terpadu', 'Waterfront Tourism Mattirotasi', 'Cold Storage Perikanan Cappa Ujung'];
    }

    private function isiKoordinatKantor($lat = '-4.0104', $lng = '119.6251')
    {
        SiteSetting::updateOrCreate(['key' => 'instansi_koordinat'], [
            'group' => 'general', 'type' => 'json', 'label' => 'Koordinat',
            'value' => json_encode(['lat' => $lat, 'lng' => $lng]),
        ]);
        SiteSetting::updateOrCreate(['key' => 'instansi_nama'], [
            'group' => 'general', 'type' => 'text', 'label' => 'Nama', 'value' => 'DinasUjiXyz',
        ]);
    }

    public function test_database_kosong_tanpa_titik_kantor_dan_tanpa_proyek_dummy()
    {
        foreach ($this->halaman as $url) {
            $respons = $this->get($url)->assertOk()
                ->assertDontSee('kantor-dpmptsp', false)
                ->assertDontSee('-4.0104', false)
                ->assertSee('Belum ada data titik pada peta potensi.');
            foreach ($this->namaDummy() as $nama) {
                $respons->assertDontSee(htmlspecialchars($nama, ENT_QUOTES), false);
                $respons->assertDontSee($nama, false);
            }
        }
    }

    public function test_titik_kantor_dari_koordinat_settings()
    {
        $this->isiKoordinatKantor('-4.5555', '119.7777');

        foreach ($this->halaman as $url) {
            $this->get($url)->assertOk()
                ->assertSee('Kantor DinasUjiXyz', false)
                ->assertSee('-4.5555', false)
                ->assertSee('119.7777', false)
                ->assertDontSee('-4.0104', false);
        }
    }

    public function test_proyek_database_tampil_bersama_titik_kantor()
    {
        $this->isiKoordinatKantor();
        InvestmentProject::factory()->create(['judul' => 'ProyekPetaXyz', 'tampil_di_peta' => true, 'is_active' => true, 'lat' => -4.02, 'lng' => 119.63]);

        foreach ($this->halaman as $url) {
            $this->get($url)->assertOk()->assertSee('ProyekPetaXyz', false)->assertSee('Kantor DinasUjiXyz', false);
        }
    }

    public function test_api_peta_memakai_koordinat_settings_sebagai_pusat()
    {
        $this->getJson('/api/peta-potensi')->assertOk()->assertJson(['center' => null]);

        $this->isiKoordinatKantor('-4.5555', '119.7777');
        $this->getJson('/api/peta-potensi')->assertOk()->assertJson(['center' => [-4.5555, 119.7777]]);
    }

    public function test_proyek_nonaktif_disembunyikan_atau_tanpa_koordinat_tidak_tampil_di_peta()
    {
        InvestmentProject::factory()->create(['judul' => 'ProyekNonaktifXyz', 'tampil_di_peta' => true, 'is_active' => false, 'lat' => -4.02, 'lng' => 119.63]);
        InvestmentProject::factory()->create(['judul' => 'ProyekTersembunyiXyz', 'tampil_di_peta' => false, 'is_active' => true, 'lat' => -4.02, 'lng' => 119.63]);
        InvestmentProject::factory()->tanpaKoordinat()->create(['judul' => 'ProyekTanpaKoordXyz', 'tampil_di_peta' => true, 'is_active' => true]);

        // Beranda tidak memuat daftar proyek lain selain peta, sehingga cocok untuk diuji
        $this->get('/home')->assertOk()
            ->assertDontSee('ProyekNonaktifXyz', false)
            ->assertDontSee('ProyekTersembunyiXyz', false)
            ->assertDontSee('ProyekTanpaKoordXyz', false);
    }
}
