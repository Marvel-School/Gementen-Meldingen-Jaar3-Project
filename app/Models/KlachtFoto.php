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
     * Get file size in human readable format
     */
    public function getFileSizeAttribute(): string
    {
        if (!Storage::disk('klacht_fotos')->exists($this->bestandsnaam)) {
            return 'Onbekend';
        }
        
        $bytes = Storage::disk('klacht_fotos')->size($this->bestandsnaam);
        return app(\App\Services\FileUploadHelper::class)->formatFileSize($bytes);
    }
}