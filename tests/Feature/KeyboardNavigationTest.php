<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KeyboardNavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_skip_navigation_link_functionality()
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        
        // Check for skip navigation link
        $response->assertSee('Ga naar hoofdinhoud');
        $response->assertSee('href="#main-content"', false);
        
        // Check that the target element exists
        $response->assertSee('id="main-content"', false);
    }

    public function test_form_elements_have_proper_tab_order()
    {
        $response = $this->get('/klacht/indienen');

        $response->assertStatus(200);
        
        // Check that form elements don't have positive tabindex values
        $response->assertDontSee('tabindex="1"', false);
        $response->assertDontSee('tabindex="2"', false);
        $response->assertDontSee('tabindex="3"', false);
        
        // Check for logical tab order (no explicit tabindex means natural order)
        $content = $response->getContent();
        
        // Find all interactive elements
        preg_match_all('/<(input|button|select|textarea|a)[^>]*>/', $content, $matches);
        
        // Ensure no positive tabindex values are used
        foreach ($matches[0] as $element) {
            $this->assertStringNotContainsString('tabindex="1"', $element);
            $this->assertStringNotContainsString('tabindex="2"', $element);
        }
    }

    public function test_buttons_are_keyboard_accessible()
    {
        $response = $this->get('/klacht/indienen');

        $response->assertStatus(200);
        
        // Check for proper button elements (not divs with click handlers)
        $response->assertSee('<button', false);
        
        // Check for keyboard event handlers
        $response->assertSee('onkeydown', false);
        $response->assertSee('onkeyup', false);
        
        // Check for ARIA attributes on buttons
        $response->assertSee('role="button"', false);
    }

    public function test_links_are_keyboard_accessible()
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        
        // Check that all links are proper anchor elements
        $content = $response->getContent();
        
        // Find all elements with click handlers that aren't buttons or links
        preg_match_all('/<div[^>]*onclick[^>]*>/', $content, $matches);
        
        // Should not have clickable divs (accessibility anti-pattern)
        $this->assertEmpty($matches[0], 'Found clickable div elements that should be buttons or links');
    }

    public function test_dropdown_menus_support_keyboard_navigation()
    {
        $response = $this->get('/klacht/indienen');

        $response->assertStatus(200);
        
        // Check for ARIA attributes on dropdowns
        $response->assertSee('aria-haspopup', false);
        $response->assertSee('aria-expanded', false);
        
        // Check for keyboard event handlers on select elements
        $response->assertSee('<select', false);
    }

    public function test_modal_dialogs_trap_focus()
    {
        $response = $this->get('/klacht/indienen');

        $response->assertStatus(200);
        
        // Check for modal dialog attributes
        $response->assertSee('role="dialog"', false);
        $response->assertSee('aria-modal="true"', false);
        $response->assertSee('aria-labelledby', false);
        
        // Check for focus trap implementation
        $response->assertSee('focus-trap', false);
    }

    public function test_admin_dashboard_keyboard_navigation()
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get('/admin/dashboard');

        $response->assertStatus(200);
        
        // Check for keyboard accessible table navigation
        $response->assertSee('<table', false);
        $response->assertSee('tabindex="0"', false); // Make table focusable
        
        // Check for keyboard accessible action buttons
        $response->assertSee('role="button"', false);
        
        // Check for proper heading structure for screen readers
        $response->assertSee('<h1', false);
        $response->assertSee('<h2', false);
    }

    public function test_map_keyboard_accessibility()
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get('/admin/kaart');

        $response->assertStatus(200);
        
        // Check for keyboard accessible map
        $response->assertSee('tabindex="0"', false); // Make map focusable
        $response->assertSee('role="application"', false);
        $response->assertSee('aria-label', false);
        
        // Check for keyboard navigation instructions
        $response->assertSee('Gebruik pijltjestoetsen');
        $response->assertSee('Enter om te selecteren');
        $response->assertSee('Escape om te sluiten');
    }

    public function test_form_validation_errors_are_keyboard_accessible()
    {
        $response = $this->post('/klacht/indienen', []);

        $response->assertSessionHasErrors();
        
        $followResponse = $this->followRedirects($response);
        
        // Check that error messages are focusable
        $followResponse->assertSee('tabindex="-1"', false); // Programmatically focusable
        $followResponse->assertSee('role="alert"', false);
        
        // Check for proper error association
        $followResponse->assertSee('aria-describedby', false);
        $followResponse->assertSee('aria-invalid="true"', false);
    }

    public function test_search_functionality_keyboard_accessible()
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get('/admin/dashboard');

        $response->assertStatus(200);
        
        // Check for keyboard accessible search
        $response->assertSee('type="search"', false);
        $response->assertSee('role="search"', false);
        
        // Check for search button
        $response->assertSee('type="submit"', false);
        
        // Check for keyboard shortcuts
        $response->assertSee('accesskey', false);
    }

    public function test_navigation_menu_keyboard_support()
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        
        // Check for proper navigation structure
        $response->assertSee('<nav', false);
        $response->assertSee('role="navigation"', false);
        
        // Check for keyboard accessible menu items
        $response->assertSee('<ul', false);
        $response->assertSee('<li', false);
        
        // Check for ARIA attributes
        $response->assertSee('aria-label="Hoofdnavigatie"', false);
    }

    public function test_file_upload_keyboard_accessibility()
    {
        $response = $this->get('/klacht/indienen');

        $response->assertStatus(200);
        
        // Check for keyboard accessible file input
        $response->assertSee('type="file"', false);
        
        // Check for custom file upload button
        $response->assertSee('role="button"', false);
        $response->assertSee('tabindex="0"', false);
        
        // Check for keyboard event handlers
        $response->assertSee('onkeydown', false);
    }

    public function test_pagination_keyboard_accessibility()
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get('/admin/dashboard');

        $response->assertStatus(200);
        
        // Check for keyboard accessible pagination
        $response->assertSee('role="navigation"', false);
        $response->assertSee('aria-label="Paginering"', false);
        
        // Check for proper link structure
        $response->assertSee('rel="prev"', false);
        $response->assertSee('rel="next"', false);
        
        // Check for current page indication
        $response->assertSee('aria-current="page"', false);
    }

    public function test_focus_management_on_page_changes()
    {
        $response = $this->get('/klacht/indienen');

        $response->assertStatus(200);
        
        // Check for focus management scripts
        $response->assertSee('focus()', false);
        
        // Check for skip links after form submission
        $response->assertSee('aria-live="polite"', false);
    }

    public function test_keyboard_shortcuts_are_documented()
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        
        // Check for keyboard shortcut documentation
        $response->assertSee('Toetsenbordsnelkoppelingen');
        $response->assertSee('Alt + M voor hoofdmenu');
        $response->assertSee('Alt + S voor zoeken');
        
        // Check for accesskey attributes
        $response->assertSee('accesskey="m"', false);
        $response->assertSee('accesskey="s"', false);
    }

    public function test_custom_controls_have_proper_roles()
    {
        $response = $this->get('/klacht/indienen');

        $response->assertStatus(200);
        
        // Check for proper ARIA roles on custom controls
        $response->assertSee('role="button"', false);
        $response->assertSee('role="combobox"', false);
        $response->assertSee('role="listbox"', false);
        
        // Check for state attributes
        $response->assertSee('aria-pressed', false);
        $response->assertSee('aria-selected', false);
        $response->assertSee('aria-checked', false);
    }

    public function test_escape_key_functionality()
    {
        $response = $this->get('/klacht/indienen');

        $response->assertStatus(200);
        
        // Check for escape key handlers
        $response->assertSee('keyCode === 27', false); // Escape key
        $response->assertSee('key === "Escape"', false); // Modern approach
        
        // Check for modal close functionality
        $response->assertSee('closeModal', false);
        $response->assertSee('hideDropdown', false);
    }
}