<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ShadcnUiTemplateIntegrationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that the home page renders with shadcn/ui theme variables
     */
    public function test_home_page_renders_with_shadcn_ui_theme_variables()
    {
        $response = $this->get('/');
        
        $response->assertStatus(200);
        
        // Check for theme variables (these are the actual CSS classes that get rendered)
        $response->assertSee('bg-background');
        $response->assertSee('text-foreground');
        $response->assertSee('text-muted-foreground');
        $response->assertSee('bg-primary');
        $response->assertSee('text-primary-foreground');
    }

    /**
     * Test that the complaint form renders with shadcn/ui theme variables
     */
    public function test_complaint_form_renders_with_shadcn_ui_theme_variables()
    {
        $response = $this->get('/klacht/indienen');
        
        $response->assertStatus(200);
        
        // Check for shadcn/ui theme variables
        $response->assertSee('bg-background');
        $response->assertSee('text-foreground');
        $response->assertSee('text-muted-foreground');
        $response->assertSee('border-input');
    }

    /**
     * Test that the admin login page renders with shadcn/ui theme variables
     */
    public function test_admin_login_renders_with_shadcn_ui_theme_variables()
    {
        $response = $this->get('/admin/login');
        
        $response->assertStatus(200);
        
        // Check for shadcn/ui theme variables
        $response->assertSee('bg-background');
        $response->assertSee('text-foreground');
        $response->assertSee('text-muted-foreground');
        $response->assertSee('bg-primary');
        $response->assertSee('text-primary-foreground');
    }

    /**
     * Test that the privacy page renders with shadcn/ui theme variables
     */
    public function test_privacy_page_renders_with_shadcn_ui_theme_variables()
    {
        $response = $this->get('/privacy');
        
        $response->assertStatus(200);
        
        // Check for shadcn/ui theme variables
        $response->assertSee('bg-background');
        $response->assertSee('text-foreground');
        $response->assertSee('text-muted-foreground');
        $response->assertSee('border-border');
    }

    /**
     * Test that pages render successfully (basic smoke test)
     */
    public function test_all_main_pages_render_successfully()
    {
        // Test main pages render without errors
        $this->get('/')->assertStatus(200);
        $this->get('/privacy')->assertStatus(200);
        $this->get('/admin/login')->assertStatus(200);
        
        // Test that pages contain expected content
        $this->get('/')->assertSee('Gemeente Klachtensysteem');
        $this->get('/privacy')->assertSee('Privacyverklaring');
        $this->get('/admin/login')->assertSee('Beheerder Inloggen');
    }
}