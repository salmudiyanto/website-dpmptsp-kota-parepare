<?php

namespace Tests\Feature\Admin;

use App\Models\NewsletterSubscriber;
use Tests\TestCase;

class SubscriberTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->loginSebagai('superadmin');
    }

    public function test_index_kosong_dan_berisi()
    {
        $this->get('/admin/subscribers')->assertOk()->assertSee('Belum ada email pendaftar');
        NewsletterSubscriber::factory()->create(['email' => 'tampil@example.com']);
        $this->get('/admin/subscribers')->assertSee('tampil@example.com');
    }

    public function test_hapus()
    {
        $s = NewsletterSubscriber::factory()->create();
        $this->delete('/admin/subscribers/' . $s->id)->assertRedirect();
        $this->assertDatabaseMissing('newsletter_subscribers', ['id' => $s->id]);
        $this->delete('/admin/subscribers/99999')->assertNotFound();
    }
}
