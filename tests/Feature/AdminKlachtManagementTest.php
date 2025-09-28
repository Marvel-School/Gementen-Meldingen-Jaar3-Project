<?php

namespace Tests\Feature;

use App\Models\AdminNotitie;
use App\Models\Klacht;
use App\Models\KlachtFoto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminKlachtManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->admin = User::factory()->create([
            'role' => 'admin'
        ]);
        
        Storage::fake('klacht_fotos');
    }

    public function test_admin_can_view_complaint_details()
    {
        $klacht = Klacht::factory()->create([
            'naam' => 'Jan Jansen',
            'email' => 'jan@example.com',
            'categorie' => 'straatverlichting',
            'beschrijving' => 'De lantaarn doet het niet',
            'adres' => 'Hoofdstraat 1, Amsterdam',
            'status' => 'open'
        ]);

        $response = $this->actingAs($this->admin)->get("/admin/klacht/{$klacht->id}");

        $response->assertStatus(200);
        $response->assertSee($klacht->naam);
        $response->assertSee($klacht->email);
        $response->assertSee($klacht->categorie);
        $response->assertSee($klacht->beschrijving);
        $response->assertSee($klacht->adres);
        $response->assertSee($klacht->status);
    }

    public function test_complaint_detail_shows_photos()
    {
        $klacht = Klacht::factory()->create();
        $foto = KlachtFoto::factory()->create([
            'klacht_id' => $klacht->id,
            'bestandsnaam' => 'test/photo.jpg',
            'originele_naam' => 'my_photo.jpg'
        ]);

        // Create fake file in storage
        Storage::disk('klacht_fotos')->put($foto->bestandsnaam, 'fake content');

        $response = $this->actingAs($this->admin)->get("/admin/klacht/{$klacht->id}");

        $response->assertStatus(200);
        $response->assertSee('Foto\'s');
        $response->assertSee($foto->originele_naam);
    }

    public function test_complaint_detail_shows_location_map()
    {
        $klacht = Klacht::factory()->create([
            'latitude' => 52.3676,
            'longitude' => 4.9041,
        ]);

        $response = $this->actingAs($this->admin)->get("/admin/klacht/{$klacht->id}");

        $response->assertStatus(200);
        $response->assertSee('Locatie');
        $response->assertSee('leaflet'); // Map library
        $response->assertSee('52.3676');
        $response->assertSee('4.9041');
    }

    public function test_admin_can_update_complaint_status()
    {
        $klacht = Klacht::factory()->create(['status' => 'open']);

        $response = $this->actingAs($this->admin)->patch("/admin/klacht/{$klacht->id}/status", [
            'status' => 'in_behandeling'
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('klachten', [
            'id' => $klacht->id,
            'status' => 'in_behandeling'
        ]);
    }

    public function test_status_update_validates_valid_status()
    {
        $klacht = Klacht::factory()->create(['status' => 'open']);

        $response = $this->actingAs($this->admin)->patch("/admin/klacht/{$klacht->id}/status", [
            'status' => 'invalid_status'
        ]);

        $response->assertSessionHasErrors(['status']);
    }

    public function test_admin_can_add_notes_to_complaint()
    {
        $klacht = Klacht::factory()->create();

        $response = $this->actingAs($this->admin)->post("/admin/klacht/{$klacht->id}/notitie", [
            'notitie' => 'Dit is een interne notitie voor deze klacht.'
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('admin_notities', [
            'klacht_id' => $klacht->id,
            'user_id' => $this->admin->id,
            'notitie' => 'Dit is een interne notitie voor deze klacht.'
        ]);
    }

    public function test_complaint_detail_shows_admin_notes()
    {
        $klacht = Klacht::factory()->create();
        $notitie = AdminNotitie::factory()->create([
            'klacht_id' => $klacht->id,
            'user_id' => $this->admin->id,
            'notitie' => 'Test notitie'
        ]);

        $response = $this->actingAs($this->admin)->get("/admin/klacht/{$klacht->id}");

        $response->assertStatus(200);
        $response->assertSee('Interne notities');
        $response->assertSee('Test notitie');
        $response->assertSee($this->admin->name);
    }

    public function test_note_validation_requires_content()
    {
        $klacht = Klacht::factory()->create();

        $response = $this->actingAs($this->admin)->post("/admin/klacht/{$klacht->id}/notitie", [
            'notitie' => ''
        ]);

        $response->assertSessionHasErrors(['notitie']);
    }

    public function test_admin_can_archive_complaint()
    {
        $klacht = Klacht::factory()->create(['archived_at' => null]);

        $response = $this->actingAs($this->admin)->patch("/admin/klacht/{$klacht->id}/archive");

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $klacht->refresh();
        $this->assertNotNull($klacht->archived_at);
    }

    public function test_admin_can_unarchive_complaint()
    {
        $klacht = Klacht::factory()->create(['archived_at' => now()]);

        $response = $this->actingAs($this->admin)->patch("/admin/klacht/{$klacht->id}/unarchive");

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $klacht->refresh();
        $this->assertNull($klacht->archived_at);
    }

    public function test_admin_can_delete_complaint_with_confirmation()
    {
        $klacht = Klacht::factory()->create();

        $response = $this->actingAs($this->admin)->delete("/admin/klacht/{$klacht->id}", [
            'confirm_delete' => 'yes'
        ]);

        $response->assertRedirect('/admin/dashboard');
        $response->assertSessionHas('success');

        $this->assertSoftDeleted('klachten', ['id' => $klacht->id]);
    }

    public function test_complaint_deletion_requires_confirmation()
    {
        $klacht = Klacht::factory()->create();

        $response = $this->actingAs($this->admin)->delete("/admin/klacht/{$klacht->id}");

        $response->assertSessionHasErrors(['confirm_delete']);
        $this->assertDatabaseHas('klachten', ['id' => $klacht->id]);
    }

    public function test_deleting_complaint_also_deletes_photos()
    {
        $klacht = Klacht::factory()->create();
        $foto = KlachtFoto::factory()->create([
            'klacht_id' => $klacht->id,
            'bestandsnaam' => 'test/photo.jpg'
        ]);

        // Create fake file in storage
        Storage::disk('klacht_fotos')->put($foto->bestandsnaam, 'fake content');

        $response = $this->actingAs($this->admin)->delete("/admin/klacht/{$klacht->id}", [
            'confirm_delete' => 'yes'
        ]);

        $response->assertRedirect();

        // Photo should be deleted from storage
        $this->assertFalse(Storage::disk('klacht_fotos')->exists($foto->bestandsnaam));
        
        // Photo record should be deleted from database
        $this->assertDatabaseMissing('klacht_fotos', ['id' => $foto->id]);
    }

    public function test_complaint_detail_shows_creation_date()
    {
        $klacht = Klacht::factory()->create([
            'created_at' => now()->subDays(2)
        ]);

        $response = $this->actingAs($this->admin)->get("/admin/klacht/{$klacht->id}");

        $response->assertStatus(200);
        $response->assertSee('Ingediend op');
        $response->assertSee($klacht->created_at->format('d-m-Y H:i'));
    }

    public function test_complaint_detail_shows_ip_address_for_admin()
    {
        $klacht = Klacht::factory()->create([
            'ip_adres' => '192.168.1.1'
        ]);

        $response = $this->actingAs($this->admin)->get("/admin/klacht/{$klacht->id}");

        $response->assertStatus(200);
        $response->assertSee('IP-adres');
        $response->assertSee('192.168.1.1');
    }

    public function test_complaint_detail_shows_status_history()
    {
        $klacht = Klacht::factory()->create(['status' => 'open']);

        // Update status to create history
        $this->actingAs($this->admin)->patch("/admin/klacht/{$klacht->id}/status", [
            'status' => 'in_behandeling'
        ]);

        $response = $this->actingAs($this->admin)->get("/admin/klacht/{$klacht->id}");

        $response->assertStatus(200);
        $response->assertSee('Status geschiedenis');
    }

    public function test_admin_cannot_access_nonexistent_complaint()
    {
        $response = $this->actingAs($this->admin)->get('/admin/klacht/99999');

        $response->assertStatus(404);
    }

    public function test_complaint_detail_includes_edit_actions()
    {
        $klacht = Klacht::factory()->create();

        $response = $this->actingAs($this->admin)->get("/admin/klacht/{$klacht->id}");

        $response->assertStatus(200);
        $response->assertSee('Status wijzigen');
        $response->assertSee('Notitie toevoegen');
        $response->assertSee('Archiveren');
        $response->assertSee('Verwijderen');
    }

    public function test_complaint_photos_can_be_downloaded()
    {
        $klacht = Klacht::factory()->create();
        $foto = KlachtFoto::factory()->create([
            'klacht_id' => $klacht->id,
            'bestandsnaam' => 'test/photo.jpg',
            'originele_naam' => 'my_photo.jpg'
        ]);

        // Create fake file in storage
        Storage::disk('klacht_fotos')->put($foto->bestandsnaam, 'fake image content');

        $response = $this->actingAs($this->admin)->get("/admin/klacht/foto/{$foto->id}/download");

        $response->assertStatus(200);
        $response->assertHeader('Content-Disposition', 'attachment; filename="my_photo.jpg"');
    }

    public function test_complaint_photos_can_be_viewed()
    {
        $klacht = Klacht::factory()->create();
        $foto = KlachtFoto::factory()->create([
            'klacht_id' => $klacht->id,
            'bestandsnaam' => 'test/photo.jpg'
        ]);

        // Create fake file in storage
        Storage::disk('klacht_fotos')->put($foto->bestandsnaam, 'fake image content');

        $response = $this->actingAs($this->admin)->get("/admin/klacht/foto/{$foto->id}");

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'image/jpeg');
    }
}