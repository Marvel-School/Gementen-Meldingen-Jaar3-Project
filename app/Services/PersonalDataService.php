<?php

namespace App\Services;

use App\Models\Klacht;
use App\Models\User;
use App\Services\Contracts\PersonalDataServiceInterface;
use App\Services\Contracts\KlachtFotoServiceInterface;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

/**
 * Service for handling GDPR/AVG personal data operations.
 * 
 * This service encapsulates all business logic related to personal data
 * export, deletion, and management for data subject rights requests.
 */
class PersonalDataService implements PersonalDataServiceInterface
{
    public function __construct(
        private readonly KlachtFotoServiceInterface $fotoService
    ) {}

    /**
     * Export all personal data for a given email address.
     * 
     * @param string $email The email address to export data for
     * @return array The exported personal data
     */
    public function exportPersonalDataByEmail(string $email): array
    {
        $klachten = Klacht::withTrashed()
            ->where('email', $email)
            ->with(['fotos', 'notities.user'])
            ->get();

        return [
            'export_info' => [
                'email' => $email,
                'export_date' => Carbon::now()->toISOString(),
                'total_complaints' => $klachten->count(),
                'purpose' => 'Data Subject Rights Request - Personal Data Export'
            ],
            'complaints' => $klachten->map(function ($klacht) {
                return [
                    'complaint_id' => $klacht->id,
                    'naam' => $klacht->naam,
                    'email' => $klacht->email,
                    'categorie' => $klacht->categorie,
                    'beschrijving' => $klacht->beschrijving,
                    'adres' => $klacht->adres,
                    'latitude' => $klacht->latitude,
                    'longitude' => $klacht->longitude,
                    'status' => $klacht->status,
                    'submitted_at' => $klacht->created_at?->toISOString(),
                    'last_updated' => $klacht->updated_at?->toISOString(),
                    'archived_at' => $klacht->archived_at?->toISOString(),
                    'deleted_at' => $klacht->deleted_at?->toISOString(),
                    'photos' => $klacht->fotos->map(function ($foto) {
                        return [
                            'filename' => $foto->bestandsnaam,
                            'original_name' => $foto->originele_naam,
                            'uploaded_at' => $foto->created_at?->toISOString()
                        ];
                    }),
                    'admin_notes' => $klacht->notities->map(function ($notitie) {
                        return [
                            'note' => $notitie->notitie,
                            'added_by' => $notitie->user->name ?? 'Onbekend',
                            'added_at' => $notitie->created_at?->toISOString()
                        ];
                    })
                ];
            })
        ];
    }

    /**
     * Delete all personal data for a given email address.
     * 
     * @param string $email The email address to delete data for
     * @param int|null $currentUserId The ID of the user performing the deletion (to prevent self-deletion)
     * @return array Statistics about what was deleted
     * @throws \Exception If trying to delete own account
     */
    public function deletePersonalDataByEmail(string $email, ?int $currentUserId = null): array
    {
        // Find user account
        $user = User::where('email', $email)->first();
        
        // Prevent self-deletion
        if ($user && $currentUserId && $user->id === $currentUserId) {
            throw new \Exception("Cannot delete own account");
        }
        
        // Find all complaints for this email address
        $klachten = Klacht::withTrashed()
            ->where(function($query) use ($email, $user) {
                $query->where('email', $email);
                if ($user) {
                    $query->orWhere('user_id', $user->id);
                }
            })
            ->with(['fotos'])
            ->get();

        $statistics = [
            'email' => $email,
            'deleted_user' => false,
            'deleted_complaints' => 0,
            'deleted_photos' => 0,
            'deleted_notes' => 0,
        ];

        // Delete complaints and associated data
        foreach ($klachten as $klacht) {
            // Delete associated photos from storage
            $statistics['deleted_photos'] += $this->fotoService->deleteAllPhotos($klacht);
            
            // Count notes before deletion
            $statistics['deleted_notes'] += $klacht->notities()->count();
            
            // Force delete the complaint (cascades to photos and notes)
            $klacht->forceDelete();
            $statistics['deleted_complaints']++;
        }

        // Delete user account if exists
        if ($user) {
            $user->delete();
            $statistics['deleted_user'] = true;
        }

        // Log the deletion for audit purposes
        $this->logPersonalDataDeletion($statistics, $currentUserId);

        return $statistics;
    }

    /**
     * Check if personal data exists for a given email.
     * 
     * @param string $email The email address to check
     * @return bool True if data exists, false otherwise
     */
    public function hasPersonalData(string $email): bool
    {
        $hasUser = User::where('email', $email)->exists();
        $hasComplaints = Klacht::withTrashed()->where('email', $email)->exists();
        
        return $hasUser || $hasComplaints;
    }

    /**
     * Get personal data summary for a given email.
     * 
     * @param string $email The email address
     * @return array Summary of personal data
     */
    public function getPersonalDataSummary(string $email): array
    {
        $user = User::where('email', $email)->first();
        $complaintsCount = Klacht::withTrashed()->where('email', $email)->count();
        $photosCount = Klacht::withTrashed()
            ->where('email', $email)
            ->withCount('fotos')
            ->get()
            ->sum('fotos_count');

        return [
            'email' => $email,
            'has_user_account' => $user !== null,
            'user_name' => $user?->name,
            'complaints_count' => $complaintsCount,
            'photos_count' => $photosCount,
        ];
    }

    /**
     * Log personal data deletion for audit trail.
     * 
     * @param array $statistics Deletion statistics
     * @param int|null $deletedBy User ID who performed the deletion
     * @return void
     */
    private function logPersonalDataDeletion(array $statistics, ?int $deletedBy): void
    {
        Log::warning('Personal Data Deletion', [
            'email' => $statistics['email'],
            'deleted_user_account' => $statistics['deleted_user'],
            'deleted_complaints' => $statistics['deleted_complaints'],
            'deleted_photos' => $statistics['deleted_photos'],
            'deleted_notes' => $statistics['deleted_notes'],
            'deleted_by' => $deletedBy,
            'deleted_by_email' => $deletedBy ? User::find($deletedBy)?->email : null,
            'timestamp' => Carbon::now()->toISOString()
        ]);
    }

    /**
     * Generate filename for personal data export.
     * 
     * @param string $email The email address
     * @return string The filename
     */
    public function generateExportFilename(string $email): string
    {
        $sanitizedEmail = preg_replace('/[^a-zA-Z0-9_-]/', '_', $email);
        return "personal_data_export_{$sanitizedEmail}_" . Carbon::now()->format('Y-m-d_H-i-s') . ".json";
    }
}
