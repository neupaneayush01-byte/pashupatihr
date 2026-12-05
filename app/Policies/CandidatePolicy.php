<?php

namespace App\Policies;

use App\Models\Candidate;
use App\Models\User;

class CandidatePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isActive() && (
            $user->isOwner()
            || $user->hasPermission('candidates')
            || $user->hasPermission('deployment_records')
            || $user->isAgent()
        );
    }

    public function view(User $user, Candidate $candidate): bool
    {
        if (! $user->isActive()) {
            return false;
        }

        if ($user->isOwner() || $user->hasPermission('candidates') || $user->hasPermission('deployment_records')) {
            return true;
        }

        return $user->isAgent() && (int) $candidate->user_id === (int) $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isActive() && (
            $user->isOwner()
            || $user->hasPermission('candidates')
            || $user->hasPermission('deployment_records')
        );
    }

    public function update(User $user, Candidate $candidate): bool
    {
        return $user->isActive() && (
            $user->isOwner()
            || $user->hasPermission('candidates')
            || $user->hasPermission('deployment_records')
        );
    }

    public function delete(User $user, Candidate $candidate): bool
    {
        return $user->isActive() && (
            $user->isOwner()
            || $user->hasPermission('candidates')
            || $user->hasPermission('deployment_records')
        );
    }
}
