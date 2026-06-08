<?php

namespace App\Policies;

use App\Models\Position;
use App\Models\User;

use Illuminate\Auth\Access\Response;
use Illuminate\Auth\Access\HandlesAuthorization;

class PositionPolicy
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
        return Response::deny(__('validation.do_not_have_permissions'), 403);
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param User $user
     * @param Position $position
     * @return Response
     */
    public function view(User $user, Position $position)
    {
        return Response::deny(__('validation.do_not_have_permissions'), 403);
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
     * @param Position $position
     * @return Response
     */
    public function update(User $user, Position $position)
    {
        return Response::deny(__('validation.do_not_have_permissions'), 403);
    }


    /**
     * Determine whether the user can update the model.
     *
     * @param User $user
     * @return Response
     */
    public function attachUsers(User $user)
    {
        return $user->isAdmin() ? Response::allow() : Response::deny(__('validation.do_not_have_permissions'), 403);
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param User $user
     * @param Position $position
     * @return Response
     */
    public function delete(User $user, Position $position)
    {
        return Response::deny(__('validation.do_not_have_permissions'), 403);
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param User $user
     * @param Position $position
     * @return Response
     */
    public function restore(User $user, Position $position)
    {
        return Response::deny(__('validation.do_not_have_permissions'), 403);
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param User $user
     * @param Position $position
     * @return Response
     */
    public function forceDelete(User $user, Position $position)
    {
        return Response::deny(__('validation.do_not_have_permissions'), 403);
    }
}
