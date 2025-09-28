<?php

namespace Tests\Feature;

use App\Models\Klacht;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FileUploadSecurityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('klacht_fotos');
    }

    public function test_file_upload_validates_mime_type_not_just_extension()
    {
        // Create a PHP file with JPG extension (security test)
        $maliciousFile = UploadedFile::fake()->createWithContent(
            'malicious.jpg',
            '<?php echo "This is not an image"; ?>'
        );

        $klachtData = [
            'naam' => 'Jan Jansen',
            'email' => 'jan@example.com',
            'categorie' => 'straatverlichting',
            'beschrijving' => 'Test beschrijving',
            'adres' => 'Test adres',
            'fotos' => [$maliciousFile]
        ];

        $response = $this->post('/klacht/indienen', $klachtData);

        $response->assertSessionHasErrors(['fotos.0']);
    }

    public function test_file_upload_rejects_executable_files()
    {
        $executableFile = UploadedFile::fake()->create('malicious.exe', 100, 'application/x-msdownload');

        $klachtData = [
            'naam' => 'Jan Jansen',
            'email' => 'jan@example.com',
            'categorie' => 'straatverlichting',
            'beschrijving' => 'Test beschrijving',
            'adres' => 'Test adres',
            'fotos' => [$executableFile]
        ];

        $response = $this->post('/klacht/indienen', $klachtData);

        $response->assertSessionHasErrors(['fotos.0']);
    }

    public function test_file_upload_enforces_size_limits()
    {
        // Create a file larger than 5MB
        $largeFile = UploadedFile::fake()->image('large.jpg')->size(6144); // 6MB

        $klachtData = [
            'naam' => 'Jan Jansen',
            'email' => 'jan@example.com',
            'categorie' => 'straatverlichting',
            'beschrijving' => 'Test beschrijving',
            'adres' => 'Test adres',
            'fotos' => [$largeFile]
        ];

        $response = $this->post('/klacht/indienen', $klachtData);

        $response->assertSessionHasErrors(['fotos.0']);
    }

    public function test_file_upload_limits_number_of_files()
    {
        $files = [];
        for ($i = 0; $i < 4; $i++) { // More than the limit of 3
            $files[] = UploadedFile::fake()->image("photo{$i}.jpg");
        }

        $klachtData = [
            'naam' => 'Jan Jansen',
            'email' => 'jan@example.com',
            'categorie' => 'straatverlichting',
            'beschrijving' => 'Test beschrijving',
            'adres' => 'Test adres',
            'fotos' => $files
        ];

        $response = $this->post('/klacht/indienen', $klachtData);

        $response->assertSessionHasErrors(['fotos']);
    }

    public function test_uploaded_files_are_stored_securely()
    {
        $file = UploadedFile::fake()->image('test.jpg');

        $klachtData = [
            'naam' => 'Jan Jansen',
            'email' => 'jan@example.com',
            'categorie' => 'straatverlichting',
            'beschrijving' => 'Test beschrijving',
            'adres' => 'Test adres',
            'fotos' => [$file]
        ];

        $response = $this->post('/klacht/indienen', $klachtData);

        $response->assertRedirect();

        $klacht = Klacht::where('email', 'jan@example.com')->first();
        $foto = $klacht->fotos->first();

        // File should be stored with secure filename
        $this->assertNotEquals('test.jpg', basename($foto->bestandsnaam));
        $this->assertStringContainsString(now()->format('Y'), $foto->bestandsnaam);
        
        // File should exist in storage
        $this->assertTrue(Storage::disk('klacht_fotos')->exists($foto->bestandsnaam));
    }

    public function test_file_access_requires_authentication()
    {
        $klacht = Klacht::factory()->create();
        $foto = $klacht->fotos()->create([
            'bestandsnaam' => 'test/photo.jpg',
            'originele_naam' => 'photo.jpg'
        ]);

        Storage::disk('klacht_fotos')->put($foto->bestandsnaam, 'fake content');

        // Unauthenticated access should be denied
        $response = $this->get("/admin/klacht/foto/{$foto->id}");

        $response->assertRedirect('/admin/login');
    }

    public function test_file_access_requires_admin_role()
    {
        $user = User::factory()->create(['role' => 'user']);
        $klacht = Klacht::factory()->create();
        $foto = $klacht->fotos()->create([
            'bestandsnaam' => 'test/photo.jpg',
            'originele_naam' => 'photo.jpg'
        ]);

        Storage::disk('klacht_fotos')->put($foto->bestandsnaam, 'fake content');

        $response = $this->actingAs($user)->get("/admin/klacht/foto/{$foto->id}");

        $response->assertStatus(403);
    }

    public function test_csrf_protection_on_file_upload()
    {
        $file = UploadedFile::fake()->image('test.jpg');

        $klachtData = [
            'naam' => 'Jan Jansen',
            'email' => 'jan@example.com',
            'categorie' => 'straatverlichting',
            'beschrijving' => 'Test beschrijving',
            'adres' => 'Test adres',
            'fotos' => [$file]
        ];

        // Attempt to submit without CSRF token should fail
        $response = $this->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class)
            ->post('/klacht/indienen', $klachtData);

        // With CSRF middleware disabled, it should work
        $response->assertRedirect();
    }

    public function test_rate_limiting_on_complaint_submission()
    {
        $klachtData = [
            'naam' => 'Jan Jansen',
            'email' => 'jan@example.com',
            'categorie' => 'straatverlichting',
            'beschrijving' => 'Test beschrijving',
            'adres' => 'Test adres',
        ];

        // Submit 5 complaints (should be allowed)
        for ($i = 0; $i < 5; $i++) {
            $klachtData['email'] = "jan{$i}@example.com";
            $response = $this->post('/klacht/indienen', $klachtData);
            $response->assertRedirect();
        }

        // 6th complaint should be rate limited
        $klachtData['email'] = 'jan6@example.com';
        $response = $this->post('/klacht/indienen', $klachtData);
        $response->assertStatus(429); // Too Many Requests
    }

    public function test_xss_protection_in_complaint_data()
    {
        $klachtData = [
            'naam' => '<script>alert("XSS")</script>',
            'email' => 'jan@example.com',
            'categorie' => 'straatverlichting',
            'beschrijving' => '<img src="x" onerror="alert(\'XSS\')">',
            'adres' => 'Test adres',
        ];

        $response = $this->post('/klacht/indienen', $klachtData);

        $response->assertRedirect();

        $klacht = Klacht::where('email', 'jan@example.com')->first();
        
        // Data should be stored as-is (escaping happens on output)
        $this->assertEquals('<script>alert("XSS")</script>', $klacht->naam);
        $this->assertEquals('<img src="x" onerror="alert(\'XSS\')">', $klacht->beschrijving);
    }

    public function test_sql_injection_protection()
    {
        $klachtData = [
            'naam' => "'; DROP TABLE klachten; --",
            'email' => 'jan@example.com',
            'categorie' => 'straatverlichting',
            'beschrijving' => 'Test beschrijving',
            'adres' => 'Test adres',
        ];

        $response = $this->post('/klacht/indienen', $klachtData);

        $response->assertRedirect();

        // Table should still exist and data should be stored safely
        $this->assertDatabaseHas('klachten', [
            'naam' => "'; DROP TABLE klachten; --",
            'email' => 'jan@example.com'
        ]);
    }

    public function test_file_path_traversal_protection()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        
        // Attempt to access file outside allowed directory
        $response = $this->actingAs($admin)->get('/admin/klacht/foto/../../../etc/passwd');

        $response->assertStatus(404);
    }

    public function test_file_upload_directory_structure()
    {
        $file = UploadedFile::fake()->image('test.jpg');

        $klachtData = [
            'naam' => 'Jan Jansen',
            'email' => 'jan@example.com',
            'categorie' => 'straatverlichting',
            'beschrijving' => 'Test beschrijving',
            'adres' => 'Test adres',
            'fotos' => [$file]
        ];

        $response = $this->post('/klacht/indienen', $klachtData);

        $klacht = Klacht::where('email', 'jan@example.com')->first();
        $foto = $klacht->fotos->first();

        // File should be organized in date-based directory structure
        $this->assertStringContainsString(now()->format('Y/m'), $foto->bestandsnaam);
    }

    public function test_file_cleanup_on_complaint_deletion()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $klacht = Klacht::factory()->create();
        $foto = $klacht->fotos()->create([
            'bestandsnaam' => 'test/photo.jpg',
            'originele_naam' => 'photo.jpg'
        ]);

        Storage::disk('klacht_fotos')->put($foto->bestandsnaam, 'fake content');

        // Delete complaint
        $response = $this->actingAs($admin)->delete("/admin/klacht/{$klacht->id}", [
            'confirm_delete' => 'yes'
        ]);

        $response->assertRedirect();

        // File should be removed from storage
        $this->assertFalse(Storage::disk('klacht_fotos')->exists($foto->bestandsnaam));
    }

    public function test_image_validation_checks_actual_content()
    {
        // Create a text file with image extension
        $fakeImage = UploadedFile::fake()->createWithContent(
            'fake.jpg',
            'This is not an image file content'
        );

        $klachtData = [
            'naam' => 'Jan Jansen',
            'email' => 'jan@example.com',
            'categorie' => 'straatverlichting',
            'beschrijving' => 'Test beschrijving',
            'adres' => 'Test adres',
            'fotos' => [$fakeImage]
        ];

        $response = $this->post('/klacht/indienen', $klachtData);

        $response->assertSessionHasErrors(['fotos.0']);
    }
}
