<?php

namespace Tests\Feature;

use App\Models\Klacht;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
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

    public function test_dashboard_displays_statistics()
    {
        // Create test data
        Klacht::factory()->count(5)->create(['status' => 'open']);
        Klacht::factory()->count(3)->create(['status' => 'in_behandeling']);
        Klacht::factory()->count(2)->create(['status' => 'gesloten']);

        $response = $this->actingAs($this->admin)->get('/admin/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Totaal aantal klachten: 10');
        $response->assertSee('Open: 5');
        $response->assertSee('In behandeling: 3');
        $response->assertSee('Gesloten: 2');
    }

    public function test_dashboard_displays_recent_complaints()
    {
        // Create test complaints
        $recentKlachten = Klacht::factory()->count(3)->create([
            'created_at' => now()->subHours(1)
        ]);
        
        $olderKlacht = Klacht::factory()->create([
            'created_at' => now()->subDays(1)
        ]);

        $response = $this->actingAs($this->admin)->get('/admin/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Recente klachten');
        
        // Should see recent complaints
        foreach ($recentKlachten as $klacht) {
            $response->assertSee($klacht->naam);
            $response->assertSee($klacht->categorie);
        }
    }

    public function test_dashboard_limits_recent_complaints_to_five()
    {
        // Create 7 complaints
        $klachten = Klacht::factory()->count(7)->create();

        $response = $this->actingAs($this->admin)->get('/admin/dashboard');

        $response->assertStatus(200);
        
        // Should only display 5 most recent
        $recentKlachten = Klacht::orderBy('created_at', 'desc')->take(5)->get();
        foreach ($recentKlachten as $klacht) {
            $response->assertSee($klacht->naam);
        }
        
        // Should not display the oldest 2
        $oldestKlachten = Klacht::orderBy('created_at', 'asc')->take(2)->get();
        foreach ($oldestKlachten as $klacht) {
            $response->assertDontSee($klacht->naam);
        }
    }

    public function test_dashboard_search_functionality()
    {
        $klacht = Klacht::factory()->create([
            'naam' => 'Jan Jansen',
            'email' => 'jan@example.com'
        ]);

        $response = $this->actingAs($this->admin)->get('/admin/dashboard?search=' . $klacht->id);

        $response->assertStatus(200);
        $response->assertSee($klacht->naam);
        $response->assertSee($klacht->email);
    }

    public function test_dashboard_filter_by_status()
    {
        $openKlacht = Klacht::factory()->create(['status' => 'open']);
        $closedKlacht = Klacht::factory()->create(['status' => 'gesloten']);

        $response = $this->actingAs($this->admin)->get('/admin/dashboard?status=open');

        $response->assertStatus(200);
        $response->assertSee($openKlacht->naam);
        $response->assertDontSee($closedKlacht->naam);
    }

    public function test_dashboard_filter_by_category()
    {
        $straatKlacht = Klacht::factory()->create(['categorie' => 'straatverlichting']);
        $afvalKlacht = Klacht::factory()->create(['categorie' => 'zwerfvuil']);

        $response = $this->actingAs($this->admin)->get('/admin/dashboard?categorie=straatverlichting');

        $response->assertStatus(200);
        $response->assertSee($straatKlacht->naam);
        $response->assertDontSee($afvalKlacht->naam);
    }

    public function test_dashboard_shows_action_buttons()
    {
        $klacht = Klacht::factory()->create();

        $response = $this->actingAs($this->admin)->get('/admin/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Bekijk');
        $response->assertSee('Bewerk status');
    }

    public function test_dashboard_pagination_works()
    {
        // Create more than 10 complaints to test pagination
        Klacht::factory()->count(25)->create();

        $response = $this->actingAs($this->admin)->get('/admin/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Volgende'); // Pagination link
    }

    public function test_dashboard_shows_empty_state_when_no_complaints()
    {
        $response = $this->actingAs($this->admin)->get('/admin/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Geen klachten gevonden');
    }

    public function test_dashboard_excludes_archived_complaints_by_default()
    {
        $activeKlacht = Klacht::factory()->create(['archived_at' => null]);
        $archivedKlacht = Klacht::factory()->create(['archived_at' => now()]);

        $response = $this->actingAs($this->admin)->get('/admin/dashboard');

        $response->assertStatus(200);
        $response->assertSee($activeKlacht->naam);
        $response->assertDontSee($archivedKlacht->naam);
    }

    public function test_dashboard_can_show_archived_complaints()
    {
        $activeKlacht = Klacht::factory()->create(['archived_at' => null]);
        $archivedKlacht = Klacht::factory()->create(['archived_at' => now()]);

        $response = $this->actingAs($this->admin)->get('/admin/dashboard?show_archived=1');

        $response->assertStatus(200);
        $response->assertSee($activeKlacht->naam);
        $response->assertSee($archivedKlacht->naam);
    }

    public function test_dashboard_shows_complaint_details()
    {
        $klacht = Klacht::factory()->create([
            'naam' => 'Jan Jansen',
            'categorie' => 'straatverlichting',
            'status' => 'open',
            'created_at' => now()
        ]);

        $response = $this->actingAs($this->admin)->get('/admin/dashboard');

        $response->assertStatus(200);
        $response->assertSee($klacht->naam);
        $response->assertSee($klacht->categorie);
        $response->assertSee($klacht->status);
        $response->assertSee($klacht->created_at->format('d-m-Y'));
    }

    public function test_dashboard_quick_actions_work()
    {
        $klacht = Klacht::factory()->create(['status' => 'open']);

        // Test quick status update
        $response = $this->actingAs($this->admin)->patch("/admin/klacht/{$klacht->id}/status", [
            'status' => 'in_behandeling'
        ]);

        $response->assertRedirect('/admin/dashboard');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('klachten', [
            'id' => $klacht->id,
            'status' => 'in_behandeling'
        ]);
    }

    public function test_dashboard_export_functionality()
    {
        Klacht::factory()->count(5)->create();

        $response = $this->actingAs($this->admin)->get('/admin/dashboard/export');

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
    }

    public function test_dashboard_responsive_design()
    {
        $response = $this->actingAs($this->admin)->get('/admin/dashboard');

        $response->assertStatus(200);
        $response->assertSee('responsive'); // Check for responsive CSS classes
    }

    public function test_dashboard_shows_user_info()
    {
        $response = $this->actingAs($this->admin)->get('/admin/dashboard');

        $response->assertStatus(200);
        $response->assertSee($this->admin->name);
        $response->assertSee('Uitloggen');
    }
}