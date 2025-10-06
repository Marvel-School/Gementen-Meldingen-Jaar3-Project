<?php

namespace App\Http\Controllers;

use App\Http\Requests\NotitieRequest;
use App\Http\Requests\StatusUpdateRequest;
use App\Models\AdminNotitie;
use App\Models\Klacht;
use App\Repositories\KlachtRepositoryInterface;
use App\Services\CacheService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Response;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function __construct(
        protected KlachtRepositoryInterface $klachtRepository
    ) {}

    /**
     * Show the admin dashboard with statistics and recent complaints.
     */
    public function dashboard(Request $request): View
    {
        // Use cached statistics if no filters are applied
        $hasFilters = $request->filled(['search', 'status', 'categorie']);
        
        if (!$hasFilters) {
            $statistics = CacheService::getDashboardStatistics();
        } else {
            // Calculate real statistics from repository when filters are applied
            $statistics = $this->klachtRepository->getStatistics();
        }

        // Get complaints using repository
        $filters = $request->only(['search', 'status', 'categorie']);
        $klachten = $this->klachtRepository->findActive($filters, 15);

        return view('admin.dashboard', compact(
            'statistics',
            'klachten'
        ));
    }

    /**
     * Show the map view with all complaints.
     */
    public function kaart(): View
    {
        return view('admin.kaart');
    }

    /**
     * API endpoint to get complaint markers for the map.
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function getKlachtenMarkers(): \Illuminate\Http\JsonResponse
    {
        $klachten = CacheService::getMapMarkers();
        
        // Return collection without wrapping in 'data' key for backward compatibility
        return response()->json(
            \App\Http\Resources\KlachtMarkerResource::collection($klachten)->resolve()
        );
    }

    /**
     * Show detailed view of a specific complaint.
     */
    public function klachtDetail(int $id): View
    {
        $klacht = $this->klachtRepository->findActiveById($id);
        
        if (!$klacht) {
            abort(404);
        }

        // Load relationships
        $klacht->load([
            'fotos:id,klacht_id,bestandsnaam,originele_naam,created_at',
            'notities:id,klacht_id,user_id,notitie,created_at',
            'notities.user:id,name'
        ]);

        return view('admin.klacht.show', compact('klacht'));
    }

    /**
     * Update the status of a complaint.
     */
    public function updateStatus(StatusUpdateRequest $request, int $id): RedirectResponse
    {
        $klacht = $this->klachtRepository->findActiveById($id);
        
        if (!$klacht) {
            abort(404);
        }
        
        // Authorize the action
        $this->authorize('update', $klacht);
        
        $this->klachtRepository->update($klacht, [
            'status' => $request->validated()['status']
        ]);

        return redirect()
            ->route('admin.klacht.detail', $id)
            ->with('success', 'Status succesvol bijgewerkt.');
    }

    /**
     * Add a new admin note to a complaint.
     */
    public function addNotitie(NotitieRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        
        AdminNotitie::create([
            'klacht_id' => $validated['klacht_id'],
            'notitie' => $validated['notitie'],
            'user_id' => auth()->id()
        ]);

        return redirect()
            ->route('admin.klacht.detail', $validated['klacht_id'])
            ->with('success', 'Notitie succesvol toegevoegd.');
    }

    /**
     * Archive a complaint (soft delete).
     */
    public function archiveKlacht(int $id): RedirectResponse
    {
        $klacht = $this->klachtRepository->findActiveById($id);
        
        if (!$klacht) {
            abort(404);
        }
        
        // Authorize the action
        $this->authorize('archive', $klacht);
        
        $this->klachtRepository->archive($klacht);

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Klacht succesvol gearchiveerd.');
    }

    /**
     * Permanently delete a complaint with confirmation.
     */
    public function deleteKlacht(int $id): RedirectResponse
    {
        $klacht = Klacht::findOrFail($id);
        
        // Authorize the action
        $this->authorize('delete', $klacht);
        
        // Delete associated photos from storage
        foreach ($klacht->fotos as $foto) {
            if (file_exists(storage_path('app/public/klacht-fotos/' . $foto->bestandsnaam))) {
                unlink(storage_path('app/public/klacht-fotos/' . $foto->bestandsnaam));
            }
        }
        
        // Delete the complaint using repository
        $this->klachtRepository->delete($klacht);

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Klacht permanent verwijderd.');
    }

    /**
     * Export complaints data to CSV for GDPR compliance and data portability.
     * 
     * @param Request $request
     * @return \Symfony\Component\HttpFoundation\StreamedResponse|\Illuminate\Http\JsonResponse
     */
    public function exportData(Request $request)
    {
        // Authorize the action
        $this->authorize('exportData', Klacht::class);

        $request->validate([
            'format' => 'required|in:csv,json',
            'include_archived' => 'boolean',
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date|after_or_equal:date_from',
            'status' => 'nullable|in:open,in_behandeling,gesloten',
            'categorie' => 'nullable|in:straatverlichting,zwerfvuil,groenvoorziening,wegdek,overig'
        ]);

        // Get complaints using repository
        $filters = $request->only(['include_archived', 'date_from', 'date_to', 'status', 'categorie']);
        $klachten = $this->klachtRepository->getForExport($filters);

        $format = $request->input('format', 'csv');
        $timestamp = Carbon::now()->format('Y-m-d_H-i-s');
        $filename = "klachten_export_{$timestamp}.{$format}";

        if ($format === 'csv') {
            return $this->exportToCsv($klachten, $filename);
        } else {
            return $this->exportToJson($klachten, $filename);
        }
    }

    /**
     * Export data to CSV format.
     * 
     * @param \Illuminate\Database\Eloquent\Collection $klachten
     * @param string $filename
     * @return \Symfony\Component\HttpFoundation\StreamedResponse
     */
    private function exportToCsv($klachten, string $filename)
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
     * Export data to JSON format.
     * 
     * @param \Illuminate\Database\Eloquent\Collection $klachten
     * @param string $filename
     * @return \Illuminate\Http\JsonResponse
     */
    private function exportToJson($klachten, string $filename)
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
}