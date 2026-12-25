<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['app.key' => 'base64:'.base64_encode(random_bytes(32))]);
    }

    public function test_guest_is_redirected_to_login_when_accessing_admin_routes(): void
    {
        $this->get('/admin/inquiries')->assertRedirect('/login');
        $this->get('/admin/admission-paths')->assertRedirect('/login');
    }

    public function test_login_page_renders_without_hardcoded_credentials_or_registration_link(): void
    {
        $response = $this->get('/login');

        $response->assertOk();
        $response->assertSee('Masuk Admin Admisi');
        $response->assertSee('Nova Institut Technology');
        $response->assertDontSee('NovaAdmisi2026!');
        $response->assertDontSee('admin.admisi@novatech.ac.id');
        $response->assertDontSee('/register');
    }

    public function test_admin_seeded_from_config_can_login_access_admin_and_logout(): void
    {
        config([
            'pmb.admin.name' => 'Admin Admisi',
            'pmb.admin.email' => 'admin@example.com',
            'pmb.admin.password' => 'strong-test-pass',
        ]);

        $this->seed(AdminSeeder::class);

        $loginResponse = $this->post('/login', [
            'email' => 'admin@example.com',
            'password' => 'strong-test-pass',
        ]);

        $loginResponse->assertRedirect('/admin/inquiries');
        $this->assertAuthenticated();

        $this->get('/admin/inquiries')->assertOk()->assertSee('Data Peminat');
        $this->get('/admin/admission-paths')->assertOk()->assertSee('Jalur Seleksi');
        $this->get('/login')->assertRedirect('/admin/inquiries');

        $logoutResponse = $this->post('/logout');
        $logoutResponse->assertRedirect('/login');
        $logoutResponse->assertSessionHas('status');
        $this->assertGuest();

        $this->get('/admin/inquiries')->assertRedirect('/login');
    }

    public function test_invalid_login_is_rejected_and_preserves_email(): void
    {
        User::factory()->create([
            'email' => 'admin@example.com',
            'password' => 'correct-password',
        ]);

        $response = $this->from('/login')->post('/login', [
            'email' => 'admin@example.com',
            'password' => 'wrong-password',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $response->assertSessionHasInput('email', 'admin@example.com');
        $this->assertGuest();
    }

    public function test_empty_login_fails_validation_with_errors(): void
    {
        $response = $this->from('/login')->post('/login', [
            'email' => '',
            'password' => '',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors(['email', 'password']);
        $this->assertGuest();
    }

    public function test_sixth_login_attempt_within_one_minute_is_throttled(): void
    {
        $payload = [
            'email' => 'admin@example.com',
            'password' => 'wrong-password',
        ];

        for ($i = 0; $i < 5; $i++) {
            $this->from('/login')->post('/login', $payload)->assertRedirect('/login');
        }

        $this->post('/login', $payload)->assertStatus(429);
    }
}
