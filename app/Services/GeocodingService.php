<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Service for geocoding addresses and reverse geocoding coordinates.
 * 
 * Uses OpenStreetMap's Nominatim API to convert between addresses
 * and geographic coordinates. Handles errors gracefully and logs
 * failures for debugging.
 */
class GeocodingService implements Contracts\GeocodingServiceInterface
{
    /** @var int Timeout in seconds for API requests */
    protected int $timeout;
    
    /** @var string Base URL for the geocoding API */
    protected string $baseUrl;

    public function __construct()
    {
        $this->timeout = config('services.geocoding.timeout', 10);
        $this->baseUrl = config('services.geocoding.base_url', 'https://nominatim.openstreetmap.org');
    }

    /**
     * Process location data from request input.
     * 
     * Handles both GPS coordinates and address input. If coordinates are provided,
     * they are used directly. If only an address is provided, it will be geocoded.
     * 
     * @param array $data Request data containing latitude, longitude, and/or address
     * @return array{latitude: float|null, longitude: float|null, address: string|null}
     */
    public function processLocation(array $data): array
    {
        $result = [
            'latitude' => null,
            'longitude' => null,
            'address' => null
        ];

        // If GPS coordinates are provided, use them
        if (!empty($data['latitude']) && !empty($data['longitude'])) {
            $result['latitude'] = $data['latitude'];
            $result['longitude'] = $data['longitude'];
            
            // Try to get address from coordinates (reverse geocoding)
            if (empty($data['adres'])) {
                $result['address'] = $this->reverseGeocode(
                    (float) $data['latitude'],
                    (float) $data['longitude']
                );
            } else {
                $result['address'] = $data['adres'];
            }
        }
        // If only address is provided, try to geocode it
        elseif (!empty($data['adres'])) {
            $result['address'] = $data['adres'];
            $coordinates = $this->geocodeAddress($data['adres']);
            
            if ($coordinates) {
                $result['latitude'] = $coordinates['latitude'];
                $result['longitude'] = $coordinates['longitude'];
            }
        }

        return $result;
    }

    /**
     * Geocode an address to get coordinates using Nominatim API.
     * 
     * @param string $address The address to geocode
     * @return array{latitude: float, longitude: float}|null Coordinates or null if not found
     */
    public function geocodeAddress(string $address): ?array
    {
        try {
            $response = Http::timeout($this->timeout)
                ->get("{$this->baseUrl}/search", [
                    'q' => $address . ', Nederland',
                    'format' => 'json',
                    'limit' => 1,
                    'countrycodes' => 'nl'
                ]);

            if ($response->successful() && !empty($response->json())) {
                $data = $response->json()[0];
                
                return [
                    'latitude' => (float) $data['lat'],
                    'longitude' => (float) $data['lon']
                ];
            }

            Log::warning('Geocoding returned no results', ['address' => $address]);
            return null;

        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            Log::error('Geocoding service unavailable', [
                'address' => $address,
                'error' => $e->getMessage()
            ]);
            return null;
        } catch (\Exception $e) {
            Log::error('Geocoding failed', [
                'address' => $address,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }

    /**
     * Reverse geocode coordinates to get address using Nominatim API.
     * 
     * @param float $latitude Latitude coordinate
     * @param float $longitude Longitude coordinate
     * @return string|null Human-readable address or null if not found
     */
    public function reverseGeocode(float $latitude, float $longitude): ?string
    {
        try {
            $response = Http::timeout($this->timeout)
                ->get("{$this->baseUrl}/reverse", [
                    'lat' => $latitude,
                    'lon' => $longitude,
                    'format' => 'json',
                    'countrycodes' => 'nl'
                ]);

            if ($response->successful() && !empty($response->json())) {
                $data = $response->json();
                
                // Build a readable address
                $addressParts = [];
                
                if (!empty($data['address']['house_number'])) {
                    $addressParts[] = $data['address']['road'] ?? '';
                    $addressParts[] = $data['address']['house_number'];
                } elseif (!empty($data['address']['road'])) {
                    $addressParts[] = $data['address']['road'];
                }
                
                if (!empty($data['address']['city'])) {
                    $addressParts[] = $data['address']['city'];
                } elseif (!empty($data['address']['town'])) {
                    $addressParts[] = $data['address']['town'];
                } elseif (!empty($data['address']['village'])) {
                    $addressParts[] = $data['address']['village'];
                }

                return implode(', ', array_filter($addressParts));
            }

            Log::warning('Reverse geocoding returned no results', [
                'latitude' => $latitude,
                'longitude' => $longitude
            ]);
            return null;

        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            Log::error('Geocoding service unavailable', [
                'latitude' => $latitude,
                'longitude' => $longitude,
                'error' => $e->getMessage()
            ]);
            return null;
        } catch (\Exception $e) {
            Log::error('Reverse geocoding failed', [
                'latitude' => $latitude,
                'longitude' => $longitude,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }
}
