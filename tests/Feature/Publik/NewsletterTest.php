<?php

namespace Tests\Feature\Publik;

use App\Models\NewsletterSubscriber;
use Tests\TestCase;

class NewsletterTest extends TestCase
{
    public function test_email_baru_tersimpan_dan_redirect_back()
    {
        $this->from('/')->post('/newsletter/subscribe', ['email' => 'baru@example.com'])
            ->assertRedirect('/')
            ->assertSessionHas('success');
        $this->assertDatabaseHas('newsletter_subscribers', ['email' => 'baru@example.com', 'is_active' => 1]);
    }

    public function test_email_sama_dua_kali_tidak_dobel()
    {
        $this->post('/newsletter/subscribe', ['email' => 'sama@example.com']);
        $this->post('/newsletter/subscribe', ['email' => 'sama@example.com']);
        $this->assertSame(1, NewsletterSubscriber::count());
    }

    public function test_email_tidak_valid_ditolak()
    {
        $this->post('/newsletter/subscribe', ['email' => 'salah'])->assertSessionHasErrors('email');
        $this->assertSame(0, NewsletterSubscriber::count());
    }

    public function test_request_json_mengembalikan_json_sukses()
    {
        $this->postJson('/newsletter/subscribe', ['email' => 'json@example.com'])
            ->assertOk()
            ->assertJson(['success' => true]);
    }
}
