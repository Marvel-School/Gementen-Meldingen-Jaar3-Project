<?php

namespace App\Services;

use App\Models\Klacht;
use App\Services\Contracts\KlachtTrackingServiceInterface;

/**
 * Service for handling complaint tracking operations.
 * 
 * This service encapsulates the business logic for tracking complaints
 * using tracking codes, providing a clean abstraction layer.
 */
class KlachtTrackingService implements KlachtTrackingServiceInterface
{
    /**
     * Find a complaint by ID and tracking code.
     * 
     * @param int $id The complaint ID
     * @param string $code The tracking code
     * @return Klacht|null The complaint if found, null otherwise
     */
    public function findByTrackingCode(int $id, string $code): ?Klacht
    {
        return Klacht::where('id', $id)
            ->where('tracking_code', strtoupper($code))
            ->with(['fotos', 'statusHistory'])
            ->first();
    }

    /**
     * Validate tracking code format.
     * 
     * @param string $code The tracking code to validate
     * @return bool True if valid format, false otherwise
     */
    public function isValidTrackingCodeFormat(string $code): bool
    {
        // Format: KLACHT-XXXX-XXXX-XXXX (21 characters)
        return strlen($code) === 21 && 
               preg_match('/^KLACHT-[A-Z0-9]{4}-[A-Z0-9]{4}-[A-Z0-9]{4}$/', strtoupper($code));
    }

    /**
     * Get tracking URL for a complaint.
     * 
     * @param Klacht $klacht The complaint
     * @return string The tracking URL
     */
    public function getTrackingUrl(Klacht $klacht): string
    {
        return route('klacht.track.direct', [
            'id' => $klacht->id,
            'code' => $klacht->tracking_code
        ]);
    }
}
