<?php

namespace App\Repositories;

use App\Models\Klacht;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Repository for managing Klacht (complaint) data access.
 * 
 * This repository handles all database operations for complaints,
 * providing a clean abstraction layer between controllers and models.
 */
class KlachtRepository implements KlachtRepositoryInterface
{
    /**
     * Find active (non-archived) complaints with optional filters.
     * 
     * @param array $filters Optional filters (search, status, categorie, show_archived)
     * @param int $perPage Number of items per page
     * @return LengthAwarePaginator Paginated complaints
     */
    public function findActive(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = Klacht::query();
        
        // Include archived complaints if requested
        if (empty($filters['show_archived'])) {
            $query->nietGearchiveerd();
        }
        
        $query->forDashboard();

        // Apply search filter
        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function($q) use ($search) {
                $q->where('beschrijving', 'like', "%{$search}%")
                  ->orWhere('naam', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('adres', 'like', "%{$search}%")
                  ->orWhere('id', 'like', "%{$search}%");
            });
        }

        // Apply status filter
        if (!empty($filters['status'])) {
            $statusMap = [
                'nieuw' => 'open',
                'in_behandeling' => 'in_behandeling',
                'opgelost' => 'gesloten',
                'gesloten' => 'gesloten'
            ];
            
            if (isset($statusMap[$filters['status']])) {
                $query->where('status', $statusMap[$filters['status']]);
            }
        }

        // Apply category filter
        if (!empty($filters['categorie'])) {
            $query->where('categorie', $filters['categorie']);
        }

        return $query->orderBy('created_at', 'desc')->paginate($perPage);
    }

    /**
     * Find complaints by user ID.
     */
    public function findByUser(int $userId, array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = Klacht::where('user_id', $userId)
            ->with(['fotos:id,klacht_id,bestandsnaam'])
            ->withCount(['fotos', 'notities']);

        // Apply status filter
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        // Apply category filter
        if (!empty($filters['categorie'])) {
            $query->where('categorie', $filters['categorie']);
        }

        return $query->orderBy('created_at', 'desc')->paginate($perPage);
    }

    /**
     * Get dashboard statistics using a single optimized query.
     * 
     * Uses a single SQL query with CASE statements to count complaints
     * by status, reducing database load compared to multiple queries.
     * 
     * @return array{total: int, nieuw: int, in_behandeling: int, opgelost: int}
     */
    public function getStatistics(): array
    {
        $stats = Klacht::nietGearchiveerd()
            ->selectRaw('
                COUNT(*) as total,
                SUM(CASE WHEN status = "open" THEN 1 ELSE 0 END) as nieuw,
                SUM(CASE WHEN status = "in_behandeling" THEN 1 ELSE 0 END) as in_behandeling,
                SUM(CASE WHEN status = "gesloten" THEN 1 ELSE 0 END) as opgelost
            ')
            ->first();

        return [
            'total' => (int) $stats->total,
            'nieuw' => (int) $stats->nieuw,
            'in_behandeling' => (int) $stats->in_behandeling,
            'opgelost' => (int) $stats->opgelost,
        ];
    }

    /**
     * Get user-specific statistics using a single optimized query.
     */
    public function getUserStatistics(int $userId): array
    {
        $stats = Klacht::where('user_id', $userId)
            ->selectRaw('
                COUNT(*) as total,
                SUM(CASE WHEN status = "open" THEN 1 ELSE 0 END) as open,
                SUM(CASE WHEN status = "in_behandeling" THEN 1 ELSE 0 END) as in_behandeling,
                SUM(CASE WHEN status = "gesloten" THEN 1 ELSE 0 END) as gesloten
            ')
            ->first();

        return [
            'total' => (int) $stats->total,
            'open' => (int) $stats->open,
            'in_behandeling' => (int) $stats->in_behandeling,
            'gesloten' => (int) $stats->gesloten,
        ];
    }

    /**
     * Get map markers (complaints with coordinates).
     */
    public function getMapMarkers(): Collection
    {
        return Klacht::nietGearchiveerd()->forMap()->get();
    }

    /**
     * Find complaint by ID with relationships.
     */
    public function findWithRelations(int $id, array $relations = []): ?Klacht
    {
        $query = Klacht::query();

        if (!empty($relations)) {
            $query->with($relations);
        } else {
            $query->forDetail();
        }

        return $query->find($id);
    }

    /**
     * Find active complaint by ID.
     */
    public function findActiveById(int $id): ?Klacht
    {
        return Klacht::nietGearchiveerd()->find($id);
    }

    /**
     * Create a new complaint.
     */
    public function create(array $data): Klacht
    {
        return Klacht::create($data);
    }

    /**
     * Update a complaint.
     */
    public function update(Klacht $klacht, array $data): bool
    {
        return $klacht->update($data);
    }

    /**
     * Archive a complaint.
     */
    public function archive(Klacht $klacht): bool
    {
        return $klacht->update(['archived_at' => now()]);
    }

    /**
     * Unarchive a complaint.
     */
    public function unarchive(Klacht $klacht): bool
    {
        return $klacht->update(['archived_at' => null]);
    }

    /**
     * Delete a complaint.
     */
    public function delete(Klacht $klacht): bool
    {
        return $klacht->delete();
    }

    /**
     * Get archived complaints.
     */
    public function getArchived(int $perPage = 15): LengthAwarePaginator
    {
        return Klacht::whereNotNull('archived_at')
            ->forDashboard()
            ->orderBy('archived_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Find archived complaint by ID.
     */
    public function findArchivedById(int $id): Klacht
    {
        return Klacht::whereNotNull('archived_at')->findOrFail($id);
    }

    /**
     * Get complaints for export with filters.
     */
    public function getForExport(array $filters = []): Collection
    {
        $query = Klacht::with(['fotos', 'notities.user'])
            ->withCount(['fotos', 'notities']);

        // Include archived complaints if requested
        if (!empty($filters['include_archived'])) {
            $query->withTrashed();
        } else {
            $query->nietGearchiveerd();
        }

        // Apply date filters
        if (!empty($filters['date_from'])) {
            $query->where('created_at', '>=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $query->where('created_at', '<=', $filters['date_to'] . ' 23:59:59');
        }

        // Apply status filter
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        // Apply category filter
        if (!empty($filters['categorie'])) {
            $query->where('categorie', $filters['categorie']);
        }

        return $query->orderBy('created_at', 'desc')->get();
    }
}
