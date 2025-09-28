<?php

namespace Tests\Unit;

use App\Services\FileUploadHelper;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FileUploadHelperTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('klacht_fotos');
    }

    public function test_generate_secure_filename_creates_unique_filename()
    {
        $file = UploadedFile::fake()->image('test.jpg');
        
        $filename1 = FileUploadHelper::generateSecureFilename($file);
        $filename2 = FileUploadHelper::generateSecureFilename($file);

        $this->assertNotEquals($filename1, $filename2);
        $this->assertStringEndsWith('.jpg', $filename1);
        $this->assertStringEndsWith('.jpg', $filename2);
    }

    public function test_generate_secure_filename_includes_timestamp()
    {
        $file = UploadedFile::fake()->image('test.jpg');
        $filename = FileUploadHelper::generateSecureFilename($file);
        
        $expectedDatePart = now()->format('Y-m-d');
        $this->assertStringContainsString($expectedDatePart, $filename);
    }

    public function test_generate_secure_filename_preserves_extension()
    {
        $jpgFile = UploadedFile::fake()->image('test.jpg');
        $pngFile = UploadedFile::fake()->image('test.png');
        
        $jpgFilename = FileUploadHelper::generateSecureFilename($jpgFile);
        $pngFilename = FileUploadHelper::generateSecureFilename($pngFile);

        $this->assertStringEndsWith('.jpg', $jpgFilename);
        $this->assertStringEndsWith('.png', $pngFilename);
    }

    public function test_generate_directory_path_returns_year_month_format()
    {
        $path = FileUploadHelper::generateDirectoryPath();
        $expectedPath = now()->format('Y/m');
        
        $this->assertEquals($expectedPath, $path);
    }

    public function test_get_storage_path_combines_directory_and_filename()
    {
        $filename = 'test_file.jpg';
        $path = FileUploadHelper::getStoragePath($filename);
        
        $expectedPath = now()->format('Y/m') . '/' . $filename;
        $this->assertEquals($expectedPath, $path);
    }

    public function test_validate_file_accepts_valid_jpg_file()
    {
        $file = UploadedFile::fake()->image('test.jpg', 100, 100)->size(1024); // 1MB
        $errors = FileUploadHelper::validateFile($file);
        
        $this->assertEmpty($errors);
    }

    public function test_validate_file_accepts_valid_png_file()
    {
        $file = UploadedFile::fake()->image('test.png', 100, 100)->size(1024); // 1MB
        $errors = FileUploadHelper::validateFile($file);
        
        $this->assertEmpty($errors);
    }

    public function test_validate_file_rejects_oversized_file()
    {
        // Create a file larger than 5MB (5120KB)
        $file = UploadedFile::fake()->image('large.jpg', 100, 100)->size(6144); // 6MB
        $errors = FileUploadHelper::validateFile($file);
        
        $this->assertNotEmpty($errors);
        $this->assertStringContainsString('te groot', $errors[0]);
        $this->assertStringContainsString('5MB', $errors[0]);
    }

    public function test_validate_file_rejects_invalid_mime_type()
    {
        $file = UploadedFile::fake()->create('document.pdf', 100, 'application/pdf');
        $errors = FileUploadHelper::validateFile($file);
        
        $this->assertNotEmpty($errors);
        $this->assertStringContainsString('jpg, jpeg, png', $errors[0]);
    }

    public function test_validate_file_rejects_non_image_file()
    {
        // Create a text file with image extension (security test)
        $file = UploadedFile::fake()->create('fake.jpg', 100, 'text/plain');
        $errors = FileUploadHelper::validateFile($file);
        
        $this->assertNotEmpty($errors);
    }

    public function test_validate_file_uses_custom_config_values()
    {
        // Temporarily override config
        config([
            'fileupload.max_file_size' => 1024, // 1MB
            'fileupload.allowed_mime_types' => ['image/jpeg'],
            'fileupload.allowed_extensions' => ['jpg']
        ]);

        // Test file size limit
        $largeFile = UploadedFile::fake()->image('large.jpg', 100, 100)->size(2048); // 2MB
        $errors = FileUploadHelper::validateFile($largeFile);
        $this->assertNotEmpty($errors);
        $this->assertStringContainsString('1MB', $errors[0]);

        // Test MIME type restriction
        $pngFile = UploadedFile::fake()->image('test.png', 100, 100)->size(512); // 0.5MB
        $errors = FileUploadHelper::validateFile($pngFile);
        $this->assertNotEmpty($errors);
        $this->assertStringContainsString('jpg', $errors[0]);
    }

    public function test_ensure_directory_exists_creates_directory()
    {
        $path = 'test/subdirectory/file.jpg';
        $directory = dirname($path); // 'test/subdirectory'
        
        // Ensure directory doesn't exist initially
        $this->assertFalse(Storage::disk('klacht_fotos')->exists($directory));
        
        FileUploadHelper::ensureDirectoryExists('klacht_fotos', $path);
        
        // Directory should now exist
        $this->assertTrue(Storage::disk('klacht_fotos')->exists($directory));
    }

    public function test_ensure_directory_exists_handles_existing_directory()
    {
        $path = 'existing/file.jpg';
        $directory = dirname($path);
        
        // Create directory first
        Storage::disk('klacht_fotos')->makeDirectory($directory);
        $this->assertTrue(Storage::disk('klacht_fotos')->exists($directory));
        
        // Should not throw error when directory already exists
        FileUploadHelper::ensureDirectoryExists('klacht_fotos', $path);
        
        // Directory should still exist
        $this->assertTrue(Storage::disk('klacht_fotos')->exists($directory));
    }

    public function test_validate_file_handles_multiple_errors()
    {
        // Create an oversized PDF file (multiple validation failures)
        $file = UploadedFile::fake()->create('document.pdf', 6144, 'application/pdf'); // 6MB PDF
        $errors = FileUploadHelper::validateFile($file);
        
        $this->assertGreaterThan(1, count($errors));
        
        // Should contain both size and type errors
        $allErrors = implode(' ', $errors);
        $this->assertStringContainsString('te groot', $allErrors);
        $this->assertStringContainsString('jpg, jpeg, png', $allErrors);
    }
}