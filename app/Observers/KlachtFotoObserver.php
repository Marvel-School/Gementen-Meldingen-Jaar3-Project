<?php

namespace App\Observers;

use App\Models\KlachtFoto;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

/**
 * Observer for KlachtFoto model events.
 * 
 * Handles automatic file deletion when photo records are deleted.
 */
class KlachtFotoObserver
{
    /**
     * Handle the KlachtFoto "deleting" event.
     */
    public function deleting(KlachtFoto $foto): void
    {
        try {
            $disk = config('fileupload.disk', 'klacht_fotos');
            
            if (Storage::disk($disk)->exists($foto->bestandsnaam)) {
                Storage::disk($disk)->delete($foto->bestandsnaam);
                
                Log::info('Photo file deleted', [
                    'foto_id' => $foto->id,
                    'filename' => $foto->bestandsnaam
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Failed to delete photo file', [
                'foto_id' => $foto->id,
                'filename' => $foto->bestandsnaam,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Handle the KlachtFoto "force deleting" event.
     */
    public function forceDeleting(KlachtFoto $foto): void
    {
        // Same logic as deleting
        $this->deleting($foto);
    }
}
