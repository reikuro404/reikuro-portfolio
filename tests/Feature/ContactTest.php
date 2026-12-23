<?php

namespace Tests\Feature;

use Tests\TestCase;

class ContactTest extends TestCase
{
    protected function tearDown(): void
    {
        @unlink(storage_path('app/enquiries.jsonl'));
        parent::tearDown();
    }

    public function test_valid_enquiry_is_stored(): void
    {
        $this->postJson('/contact', ['name' => 'A', 'email' => 'a@b.co', 'project' => 'Hi'])->assertOk();
        $this->assertStringContainsString('a@b.co', file_get_contents(storage_path('app/enquiries.jsonl')));
    }

    public function test_invalid_enquiry_is_rejected(): void
    {
        $this->postJson('/contact', ['name' => 'A'])->assertStatus(422);
    }

    public function test_enquiries_page_needs_the_password(): void
    {
        config(['app.admin_password' => 'secret']);
        $this->get('/admin/enquiries')->assertStatus(401);
        $this->get('/admin/enquiries', ['Authorization' => 'Basic ' . base64_encode('x:secret')])->assertOk();
    }

    public function test_unknown_url_is_404(): void
    {
        $this->get('/wp-admin')->assertNotFound();
    }

    public function test_contact_page_renders_the_form(): void
    {
        $this->get('/contact')->assertOk()->assertSee('name="email"', false)->assertSee('Send enquiry');
    }

    public function test_honeypot_submissions_are_dropped(): void
    {
        $this->postJson('/contact', ['name' => 'Bot', 'email' => 'bot@spam.co', 'project' => 'Buy now', 'website' => 'http://spam'])->assertOk();
        $this->assertFileDoesNotExist(storage_path('app/enquiries.jsonl'));
    }

    public function test_every_menu_link_is_its_own_page(): void
    {
        foreach (['/projects', '/services', '/my-story', '/contact', '/legal'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->get('/about')->assertRedirect('/my-story');
        $this->get('/my-story')->assertSee('Reikuro404 · DevGlim');
    }
}
