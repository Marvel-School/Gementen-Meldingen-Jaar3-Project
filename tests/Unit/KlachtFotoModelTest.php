<?php

namespace Tests\Unit;

use App\Models\Klacht;
use App\Models\KlachtFoto;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class KlachtFotoModelTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('klacht_fotos');
    }

    public function test_klacht_foto_has_correct_fillable_fields()
    {
        $fillable = [
            'klacht_id',
            'bestandsnaam',
            'originele_naam'
        ];

        $foto = new KlachtFoto();
        $this->assertEquals($fillable, $foto->getFillable());
    }

    public function test_klacht_foto_belongs_to_klacht()
    {
        $klacht = Klacht::factory()->create();
        $foto = KlachtFoto::factory()->create(['klacht_id' => $klacht->id]);

        $this->assertInstanceOf(Klacht::class, $foto->klacht);
        $this->assertEquals($klacht->id, $foto->klacht->id);
    }

    public function test_url_attribute_returns_correct_route()
    {
        $foto = KlachtFoto::factory()->create();
        
        $expectedUrl = route('klacht.foto', ['foto' => $foto->id]);
        $this->assertEquals($expectedUrl, $foto->url);
    }

    public function test_download_url_attribute_returns_correct_route()
    {
        $foto = KlachtFoto::factory()->create();
        
        $expectedUrl = route('klacht.foto.download', ['foto' => $foto->id]);
        $this->assertEquals($expectedUrl, $foto->download_url);
    }

    public function test_delete_file_removes_file_from_storage()
    {
        $foto = KlachtFoto::factory()->create(['bestandsnaam' => 'test/photo.jpg']);
        
        // Create a fake file in storage
        Storage::disk('klacht_fotos')->put($foto->bestandsnaam, 'fake content');
        $this->assertTrue(Storage::disk('klacht_fotos')->exists($foto->bestandsnaam));

        // Delete the file
        $result = $foto->deleteFile();

        $this->assertTrue($result);
        $this->assertFalse(Storage::disk('klacht_fotos')->exists($foto->bestandsnaam));
    }

    public function test_delete_file_returns_true_when_file_does_not_exist()
    {
        $foto = KlachtFoto::factory()->create(['bestandsnaam' => 'nonexistent/photo.jpg']);
        
        // Ensure file doesn't exist
        $this->assertFalse(Storage::disk('klacht_fotos')->exists($foto->bestandsnaam));

        // Delete should still return true
        $result = $foto->deleteFile();
        $this->assertTrue($result);
    }

    public function test_delete_method_removes_both_file_and_database_record()
    {
        $foto = KlachtFoto::factory()->create(['bestandsnaam' => 'test/photo.jpg']);
        $fotoId = $foto->id;
        
        // Create a fake file in storage
        Storage::disk('klacht_fotos')->put($foto->bestandsnaam, 'fake content');

        // Delete the model
        $foto->delete();

        // Both file and database record should be gone
        $this->assertFalse(Storage::disk('klacht_fotos')->exists($foto->bestandsnaam));
        $this->assertDatabaseMissing('klacht_fotos', ['id' => $fotoId]);
    }

    public function test_force_delete_method_removes_both_file_and_database_record()
    {
        $foto = KlachtFoto::factory()->create(['bestandsnaam' => 'test/photo.jpg']);
        $fotoId = $foto->id;
        
        // Create a fake file in storage
        Storage::disk('klacht_fotos')->put($foto->bestandsnaam, 'fake content');

        // Force delete the model
        $foto->forceDelete();

        // Both file and database record should be gone
        $this->assertFalse(Storage::disk('klacht_fotos')->exists($foto->bestandsnaam));
        $this->assertDatabaseMissing('klacht_fotos', ['id' => $fotoId]);
    }

    public function test_file_size_attribute_returns_correct_format_for_bytes()
    {
        $foto = KlachtFoto::factory()->create(['bestandsnaam' => 'test/small.jpg']);
        
        // Create a small file (500 bytes)
        Storage::disk('klacht_fotos')->put($foto->bestandsnaam, str_repeat('a', 500));

        $this->assertEquals('500 bytes', $foto->file_size);
    }

    public function test_file_size_attribute_returns_correct_format_for_kilobytes()
    {
        $foto = KlachtFoto::factory()->create(['bestandsnaam' => 'test/medium.jpg']);
        
        // Create a medium file (2KB)
        Storage::disk('klacht_fotos')->put($foto->bestandsnaam, str_repeat('a', 2048));

        $this->assertEquals('2.00 KB', $foto->file_size);
    }

    public function test_file_size_attribute_returns_correct_format_for_megabytes()
    {
        $foto = KlachtFoto::factory()->create(['bestandsnaam' => 'test/large.jpg']);
        
        // Create a large file (2MB)
        Storage::disk('klacht_fotos')->put($foto->bestandsnaam, str_repeat('a', 2097152));

        $this->assertEquals('2.00 MB', $foto->file_size);
    }

    public function test_file_size_attribute_returns_unknown_for_nonexistent_file()
    {
        $foto = KlachtFoto::factory()->create(['bestandsnaam' => 'nonexistent/photo.jpg']);
        
        $this->assertEquals('Onbekend', $foto->file_size);
    }

    public function test_klacht_foto_can_be_created_with_valid_data()
    {
        $klacht = Klacht::factory()->create();
        $data = [
            'klacht_id' => $klacht->id,
            'bestandsnaam' => '2024/01/test_photo.jpg',
            'originele_naam' => 'my_photo.jpg'
        ];

        $foto = KlachtFoto::create($data);

        $this->assertDatabaseHas('klacht_fotos', $data);
        $this->assertEquals($data['bestandsnaam'], $foto->bestandsnaam);
        $this->assertEquals($data['originele_naam'], $foto->originele_naam);
    }
}