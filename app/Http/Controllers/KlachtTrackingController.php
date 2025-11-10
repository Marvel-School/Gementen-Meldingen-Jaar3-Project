<?php

namespace App\Http\Controllers;

use App\Models\Klacht;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class KlachtTrackingController extends Controller
{
    /**
     * Show the tracking form
     */
    public function showForm()
    {
        return view('klacht.track', [
            'metaTags' => [
                'title' => 'Track uw klacht - Gemeente Klachtensysteem',
                'description' => 'Volg de status van uw ingediende klacht met uw klacht ID en tracking code',
                'keywords' => 'klacht volgen, status, tracking, gemeente'
            ]
        ]);
    }

    /**
     * Direct tracking link (from success page)
     */
    public function trackDirect(Request $request, $id, $code)
    {
        // Find klacht with matching ID and tracking code
        $klacht = Klacht::where('id', $id)
            ->where('tracking_code', strtoupper($code))
            ->with(['fotos', 'statusHistory'])
            ->first();

        if (!$klacht) {
            return redirect()->route('klacht.track')
                ->with('error', 'Ongeldige tracking link. Voer uw gegevens handmatig in.');
        }

        return view('klacht.status', [
            'klacht' => $klacht,
            'metaTags' => [
                'title' => 'Klacht #' . $klacht->id . ' - Status',
                'description' => 'Status van uw ingediende klacht',
                'keywords' => 'klacht status, tracking'
            ]
        ]);
    }

    /**
     * Track a klacht using ID and tracking code
     */
    public function track(Request $request)
    {
        // Rate limiting to prevent brute force
        $key = 'track-klacht:' . $request->ip();
        
        if (RateLimiter::tooManyAttempts($key, 10)) {
            $seconds = RateLimiter::availableIn($key);
            
            throw ValidationException::withMessages([
                'klacht_id' => ['Te veel pogingen. Probeer het over ' . ceil($seconds / 60) . ' minuten opnieuw.']
            ]);
        }

        $validated = $request->validate([
            'klacht_id' => 'required|integer',
            'tracking_code' => 'required|string|size:21', // KLACHT-XXXX-XXXX-XXXX format (21 chars)
        ], [
            'klacht_id.required' => 'Klacht ID is verplicht',
            'klacht_id.integer' => 'Klacht ID moet een nummer zijn',
            'tracking_code.required' => 'Tracking code is verplicht',
            'tracking_code.size' => 'Tracking code moet het formaat KLACHT-XXXX-XXXX-XXXX hebben',
        ]);

        RateLimiter::hit($key, 300); // 5 minutes decay

        // Find klacht with matching ID and tracking code
        $klacht = Klacht::where('id', $validated['klacht_id'])
            ->where('tracking_code', strtoupper($validated['tracking_code']))
            ->with(['fotos', 'statusHistory'])
            ->first();

        if (!$klacht) {
            throw ValidationException::withMessages([
                'klacht_id' => ['Geen klacht gevonden met deze combinatie van ID en tracking code.']
            ]);
        }

        // Clear rate limit on successful attempt
        RateLimiter::clear($key);

        return view('klacht.status', [
            'klacht' => $klacht,
            'metaTags' => [
                'title' => 'Klacht #' . $klacht->id . ' - Status',
                'description' => 'Status van uw ingediende klacht',
                'keywords' => 'klacht status, tracking'
            ]
        ]);
    }
}
