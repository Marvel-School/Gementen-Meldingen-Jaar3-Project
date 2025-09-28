<?php

namespace Tests\Unit;

use App\Models\Klacht;
use App\Models\KlachtFoto;
use App\Services\KlachtFotoService;
use App\Services\FileUploadHelper;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class KlachtFotoServiceTest extends TestCase
{
    use RefreshDatabase;

    protected KlachtFotoService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new KlachtFotoService();
        
        // Fake the storage disk
        Storage::fake('klacht_fotos');
    }

    public function test_process_uploads_handles_valid_files()
    {
        $klacht = Klacht::factory()->create();
        
        $files = [
            UploadedFile::fake()->image('photo1.jpg', 100, 100),
            UploadedFile::fake()->image('photo2.png', 200, 200)
        ];

        $result = $this->service->processUploads($klacht, $files);

        $this->assertArrayHasKey('files', $result);
        $this->assertArrayHasKey('errors', $result);
        $this->assertCount(2, $result['files']);
        $this->assertEmpty($result['errors']);

        // Verify database records were created
        $this->assertCount(2, $klacht->fresh()->fotos);
        
        // Verify files were stored
        foreach ($result['files'] as $foto) {
            $this->assertTrue(Storage::disk('klacht_fotos')->exists($foto->bestandsnaam));
        }
    }

    public function test_process_uploads_handles_empty_files_array()
    {
        $klacht = Klacht::factory()->create();
        
        $result = $this->service->processUploads($klacht, []);

        $this->assertArrayHasKey('files', $result);
        $this->assertArrayHasKey('errors', $result);
        $this->assertEmpty($result['files']);
        $this->assertEmpty($result['errors']);
    }

    public function test_process_uploads_handles_null_files()
    {
        $klacht = Klacht::factory()->create();
        
        $result = $this->service->processUploads($klacht, null);

        $this->assertArrayHasKey('files', $result);
        $this->assertArrayHasKey('errors', $result);
        $this->assertEmpty($result['files']);
        $this->assertEmpty($result['errors']);
    }

    public function test_process_uploads_skips_invalid_files()
    {
        $klacht = Klacht::factory()->create();
        
        $files = [
            UploadedFile::fake()->image('valid.jpg', 100, 100),
            null, // Invalid file
            'not_a_file', // Invalid file
        ];

        $result = $this->service->processUploads($klacht, $files);

        $this->assertCount(1, $result['files']); // Only valid file processed
        $this->assertEmpty($result['errors']);
    }

    public function test_process_uploads_handles_validation_errors()
    {
        $klacht = Klacht::factory()->create();
        
        $files = [
            UploadedFile::fake()->image('valid.jpg', 100, 100)->size(1024), // Valid
            UploadedFile::fake()->image('large.jpg', 100, 100)->size(6144), // Too large
            UploadedFile::fake()->create('document.pdf', 100, 'application/pdf'), // Wrong type
        ];

        $result = $this->service->processUploads($klacht, $files);

        $this->assertCount(1, $result['files']); // Only valid file processed
        $this->assertNotEmpty($result['errors']); // Should have validation errors
        
        // Check that errors contain expected messages
        $allErrors = implode(' ', $result['errors']);
        $this->assertStringContainsString('te groot', $allErrors);
    }

    public function test_delete_photo_removes_file_and_database_record()
    {
        $klacht = Klacht::factory()->create();
        $file = UploadedFile::fake()->image('test.jpg');
        
        $result = $this->service->processUploads($klacht, [$file]);
        $foto = $result['files'][0];

        // Verify file exists in storage
        $this->assertTrue(Storage::disk('klacht_fotos')->exists($foto->bestandsnaam));

        // Delete the photo
        $deleted = $this->service->deletePhoto($foto);

        $this->assertTrue($deleted);
        $this->assertFalse(Storage::disk('klacht_fotos')->exists($foto->bestandsnaam));
        $this->assertDatabaseMissing('klacht_fotos', ['id' => $foto->id]);
    }

    public function test_delete_photo_handles_missing_file()
    {
        $foto = KlachtFoto::factory()->create(['bestandsnaam' => 'nonexistent/file.jpg']);
        
        // File doesn't exist in storage
        $this->assertFalse(Storage::disk('klacht_fotos')->exists($foto->bestandsnaam));

        // Should still delete database record successfully
        $deleted = $this->service->deletePhoto($foto);

        $this->assertTrue($deleted);
        $this->assertDatabaseMissing('klacht_fotos', ['id' => $foto->id]);
    }

    public function test_delete_all_photos_removes_all_files_for_klacht()
    {
        $klacht = Klacht::factory()->create();
        
        $files = [
            UploadedFile::fake()->image('photo1.jpg'),
            UploadedFile::fake()->image('photo2.jpg'),
            UploadedFile::fake()->image('photo3.jpg')
        ];

        $result = $this->service->processUploads($klacht, $files);
        $this->assertCount(3, $result['files']);

        // Delete all photos
        $deleted = $this->service->deleteAllPhotos($klacht);

        $this->assertTrue($deleted);
        $this->assertCount(0, $klacht->fresh()->fotos);
        
        // Verify all files were removed from storage
        foreach ($result['files'] as $foto) {
            $this->assertFalse(Storage::disk('klacht_fotos')->exists($foto->bestandsnaam));
        }
    }

    public function test_get_photo_url_returns_correct_route()
    {
        $foto = KlachtFoto::factory()->create();
        $url = $this->service->getPhotoUrl($foto);
        
        $expectedUrl = route('klacht.foto', ['foto' => $foto->id]);
        $this->assertEquals($expectedUrl, $url);
    }

    public function test_cleanup_orphaned_files_removes_files_without_database_records()
    {
        // Create some files in storage without database records
        Storage::disk('klacht_fotos')->put('orphaned1.jpg', 'content');
        Storage::disk('klacht_fotos')->put('orphaned2.jpg', 'content');
        Storage::disk('klacht_fotos')->put('2024/01/orphaned3.jpg', 'content');
        
        // Create a file with a database record
        $foto = KlachtFoto::factory()->create(['bestandsnaam' => 'valid/file.jpg']);
        Storage::disk('klacht_fotos')->put($foto->bestandsnaam, 'content');

        $deletedCount = $this->service->cleanupOrphanedFiles();

        $this->assertEquals(3, $deletedCount);
        
        // Orphaned files should be gone
        $this->assertFalse(Storage::disk('klacht_fotos')->exists('orphaned1.jpg'));
        $this->assertFalse(Storage::disk('klacht_fotos')->exists('orphaned2.jpg'));
        $this->assertFalse(Storage::disk('klacht_fotos')->exists('2024/01/orphaned3.jpg'));
        
        // Valid file should remain
        $this->assertTrue(Storage::disk('klacht_fotos')->exists($foto->bestandsnaam));
    }

    public function test_get_file_size_returns_correct_format()
    {
        $foto = KlachtFoto::factory()->create(['bestandsnaam' => 'test/file.jpg']);
        
        // Create file with specific size (2KB)
        Storage::disk('klacht_fotos')->put($foto->bestandsnaam, str_repeat('a', 2048));

        $size = $this->service->getFileSize($foto);
        $this->assertEquals('2.00 KB', $size);
    }

    public function test_get_file_size_handles_nonexistent_file()
    {
        $foto = KlachtFoto::factory()->create(['bestandsnaam' => 'nonexistent/file.jpg']);
        
        $size = $this->service->getFileSize($foto);
        $this->assertEquals('Onbekend', $size);
    }

    public function test_store_file_creates_directory_structure()
    {
        $klacht = Klacht::factory()->create();
        $file = UploadedFile::fake()->image('test.jpg');
        
        $result = $this->service->processUploads($klacht, [$file]);
        $foto = $result['files'][0];
        
        // Verify the file was stored in a date-based directory structure
        $this->assertStringContainsString(now()->format('Y'), $foto->bestandsnaam);
        $this->assertStringContainsString(now()->format('m'), $foto->bestandsnaam);
        $this->assertTrue(Storage::disk('klacht_fotos')->exists($foto->bestandsnaam));
    }

    public function test_process_uploads_logs_errors_on_exception()
    {
        Log::shouldReceive('error')
            ->once()
            ->with('File upload error', \Mockery::type('array'));

        $klacht = Klacht::factory()->create();
        
        // Mock Storage to throw exception
        Storage::shouldReceive('disk->putFileAs')
            ->andThrow(new \Exception('Storage error'));

        $files = [UploadedFile::fake()->image('test.jpg')];
        $result = $this->service->processUploads($klacht, $files);

        $this->assertEmpty($result['files']);
        $this->assertNotEmpty($result['errors']);
    }
}