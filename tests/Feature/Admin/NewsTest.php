<?php

namespace Tests\Feature\Admin;

use App\Models\NewsArticle;

class NewsTest extends CrudAdminTestCase
{
    protected function url()
    {
        return '/admin/news';
    }

    protected function modelClass()
    {
        return NewsArticle::class;
    }

    protected function tabel()
    {
        return 'news_articles';
    }

    protected function kolomJudul()
    {
        return 'judul';
    }

    protected function role()
    {
        return 'superadmin';
    }

    protected function punyaIsActive()
    {
        return false;
    }

    protected function fieldWajib()
    {
        return ['judul', 'kategori', 'ringkasan', 'konten', 'gambar', 'status'];
    }

    protected function dataValid()
    {
        return [
            'judul' => 'Berita Uji',
            'kategori' => 'Berita',
            'ringkasan' => 'Ringkas',
            'konten' => 'Isi berita',
            'gambar' => 'images/uji.jpg',
            'status' => 'published',
            'slug' => 'berita-uji',
            'penulis' => 'Humas',
            'published_at' => '2026-01-01 10:00:00',
        ];
    }

    protected function dataUpdate($item)
    {
        return array_merge($this->dataValid(), ['slug' => $item->slug]);
    }

    public function test_status_hanya_draft_atau_published()
    {
        $this->post($this->url(), array_merge($this->dataValid(), ['status' => 'lainnya']))->assertSessionHasErrors('status');
    }

    public function test_slug_harus_unik()
    {
        $this->bikin(['slug' => 'berita-uji']);
        $this->post($this->url(), array_merge($this->dataValid(), ['slug' => 'berita-uji']))->assertSessionHasErrors('slug');
    }

    public function test_berita_draft_tidak_tampil_di_publik()
    {
        $this->post($this->url(), array_merge($this->dataValid(), ['judul' => 'BeritaDraftXyz', 'status' => 'draft', 'slug' => 'berita-draft-xyz']));
        $this->get('/berita')->assertDontSee('BeritaDraftXyz');
    }
}
