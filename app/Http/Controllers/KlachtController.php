<?php

namespace App\Http\Controllers;

use App\Http\Requests\KlachtRequest;
use App\Services\Contracts\KlachtFotoServiceInterface;
use App\Services\Contracts\GeocodingServiceInterface;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Log;

class KlachtController extends Controller
{
    public function __construct(
        protected KlachtFotoServiceInterface $fotoService,
        protected GeocodingServiceInterface $geocodingService,
        protected \App\Repositories\KlachtRepositoryInterface $klachtRepository
    ) {}
    /**
     * Display the complaint form
     * 
     * Requirements: 1.1
     */
    public function create(): View
    {
        $metaTags = [
            'title' => 'Meld een probleem - Gemeente Klachtensysteem',
            'description' => 'Dien een klacht in over problemen in uw omgeving. Straatverlichting, zwerfvuil, groenvoorziening, wegdek en meer.',
            'keywords' => 'klacht indienen, probleem melden, gemeente, straatverlichting, zwerfvuil, groenvoorziening, wegdek'
        ];

        $categories = [
            'straatverlichting' => 'Straatverlichting',
            'zwerfvuil' => 'Zwerfvuil',
            'groenvoorziening' => 'Groenvoorziening',
            'wegdek' => 'Wegdek',
            'overig' => 'Overig'
        ];

        return view('klacht.create', compact('metaTags', 'categories'));
    }

    /**
     * Store a new complaint with file upload handling
     * 
     * Requirements: 1.1, 1.4, 1.5, 1.6, 1.8
     */
    public function store(KlachtRequest $request): RedirectResponse
    {
        try {
            // Process GPS coordinates or geocode address using service
            $coordinates = $this->geocodingService->processLocation($request->validated());
            
            // Create the complaint
            $klacht = $this->klachtRepository->create([
                'naam' => $request->naam,
                'email' => $request->email,
                'categorie' => $request->categorie,
                'beschrijving' => $request->beschrijving,
                'adres' => $request->adres ?: $coordinates['address'],
                'latitude' => $coordinates['latitude'],
                'longitude' => $coordinates['longitude'],
                'status' => 'open',
                'ip_adres' => $request->ip(),
                'user_id' => auth()->id() // Link to logged-in user if authenticated
            ]);

            // Handle file uploads using service
            if ($request->hasFile('fotos')) {
                $result = $this->fotoService->processUploads($klacht, $request->file('fotos'));
                
                if (!empty($result['errors'])) {
                    Log::warning('Some photos failed to upload', [
                        'klacht_id' => $klacht->id,
                        'errors' => $result['errors']
                    ]);
                }
            }

            return redirect()->route('klacht.success', ['id' => $klacht->id])
                ->with('success', 'Uw klacht is succesvol ingediend. Wij nemen deze in behandeling.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            // Re-throw validation exceptions to show form errors
            throw $e;
        } catch (\App\Exceptions\GeocodingException $e) {
            // Geocoding failed - create complaint without coordinates (non-critical failure)
            Log::warning('Geocoding failed during complaint submission', [
                'error' => $e->getMessage(),
                'request_data' => $request->only(['naam', 'email', 'adres'])
            ]);
            
            // Create complaint without coordinates - geocoding is not critical
            $klacht = $this->klachtRepository->create([
                'naam' => $request->naam,
                'email' => $request->email,
                'categorie' => $request->categorie,
                'beschrijving' => $request->beschrijving,
                'adres' => $request->adres,
                'latitude' => null,
                'longitude' => null,
                'status' => 'open',
                'ip_adres' => $request->ip(),
                'user_id' => auth()->id()
            ]);

            // Handle file uploads if present
            if ($request->hasFile('fotos')) {
                $result = $this->fotoService->processUploads($klacht, $request->file('fotos'));
                
                if (!empty($result['errors'])) {
                    Log::warning('Some photos failed to upload', [
                        'klacht_id' => $klacht->id,
                        'errors' => $result['errors']
                    ]);
                }
            }

            return redirect()->route('klacht.success', ['id' => $klacht->id])
                ->with('success', 'Uw klacht is succesvol ingediend. Let op: de locatie kon niet automatisch worden bepaald.');
                
        } catch (\Exception $e) {
            Log::error('Error storing klacht', [
                'request_data' => $request->except(['fotos']),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return back()
                ->withInput()
                ->withErrors(['general' => 'Er is een fout opgetreden bij het indienen van uw klacht. Probeer het opnieuw.']);
        }
    }

    /**
     * Show success confirmation page
     * 
     * Requirements: 1.8
     */
    public function success(Request $request, $id): View
    {
        // Use repository for consistent data access
        $klacht = $this->klachtRepository->findWithRelations($id, [
            'fotos:id,klacht_id,bestandsnaam'
        ]);
        
        if (!$klacht) {
            abort(404);
        }
        
        $metaTags = [
            'title' => 'Klacht ingediend - Gemeente Klachtensysteem',
            'description' => 'Uw klacht is succesvol ingediend en wordt behandeld door de gemeente.',
            'keywords' => 'klacht ingediend, bevestiging, gemeente'
        ];

        return view('klacht.success', compact('klacht', 'metaTags'));
    }


}