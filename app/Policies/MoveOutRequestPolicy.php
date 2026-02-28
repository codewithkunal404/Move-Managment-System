<?php

namespace App\Policies;

use App\Models\MoveOutRequest;
use App\Models\User;

class MoveOutRequestPolicy
{
    public function view(User $user, MoveOutRequest $moveOut): bool
    {
        // Admins, caretakers, and owners can view all
        if ($user->canManageMoveOuts()) {
            return true;
        }

        // Tenants can only view their own
        return $user->tenant && $user->tenant->id === $moveOut->tenant_id;
    }

    public function create(User $user): bool
    {
        return $user->canSubmitMoveOut();
    }

    public function update(User $user, MoveOutRequest $moveOut): bool
    {
        return $user->canManageMoveOuts();
    }

    public function delete(User $user, MoveOutRequest $moveOut): bool
    {
        return $user->hasRole('admin') || $user->hasRole('owner');
    }

    public function approve(User $user, MoveOutRequest $moveOut): bool
    {
        return $user->canManageMoveOuts();
    }

    public function schedule(User $user, MoveOutRequest $moveOut): bool
    {
        return $user->canManageMoveOuts();
    }
}
