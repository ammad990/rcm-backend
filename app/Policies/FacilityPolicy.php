<?php

namespace App\Policies;

use App\Models\Facility;
use App\Models\User;

use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Auth\Access\Response;

class FacilityPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     *
     * @param User $user
     * @return Response
     */
    public function viewAny(User $user)
    {
        return $user->company && $user->hasRole() ?
            Response::allow() : Response::deny(__('validation.do_not_have_permissions'), 403);
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param User $user
     * @param Facility $facility
     * @return Response
     */
    public function view(User $user, Facility $facility)
    {
        return $user->isAdmin() && $user->company_id == $facility->company_id ?
            Response::allow() : Response::deny(__('validation.do_not_have_permissions'), 403);
    }

    /**
     * Determine whether the user can create models.
     *
     * @param User $user
     * @return Response
     */
    public function create(User $user)
    {
        return Response::deny(__('validation.do_not_have_permissions'), 403);
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param User $user
     * @param Facility $facility
     * @return Response
     */
    public function update(User $user, Facility $facility)
    {
        return $user->isAdmin() || $user->isSuperAdmin() ?
            Response::allow() : Response::deny(__('validation.do_not_have_permissions'), 403);
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param User $user
     * @return Response
     */
    public function updateAll(User $user)
    {
        return $user->isAdmin() || $user->isSuperAdmin() ?
            Response::allow() : Response::deny(__('validation.do_not_have_permissions'), 403);
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param User $user
     * @param Facility $facility
     * @return Response
     */
    public function delete(User $user, Facility $facility)
    {
        return Response::deny(__('validation.do_not_have_permissions'), 403);
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param User $user
     * @param Facility $facility
     * @return Response
     */
    public function restore(User $user, Facility $facility)
    {
        return Response::deny(__('validation.do_not_have_permissions'), 403);
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param User $user
     * @param Facility $facility
     * @return Response
     */
    public function forceDelete(User $user, Facility $facility)
    {
        return Response::deny(__('validation.do_not_have_permissions'), 403);
    }
}
