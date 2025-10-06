<?php

namespace App\Http\Controllers;

use App\Http\Requests\NotitieRequest;
use App\Http\Requests\StatusUpdateRequest;
use App\Models\AdminNotitie;
use App\Models\Klacht;
use App\Repositories\KlachtRepositoryInterface;
use App\Services\Contracts\CacheServiceInterface;
use App\Services\Contracts\DataExportServiceInterface;
use App\Services\Contracts\KlachtFotoServiceInterface;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function __construct(
        protected KlachtRepositoryInterface $klachtRepository,
        protected DataExportServiceInterface $exportService,
        protected KlachtFotoServiceInterface $fotoService,
        protected CacheServiceInterface $cacheService
    ) {}

    /**
     * Show the admin dashboard with statistics and recent complaints.
     */
    public function dashboard(Request $request): View
    {
        // Use cached statistics if no filters are applied
        $hasFilters = $request->filled(['search', 'status', 'categorie']);
        
        if (!$hasFilters) {
            $statistics = $this->cacheService->getDashboardStatistics();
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
        $klachten = $this->cacheService->getMapMarkers();
        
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
        
        // Delete associated photos from storage using service
        $this->fotoService->deleteAllPhotos($klacht);
        
        // Delete the complaint using repository
        $this->klachtRepository->delete($klacht);

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Klacht permanent verwijderd.');
    }

    /**
     * Export complaints data to CSV for GDPR compliance and data portability.
     */
    public function exportData(Request $request): \Symfony\Component\HttpFoundation\StreamedResponse|\Illuminate\Http\JsonResponse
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
        $filename = $this->exportService->generateFilename('klachten_export', $format);

        return $format === 'csv' 
            ? $this->exportService->exportToCsv($klachten, $filename)
            : $this->exportService->exportToJson($klachten, $filename);
    }
}