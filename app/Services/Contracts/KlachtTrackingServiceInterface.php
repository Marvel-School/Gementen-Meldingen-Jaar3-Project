<?php

namespace App\Services\Contracts;

use App\Models\Klacht;

interface KlachtTrackingServiceInterface
{
    /**
     * Find a complaint by ID and tracking code.
     * 
     * @param int $id The complaint ID
     * @param string $code The tracking code
     * @return Klacht|null The complaint if found, null otherwise
     */
    public function findByTrackingCode(int $id, string $code): ?Klacht;

    /**
     * Validate tracking code format.
     * 
     * @param string $code The tracking code to validate
     * @return bool True if valid format, false otherwise
     */
    public function isValidTrackingCodeFormat(string $code): bool;

    /**
     * Get tracking URL for a complaint.
     * 
     * @param Klacht $klacht The complaint
     * @return string The tracking URL
     */
    public function getTrackingUrl(Klacht $klacht): string;
}
