<?php

namespace Tests\Unit;

use App\Http\Requests\KlachtRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class KlachtRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_authorize_returns_true()
    {
        $request = new KlachtRequest();
        $this->assertTrue($request->authorize());
    }

    public function test_validation_passes_with_valid_data()
    {
        $data = [
            'naam' => 'Jan Jansen',
            'email' => 'jan@example.com',
            'categorie' => 'straatverlichting',
            'beschrijving' => 'De straatlantaarn doet het niet',
            'adres' => 'Hoofdstraat 1, Amsterdam',
            'latitude' => 52.3676,
            'longitude' => 4.9041,
            'fotos' => [
                UploadedFile::fake()->image('photo1.jpg', 100, 100)->size(1024),
                UploadedFile::fake()->image('photo2.png', 200, 200)->size(2048)
            ]
        ];

        $request = new KlachtRequest();
        $validator = Validator::make($data, $request->rules());

        $this->assertFalse($validator->fails());
    }

    public function test_naam_is_required()
    {
        $data = [
            'email' => 'jan@example.com',
            'categorie' => 'straatverlichting',
            'beschrijving' => 'Test beschrijving'
        ];

        $request = new KlachtRequest();
        $validator = Validator::make($data, $request->rules());

        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('naam', $validator->errors()->toArray());
    }

    public function test_naam_has_maximum_length()
    {
        $data = [
            'naam' => str_repeat('a', 101), // 101 characters
            'email' => 'jan@example.com',
            'categorie' => 'straatverlichting',
            'beschrijving' => 'Test beschrijving'
        ];

        $request = new KlachtRequest();
        $validator = Validator::make($data, $request->rules());

        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('naam', $validator->errors()->toArray());
    }

    public function test_email_is_required_and_valid()
    {
        $data = [
            'naam' => 'Jan Jansen',
            'email' => 'invalid-email',
            'categorie' => 'straatverlichting',
            'beschrijving' => 'Test beschrijving'
        ];

        $request = new KlachtRequest();
        $validator = Validator::make($data, $request->rules());

        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('email', $validator->errors()->toArray());
    }

    public function test_categorie_must_be_valid_option()
    {
        $data = [
            'naam' => 'Jan Jansen',
            'email' => 'jan@example.com',
            'categorie' => 'invalid_category',
            'beschrijving' => 'Test beschrijving'
        ];

        $request = new KlachtRequest();
        $validator = Validator::make($data, $request->rules());

        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('categorie', $validator->errors()->toArray());
    }

    public function test_all_valid_categories_are_accepted()
    {
        $validCategories = ['straatverlichting', 'zwerfvuil', 'groenvoorziening', 'wegdek', 'overig'];

        foreach ($validCategories as $category) {
            $data = [
                'naam' => 'Jan Jansen',
                'email' => 'jan@example.com',
                'categorie' => $category,
                'beschrijving' => 'Test beschrijving',
                'adres' => 'Test adres'
            ];

            $request = new KlachtRequest();
            $validator = Validator::make($data, $request->rules());

            $this->assertFalse($validator->fails(), "Category '{$category}' should be valid");
        }
    }

    public function test_beschrijving_is_required_and_has_maximum_length()
    {
        // Test required
        $data = [
            'naam' => 'Jan Jansen',
            'email' => 'jan@example.com',
            'categorie' => 'straatverlichting'
        ];

        $request = new KlachtRequest();
        $validator = Validator::make($data, $request->rules());

        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('beschrijving', $validator->errors()->toArray());

        // Test maximum length
        $data['beschrijving'] = str_repeat('a', 501); // 501 characters
        $validator = Validator::make($data, $request->rules());

        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('beschrijving', $validator->errors()->toArray());
    }

    public function test_adres_is_optional_but_has_maximum_length()
    {
        $data = [
            'naam' => 'Jan Jansen',
            'email' => 'jan@example.com',
            'categorie' => 'straatverlichting',
            'beschrijving' => 'Test beschrijving',
            'adres' => str_repeat('a', 256) // 256 characters
        ];

        $request = new KlachtRequest();
        $validator = Validator::make($data, $request->rules());

        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('adres', $validator->errors()->toArray());
    }

    public function test_gps_coordinates_are_optional_but_validated()
    {
        // Test invalid latitude
        $data = [
            'naam' => 'Jan Jansen',
            'email' => 'jan@example.com',
            'categorie' => 'straatverlichting',
            'beschrijving' => 'Test beschrijving',
            'latitude' => 91, // Invalid: > 90
            'longitude' => 4.9041
        ];

        $request = new KlachtRequest();
        $validator = Validator::make($data, $request->rules());

        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('latitude', $validator->errors()->toArray());

        // Test invalid longitude
        $data['latitude'] = 52.3676;
        $data['longitude'] = 181; // Invalid: > 180

        $validator = Validator::make($data, $request->rules());

        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('longitude', $validator->errors()->toArray());
    }

    public function test_fotos_array_has_maximum_limit()
    {
        $data = [
            'naam' => 'Jan Jansen',
            'email' => 'jan@example.com',
            'categorie' => 'straatverlichting',
            'beschrijving' => 'Test beschrijving',
            'adres' => 'Test adres',
            'fotos' => [
                UploadedFile::fake()->image('photo1.jpg'),
                UploadedFile::fake()->image('photo2.jpg'),
                UploadedFile::fake()->image('photo3.jpg'),
                UploadedFile::fake()->image('photo4.jpg') // 4 photos - exceeds limit of 3
            ]
        ];

        $request = new KlachtRequest();
        $validator = Validator::make($data, $request->rules());

        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('fotos', $validator->errors()->toArray());
    }

    public function test_foto_file_validation()
    {
        $data = [
            'naam' => 'Jan Jansen',
            'email' => 'jan@example.com',
            'categorie' => 'straatverlichting',
            'beschrijving' => 'Test beschrijving',
            'adres' => 'Test adres',
            'fotos' => [
                UploadedFile::fake()->create('document.pdf', 100, 'application/pdf') // Invalid file type
            ]
        ];

        $request = new KlachtRequest();
        $validator = Validator::make($data, $request->rules());

        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('fotos.0', $validator->errors()->toArray());
    }

    public function test_foto_size_validation()
    {
        $data = [
            'naam' => 'Jan Jansen',
            'email' => 'jan@example.com',
            'categorie' => 'straatverlichting',
            'beschrijving' => 'Test beschrijving',
            'adres' => 'Test adres',
            'fotos' => [
                UploadedFile::fake()->image('large.jpg')->size(6144) // 6MB - exceeds 5MB limit
            ]
        ];

        $request = new KlachtRequest();
        $validator = Validator::make($data, $request->rules());

        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('fotos.0', $validator->errors()->toArray());
    }

    public function test_custom_validation_messages_are_in_dutch()
    {
        $request = new KlachtRequest();
        $messages = $request->messages();

        $this->assertArrayHasKey('naam.required', $messages);
        $this->assertEquals('Naam is verplicht.', $messages['naam.required']);
        
        $this->assertArrayHasKey('email.required', $messages);
        $this->assertEquals('E-mailadres is verplicht.', $messages['email.required']);
        
        $this->assertArrayHasKey('categorie.required', $messages);
        $this->assertEquals('Categorie is verplicht.', $messages['categorie.required']);
    }

    public function test_custom_attributes_are_in_dutch()
    {
        $request = new KlachtRequest();
        $attributes = $request->attributes();

        $this->assertEquals('naam', $attributes['naam']);
        $this->assertEquals('e-mailadres', $attributes['email']);
        $this->assertEquals('categorie', $attributes['categorie']);
        $this->assertEquals('beschrijving', $attributes['beschrijving']);
    }

    public function test_custom_validation_requires_both_gps_coordinates()
    {
        $data = [
            'naam' => 'Jan Jansen',
            'email' => 'jan@example.com',
            'categorie' => 'straatverlichting',
            'beschrijving' => 'Test beschrijving',
            'latitude' => 52.3676,
            // longitude missing
        ];

        $request = new KlachtRequest($data);
        $validator = Validator::make($data, $request->rules());
        $request->withValidator($validator);

        $this->assertTrue($validator->fails());
        $errors = $validator->errors()->toArray();
        
        // Debug: see what errors we actually have
        $this->assertArrayHasKey('latitude', $errors, 'Expected latitude error. Actual errors: ' . json_encode($errors));
        $this->assertArrayHasKey('longitude', $errors, 'Expected longitude error. Actual errors: ' . json_encode($errors));
    }

    public function test_custom_validation_requires_address_or_gps()
    {
        $data = [
            'naam' => 'Jan Jansen',
            'email' => 'jan@example.com',
            'categorie' => 'straatverlichting',
            'beschrijving' => 'Test beschrijving',
            // No address or GPS coordinates
        ];

        $request = new KlachtRequest($data);
        $validator = Validator::make($data, $request->rules());
        $request->withValidator($validator);

        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('adres', $validator->errors()->toArray());
        $this->assertArrayHasKey('latitude', $validator->errors()->toArray());
    }

    public function test_validation_passes_with_address_only()
    {
        $data = [
            'naam' => 'Jan Jansen',
            'email' => 'jan@example.com',
            'categorie' => 'straatverlichting',
            'beschrijving' => 'Test beschrijving',
            'adres' => 'Hoofdstraat 1, Amsterdam'
            // No GPS coordinates
        ];

        $request = new KlachtRequest($data);
        $validator = Validator::make($data, $request->rules());
        $request->withValidator($validator);

        $this->assertFalse($validator->fails());
    }

    public function test_validation_passes_with_gps_only()
    {
        $data = [
            'naam' => 'Jan Jansen',
            'email' => 'jan@example.com',
            'categorie' => 'straatverlichting',
            'beschrijving' => 'Test beschrijving',
            'latitude' => 52.3676,
            'longitude' => 4.9041
            // No address
        ];

        $request = new KlachtRequest($data);
        $validator = Validator::make($data, $request->rules());
        $request->withValidator($validator);

        $this->assertFalse($validator->fails());
    }
}