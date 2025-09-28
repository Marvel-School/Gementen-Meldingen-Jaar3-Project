<?php

namespace Tests\Feature;

use App\Models\Klacht;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccessibilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_has_proper_html_structure()
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        
        // Check for proper HTML5 semantic elements
        $response->assertSee('<main', false);
        $response->assertSee('<nav', false);
        $response->assertSee('<footer', false);
        
        // Check for proper heading hierarchy
        $response->assertSee('<h1', false);
        
        // Check for language attribute
        $response->assertSee('lang="nl"', false);
    }

    public function test_klacht_form_has_proper_labels_and_accessibility()
    {
        $response = $this->get('/klacht/indienen');

        $response->assertStatus(200);
        
        // Check for proper form labels
        $response->assertSee('<label for="naam"', false);
        $response->assertSee('<label for="email"', false);
        $response->assertSee('<label for="categorie"', false);
        $response->assertSee('<label for="beschrijving"', false);
        
        // Check for required field indicators
        $response->assertSee('required', false);
        
        // Check for ARIA attributes
        $response->assertSee('aria-required="true"', false);
        
        // Check for fieldset and legend for grouped form elements
        $response->assertSee('<fieldset', false);
        $response->assertSee('<legend', false);
    }

    public function test_form_validation_errors_are_accessible()
    {
        $response = $this->post('/klacht/indienen', []);

        $response->assertSessionHasErrors();
        
        // Follow redirect to see error messages
        $followResponse = $this->followRedirects($response);
        
        // Check for ARIA live region for errors
        $followResponse->assertSee('aria-live="polite"', false);
        
        // Check for error message association with form fields
        $followResponse->assertSee('aria-describedby', false);
        
        // Check for proper error styling classes
        $followResponse->assertSee('error', false);
    }

    public function test_images_have_alt_text()
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        
        // Check that all images have alt attributes
        $content = $response->getContent();
        
        // Find all img tags
        preg_match_all('/<img[^>]*>/', $content, $matches);
        
        foreach ($matches[0] as $imgTag) {
            // Each img tag should have an alt attribute
            $this->assertStringContainsString('alt=', $imgTag, 'Image missing alt attribute: ' . $imgTag);
        }
    }

    public function test_links_have_descriptive_text()
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        
        // Check for descriptive link text (no "click here" or "read more")
        $response->assertDontSee('klik hier');
        $response->assertDontSee('lees meer');
        $response->assertDontSee('hier');
        
        // Check for proper link structure
        $response->assertSee('<a href=', false);
    }

    public function test_color_contrast_classes_are_present()
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        
        // Check for high contrast color classes (assuming Tailwind CSS)
        $response->assertSee('text-gray-900', false); // Dark text
        $response->assertSee('bg-white', false); // Light background
        
        // Check for proper button contrast
        $response->assertSee('bg-blue-600', false); // Primary button color
    }

    public function test_focus_indicators_are_present()
    {
        $response = $this->get('/klacht/indienen');

        $response->assertStatus(200);
        
        // Check for focus styles in CSS classes
        $response->assertSee('focus:', false); // Tailwind focus utilities
        $response->assertSee('focus-visible:', false); // Modern focus indicators
    }

    public function test_skip_navigation_link_exists()
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        
        // Check for skip to main content link
        $response->assertSee('Ga naar hoofdinhoud');
        $response->assertSee('#main-content', false);
    }

    public function test_page_titles_are_descriptive()
    {
        $pages = [
            '/' => 'Gemeente Klachtensysteem',
            '/klacht/indienen' => 'Klacht indienen',
            '/privacy' => 'Privacyverklaring',
        ];

        foreach ($pages as $url => $expectedTitle) {
            $response = $this->get($url);
            $response->assertStatus(200);
            $response->assertSee("<title>{$expectedTitle}", false);
        }
    }

    public function test_form_has_proper_error_handling()
    {
        $response = $this->post('/klacht/indienen', [
            'naam' => '', // Invalid
            'email' => 'invalid-email', // Invalid
        ]);

        $response->assertSessionHasErrors(['naam', 'email']);
        
        $followResponse = $this->followRedirects($response);
        
        // Check that error messages are properly associated with form fields
        $followResponse->assertSee('aria-invalid="true"', false);
        $followResponse->assertSee('role="alert"', false);
    }

    public function test_admin_pages_have_proper_accessibility()
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get('/admin/dashboard');

        $response->assertStatus(200);
        
        // Check for proper table accessibility
        $response->assertSee('<table', false);
        $response->assertSee('<th scope="col"', false);
        $response->assertSee('<caption', false);
        
        // Check for proper navigation
        $response->assertSee('role="navigation"', false);
        
        // Check for breadcrumbs
        $response->assertSee('aria-label="breadcrumb"', false);
    }

    public function test_map_has_accessibility_features()
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get('/admin/kaart');

        $response->assertStatus(200);
        
        // Check for map accessibility
        $response->assertSee('role="application"', false);
        $response->assertSee('aria-label="Kaart met klachten"', false);
        
        // Check for keyboard navigation instructions
        $response->assertSee('Gebruik pijltjestoetsen om de kaart te navigeren');
    }

    public function test_responsive_design_meta_tags()
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        
        // Check for responsive viewport meta tag
        $response->assertSee('<meta name="viewport" content="width=device-width, initial-scale=1">', false);
        
        // Check for responsive CSS classes
        $response->assertSee('sm:', false); // Small screen classes
        $response->assertSee('md:', false); // Medium screen classes
        $response->assertSee('lg:', false); // Large screen classes
    }

    public function test_keyboard_navigation_attributes()
    {
        $response = $this->get('/klacht/indienen');

        $response->assertStatus(200);
        
        // Check for proper tabindex usage
        $response->assertDontSee('tabindex="1"', false); // Avoid positive tabindex
        $response->assertDontSee('tabindex="2"', false);
        
        // Check for keyboard event handlers
        $response->assertSee('onkeydown', false);
        $response->assertSee('onkeyup', false);
    }

    public function test_aria_landmarks_are_present()
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        
        // Check for ARIA landmarks
        $response->assertSee('role="banner"', false); // Header
        $response->assertSee('role="main"', false); // Main content
        $response->assertSee('role="contentinfo"', false); // Footer
        $response->assertSee('role="navigation"', false); // Navigation
    }

    public function test_form_instructions_are_clear()
    {
        $response = $this->get('/klacht/indienen');

        $response->assertStatus(200);
        
        // Check for form instructions
        $response->assertSee('Vul alle verplichte velden in');
        $response->assertSee('Maximaal 3 foto\'s');
        $response->assertSee('Maximaal 5MB per foto');
        
        // Check for field format instructions
        $response->assertSee('Bijvoorbeeld: jan@example.com');
    }

    public function test_error_messages_are_descriptive()
    {
        $response = $this->post('/klacht/indienen', [
            'naam' => '',
            'email' => 'invalid',
            'beschrijving' => str_repeat('a', 501),
        ]);

        $response->assertSessionHasErrors();
        
        $followResponse = $this->followRedirects($response);
        
        // Check for descriptive error messages
        $followResponse->assertSee('Naam is verplicht');
        $followResponse->assertSee('E-mailadres moet een geldig e-mailadres zijn');
        $followResponse->assertSee('Beschrijving mag maximaal 500 karakters bevatten');
    }

    public function test_loading_states_are_accessible()
    {
        $response = $this->get('/klacht/indienen');

        $response->assertStatus(200);
        
        // Check for loading indicators
        $response->assertSee('aria-live="polite"', false);
        $response->assertSee('aria-busy="false"', false);
        
        // Check for loading text
        $response->assertSee('Bezig met laden...');
    }

    public function test_mobile_touch_targets_are_adequate()
    {
        $response = $this->get('/klacht/indienen');

        $response->assertStatus(200);
        
        // Check for adequate touch target sizes (44px minimum)
        $response->assertSee('min-h-11', false); // 44px minimum height
        $response->assertSee('min-w-11', false); // 44px minimum width
        
        // Check for proper spacing between touch targets
        $response->assertSee('space-y-4', false);
        $response->assertSee('gap-4', false);
    }

    public function test_content_is_readable_without_css()
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        
        // Check that content structure makes sense without CSS
        $content = strip_tags($response->getContent());
        
        // Should contain meaningful text
        $this->assertStringContainsString('Gemeente Klachtensysteem', $content);
        $this->assertStringContainsString('Meld een probleem', $content);
    }
}