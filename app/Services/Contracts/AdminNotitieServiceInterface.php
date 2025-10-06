<?php

namespace App\Services\Contracts;

use App\Models\AdminNotitie;

interface AdminNotitieServiceInterface
{
    /**
     * Create a new admin note for a complaint.
     */
    public function create(int $klachtId, string $notitie, ?int $userId = null): AdminNotitie;

    /**
     * Delete an admin note.
     */
    public function delete(AdminNotitie $notitie): bool;

    /**
     * Update an admin note.
     */
    public function update(AdminNotitie $notitie, string $newNotitie): bool;
}
