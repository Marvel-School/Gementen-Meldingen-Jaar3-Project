<?php

namespace App\Http\Controllers;

use App\Http\Requests\NotitieRequest;
use App\Services\Contracts\AdminNotitieServiceInterface;
use Illuminate\Http\RedirectResponse;

class AdminNotitieController extends Controller
{
    public function __construct(
        protected AdminNotitieServiceInterface $notitieService
    ) {}

    /**
     * Add a new admin note to a complaint.
     */
    public function store(NotitieRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        
        $this->notitieService->create(
            $validated['klacht_id'],
            $validated['notitie']
        );

        return redirect()
            ->route('admin.klacht.show', $validated['klacht_id'])
            ->with('success', 'Notitie succesvol toegevoegd.');
    }
}
