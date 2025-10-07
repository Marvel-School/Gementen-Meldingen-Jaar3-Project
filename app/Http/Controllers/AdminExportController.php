<?php

namespace App\Http\Controllers;

use App\Models\Klacht;
use App\Repositories\KlachtRepositoryInterface;
use App\Services\Contracts\DataExportServiceInterface;
use Illuminate\Http\Request;

class AdminExportController extends Controller
{
    public function __construct(
        protected KlachtRepositoryInterface $klachtRepository,
        protected DataExportServiceInterface $exportService
    ) {}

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
