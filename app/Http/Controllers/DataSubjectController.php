<?php

namespace App\Http\Controllers;

use App\Services\Contracts\PersonalDataServiceInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class DataSubjectController extends Controller
{
    public function __construct(
        protected PersonalDataServiceInterface $personalDataService
    ) {}
    /**
     * Show the data subject rights request form.
     * 
     * @return \Illuminate\View\View
     */
    public function showRequestForm(): \Illuminate\View\View
    {
        $metaTags = [
            'title' => 'Gegevensverzoek - Gemeente Klachtensysteem',
            'description' => 'Dien een verzoek in voor inzage, correctie of verwijdering van uw persoonlijke gegevens.',
            'keywords' => 'AVG, GDPR, gegevensverzoek, privacy, inzage, verwijdering, correctie'
        ];

        return view('data-subject.request-form', compact('metaTags'));
    }

    /**
     * Handle data subject rights requests.
     * 
     * @param \App\Http\Requests\DataSubjectRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function handleRequest(\App\Http\Requests\DataSubjectRequest $request): \Illuminate\Http\RedirectResponse
    {
        $validated = $request->validated();

        // For demonstration purposes, we'll just show a success message
        // In a real implementation, this would create a ticket in a support system
        $requestTypeLabels = [
            'access' => 'Inzage in gegevens',
            'rectification' => 'Correctie van gegevens',
            'erasure' => 'Verwijdering van gegevens',
            'portability' => 'Overdracht van gegevens',
            'restriction' => 'Beperking van verwerking',
            'objection' => 'Bezwaar tegen verwerking'
        ];

        $requestLabel = $requestTypeLabels[$validated['request_type']] ?? 'Onbekend verzoek';

        // Log the request for admin follow-up (in a real system, this would go to a ticketing system)
        Log::info('Data Subject Rights Request', [
            'type' => $validated['request_type'],
            'email' => $validated['email'],
            'naam' => $validated['naam'],
            'beschrijving' => $validated['beschrijving'],
            'verificatie_info' => $validated['verificatie_info'] ?? null,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'timestamp' => Carbon::now()
        ]);

        return redirect()
            ->route('data-subject.request-form')
            ->with('success', "Uw verzoek voor '{$requestLabel}' is ontvangen. Wij nemen binnen 30 dagen contact met u op via het opgegeven e-mailadres.");
    }

    /**
     * Export personal data for a specific email address (admin only).
     * 
     * @param \App\Http\Requests\DataExportRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function exportPersonalData(\App\Http\Requests\DataExportRequest $request): \Illuminate\Http\JsonResponse
    {
        // Authorize using policy
        $this->authorize('managePersonalData', \App\Models\Klacht::class);

        $email = $request->input('email');
        
        // Check if data exists using service
        if (!$this->personalDataService->hasPersonalData($email)) {
            return response()->json([
                'message' => 'Geen gegevens gevonden voor dit e-mailadres.',
                'email' => $email,
                'found_records' => 0
            ], 404);
        }

        // Export data using service
        $personalData = $this->personalDataService->exportPersonalDataByEmail($email);
        $filename = $this->personalDataService->generateExportFilename($email);

        return Response::json($personalData, 200, [
            'Content-Type' => 'application/json; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0'
        ]);
    }

    /**
     * Delete all personal data for a specific email address (admin only).
     * 
     * @param \App\Http\Requests\DataExportRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function deletePersonalData(\App\Http\Requests\DataExportRequest $request): \Illuminate\Http\RedirectResponse
    {
        // Authorize using policy
        $this->authorize('managePersonalData', \App\Models\Klacht::class);

        $email = $request->input('email');
        
        // Check if data exists using service
        if (!$this->personalDataService->hasPersonalData($email)) {
            return redirect()
                ->route('admin.gdpr')
                ->with('error', "Geen gegevens gevonden voor {$email}.");
        }

        try {
            // Delete data using service
            $statistics = $this->personalDataService->deletePersonalDataByEmail($email, auth()->id());
            
            // Build success message
            $message = "Alle persoonlijke gegevens voor {$email} zijn succesvol verwijderd.";
            $details = [];
            
            if ($statistics['deleted_user']) {
                $details[] = "gebruikersaccount";
            }
            if ($statistics['deleted_complaints'] > 0) {
                $details[] = "{$statistics['deleted_complaints']} klacht(en)";
            }
            if ($statistics['deleted_photos'] > 0) {
                $details[] = "{$statistics['deleted_photos']} foto's";
            }
            if ($statistics['deleted_notes'] > 0) {
                $details[] = "{$statistics['deleted_notes']} notitie(s)";
            }
            
            if (!empty($details)) {
                $message .= " (" . implode(', ', $details) . ")";
            }

            return redirect()
                ->route('admin.gdpr')
                ->with('success', $message);
                
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.gdpr')
                ->with('error', $e->getMessage());
        }
    }
}
