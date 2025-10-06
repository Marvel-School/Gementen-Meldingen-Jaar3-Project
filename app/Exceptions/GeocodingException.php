<?php

namespace App\Exceptions;

use Exception;

class GeocodingException extends Exception
{
    public static function addressNotFound(string $address): self
    {
        return new self("Could not geocode address: {$address}");
    }

    public static function coordinatesNotFound(float $lat, float $lng): self
    {
        return new self("Could not reverse geocode coordinates: {$lat}, {$lng}");
    }

    public static function serviceUnavailable(): self
    {
        return new self("Geocoding service is currently unavailable");
    }
}
