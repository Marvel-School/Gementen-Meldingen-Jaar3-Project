<?php

namespace App\Services;

use App\Services\Contracts\DataExportServiceInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Response;
use Carbon\Carbon;

/**
 * Service for exporting complaint data in various formats.
 * Handles CSV and JSON export with proper formatting and headers.
 */
class DataExportService implements DataExportServiceInterface
{
    /**
     * Export complaints to CSV format.
     */
    public function exportToCsv(Collection $klachten, string $filename): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0'
        ];

        $callback = function() use ($klachten) {
            $file = fopen('php://output', 'w');
            
            // Add BOM for proper UTF-8 encoding in Excel
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            // CSV headers
            fputcsv($file, [
                'ID',
                'Naam',
                'Email',
                'Categorie',
                'Beschrijving',
                'Adres',
                'Latitude',
                'Longitude',
                'Status',
                'IP Adres',
                'Aangemaakt op',
                'Bijgewerkt op',
                'Gearchiveerd op',
                'Verwijderd op',
                'Aantal Fotos',
                'Aantal Notities'
            ], ';');

            foreach ($klachten as $klacht) {
                fputcsv($file, [
                    $klacht->id,
                    $klacht->naam,
                    $klacht->email,
                    $klacht->categorie,
                    $klacht->beschrijving,
                    $klacht->adres,
                    $klacht->latitude,
                    $klacht->longitude,
                    $klacht->status,
                    $klacht->ip_adres,
                    $klacht->created_at?->format('Y-m-d H:i:s'),
                    $klacht->updated_at?->format('Y-m-d H:i:s'),
                    $klacht->archived_at?->format('Y-m-d H:i:s'),
                    $klacht->deleted_at?->format('Y-m-d H:i:s'),
                    $klacht->fotos->count(),
                    $klacht->notities->count()
                ], ';');
            }

            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    /**
     * Export complaints to JSON format.
     */
    public function exportToJson(Collection $klachten, string $filename): \Illuminate\Http\JsonResponse
    {
        $data = [
            'export_info' => [
                'generated_at' => Carbon::now()->toISOString(),
                'total_records' => $klachten->count(),
                'format' => 'json'
            ],
            'klachten' => $klachten->map(function ($klacht) {
                return [
                    'id' => $klacht->id,
                    'naam' => $klacht->naam,
                    'email' => $klacht->email,
                    'categorie' => $klacht->categorie,
                    'beschrijving' => $klacht->beschrijving,
                    'adres' => $klacht->adres,
                    'latitude' => $klacht->latitude,
                    'longitude' => $klacht->longitude,
                    'status' => $klacht->status,
                    'ip_adres' => $klacht->ip_adres,
                    'created_at' => $klacht->created_at?->toISOString(),
                    'updated_at' => $klacht->updated_at?->toISOString(),
                    'archived_at' => $klacht->archived_at?->toISOString(),
                    'deleted_at' => $klacht->deleted_at?->toISOString(),
                    'fotos' => $klacht->fotos->map(function ($foto) {
                        return [
                            'id' => $foto->id,
                            'bestandsnaam' => $foto->bestandsnaam,
                            'originele_naam' => $foto->originele_naam,
                            'created_at' => $foto->created_at?->toISOString()
                        ];
                    }),
                    'notities' => $klacht->notities->map(function ($notitie) {
                        return [
                            'id' => $notitie->id,
                            'notitie' => $notitie->notitie,
                            'user_name' => $notitie->user->name ?? 'Onbekend',
                            'created_at' => $notitie->created_at?->toISOString()
                        ];
                    })
                ];
            })
        ];

        $headers = [
            'Content-Type' => 'application/json; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0'
        ];

        return Response::json($data, 200, $headers);
    }

    /**
     * Generate filename with timestamp.
     */
    public function generateFilename(string $prefix, string $extension): string
    {
        $timestamp = Carbon::now()->format('Y-m-d_H-i-s');
        return "{$prefix}_{$timestamp}.{$extension}";
    }
}
