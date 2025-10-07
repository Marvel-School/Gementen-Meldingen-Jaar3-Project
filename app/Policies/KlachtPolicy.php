<?php

namespace App\Policies;

use App\Models\Klacht;
use App\Models\User;

/**
 * Authorization policy for Klacht (complaint) operations.
 * 
 * Defines who can view, create, update, delete, and manage complaints.
 * Admins have full access, while regular users can only access their own complaints.
 */
class KlachtPolicy
{
    /**
     * Determine if the user can view any complaints.
     * 
     * @param User|null $user The authenticated user (null for guests)
     * @return bool True if user can view complaints
     */
    public function viewAny(?User $user): bool
    {
        // Admins can view all complaints
        if ($user && $user->role === 'admin') {
            return true;
        }
        
        // Regular users can view their own complaints
        return $user !== null;
    }

    /**
     * Determine if the user can view the complaint.
     * 
     * @param User|null $user The authenticated user (null for guests)
     * @param Klacht $klacht The complaint to view
     * @return bool True if user can view this specific complaint
     */
    public function view(?User $user, Klacht $klacht): bool
    {
        // Admins can view any complaint
        if ($user && $user->role === 'admin') {
            return true;
        }
        
        // Users can view their own complaints
        if ($user && $klacht->user_id === $user->id) {
            return true;
        }
        
        // Allow viewing by email for anonymous submissions
        return false;
    }

    /**
     * Determine if the user can create complaints.
     */
    public function create(?User $user): bool
    {
        // Anyone can create complaints (public form)
        return true;
    }

    /**
     * Determine if the user can update the complaint.
     */
    public function update(User $user, Klacht $klacht): bool
    {
        // Only admins can update complaints
        return $user->role === 'admin';
    }

    /**
     * Determine if the user can delete the complaint.
     */
    public function delete(User $user, Klacht $klacht): bool
    {
        // Only admins can delete complaints
        return $user->role === 'admin';
    }

    /**
     * Determine if the user can archive the complaint.
     */
    public function archive(User $user, Klacht $klacht): bool
    {
        // Only admins can archive complaints
        return $user->role === 'admin';
    }

    /**
     * Determine if the user can export data.
     */
    public function exportData(User $user): bool
    {
        // Only admins can export data
        return $user->role === 'admin';
    }

    /**
     * Determine if the user can manage personal data (GDPR).
     */
    public function managePersonalData(User $user): bool
    {
        // Only admins can manage personal data
        return $user->role === 'admin';
    }
}
