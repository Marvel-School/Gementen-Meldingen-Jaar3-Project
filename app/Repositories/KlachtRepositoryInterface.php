<?php

namespace App\Repositories;

use App\Models\Klacht;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface KlachtRepositoryInterface
{
    /**
     * Find active (non-archived) complaints with optional filters.
     */
    public function findActive(array $filters = [], int $perPage = 15): LengthAwarePaginator;

    /**
     * Find complaints by user ID.
     */
    public function findByUser(int $userId, array $filters = [], int $perPage = 10): LengthAwarePaginator;

    /**
     * Get dashboard statistics.
     */
    public function getStatistics(): array;

    /**
     * Get user-specific statistics.
     */
    public function getUserStatistics(int $userId): array;

    /**
     * Get map markers (complaints with coordinates).
     */
    public function getMapMarkers(): Collection;

    /**
     * Find complaint by ID with relationships.
     */
    public function findWithRelations(int $id, array $relations = []): ?Klacht;

    /**
     * Find active complaint by ID.
     */
    public function findActiveById(int $id): ?Klacht;

    /**
     * Create a new complaint.
     */
    public function create(array $data): Klacht;

    /**
     * Update a complaint.
     */
    public function update(Klacht $klacht, array $data): bool;

    /**
     * Archive a complaint.
     */
    public function archive(Klacht $klacht): bool;

    /**
     * Unarchive a complaint.
     */
    public function unarchive(Klacht $klacht): bool;

    /**
     * Delete a complaint.
     */
    public function delete(Klacht $klacht): bool;

    /**
     * Get archived complaints.
     */
    public function getArchived(int $perPage = 15): LengthAwarePaginator;

    /**
     * Find archived complaint by ID.
     */
    public function findArchivedById(int $id): Klacht;

    /**
     * Get complaints for export with filters.
     */
    public function getForExport(array $filters = []): Collection;
}
