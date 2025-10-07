<?php

namespace App\Services;

use App\Models\AdminNotitie;
use App\Services\Contracts\AdminNotitieServiceInterface;

class AdminNotitieService implements AdminNotitieServiceInterface
{
    /**
     * Create a new admin note for a complaint.
     */
    public function create(int $klachtId, string $notitie, ?int $userId = null): AdminNotitie
    {
        return AdminNotitie::create([
            'klacht_id' => $klachtId,
            'notitie' => $notitie,
            'user_id' => $userId ?? auth()->id()
        ]);
    }

    /**
     * Delete an admin note.
     */
    public function delete(AdminNotitie $notitie): bool
    {
        return $notitie->delete();
    }

    /**
     * Update an admin note.
     */
    public function update(AdminNotitie $notitie, string $newNotitie): bool
    {
        return $notitie->update(['notitie' => $newNotitie]);
    }
}
