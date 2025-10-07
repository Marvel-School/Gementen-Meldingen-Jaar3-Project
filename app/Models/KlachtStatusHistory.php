<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KlachtStatusHistory extends Model
{
    use HasFactory;

    protected $table = 'klacht_status_history';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'klacht_id',
        'old_status',
        'new_status',
        'changed_by',
        'note'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Get the klacht this history belongs to
     */
    public function klacht(): BelongsTo
    {
        return $this->belongsTo(Klacht::class);
    }

    /**
     * Get the user who changed the status
     */
    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }

    /**
     * Get formatted status label
     */
    public function getNewStatusLabelAttribute(): string
    {
        return \App\Enums\KlachtStatus::tryFrom($this->new_status)?->label() ?? ucfirst($this->new_status);
    }

    /**
     * Get formatted old status label
     */
    public function getOldStatusLabelAttribute(): ?string
    {
        if (!$this->old_status) {
            return null;
        }

        return \App\Enums\KlachtStatus::tryFrom($this->old_status)?->label() ?? ucfirst($this->old_status);
    }
}
