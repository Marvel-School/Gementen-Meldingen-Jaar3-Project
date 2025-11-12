<?php

namespace App\Http\Controllers;

use App\Models\Klacht;
use App\Services\Contracts\KlachtFotoServiceInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class DataSubjectController extends Controller
{
    public function __construct(
        protected KlachtFotoServiceInterface $fotoService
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
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function exportPersonalData(\App\Http\Requests\DataExportRequest $request): \Illuminate\Http\JsonResponse
    {
        // Authorize using policy
        $this->authorize('managePersonalData', \App\Models\Klacht::class);

        $email = $request->input('email');
        
        // Find all complaints for this email address
        $klachten = Klacht::withTrashed()
            ->where('email', $email)
            ->with(['fotos', 'notities.user'])
            ->get();

        if ($klachten->isEmpty()) {
            return response()->json([
                'message' => 'Geen gegevens gevonden voor dit e-mailadres.',
                'email' => $email,
                'found_records' => 0
            ], 404);
        }

        $personalData = [
            'export_info' => [
                'email' => $email,
                'export_date' => Carbon::now()->toISOString(),
                'total_complaints' => $klachten->count(),
                'purpose' => 'Data Subject Rights Request - Personal Data Export'
            ],
            'complaints' => $klachten->map(function ($klacht) {
                return [
                    'complaint_id' => $klacht->id,
                    'naam' => $klacht->naam,
                    'email' => $klacht->email,
                    'categorie' => $klacht->categorie,
                    'beschrijving' => $klacht->beschrijving,
                    'adres' => $klacht->adres,
                    'latitude' => $klacht->latitude,
                    'longitude' => $klacht->longitude,
                    'status' => $klacht->status,
                    'submitted_at' => $klacht->created_at?->toISOString(),
                    'last_updated' => $klacht->updated_at?->toISOString(),
                    'archived_at' => $klacht->archived_at?->toISOString(),
                    'deleted_at' => $klacht->deleted_at?->toISOString(),
                    'photos' => $klacht->fotos->map(function ($foto) {
                        return [
                            'filename' => $foto->bestandsnaam,
                            'original_name' => $foto->originele_naam,
                            'uploaded_at' => $foto->created_at?->toISOString()
                        ];
                    }),
                    'admin_notes' => $klacht->notities->map(function ($notitie) {
                        return [
                            'note' => $notitie->notitie,
                            'added_by' => $notitie->user->name ?? 'Onbekend',
                            'added_at' => $notitie->created_at?->toISOString()
                        ];
                    })
                ];
            })
        ];

        $filename = "personal_data_export_{$email}_" . Carbon::now()->format('Y-m-d_H-i-s') . ".json";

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
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function deletePersonalData(\App\Http\Requests\DataExportRequest $request): \Illuminate\Http\RedirectResponse
    {
        // Authorize using policy
        $this->authorize('managePersonalData', \App\Models\Klacht::class);

        $email = $request->input('email');
        
        // Find user account
        $user = \App\Models\User::where('email', $email)->first();
        
        // Find all complaints for this email address (both from registered users and anonymous)
        $klachten = Klacht::withTrashed()
            ->where(function($query) use ($email, $user) {
                $query->where('email', $email);
                if ($user) {
                    $query->orWhere('user_id', $user->id);
                }
            })
            ->with(['fotos'])
            ->get();

        // Check if any data exists
        if (!$user && $klachten->isEmpty()) {
            return redirect()
                ->route('admin.gdpr')
                ->with('error', "Geen gegevens gevonden voor {$email}.");
        }

        $deletedComplaints = 0;
        $deletedPhotos = 0;
        $deletedUser = false;

        // Delete complaints and associated data
        foreach ($klachten as $klacht) {
            // Delete associated photos from storage using service
            $deletedPhotos += $this->fotoService->deleteAllPhotos($klacht);
            
            // Force delete the complaint (this will cascade to photos and notes)
            $klacht->forceDelete();
            $deletedComplaints++;
        }

        // Delete user account if exists
        if ($user) {
            // Prevent deleting yourself
            if ($user->id === auth()->id()) {
                return redirect()
                    ->route('admin.gdpr')
                    ->with('error', "U kunt uw eigen account niet verwijderen.");
            }
            
            $user->delete();
            $deletedUser = true;
        }

        // Log the deletion for audit purposes
        Log::warning('Personal Data Deletion', [
            'email' => $email,
            'deleted_user_account' => $deletedUser,
            'deleted_complaints' => $deletedComplaints,
            'deleted_photos' => $deletedPhotos,
            'deleted_by' => auth()->user()->email,
            'timestamp' => Carbon::now()
        ]);

        $message = "Alle persoonlijke gegevens voor {$email} zijn succesvol verwijderd.";
        $details = [];
        
        if ($deletedUser) {
            $details[] = "gebruikersaccount";
        }
        if ($deletedComplaints > 0) {
            $details[] = "{$deletedComplaints} klacht(en)";
        }
        if ($deletedPhotos > 0) {
            $details[] = "{$deletedPhotos} foto's";
        }
        
        if (!empty($details)) {
            $message .= " (" . implode(', ', $details) . ")";
        }

        return redirect()
            ->route('admin.gdpr')
            ->with('success', $message);
    }
}
