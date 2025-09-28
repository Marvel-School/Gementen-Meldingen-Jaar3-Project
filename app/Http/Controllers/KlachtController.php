<?php

namespace App\Http\Controllers;

use App\Http\Requests\KlachtRequest;
use App\Models\Klacht;
use App\Models\KlachtFoto;
use App\Services\KlachtFotoService;
use App\Services\CacheService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class KlachtController extends Controller
{
    protected KlachtFotoService $fotoService;

    public function __construct(KlachtFotoService $fotoService)
    {
        $this->fotoService = $fotoService;
    }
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
            // Process GPS coordinates or geocode address
            $coordinates = $this->processLocation($request);
            
            // Create the complaint
            $klacht = Klacht::create([
                'naam' => $request->naam,
                'email' => $request->email,
                'categorie' => $request->categorie,
                'beschrijving' => $request->beschrijving,
                'adres' => $request->adres ?: $coordinates['address'],
                'latitude' => $coordinates['latitude'],
                'longitude' => $coordinates['longitude'],
                'status' => 'open',
                'ip_adres' => $request->ip()
            ]);

            // Handle file uploads - temporarily simplified for debugging
            if ($request->hasFile('fotos')) {
                \Log::info('Files uploaded for klacht ' . $klacht->id, [
                    'file_count' => count($request->file('fotos')),
                    'file_names' => array_map(fn($file) => $file->getClientOriginalName(), $request->file('fotos'))
                ]);
                
                // Simple file storage without processing
                foreach ($request->file('fotos') as $file) {
                    if ($file && $file->isValid()) {
                        $filename = time() . '_' . $file->getClientOriginalName();
                        $path = $file->storeAs('klacht-fotos', $filename, 'public');
                        
                        if ($path) {
                            KlachtFoto::create([
                                'klacht_id' => $klacht->id,
                                'bestandsnaam' => $filename,
                                'originele_naam' => $file->getClientOriginalName()
                            ]);
                        }
                    }
                }
            }

            // Clear caches when new complaint is created
            CacheService::clearComplaintCaches();

            return redirect()->route('klacht.success', ['id' => $klacht->id])
                ->with('success', 'Uw klacht is succesvol ingediend. Wij nemen deze in behandeling.');

        } catch (\Exception $e) {
            \Log::error('Error storing klacht: ' . $e->getMessage(), [
                'request_data' => $request->except(['fotos']),
                'exception' => $e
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
        $klacht = Klacht::findOrFail($id);
        
        $metaTags = [
            'title' => 'Klacht ingediend - Gemeente Klachtensysteem',
            'description' => 'Uw klacht is succesvol ingediend en wordt behandeld door de gemeente.',
            'keywords' => 'klacht ingediend, bevestiging, gemeente'
        ];

        return view('klacht.success', compact('klacht', 'metaTags'));
    }

    /**
     * Process location data from GPS coordinates or address
     * 
     * Requirements: 1.5, 1.6
     */
    private function processLocation(KlachtRequest $request): array
    {
        $result = [
            'latitude' => null,
            'longitude' => null,
            'address' => null
        ];

        // If GPS coordinates are provided, use them
        if ($request->latitude && $request->longitude) {
            $result['latitude'] = $request->latitude;
            $result['longitude'] = $request->longitude;
            
            // Try to get address from coordinates (reverse geocoding)
            if (!$request->adres) {
                $result['address'] = $this->reverseGeocode($request->latitude, $request->longitude);
            } else {
                $result['address'] = $request->adres;
            }
        }
        // If only address is provided, try to geocode it
        elseif ($request->adres) {
            $result['address'] = $request->adres;
            $coordinates = $this->geocodeAddress($request->adres);
            
            if ($coordinates) {
                $result['latitude'] = $coordinates['latitude'];
                $result['longitude'] = $coordinates['longitude'];
            }
        }

        return $result;
    }

    /**
     * Geocode an address to get coordinates using Nominatim API
     * 
     * Requirements: 1.6
     */
    private function geocodeAddress(string $address): ?array
    {
        try {
            $response = Http::timeout(10)
                ->get('https://nominatim.openstreetmap.org/search', [
                    'q' => $address . ', Nederland',
                    'format' => 'json',
                    'limit' => 1,
                    'countrycodes' => 'nl'
                ]);

            if ($response->successful() && !empty($response->json())) {
                $data = $response->json()[0];
                
                return [
                    'latitude' => (float) $data['lat'],
                    'longitude' => (float) $data['lon']
                ];
            }
        } catch (\Exception $e) {
            \Log::warning('Geocoding failed for address: ' . $address, [
                'error' => $e->getMessage()
            ]);
        }

        return null;
    }

    /**
     * Reverse geocode coordinates to get address using Nominatim API
     * 
     * Requirements: 1.5
     */
    private function reverseGeocode(float $latitude, float $longitude): ?string
    {
        try {
            $response = Http::timeout(10)
                ->get('https://nominatim.openstreetmap.org/reverse', [
                    'lat' => $latitude,
                    'lon' => $longitude,
                    'format' => 'json',
                    'countrycodes' => 'nl'
                ]);

            if ($response->successful() && !empty($response->json())) {
                $data = $response->json();
                
                // Build a readable address
                $addressParts = [];
                
                if (!empty($data['address']['house_number'])) {
                    $addressParts[] = $data['address']['road'] ?? '';
                    $addressParts[] = $data['address']['house_number'];
                } elseif (!empty($data['address']['road'])) {
                    $addressParts[] = $data['address']['road'];
                }
                
                if (!empty($data['address']['city'])) {
                    $addressParts[] = $data['address']['city'];
                } elseif (!empty($data['address']['town'])) {
                    $addressParts[] = $data['address']['town'];
                } elseif (!empty($data['address']['village'])) {
                    $addressParts[] = $data['address']['village'];
                }

                return implode(', ', array_filter($addressParts));
            }
        } catch (\Exception $e) {
            \Log::warning('Reverse geocoding failed for coordinates: ' . $latitude . ', ' . $longitude, [
                'error' => $e->getMessage()
            ]);
        }

        return null;
    }


}