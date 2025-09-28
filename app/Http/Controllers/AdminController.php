<?php

namespace App\Http\Controllers;

use App\Http\Requests\NotitieRequest;
use App\Http\Requests\StatusUpdateRequest;
use App\Models\AdminNotitie;
use App\Models\Klacht;
use App\Services\CacheService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class AdminController extends Controller
{
    /**
     * Show the admin dashboard with statistics and recent complaints.
     */
    public function dashboard(Request $request)
    {
        // Use cached statistics if no filters are applied
        $hasFilters = $request->filled(['search', 'status', 'categorie']);
        
        if (!$hasFilters) {
            $statistics = CacheService::getDashboardStatistics();
        } else {
            // Calculate real statistics from database when filters are applied
            $statistics = [
                'total' => Klacht::nietGearchiveerd()->count(),
                'nieuw' => Klacht::nietGearchiveerd()->where('status', 'open')->count(),
                'in_behandeling' => Klacht::nietGearchiveerd()->where('status', 'in_behandeling')->count(),
                'opgelost' => Klacht::nietGearchiveerd()->where('status', 'gesloten')->count(),
            ];
        }

        // Build optimized query for complaints list
        $query = Klacht::nietGearchiveerd()->forDashboard();

        // Handle search functionality
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('beschrijving', 'like', "%{$search}%")
                  ->orWhere('naam', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('adres', 'like', "%{$search}%")
                  ->orWhere('id', 'like', "%{$search}%");
            });
        }

        // Handle status filtering
        if ($request->filled('status')) {
            $status = $request->input('status');
            // Map view status names to database status names
            $statusMap = [
                'nieuw' => 'open',
                'in_behandeling' => 'in_behandeling',
                'opgelost' => 'gesloten',
                'gesloten' => 'gesloten'
            ];
            
            if (isset($statusMap[$status])) {
                $query->where('status', $statusMap[$status]);
            }
        }

        // Handle category filtering
        if ($request->filled('categorie')) {
            $query->where('categorie', $request->input('categorie'));
        }

        // Get paginated results
        $klachten = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('admin.dashboard', compact(
            'statistics',
            'klachten'
        ));
    }

    /**
     * Show the map view with all complaints.
     */
    public function kaart()
    {
        return view('admin.kaart');
    }

    /**
     * API endpoint to get complaint markers for the map.
     */
    public function getKlachtenMarkers()
    {
        $klachten = CacheService::getMapMarkers();

        // Return the raw data that JavaScript expects
        $markers = $klachten->map(function ($klacht) {
            return [
                'id' => $klacht->id,
                'naam' => $klacht->naam,
                'categorie' => $klacht->categorie,
                'beschrijving' => $klacht->beschrijving,
                'status' => $klacht->status,
                'latitude' => (float) $klacht->latitude,
                'longitude' => (float) $klacht->longitude,
                'created_at' => $klacht->created_at->toISOString(),
                'adres' => $klacht->adres
            ];
        });

        return response()->json($markers);
    }

    /**
     * Show detailed view of a specific complaint.
     */
    public function klachtDetail($id)
    {
        $klacht = Klacht::nietGearchiveerd()
            ->forDetail()
            ->findOrFail($id);

        return view('admin.klacht.show', compact('klacht'));
    }

    /**
     * Update the status of a complaint.
     */
    public function updateStatus(StatusUpdateRequest $request, $id)
    {
        $klacht = Klacht::nietGearchiveerd()->findOrFail($id);
        
        $klacht->update([
            'status' => $request->validated()['status']
        ]);

        // Clear relevant caches when status changes
        CacheService::clearComplaintCaches();

        return redirect()
            ->route('admin.klacht.detail', $id)
            ->with('success', 'Status succesvol bijgewerkt.');
    }

    /**
     * Add a new admin note to a complaint.
     */
    public function addNotitie(NotitieRequest $request)
    {
        $validated = $request->validated();
        
        AdminNotitie::create([
            'klacht_id' => $validated['klacht_id'],
            'notitie' => $validated['notitie'],
            'user_id' => auth()->id()
        ]);

        // Clear dashboard cache as note count may have changed
        CacheService::clearStatisticsCache();

        return redirect()
            ->route('admin.klacht.detail', $validated['klacht_id'])
            ->with('success', 'Notitie succesvol toegevoegd.');
    }

    /**
     * Archive a complaint (soft delete).
     */
    public function archiveKlacht($id)
    {
        $klacht = Klacht::nietGearchiveerd()->findOrFail($id);
        
        $klacht->update([
            'archived_at' => now()
        ]);

        // Clear caches when archiving
        CacheService::clearComplaintCaches();

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Klacht succesvol gearchiveerd.');
    }

    /**
     * Permanently delete a complaint with confirmation.
     */
    public function deleteKlacht($id)
    {
        $klacht = Klacht::findOrFail($id);
        
        // Delete associated photos from storage
        foreach ($klacht->fotos as $foto) {
            if (file_exists(storage_path('app/public/klacht-fotos/' . $foto->bestandsnaam))) {
                unlink(storage_path('app/public/klacht-fotos/' . $foto->bestandsnaam));
            }
        }
        
        // Delete the complaint and all related data (cascade)
        $klacht->delete();

        // Clear caches when deleting
        CacheService::clearComplaintCaches();

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Klacht permanent verwijderd.');
    }

    /**
     * Export complaints data to CSV for GDPR compliance and data portability.
     */
    public function exportData(Request $request)
    {
        $request->validate([
            'format' => 'required|in:csv,json',
            'include_archived' => 'boolean',
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date|after_or_equal:date_from',
            'status' => 'nullable|in:open,in_behandeling,gesloten',
            'categorie' => 'nullable|in:straatverlichting,zwerfvuil,groenvoorziening,wegdek,overig'
        ]);

        // Build query based on filters
        $query = Klacht::with(['fotos', 'notities.user']);

        // Include archived complaints if requested
        if ($request->boolean('include_archived')) {
            $query->withTrashed();
        } else {
            $query->nietGearchiveerd();
        }

        // Apply date filters
        if ($request->filled('date_from')) {
            $query->where('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('created_at', '<=', $request->date_to . ' 23:59:59');
        }

        // Apply status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Apply category filter
        if ($request->filled('categorie')) {
            $query->where('categorie', $request->categorie);
        }

        $klachten = $query->orderBy('created_at', 'desc')->get();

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
     */
    private function exportToCsv($klachten, $filename)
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
     */
    private function exportToJson($klachten, $filename)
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