<?php

namespace Tests\Feature;

use App\Models\Klacht;
use App\Models\KlachtFoto;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class KlachtSubmissionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('klacht_fotos');
    }

    public function test_homepage_displays_correctly()
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Meld een probleem');
        $response->assertSee('Gemeente Klachtensysteem');
    }

    public function test_klacht_form_displays_correctly()
    {
        $response = $this->get('/klacht/indienen');

        $response->assertStatus(200);
        $response->assertSee('Meld een probleem');
        $response->assertSee('Naam');
        $response->assertSee('E-mailadres');
        $response->assertSee('Categorie');
        $response->assertSee('Beschrijving');
        $response->assertSee('Foto\'s');
    }

    public function test_klacht_form_uses_shadcn_ui_components()
    {
        $response = $this->get('/klacht/indienen');

        $response->assertStatus(200);
        
        // Check for shadcn/ui Input components
        $response->assertSee('text-sm font-medium leading-none', false); // Label styling
        $response->assertSee('flex h-10 w-full rounded-md border border-input', false); // Input styling
        
        // Check for shadcn/ui Card component
        $response->assertSee('rounded-lg border bg-card text-card-foreground shadow-sm', false);
        
        // Check for shadcn/ui Button components
        $response->assertSee('inline-flex items-center justify-center whitespace-nowrap rounded-md', false);
        
        // Check for shadcn/ui Select component
        $response->assertSee('data-select', false);
        
        // Check for shadcn/ui Alert structure (for photo upload card)
        $response->assertSee('relative w-full rounded-lg border p-4', false);
    }

    public function test_can_submit_klacht_with_address()
    {
        $klachtData = [
            'naam' => 'Jan Jansen',
            'email' => 'jan@example.com',
            'categorie' => 'straatverlichting',
            'beschrijving' => 'De straatlantaarn bij mijn huis doet het niet meer.',
            'adres' => 'Hoofdstraat 1, Amsterdam',
        ];

        $response = $this->post('/klacht/indienen', $klachtData);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('klachten', [
            'naam' => 'Jan Jansen',
            'email' => 'jan@example.com',
            'categorie' => 'straatverlichting',
            'beschrijving' => 'De straatlantaarn bij mijn huis doet het niet meer.',
            'adres' => 'Hoofdstraat 1, Amsterdam',
            'status' => 'open'
        ]);
    }

    public function test_can_submit_klacht_with_gps_coordinates()
    {
        $klachtData = [
            'naam' => 'Maria Pietersen',
            'email' => 'maria@example.com',
            'categorie' => 'zwerfvuil',
            'beschrijving' => 'Er ligt veel afval in het park.',
            'latitude' => 52.3676,
            'longitude' => 4.9041,
        ];

        $response = $this->post('/klacht/indienen', $klachtData);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('klachten', [
            'naam' => 'Maria Pietersen',
            'email' => 'maria@example.com',
            'categorie' => 'zwerfvuil',
            'latitude' => 52.3676,
            'longitude' => 4.9041,
        ]);
    }

    public function test_can_submit_klacht_with_photos()
    {
        $klachtData = [
            'naam' => 'Piet de Vries',
            'email' => 'piet@example.com',
            'categorie' => 'wegdek',
            'beschrijving' => 'Er zit een groot gat in de weg.',
            'adres' => 'Kerkstraat 5, Utrecht',
            'fotos' => [
                UploadedFile::fake()->image('gat1.jpg', 800, 600)->size(1024),
                UploadedFile::fake()->image('gat2.jpg', 800, 600)->size(2048),
            ]
        ];

        $response = $this->post('/klacht/indienen', $klachtData);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $klacht = Klacht::where('email', 'piet@example.com')->first();
        $this->assertNotNull($klacht);
        $this->assertCount(2, $klacht->fotos);

        // Verify files were stored
        foreach ($klacht->fotos as $foto) {
            $this->assertTrue(Storage::disk('klacht_fotos')->exists($foto->bestandsnaam));
        }
    }

    public function test_klacht_submission_validates_required_fields()
    {
        $response = $this->post('/klacht/indienen', []);

        $response->assertSessionHasErrors(['naam', 'email', 'categorie', 'beschrijving']);
    }

    public function test_form_validation_displays_shadcn_ui_error_states()
    {
        $response = $this->post('/klacht/indienen', [
            'naam' => '',
            'email' => 'invalid-email',
            'categorie' => '',
            'beschrijving' => '',
        ]);

        $response->assertSessionHasErrors(['naam', 'email', 'categorie', 'beschrijving']);
        
        // Follow redirect to see validation errors
        $followResponse = $this->get('/klacht/indienen');
        
        // Check that error messages are displayed using shadcn/ui styling
        $followResponse->assertSee('text-sm text-destructive', false); // Error message styling
        $followResponse->assertSee('border-destructive', false); // Error input border
    }

    public function test_klacht_submission_validates_email_format()
    {
        $klachtData = [
            'naam' => 'Jan Jansen',
            'email' => 'invalid-email',
            'categorie' => 'straatverlichting',
            'beschrijving' => 'Test beschrijving',
            'adres' => 'Test adres',
        ];

        $response = $this->post('/klacht/indienen', $klachtData);

        $response->assertSessionHasErrors(['email']);
    }

    public function test_klacht_submission_validates_category()
    {
        $klachtData = [
            'naam' => 'Jan Jansen',
            'email' => 'jan@example.com',
            'categorie' => 'invalid_category',
            'beschrijving' => 'Test beschrijving',
            'adres' => 'Test adres',
        ];

        $response = $this->post('/klacht/indienen', $klachtData);

        $response->assertSessionHasErrors(['categorie']);
    }

    public function test_klacht_submission_validates_description_length()
    {
        $klachtData = [
            'naam' => 'Jan Jansen',
            'email' => 'jan@example.com',
            'categorie' => 'straatverlichting',
            'beschrijving' => str_repeat('a', 501), // Too long
            'adres' => 'Test adres',
        ];

        $response = $this->post('/klacht/indienen', $klachtData);

        $response->assertSessionHasErrors(['beschrijving']);
    }

    public function test_klacht_submission_validates_gps_coordinates()
    {
        $klachtData = [
            'naam' => 'Jan Jansen',
            'email' => 'jan@example.com',
            'categorie' => 'straatverlichting',
            'beschrijving' => 'Test beschrijving',
            'latitude' => 91, // Invalid latitude
            'longitude' => 4.9041,
        ];

        $response = $this->post('/klacht/indienen', $klachtData);

        $response->assertSessionHasErrors(['latitude']);
    }

    public function test_klacht_submission_requires_address_or_gps()
    {
        $klachtData = [
            'naam' => 'Jan Jansen',
            'email' => 'jan@example.com',
            'categorie' => 'straatverlichting',
            'beschrijving' => 'Test beschrijving',
            // No address or GPS coordinates
        ];

        $response = $this->post('/klacht/indienen', $klachtData);

        $response->assertSessionHasErrors(['adres', 'latitude']);
    }

    public function test_klacht_submission_validates_photo_count()
    {
        $klachtData = [
            'naam' => 'Jan Jansen',
            'email' => 'jan@example.com',
            'categorie' => 'straatverlichting',
            'beschrijving' => 'Test beschrijving',
            'adres' => 'Test adres',
            'fotos' => [
                UploadedFile::fake()->image('photo1.jpg'),
                UploadedFile::fake()->image('photo2.jpg'),
                UploadedFile::fake()->image('photo3.jpg'),
                UploadedFile::fake()->image('photo4.jpg'), // Too many photos
            ]
        ];

        $response = $this->post('/klacht/indienen', $klachtData);

        $response->assertSessionHasErrors(['fotos']);
    }

    public function test_klacht_submission_validates_photo_type()
    {
        $klachtData = [
            'naam' => 'Jan Jansen',
            'email' => 'jan@example.com',
            'categorie' => 'straatverlichting',
            'beschrijving' => 'Test beschrijving',
            'adres' => 'Test adres',
            'fotos' => [
                UploadedFile::fake()->create('document.pdf', 100, 'application/pdf'),
            ]
        ];

        $response = $this->post('/klacht/indienen', $klachtData);

        $response->assertSessionHasErrors(['fotos.0']);
    }

    public function test_klacht_submission_validates_photo_size()
    {
        $klachtData = [
            'naam' => 'Jan Jansen',
            'email' => 'jan@example.com',
            'categorie' => 'straatverlichting',
            'beschrijving' => 'Test beschrijving',
            'adres' => 'Test adres',
            'fotos' => [
                UploadedFile::fake()->image('large.jpg')->size(6144), // 6MB - too large
            ]
        ];

        $response = $this->post('/klacht/indienen', $klachtData);

        $response->assertSessionHasErrors(['fotos.0']);
    }

    public function test_klacht_submission_stores_ip_address()
    {
        $klachtData = [
            'naam' => 'Jan Jansen',
            'email' => 'jan@example.com',
            'categorie' => 'straatverlichting',
            'beschrijving' => 'Test beschrijving',
            'adres' => 'Test adres',
        ];

        $response = $this->post('/klacht/indienen', $klachtData);

        $response->assertRedirect();

        $klacht = Klacht::where('email', 'jan@example.com')->first();
        $this->assertNotNull($klacht->ip_adres);
    }

    public function test_privacy_policy_page_displays()
    {
        $response = $this->get('/privacy');

        $response->assertStatus(200);
        $response->assertSee('Privacyverklaring');
        $response->assertSee('AVG');
    }

    public function test_klacht_submission_rate_limiting()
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

    public function test_successful_klacht_submission_shows_confirmation()
    {
        $klachtData = [
            'naam' => 'Jan Jansen',
            'email' => 'jan@example.com',
            'categorie' => 'straatverlichting',
            'beschrijving' => 'Test beschrijving',
            'adres' => 'Test adres',
        ];

        $response = $this->post('/klacht/indienen', $klachtData);

        $response->assertRedirect();
        $response->assertSessionHas('success');
        
        // Follow the redirect to see the success message
        $followResponse = $this->followRedirects($response);
        $followResponse->assertSee('Uw klacht is succesvol ingediend');
    }
}