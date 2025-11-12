<?php

namespace App\Http\Controllers;

use App\Http\Requests\StatusUpdateRequest;
use App\Models\Klacht;
use App\Repositories\KlachtRepositoryInterface;
use App\Services\Contracts\KlachtFotoServiceInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminKlachtController extends Controller
{
    public function __construct(
        protected KlachtRepositoryInterface $klachtRepository,
        protected KlachtFotoServiceInterface $fotoService
    ) {}

    /**
     * Show detailed view of a specific complaint.
     */
    public function show(int $id): View
    {
        // Find complaint regardless of archive status
        $klacht = Klacht::findOrFail($id);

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
            ->route('admin.klacht.show', $id)
            ->with('success', 'Status succesvol bijgewerkt.');
    }

    /**
     * Archive a complaint (soft delete).
     */
    public function archive(int $id): RedirectResponse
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
     * Unarchive a complaint.
     */
    public function unarchive(int $id): RedirectResponse
    {
        $klacht = Klacht::whereNotNull('archived_at')->findOrFail($id);
        
        // Authorize the action
        $this->authorize('archive', $klacht);
        
        $this->klachtRepository->unarchive($klacht);

        return redirect()
            ->back()
            ->with('success', 'Klacht succesvol hersteld uit archief.');
    }

    /**
     * Permanently delete a complaint with confirmation.
     */
    public function destroy(int $id): RedirectResponse
    {
        $klacht = $this->klachtRepository->findActiveById($id);
        
        if (!$klacht) {
            abort(404);
        }
        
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
}
