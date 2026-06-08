<?php

namespace App\Policies;

use App\Models\Balance;
use App\Models\Resident;
use App\Models\User;

use Illuminate\Auth\Access\Response;
use Illuminate\Auth\Access\HandlesAuthorization;

class BalancePolicy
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
     * @param Balance $balance
     * @return Response
     */
    public function view(User $user, Balance $balance)
    {
        $resident = Resident::where('id', $balance->resident->id)->get()->first();
        $userFacilityIds = $user->facilities()->get()->pluck('id')->toArray();

        return ($user->isAdmin() && $user->company_id == $resident->company_id) || in_array($resident->facility_id, $userFacilityIds)  ?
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
     * @param Balance $balance
     * @return Response
     */
    public function update(User $user, Balance $balance)
    {
        return (($user->isAdmin() || ($user->isStaff() && in_array($balance->resident->facility_id, $user->facilities->pluck('id')->toArray())))
            && $user->company_id == $balance->resident->company_id) ?
            Response::allow() : Response::deny(__('validation.do_not_have_permissions'), 403);
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param User $user
     * @param Balance $balance
     * @return Response
     */
    public function delete(User $user, Balance $balance)
    {
        return Response::deny(__('validation.do_not_have_permissions'), 403);
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param User $user
     * @param Balance $balance
     * @return Response
     */
    public function restore(User $user, Balance $balance)
    {
        return Response::deny(__('validation.do_not_have_permissions'), 403);
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param User $user
     * @param Balance $balance
     * @return Response
     */
    public function forceDelete(User $user, Balance $balance)
    {
        return Response::deny(__('validation.do_not_have_permissions'), 403);
    }
}
