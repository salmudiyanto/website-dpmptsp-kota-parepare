<?php

namespace Tests\Feature\Publik;

use App\Models\InvestmentProject;
use Tests\TestCase;

class PetaPotensiTest extends TestCase
{
    private $halaman = ['/', '/investasi'];

    private function namaDummy()
    {
        return ['Kawasan Industri & Logistik Terpadu', 'Waterfront Tourism Mattirotasi', 'Cold Storage Perikanan Cappa Ujung'];
    }

    public function test_database_kosong_hanya_titik_kantor_tanpa_proyek_dummy()
    {
        foreach ($this->halaman as $url) {
            $respons = $this->get($url)->assertOk()->assertSee('Mall Pelayanan Publik (MPP)', false);
            foreach ($this->namaDummy() as $nama) {
                $respons->assertDontSee(htmlspecialchars($nama, ENT_QUOTES), false);
                $respons->assertDontSee($nama, false);
            }
        }
    }

    public function test_proyek_database_tampil_bersama_titik_kantor()
    {
        InvestmentProject::factory()->create(['judul' => 'ProyekPetaXyz', 'tampil_di_peta' => true, 'is_active' => true, 'lat' => -4.02, 'lng' => 119.63]);

        foreach ($this->halaman as $url) {
            $this->get($url)->assertOk()->assertSee('ProyekPetaXyz', false)->assertSee('Mall Pelayanan Publik (MPP)', false);
        }
    }

    public function test_proyek_nonaktif_disembunyikan_atau_tanpa_koordinat_tidak_tampil_di_peta()
    {
        InvestmentProject::factory()->create(['judul' => 'ProyekNonaktifXyz', 'tampil_di_peta' => true, 'is_active' => false, 'lat' => -4.02, 'lng' => 119.63]);
        InvestmentProject::factory()->create(['judul' => 'ProyekTersembunyiXyz', 'tampil_di_peta' => false, 'is_active' => true, 'lat' => -4.02, 'lng' => 119.63]);
        InvestmentProject::factory()->tanpaKoordinat()->create(['judul' => 'ProyekTanpaKoordXyz', 'tampil_di_peta' => true, 'is_active' => true]);

        // Beranda tidak memuat daftar proyek lain selain peta, sehingga cocok untuk diuji
        $this->get('/')->assertOk()
            ->assertDontSee('ProyekNonaktifXyz', false)
            ->assertDontSee('ProyekTersembunyiXyz', false)
            ->assertDontSee('ProyekTanpaKoordXyz', false);
    }
}
