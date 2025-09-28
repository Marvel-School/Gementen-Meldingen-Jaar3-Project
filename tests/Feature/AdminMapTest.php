<?php

namespace Tests\Feature;

use App\Models\Klacht;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminMapTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->admin = User::factory()->create([
            'role' => 'admin'
        ]);
    }

    public function test_map_page_displays_correctly()
    {
        $response = $this->actingAs($this->admin)->get('/admin/kaart');

        $response->assertStatus(200);
        $response->assertSee('Kaart');
        $response->assertSee('leaflet'); // Check for Leaflet.js
    }

    public function test_map_api_returns_complaint_markers()
    {
        $klachten = Klacht::factory()->count(3)->create([
            'latitude' => 52.3676,
            'longitude' => 4.9041,
        ]);

        $response = $this->actingAs($this->admin)->get('/admin/api/klachten-markers');

        $response->assertStatus(200);
        $response->assertJsonCount(3);
        
        $responseData = $response->json();
        foreach ($responseData as $marker) {
            $this->assertArrayHasKey('id', $marker);
            $this->assertArrayHasKey('latitude', $marker);
            $this->assertArrayHasKey('longitude', $marker);
            $this->assertArrayHasKey('status', $marker);
            $this->assertArrayHasKey('categorie', $marker);
            $this->assertArrayHasKey('popup_content', $marker);
        }
    }

    public function test_map_markers_have_correct_colors_by_status()
    {
        $openKlacht = Klacht::factory()->create([
            'status' => 'open',
            'latitude' => 52.3676,
            'longitude' => 4.9041,
        ]);
        
        $inBehandelingKlacht = Klacht::factory()->create([
            'status' => 'in_behandeling',
            'latitude' => 52.3676,
            'longitude' => 4.9041,
        ]);
        
        $geslotenKlacht = Klacht::factory()->create([
            'status' => 'gesloten',
            'latitude' => 52.3676,
            'longitude' => 4.9041,
        ]);

        $response = $this->actingAs($this->admin)->get('/admin/api/klachten-markers');

        $response->assertStatus(200);
        $markers = $response->json();

        foreach ($markers as $marker) {
            if ($marker['status'] === 'open') {
                $this->assertEquals('red', $marker['color']);
            } elseif ($marker['status'] === 'in_behandeling') {
                $this->assertEquals('orange', $marker['color']);
            } elseif ($marker['status'] === 'gesloten') {
                $this->assertEquals('green', $marker['color']);
            }
        }
    }

    public function test_map_excludes_complaints_without_coordinates()
    {
        Klacht::factory()->create([
            'latitude' => null,
            'longitude' => null,
        ]);
        
        Klacht::factory()->create([
            'latitude' => 52.3676,
            'longitude' => 4.9041,
        ]);

        $response = $this->actingAs($this->admin)->get('/admin/api/klachten-markers');

        $response->assertStatus(200);
        $response->assertJsonCount(1); // Only the one with coordinates
    }

    public function test_map_popup_contains_complaint_info()
    {
        $klacht = Klacht::factory()->create([
            'naam' => 'Jan Jansen',
            'categorie' => 'straatverlichting',
            'beschrijving' => 'Lantaarn kapot',
            'latitude' => 52.3676,
            'longitude' => 4.9041,
        ]);

        $response = $this->actingAs($this->admin)->get('/admin/api/klachten-markers');

        $response->assertStatus(200);
        $markers = $response->json();
        
        $this->assertStringContainsString($klacht->naam, $markers[0]['popup_content']);
        $this->assertStringContainsString($klacht->categorie, $markers[0]['popup_content']);
        $this->assertStringContainsString('Lantaarn kapot', $markers[0]['popup_content']);
    }

    public function test_map_filters_by_status()
    {
        Klacht::factory()->create([
            'status' => 'open',
            'latitude' => 52.3676,
            'longitude' => 4.9041,
        ]);
        
        Klacht::factory()->create([
            'status' => 'gesloten',
            'latitude' => 52.3676,
            'longitude' => 4.9041,
        ]);

        $response = $this->actingAs($this->admin)->get('/admin/api/klachten-markers?status=open');

        $response->assertStatus(200);
        $response->assertJsonCount(1);
        
        $marker = $response->json()[0];
        $this->assertEquals('open', $marker['status']);
    }

    public function test_map_filters_by_category()
    {
        Klacht::factory()->create([
            'categorie' => 'straatverlichting',
            'latitude' => 52.3676,
            'longitude' => 4.9041,
        ]);
        
        Klacht::factory()->create([
            'categorie' => 'zwerfvuil',
            'latitude' => 52.3676,
            'longitude' => 4.9041,
        ]);

        $response = $this->actingAs($this->admin)->get('/admin/api/klachten-markers?categorie=straatverlichting');

        $response->assertStatus(200);
        $response->assertJsonCount(1);
        
        $marker = $response->json()[0];
        $this->assertEquals('straatverlichting', $marker['categorie']);
    }

    public function test_map_excludes_archived_complaints()
    {
        Klacht::factory()->create([
            'archived_at' => null,
            'latitude' => 52.3676,
            'longitude' => 4.9041,
        ]);
        
        Klacht::factory()->create([
            'archived_at' => now(),
            'latitude' => 52.3676,
            'longitude' => 4.9041,
        ]);

        $response = $this->actingAs($this->admin)->get('/admin/api/klachten-markers');

        $response->assertStatus(200);
        $response->assertJsonCount(1); // Only non-archived
    }

    public function test_map_handles_large_number_of_complaints()
    {
        Klacht::factory()->count(100)->create([
            'latitude' => 52.3676,
            'longitude' => 4.9041,
        ]);

        $response = $this->actingAs($this->admin)->get('/admin/api/klachten-markers');

        $response->assertStatus(200);
        $response->assertJsonCount(100);
    }

    public function test_map_api_requires_authentication()
    {
        $response = $this->get('/admin/api/klachten-markers');

        $response->assertRedirect('/admin/login');
    }

    public function test_map_api_requires_admin_role()
    {
        $user = User::factory()->create(['role' => 'user']);

        $response = $this->actingAs($user)->get('/admin/api/klachten-markers');

        $response->assertStatus(403);
    }

    public function test_map_responsive_design()
    {
        $response = $this->actingAs($this->admin)->get('/admin/kaart');

        $response->assertStatus(200);
        $response->assertSee('map-container');
        $response->assertSee('responsive');
    }

    public function test_map_includes_legend()
    {
        $response = $this->actingAs($this->admin)->get('/admin/kaart');

        $response->assertStatus(200);
        $response->assertSee('Legenda');
        $response->assertSee('Open');
        $response->assertSee('In behandeling');
        $response->assertSee('Gesloten');
    }

    public function test_map_includes_filter_controls()
    {
        $response = $this->actingAs($this->admin)->get('/admin/kaart');

        $response->assertStatus(200);
        $response->assertSee('Filter op status');
        $response->assertSee('Filter op categorie');
    }
}