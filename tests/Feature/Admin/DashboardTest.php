<?php

namespace Tests\Feature\Admin;

use App\Models\Download;
use App\Models\NewsArticle;
use App\Models\NewsletterSubscriber;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    public function test_dashboard_kosong_menampilkan_pesan_belum_ada()
    {
        $this->loginSebagai('superadmin');
        $this->get('/admin/dashboard')->assertOk()->assertSee('Belum ada warta berita.')->assertSee('Belum ada dokumen unduhan.');
    }

    public function test_dashboard_tidak_mengirim_latest_subscribers_dan_tetap_terbuka()
    {
        $this->loginSebagai('superadmin');
        NewsletterSubscriber::factory()->count(3)->create();

        $this->get('/admin/dashboard')
            ->assertOk()
            ->assertViewMissing('latestSubscribers')
            ->assertViewHas('stats', function ($stats) {
                return $stats['total_subscribers'] === 3;
            });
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
