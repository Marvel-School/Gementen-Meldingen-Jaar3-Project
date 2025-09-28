<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Klacht extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'klachten';

    /**
     * The relationships that should always be loaded.
     */
    protected $with = [];

    protected $fillable = [
        'naam',
        'email',
        'categorie',
        'beschrijving',
        'adres',
        'latitude',
        'longitude',
        'status',
        'ip_adres'
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'archived_at' => 'datetime'
    ];

    /**
     * Get all photos associated with this klacht
     */
    public function fotos(): HasMany
    {
        return $this->hasMany(KlachtFoto::class);
    }

    /**
     * Get all admin notes associated with this klacht
     */
    public function notities(): HasMany
    {
        return $this->hasMany(AdminNotitie::class);
    }

    /**
     * Scope to get only open klachten
     */
    public function scopeOpen($query)
    {
        return $query->where('status', 'open');
    }

    /**
     * Scope to get only non-archived klachten
     */
    public function scopeNietGearchiveerd($query)
    {
        return $query->whereNull('archived_at');
    }

    /**
     * Get the human-readable status label
     */
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'open' => 'Open',
            'in_behandeling' => 'In behandeling',
            'gesloten' => 'Gesloten',
            default => 'Onbekend'
        };
    }

    /**
     * Get a shortened description for display purposes
     */
    public function getKorteDescriptieAttribute(): string
    {
        if (!$this->beschrijving) {
            return '';
        }
        
        return strlen($this->beschrijving) > 100 
            ? substr($this->beschrijving, 0, 100) . '...'
            : $this->beschrijving;
    }

    /**
     * Scope for efficient dashboard queries with counts
     */
    public function scopeWithCounts($query)
    {
        return $query->withCount(['fotos', 'notities']);
    }

    /**
     * Scope for map queries with minimal data
     */
    public function scopeForMap($query)
    {
        return $query->select('id', 'naam', 'categorie', 'beschrijving', 'status', 'latitude', 'longitude', 'created_at', 'adres')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude');
    }

    /**
     * Scope for dashboard list with optimized loading
     */
    public function scopeForDashboard($query)
    {
        return $query->with(['fotos:id,klacht_id,bestandsnaam'])
            ->withCount(['fotos', 'notities']);
    }

    /**
     * Scope for detailed view with all relationships
     */
    public function scopeForDetail($query)
    {
        return $query->with([
            'fotos:id,klacht_id,bestandsnaam,originele_naam,created_at',
            'notities:id,klacht_id,user_id,notitie,created_at',
            'notities.user:id,name'
        ]);
    }
}