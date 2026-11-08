<?php

namespace Tests\Feature\Api;

use App\Models\InvestmentProject;
use App\Models\Opd;
use App\Models\PermitRequirement;
use App\Models\PermitType;
use Tests\TestCase;

class ApiPublikTest extends TestCase
{
    public function test_persyaratan_kosong_mengembalikan_array_kosong()
    {
        $this->getJson('/api/persyaratan')->assertOk()->assertExactJson([]);
    }

    public function test_persyaratan_hanya_izin_aktif_dengan_syarat_dan_nama_opd()
    {
        $opd = Opd::factory()->create(['nama_dinas' => 'Dinas API Xyz']);
        $izin = PermitType::factory()->create(['nama' => 'IzinApiAktif', 'opd_id' => $opd->id]);
        PermitRequirement::factory()->create(['permit_type_id' => $izin->id, 'nama_syarat' => 'Syarat satu']);
        PermitType::factory()->nonaktif()->create(['nama' => 'IzinApiMati', 'opd_id' => $opd->id]);

        $response = $this->getJson('/api/persyaratan')->assertOk();
        $response->assertJsonCount(1);
        $response->assertJsonFragment(['nama' => 'IzinApiAktif', 'nama_opd' => 'Dinas API Xyz']);
        $response->assertJsonPath('0.requirements.0.nama_syarat', 'Syarat satu');
        $this->assertStringNotContainsString('IzinApiMati', $response->getContent());
    }

    public function test_peta_potensi_kosong_tetap_punya_struktur()
    {
        $this->getJson('/api/peta-potensi')
            ->assertOk()
            ->assertJsonStructure(['center', 'zoom', 'titik'])
            ->assertJson(['titik' => []]);
    }

    public function test_peta_potensi_hanya_proyek_dengan_koordinat_dan_aktif()
    {
        InvestmentProject::factory()->create(['judul' => 'PetaAdaXyz']);
        InvestmentProject::factory()->tanpaKoordinat()->create(['judul' => 'PetaTanpaKoordinatXyz']);
        InvestmentProject::factory()->nonaktif()->create(['judul' => 'PetaMatiXyz']);
        InvestmentProject::factory()->create(['judul' => 'PetaDisembunyikanXyz', 'tampil_di_peta' => false]);

        $response = $this->getJson('/api/peta-potensi')->assertOk();
        $response->assertJsonCount(1, 'titik');
        $response->assertJsonFragment(['judul' => 'PetaAdaXyz']);
    }
}
