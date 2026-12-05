<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isActive() && (
            $user->isOwner()
            || $user->hasPermission('users')
            || $user->hasPermission('create_staff_roles')
            || $user->hasPermission('create_agents_only')
        );
    }

    public function create(User $user): bool
    {
        return $user->isActive() && (
            $user->isOwner()
            || $user->hasPermission('users')
            || $user->hasPermission('create_staff_roles')
            || $user->hasPermission('create_agents_only')
        );
    }

    public function update(User $user, User $target): bool
    {
        if (! $user->isActive()) {
            return false;
        }
        if ($target->isOwner() && ! $user->isOwner()) {
            return false;
        }
        if ($user->isOwner() || $user->hasPermission('users')) {
            return true;
        }
        if ($user->hasPermission('create_staff_roles') && $target->role === 'staff') {
            return true;
        }

        return $user->hasPermission('create_agents_only') && $target->role === 'agent';
    }

    public function delete(User $user, User $target): bool
    {
        if (! $user->isActive() || $user->id === $target->id || $target->isOwner()) {
            return false;
        }
        if ($user->isOwner() || $user->hasPermission('users')) {
            return true;
        }
        if ($user->hasPermission('create_staff_roles') && $target->role === 'staff') {
            return true;
        }

        return $user->hasPermission('create_agents_only') && $target->role === 'agent';
    }
}
