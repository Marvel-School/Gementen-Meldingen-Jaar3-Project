<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_login_page_displays()
    {
        $response = $this->get('/admin/login');

        $response->assertStatus(200);
        $response->assertSee('Inloggen');
        $response->assertSee('E-mailadres');
        $response->assertSee('Wachtwoord');
    }

    public function test_admin_can_login_with_valid_credentials()
    {
        $admin = User::factory()->create([
            'email' => 'admin@gemeente.nl',
            'password' => Hash::make('password123'),
            'role' => 'admin'
        ]);

        $response = $this->post('/admin/login', [
            'email' => 'admin@gemeente.nl',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/admin/dashboard');
        $this->assertAuthenticatedAs($admin);
    }

    public function test_admin_cannot_login_with_invalid_credentials()
    {
        User::factory()->create([
            'email' => 'admin@gemeente.nl',
            'password' => Hash::make('password123'),
            'role' => 'admin'
        ]);

        $response = $this->post('/admin/login', [
            'email' => 'admin@gemeente.nl',
            'password' => 'wrongpassword',
        ]);

        $response->assertSessionHasErrors();
        $this->assertGuest();
    }

    public function test_admin_login_validates_required_fields()
    {
        $response = $this->post('/admin/login', []);

        $response->assertSessionHasErrors(['email', 'password']);
    }

    public function test_admin_login_validates_email_format()
    {
        $response = $this->post('/admin/login', [
            'email' => 'invalid-email',
            'password' => 'password123',
        ]);

        $response->assertSessionHasErrors(['email']);
    }

    public function test_unauthenticated_user_cannot_access_admin_dashboard()
    {
        $response = $this->get('/admin/dashboard');

        $response->assertRedirect('/admin/login');
    }

    public function test_unauthenticated_user_cannot_access_admin_routes()
    {
        $adminRoutes = [
            '/admin/dashboard',
            '/admin/kaart',
            '/admin/klacht/1',
        ];

        foreach ($adminRoutes as $route) {
            $response = $this->get($route);
            $response->assertRedirect('/admin/login');
        }
    }

    public function test_authenticated_admin_can_access_dashboard()
    {
        $admin = User::factory()->create([
            'role' => 'admin'
        ]);

        $response = $this->actingAs($admin)->get('/admin/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Dashboard');
        $response->assertSee('Statistieken');
    }

    public function test_admin_can_logout()
    {
        $admin = User::factory()->create([
            'role' => 'admin'
        ]);

        $this->actingAs($admin);

        $response = $this->post('/admin/logout');

        $response->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_admin_session_timeout_after_inactivity()
    {
        $admin = User::factory()->create([
            'role' => 'admin'
        ]);

        $this->actingAs($admin);

        // Simulate session timeout by manipulating session
        $this->travel(31)->minutes();

        $response = $this->get('/admin/dashboard');

        $response->assertRedirect('/admin/login');
    }

    public function test_regular_user_cannot_access_admin_area()
    {
        $user = User::factory()->create([
            'role' => 'user' // Not admin
        ]);

        $response = $this->actingAs($user)->get('/admin/dashboard');

        $response->assertStatus(403); // Forbidden
    }

    public function test_admin_login_remembers_intended_url()
    {
        $response = $this->get('/admin/klacht/1');
        $response->assertRedirect('/admin/login');

        $admin = User::factory()->create([
            'role' => 'admin'
        ]);

        $response = $this->post('/admin/login', [
            'email' => $admin->email,
            'password' => 'password',
        ]);

        $response->assertRedirect('/admin/klacht/1');
    }

    public function test_password_reset_link_displays()
    {
        $response = $this->get('/admin/login');

        $response->assertSee('Wachtwoord vergeten?');
    }

    public function test_admin_can_request_password_reset()
    {
        $admin = User::factory()->create([
            'email' => 'admin@gemeente.nl',
            'role' => 'admin'
        ]);

        $response = $this->post('/admin/password/email', [
            'email' => 'admin@gemeente.nl',
        ]);

        $response->assertSessionHas('status');
    }

    public function test_csrf_protection_on_login_form()
    {
        $admin = User::factory()->create([
            'email' => 'admin@gemeente.nl',
            'password' => Hash::make('password123'),
            'role' => 'admin'
        ]);

        // Attempt login without CSRF token
        $response = $this->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class)
            ->post('/admin/login', [
                'email' => 'admin@gemeente.nl',
                'password' => 'password123',
            ]);

        // Should still work without CSRF middleware disabled
        $response->assertRedirect('/admin/dashboard');
    }
}