<?php

namespace App\Http\Controllers;

use App\Models\Klacht;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class DataSubjectController extends Controller
{
    /**
     * Show the data subject rights request form.
     */
    public function showRequestForm()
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
     */
    public function handleRequest(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'request_type' => 'required|in:access,rectification,erasure,portability,restriction,objection',
            'email' => 'required|email|max:255',
            'naam' => 'required|string|max:100',
            'beschrijving' => 'required|string|max:1000',
            'verificatie_info' => 'nullable|string|max:500'
        ], [
            'request_type.required' => 'Selecteer het type verzoek.',
            'request_type.in' => 'Ongeldig verzoektype.',
            'email.required' => 'E-mailadres is verplicht.',
            'email.email' => 'Voer een geldig e-mailadres in.',
            'naam.required' => 'Naam is verplicht.',
            'beschrijving.required' => 'Beschrijving is verplicht.',
            'beschrijving.max' => 'Beschrijving mag maximaal 1000 karakters bevatten.',
            'verificatie_info.max' => 'Verificatie-informatie mag maximaal 500 karakters bevatten.'
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        $validated = $validator->validated();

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
        \Log::info('Data Subject Rights Request', [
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
     */
    public function exportPersonalData(Request $request)
    {
        // This method should only be accessible by admins
        if (!auth()->check()) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'email' => 'required|email'
        ]);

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
     */
    public function deletePersonalData(Request $request)
    {
        // This method should only be accessible by admins
        if (!auth()->check()) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'email' => 'required|email',
            'confirm_deletion' => 'required|accepted'
        ]);

        $email = $request->input('email');
        
        // Find all complaints for this email address
        $klachten = Klacht::withTrashed()
            ->where('email', $email)
            ->with(['fotos'])
            ->get();

        if ($klachten->isEmpty()) {
            return response()->json([
                'message' => 'Geen gegevens gevonden voor dit e-mailadres.',
                'email' => $email,
                'deleted_records' => 0
            ], 404);
        }

        $deletedCount = 0;
        $deletedPhotos = 0;

        foreach ($klachten as $klacht) {
            // Delete associated photos from storage
            foreach ($klacht->fotos as $foto) {
                $photoPath = storage_path('app/public/klacht-fotos/' . $foto->bestandsnaam);
                if (file_exists($photoPath)) {
                    unlink($photoPath);
                    $deletedPhotos++;
                }
            }
            
            // Force delete the complaint (this will cascade to photos and notes)
            $klacht->forceDelete();
            $deletedCount++;
        }

        // Log the deletion for audit purposes
        \Log::warning('Personal Data Deletion', [
            'email' => $email,
            'deleted_complaints' => $deletedCount,
            'deleted_photos' => $deletedPhotos,
            'deleted_by' => auth()->user()->email,
            'timestamp' => Carbon::now()
        ]);

        return response()->json([
            'message' => 'Alle persoonlijke gegevens zijn succesvol verwijderd.',
            'email' => $email,
            'deleted_complaints' => $deletedCount,
            'deleted_photos' => $deletedPhotos
        ]);
    }
}
