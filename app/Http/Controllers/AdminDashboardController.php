<?php

namespace App\Http\Controllers;

use App\Repositories\KlachtRepositoryInterface;
use App\Services\Contracts\CacheServiceInterface;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function __construct(
        protected KlachtRepositoryInterface $klachtRepository,
        protected CacheServiceInterface $cacheService
    ) {}

    /**
     * Show the admin dashboard with statistics and recent complaints.
     */
    public function index(Request $request): View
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
        $filters = $request->only(['search', 'status', 'categorie', 'show_archived']);
        $klachten = $this->klachtRepository->findActive($filters, 15);

        return view('admin.dashboard', compact(
            'statistics',
            'klachten'
        ));
    }
    
    /**
     * Get archived complaints count for navbar badge (cached).
     */
    public static function getArchivedCount(): int
    {
        return app(\App\Services\Contracts\CacheServiceInterface::class)->getArchivedCount();
    }

    /**
     * Show the map view with all complaints.
     */
    public function kaart(): View
    {
        return view('admin.kaart');
    }

    /**
     * Show the data management page (GDPR/AVG).
     */
    public function gdpr(): View
    {
        return view('admin.gdpr');
    }

    /**
     * Show archived complaints.
     */
    public function archive(): View
    {
        $klachten = $this->klachtRepository->getArchived(15);
        
        return view('admin.archive', compact('klachten'));
    }

    /**
     * API endpoint to get complaint markers for the map.
     * 
     * Returns unwrapped array for backward compatibility with frontend.
     */
    public function getKlachtenMarkers(): \Illuminate\Http\JsonResponse
    {
        $klachten = $this->cacheService->getMapMarkers();
        
        // Return collection without wrapping in 'data' key for backward compatibility
        return response()->json(
            \App\Http\Resources\KlachtMarkerResource::collection($klachten)->resolve()
        );
    }
}
