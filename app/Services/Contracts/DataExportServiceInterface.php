<?php

namespace App\Services\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

interface DataExportServiceInterface
{
    /**
     * Export complaints to CSV format
     */
    public function exportToCsv(Collection $klachten, string $filename): StreamedResponse;

    /**
     * Export complaints to JSON format
     */
    public function exportToJson(Collection $klachten, string $filename): JsonResponse;

    /**
     * Generate filename with timestamp
     */
    public function generateFilename(string $prefix, string $extension): string;
}
