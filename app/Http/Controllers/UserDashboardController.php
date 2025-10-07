<?php

namespace App\Http\Controllers;

use App\Repositories\KlachtRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Contracts\Auth\Authenticatable;

class UserDashboardController extends Controller
{
    public function __construct(
        protected KlachtRepositoryInterface $klachtRepository
    ) {}

    /**
     * Show user dashboard with their complaints
     */
    public function index(Request $request): View
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        // Get user's complaints using repository
        $filters = $request->only(['status', 'categorie']);
        $klachten = $this->klachtRepository->findByUser($user->id, $filters);

        // Get statistics using optimized query
        $statistics = $this->klachtRepository->getUserStatistics($user->id);

        return view('user.dashboard', compact('klachten', 'statistics'));
    }

    /**
     * Show specific complaint details
     */
    public function show(int $id): View
    {
        $klacht = $this->klachtRepository->findWithRelations($id, [
            'fotos', 
            'notities' => function($query) {
                // Only show public notes
                $query->where('is_public', true)->with('user');
            },
            'statusHistory' => function($query) {
                $query->with('changedBy')->orderBy('created_at', 'desc');
            }
        ]);

        // Ensure user owns this complaint
        if (!$klacht || $klacht->user_id !== Auth::id()) {
            abort(404);
        }

        return view('user.klacht-detail', compact('klacht'));
    }
}

