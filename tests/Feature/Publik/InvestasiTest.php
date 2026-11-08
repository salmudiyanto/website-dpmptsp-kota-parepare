<?php

namespace Tests\Feature\Publik;

use App\Models\InvestmentProject;
use Tests\TestCase;

class InvestasiTest extends TestCase
{
    public function test_kosong_menampilkan_pesan_tanpa_kartu_dummy()
    {
        $this->get('/investasi')
            ->assertOk()
            ->assertSee('Belum ada data peluang investasi.')
            ->assertDontSee('Undefined');
    }

    public function test_hanya_proyek_aktif_tampil()
    {
        InvestmentProject::factory()->create(['judul' => 'ProyekAktifXyz', 'slug' => 'aktif-xyz', 'tampil_di_peta' => false]);
        InvestmentProject::factory()->nonaktif()->create(['judul' => 'ProyekMatiXyz', 'slug' => 'mati-xyz', 'tampil_di_peta' => false]);

        $this->get('/investasi')
            ->assertSee('ProyekAktifXyz')
            ->assertDontSee('ProyekMatiXyz')
            ->assertDontSee('Belum ada data peluang investasi.');
    }

    public function test_detail_slug_ada()
    {
        InvestmentProject::factory()->create(['judul' => 'DetailXyz', 'slug' => 'detail-xyz']);
        $this->get('/investasi/detail-xyz')->assertOk()->assertSee('DetailXyz');
    }

    public function test_detail_slug_tidak_ada_404()
    {
        $this->get('/investasi/tidak-ada')->assertNotFound();
    }

    public function test_slug_dummy_dari_config_404()
    {
        foreach (config('landing.peluang_investasi', config('landing.investasi', [])) as $item) {
            if (!empty($item['slug'])) {
                $this->get('/investasi/' . $item['slug'])->assertNotFound();
            }
        }
        $this->get('/investasi/kawasan-industri-pergudangan')->assertNotFound();
    }
}
