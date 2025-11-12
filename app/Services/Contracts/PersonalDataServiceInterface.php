<?php

namespace App\Services\Contracts;

interface PersonalDataServiceInterface
{
    /**
     * Export all personal data for a given email address.
     * 
     * @param string $email The email address to export data for
     * @return array The exported personal data
     */
    public function exportPersonalDataByEmail(string $email): array;

    /**
     * Delete all personal data for a given email address.
     * 
     * @param string $email The email address to delete data for
     * @param int|null $currentUserId The ID of the user performing the deletion
     * @return array Statistics about what was deleted
     * @throws \Exception If trying to delete own account
     */
    public function deletePersonalDataByEmail(string $email, ?int $currentUserId = null): array;

    /**
     * Check if personal data exists for a given email.
     * 
     * @param string $email The email address to check
     * @return bool True if data exists, false otherwise
     */
    public function hasPersonalData(string $email): bool;

    /**
     * Get personal data summary for a given email.
     * 
     * @param string $email The email address
     * @return array Summary of personal data
     */
    public function getPersonalDataSummary(string $email): array;

    /**
     * Generate filename for personal data export.
     * 
     * @param string $email The email address
     * @return string The filename
     */
    public function generateExportFilename(string $email): string;
}
