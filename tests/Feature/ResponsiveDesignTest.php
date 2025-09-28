<?php

namespace Tests\Feature;

use App\Models\Klacht;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ResponsiveDesignTest extends TestCase
{
    use RefreshDatabase;

    public function test_mobile_navigation_menu_exists()
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        
        // Check for mobile menu toggle button
        $response->assertSee('menu-toggle', false);
        $response->assertSee('hamburger', false);
        
        // Check for mobile-specific CSS classes
        $response->assertSee('md:hidden', false); // Hidden on medium screens and up
        $response->assertSee('block md:hidden', false); // Visible only on mobile
    }

    public function test_responsive_grid_layouts()
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        
        // Check for responsive grid classes
        $response->assertSee('grid-cols-1', false); // Mobile: 1 column
        $response->assertSee('md:grid-cols-2', false); // Tablet: 2 columns
        $response->assertSee('lg:grid-cols-3', false); // Desktop: 3 columns
        
        // Check for responsive spacing
        $response->assertSee('px-4', false); // Mobile padding
        $response->assertSee('md:px-6', false); // Tablet padding
        $response->assertSee('lg:px-8', false); // Desktop padding
    }

    public function test_form_layout_is_responsive()
    {
        $response = $this->get('/klacht/indienen');

        $response->assertStatus(200);
        
        // Check for responsive form layout
        $response->assertSee('w-full', false); // Full width on mobile
        $response->assertSee('max-w-md', false); // Constrained width on larger screens
        
        // Check for responsive input sizing
        $response->assertSee('text-sm', false); // Smaller text on mobile
        $response->assertSee('md:text-base', false); // Normal text on tablet+
        
        // Check for responsive button sizing
        $response->assertSee('py-2', false); // Mobile button padding
        $response->assertSee('md:py-3', false); // Desktop button padding
    }

    public function test_admin_dashboard_is_responsive()
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get('/admin/dashboard');

        $response->assertStatus(200);
        
        // Check for responsive table layout
        $response->assertSee('overflow-x-auto', false); // Horizontal scroll on mobile
        $response->assertSee('min-w-full', false); // Full width table
        
        // Check for responsive sidebar
        $response->assertSee('hidden md:block', false); // Sidebar hidden on mobile
        
        // Check for responsive statistics cards
        $response->assertSee('grid-cols-1', false); // 1 column on mobile
        $response->assertSee('sm:grid-cols-2', false); // 2 columns on small screens
        $response->assertSee('lg:grid-cols-4', false); // 4 columns on large screens
    }

    public function test_map_is_responsive()
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get('/admin/kaart');

        $response->assertStatus(200);
        
        // Check for responsive map container
        $response->assertSee('h-64', false); // Mobile height
        $response->assertSee('md:h-96', false); // Tablet height
        $response->assertSee('lg:h-screen', false); // Desktop full height
        
        // Check for responsive map controls
        $response->assertSee('absolute', false); // Positioned controls
        $response->assertSee('top-4', false); // Top positioning
        $response->assertSee('right-4', false); // Right positioning
    }

    public function test_typography_scales_responsively()
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        
        // Check for responsive heading sizes
        $response->assertSee('text-2xl', false); // Mobile heading
        $response->assertSee('md:text-3xl', false); // Tablet heading
        $response->assertSee('lg:text-4xl', false); // Desktop heading
        
        // Check for responsive body text
        $response->assertSee('text-sm', false); // Mobile body text
        $response->assertSee('md:text-base', false); // Desktop body text
        
        // Check for responsive line height
        $response->assertSee('leading-tight', false); // Mobile line height
        $response->assertSee('md:leading-normal', false); // Desktop line height
    }

    public function test_images_are_responsive()
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        
        // Check for responsive image classes
        $response->assertSee('w-full', false); // Full width
        $response->assertSee('h-auto', false); // Auto height
        $response->assertSee('object-cover', false); // Proper scaling
        
        // Check for responsive image containers
        $response->assertSee('aspect-w-16', false); // Aspect ratio utilities
        $response->assertSee('aspect-h-9', false);
    }

    public function test_touch_friendly_interface_elements()
    {
        $response = $this->get('/klacht/indienen');

        $response->assertStatus(200);
        
        // Check for adequate touch target sizes (minimum 44px)
        $response->assertSee('min-h-11', false); // 44px minimum height
        $response->assertSee('py-3', false); // Adequate vertical padding
        $response->assertSee('px-4', false); // Adequate horizontal padding
        
        // Check for proper spacing between touch targets
        $response->assertSee('space-y-4', false); // Vertical spacing
        $response->assertSee('gap-4', false); // Grid gap
    }

    public function test_content_reflows_properly()
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        
        // Check for flexible layouts
        $response->assertSee('flex-wrap', false); // Wrapping flex items
        $response->assertSee('flex-col', false); // Column layout on mobile
        $response->assertSee('md:flex-row', false); // Row layout on desktop
        
        // Check for responsive containers
        $response->assertSee('container', false); // Container class
        $response->assertSee('mx-auto', false); // Centered container
    }

    public function test_navigation_adapts_to_screen_size()
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        
        // Check for mobile navigation
        $response->assertSee('md:hidden', false); // Mobile menu button
        
        // Check for desktop navigation
        $response->assertSee('hidden md:flex', false); // Desktop menu items
        
        // Check for navigation spacing
        $response->assertSee('space-x-4', false); // Horizontal spacing
        $response->assertSee('space-y-2', false); // Vertical spacing on mobile
    }

    public function test_form_elements_scale_appropriately()
    {
        $response = $this->get('/klacht/indienen');

        $response->assertStatus(200);
        
        // Check for responsive input fields
        $response->assertSee('w-full', false); // Full width inputs
        $response->assertSee('text-base', false); // Readable text size
        
        // Check for responsive select dropdowns
        $response->assertSee('appearance-none', false); // Custom styling
        
        // Check for responsive textareas
        $response->assertSee('resize-vertical', false); // Vertical resize only
    }

    public function test_admin_table_handles_overflow()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        
        // Create some test data
        Klacht::factory()->count(5)->create();

        $response = $this->actingAs($admin)->get('/admin/dashboard');

        $response->assertStatus(200);
        
        // Check for horizontal scroll on mobile
        $response->assertSee('overflow-x-auto', false);
        
        // Check for responsive table cells
        $response->assertSee('whitespace-nowrap', false); // Prevent text wrapping
        $response->assertSee('px-2', false); // Mobile cell padding
        $response->assertSee('md:px-4', false); // Desktop cell padding
    }

    public function test_footer_adapts_to_screen_size()
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        
        // Check for responsive footer layout
        $response->assertSee('flex-col', false); // Column layout on mobile
        $response->assertSee('md:flex-row', false); // Row layout on desktop
        
        // Check for responsive footer spacing
        $response->assertSee('space-y-4', false); // Vertical spacing on mobile
        $response->assertSee('md:space-y-0', false); // No vertical spacing on desktop
        $response->assertSee('md:space-x-8', false); // Horizontal spacing on desktop
    }

    public function test_breakpoint_specific_content()
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        
        // Check for content that shows/hides at different breakpoints
        $response->assertSee('hidden sm:block', false); // Hidden on mobile, visible on small+
        $response->assertSee('block sm:hidden', false); // Visible on mobile, hidden on small+
        
        // Check for responsive text content
        $response->assertSee('sm:inline', false); // Inline on small screens
        $response->assertSee('lg:block', false); // Block on large screens
    }

    public function test_viewport_meta_tag_is_correct()
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        
        // Check for proper viewport meta tag
        $response->assertSee('<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">', false);
    }

    public function test_css_media_queries_are_present()
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        
        // Check that responsive CSS classes are being used
        // This indicates that the CSS framework (Tailwind) is properly configured
        $response->assertSee('sm:', false);
        $response->assertSee('md:', false);
        $response->assertSee('lg:', false);
        $response->assertSee('xl:', false);
    }

    public function test_print_styles_are_considered()
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        
        // Check for print-specific classes
        $response->assertSee('print:', false);
        
        // Check that print styles hide unnecessary elements
        $response->assertSee('print:hidden', false);
    }
}