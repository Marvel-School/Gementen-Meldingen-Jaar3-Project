<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class KlachtFoto extends Model
{
    use HasFactory;

    protected $table = 'klacht_fotos';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'klacht_id',
        'bestandsnaam',
        'originele_naam'
    ];

    /**
     * Get the klacht that owns this photo
     */
    public function klacht(): BelongsTo
    {
        return $this->belongsTo(Klacht::class);
    }

    /**
     * Get the secure URL for the photo file
     */
    public function getUrlAttribute(): string
    {
        return route('klacht.foto', ['foto' => $this->id]);
    }

    /**
     * Get the download URL for the photo file
     */
    public function getDownloadUrlAttribute(): string
    {
        return route('klacht.foto.download', ['foto' => $this->id]);
    }

    /**
     * Delete the physical file from storage
     */
    public function deleteFile(): bool
    {
        if (Storage::disk('klacht_fotos')->exists($this->bestandsnaam)) {
            return Storage::disk('klacht_fotos')->delete($this->bestandsnaam);
        }
        
        return true; // File doesn't exist, consider it deleted
    }

    /**
     * Override the delete method to also remove the physical file
     */
    public function delete()
    {
        $this->deleteFile();
        return parent::delete();
    }

    /**
     * Force delete the model and file
     */
    public function forceDelete()
    {
        $this->deleteFile();
        return parent::forceDelete();
    }

    /**
     * Get file size in human readable format
     */
    public function getFileSizeAttribute(): string
    {
        if (!Storage::disk('klacht_fotos')->exists($this->bestandsnaam)) {
            return 'Onbekend';
        }
        
        $bytes = Storage::disk('klacht_fotos')->size($this->bestandsnaam);
        
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        } else {
            return $bytes . ' bytes';
        }
    }
}