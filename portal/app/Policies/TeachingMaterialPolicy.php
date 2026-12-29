<?php

namespace App\Policies;

use App\Models\TeachingMaterial;
use App\Models\User;

class TeachingMaterialPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, TeachingMaterial $teachingMaterial): bool
    {
        return $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, TeachingMaterial $teachingMaterial): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, TeachingMaterial $teachingMaterial): bool
    {
        return $user->isAdmin();
    }
}
