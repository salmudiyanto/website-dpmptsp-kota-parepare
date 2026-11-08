<?php

namespace Tests\Feature\Admin;

use App\Models\Download;
use App\Models\NewsArticle;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    public function test_dashboard_kosong_menampilkan_pesan_belum_ada()
    {
        $this->loginSebagai('superadmin');
        $this->get('/admin/dashboard')->assertOk()->assertSee('Belum ada warta berita.')->assertSee('Belum ada dokumen unduhan.');
    }

    public function test_dashboard_menampilkan_data_ringkas()
    {
        $this->loginSebagai('superadmin');
        NewsArticle::factory()->create(['judul' => 'BeritaDashXyz']);
        Download::factory()->create(['judul' => 'DokDashXyz', 'unduh_count' => 7]);

        $this->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('BeritaDashXyz')
            ->assertSee('DokDashXyz');
    }
}
