<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FrontendTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }
    public function test_home_page_returns_200(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
    }

    public function test_about_page_returns_200(): void
    {
        $response = $this->get('/about');
        $response->assertStatus(200);
    }

    public function test_services_page_returns_200(): void
    {
        $response = $this->get('/services');
        $response->assertStatus(200);
    }

    public function test_solutions_page_returns_200(): void
    {
        $response = $this->get('/solutions');
        $response->assertStatus(200);
    }

    public function test_clients_page_returns_200(): void
    {
        $response = $this->get('/clients');
        $response->assertStatus(200);
    }

    public function test_partners_page_returns_200(): void
    {
        $response = $this->get('/partners');
        $response->assertStatus(200);
    }

    public function test_blog_page_returns_200(): void
    {
        $response = $this->get('/blog');
        $response->assertStatus(200);
    }

    public function test_contact_page_returns_200(): void
    {
        $response = $this->get('/contact');
        $response->assertStatus(200);
    }

    public function test_404_page(): void
    {
        $response = $this->get('/non-existent-page');
        $response->assertStatus(404);
    }

    public function test_home_page_has_ar_locale(): void
    {
        $response = $this->get('/?lang=ar');
        $response->assertStatus(200);
        $response->assertSee('بحر التكنولوجيا');
    }

    public function test_language_switch(): void
    {
        $response = $this->get('/?lang=en');
        $response->assertStatus(200);
        $response->assertSee('Bahr Altechnology');
    }
}
