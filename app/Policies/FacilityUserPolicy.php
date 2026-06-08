<?php

namespace App\Policies;

use App\Models\User;

use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Auth\Access\Response;

class FacilityUserPolicy
{
    use HandlesAuthorization;

    public function facilitiesWithPositionBOM(User $user)
    {
        return $user->isAdmin() ?
            Response::allow() : Response::deny(__('validation.do_not_have_permissions'), 403);
    }

    public function facilitiesWithoutPosition(User $user)
    {
        return $user->isAdmin() ?
            Response::allow() : Response::deny(__('validation.do_not_have_permissions'), 403);
    }
}
