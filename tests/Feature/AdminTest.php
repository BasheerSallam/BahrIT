<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_admin_login_page_returns_200(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
    }

    public function test_admin_dashboard_requires_auth(): void
    {
        $response = $this->get('/admin');
        $response->assertStatus(302);
        $response->assertRedirect('/login');
    }

    public function test_admin_can_login(): void
    {
        $user = User::first();
        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);
        $response->assertStatus(302);
        $this->assertAuthenticated();
    }

    public function test_admin_dashboard_accessible_when_logged_in(): void
    {
        $user = User::first();
        $this->actingAs($user);
        $response = $this->get('/admin');
        $response->assertStatus(200);
    }

    public function test_admin_services_index(): void
    {
        $user = User::first();
        $this->actingAs($user);
        $response = $this->get('/admin/services');
        $response->assertStatus(200);
    }

    public function test_admin_clients_index(): void
    {
        $user = User::first();
        $this->actingAs($user);
        $response = $this->get('/admin/clients');
        $response->assertStatus(200);
    }

    public function test_admin_partners_index(): void
    {
        $user = User::first();
        $this->actingAs($user);
        $response = $this->get('/admin/partners');
        $response->assertStatus(200);
    }

    public function test_admin_messages_index(): void
    {
        $user = User::first();
        $this->actingAs($user);
        $response = $this->get('/admin/messages');
        $response->assertStatus(200);
    }

    public function test_admin_settings_index(): void
    {
        $user = User::first();
        $this->actingAs($user);
        $response = $this->get('/admin/settings');
        $response->assertStatus(200);
    }
}
