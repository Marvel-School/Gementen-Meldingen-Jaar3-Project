<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdminNotitie extends Model
{
    use HasFactory;

    protected $table = 'admin_notities';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'klacht_id',
        'user_id',
        'notitie',
        'is_public'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_public' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Get the klacht that this note belongs to
     */
    public function klacht(): BelongsTo
    {
        return $this->belongsTo(Klacht::class);
    }

    /**
     * Get the user who created this note
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Boot the model to set default values
     */
    protected static function boot(): void
    {
        parent::boot();

        // Automatically set the user_id to the currently authenticated user when creating
        static::creating(function ($adminNotitie) {
            if (auth()->check() && !$adminNotitie->user_id) {
                $adminNotitie->user_id = auth()->id();
            }
        });
    }
}