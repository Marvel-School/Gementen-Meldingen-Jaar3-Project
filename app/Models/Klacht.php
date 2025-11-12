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
     *
     * @var array<int, string>
     */
    protected $with = [];

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'naam',
        'email',
        'categorie',
        'beschrijving',
        'adres',
        'latitude',
        'longitude',
        'status',
        'ip_adres',
        'user_id',
        'tracking_code',
        'archived_at'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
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
     * Get status history for this klacht
     */
    public function statusHistory(): HasMany
    {
        return $this->hasMany(KlachtStatusHistory::class);
    }

    /**
     * Get the user who submitted this klacht (if registered)
     */
    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope to get only open klachten
     */
    public function scopeOpen($query): void
    {
        $query->where('status', 'open');
    }

    /**
     * Scope to get only non-archived klachten
     */
    public function scopeNietGearchiveerd($query): void
    {
        $query->whereNull('archived_at');
    }



    /**
     * Get the human-readable status label
     */
    public function getStatusLabelAttribute(): string
    {
        return \App\Enums\KlachtStatus::tryFrom($this->status)?->label() ?? 'Onbekend';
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
    public function scopeWithCounts($query): void
    {
        $query->withCount(['fotos', 'notities']);
    }

    /**
     * Scope for map queries with minimal data
     */
    public function scopeForMap($query): void
    {
        $query->select('id', 'naam', 'categorie', 'beschrijving', 'status', 'latitude', 'longitude', 'created_at', 'adres')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude');
    }

    /**
     * Scope for dashboard list with optimized loading
     */
    public function scopeForDashboard($query): void
    {
        $query->with(['fotos:id,klacht_id,bestandsnaam'])
            ->withCount(['fotos', 'notities']);
    }

    /**
     * Scope for detailed view with all relationships
     */
    public function scopeForDetail($query): void
    {
        $query->with([
            'fotos:id,klacht_id,bestandsnaam,originele_naam,created_at',
            'notities:id,klacht_id,user_id,notitie,created_at',
            'notities.user:id,name'
        ]);
    }

    /**
     * Generate a unique tracking code for anonymous klacht tracking
     */
    public static function generateTrackingCode(): string
    {
        do {
            // Generate format: KLACHT-XXXX-XXXX-XXXX
            $code = 'KLACHT-' . strtoupper(\Illuminate\Support\Str::random(4)) . '-' . 
                    strtoupper(\Illuminate\Support\Str::random(4)) . '-' . 
                    strtoupper(\Illuminate\Support\Str::random(4));
        } while (self::where('tracking_code', $code)->exists());
        
        return $code;
    }

    /**
     * Boot method to auto-generate tracking code
     */
    protected static function boot(): void
    {
        parent::boot();
        
        static::creating(function ($klacht) {
            if (empty($klacht->tracking_code)) {
                $klacht->tracking_code = self::generateTrackingCode();
            }
        });
    }
}