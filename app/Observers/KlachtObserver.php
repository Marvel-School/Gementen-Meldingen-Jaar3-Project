<?php

namespace App\Observers;

use App\Models\Klacht;
use App\Models\KlachtStatusHistory;
use App\Services\Contracts\CacheServiceInterface;

/**
 * Observer for Klacht model events.
 * 
 * Handles automatic status history tracking and cache invalidation
 * when complaints are created, updated, or deleted.
 */
class KlachtObserver
{
    public function __construct(
        private readonly CacheServiceInterface $cacheService
    ) {}

    /**
     * Handle the Klacht "creating" event.
     */
    public function creating(Klacht $klacht): void
    {
        // Any logic before creating
    }

    /**
     * Handle the Klacht "created" event.
     */
    public function created(Klacht $klacht): void
    {
        // Log initial status when created
        KlachtStatusHistory::create([
            'klacht_id' => $klacht->id,
            'old_status' => null,
            'new_status' => $klacht->status,
            'changed_by' => $klacht->user_id,
            'note' => 'Klacht ingediend'
        ]);

        // Clear caches when new complaint is created
        $this->cacheService->clearComplaintCaches();
    }

    /**
     * Handle the Klacht "updating" event.
     */
    public function updating(Klacht $klacht): void
    {
        // Track status changes
        if ($klacht->isDirty('status')) {
            KlachtStatusHistory::create([
                'klacht_id' => $klacht->id,
                'old_status' => $klacht->getOriginal('status'),
                'new_status' => $klacht->status,
                'changed_by' => auth()->id(),
            ]);
        }
    }

    /**
     * Handle the Klacht "updated" event.
     */
    public function updated(Klacht $klacht): void
    {
        // Clear caches when complaint is updated
        $this->cacheService->clearComplaintCaches();
    }

    /**
     * Handle the Klacht "deleted" event.
     */
    public function deleted(Klacht $klacht): void
    {
        // Clear caches when complaint is deleted
        $this->cacheService->clearComplaintCaches();
    }

    /**
     * Handle the Klacht "restored" event.
     */
    public function restored(Klacht $klacht): void
    {
        // Clear caches when complaint is restored
        $this->cacheService->clearComplaintCaches();
    }

    /**
     * Handle the Klacht "force deleted" event.
     */
    public function forceDeleted(Klacht $klacht): void
    {
        // Clear caches when complaint is force deleted
        $this->cacheService->clearComplaintCaches();
    }
}
