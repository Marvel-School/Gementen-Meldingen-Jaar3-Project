<?php

namespace App\Services\Contracts;

/**
 * Interface for geocoding services.
 * 
 * Defines the contract for converting between addresses and coordinates.
 */
interface GeocodingServiceInterface
{
    /**
     * Process location data from request input.
     * 
     * @param array $data Request data containing latitude, longitude, and/or address
     * @return array{latitude: float|null, longitude: float|null, address: string|null}
     */
    public function processLocation(array $data): array;

    /**
     * Geocode an address to get coordinates.
     * 
     * @param string $address The address to geocode
     * @return array{latitude: float, longitude: float}|null Coordinates or null if not found
     */
    public function geocodeAddress(string $address): ?array;

    /**
     * Reverse geocode coordinates to get address.
     * 
     * @param float $latitude Latitude coordinate
     * @param float $longitude Longitude coordinate
     * @return string|null Human-readable address or null if not found
     */
    public function reverseGeocode(float $latitude, float $longitude): ?string;
}
