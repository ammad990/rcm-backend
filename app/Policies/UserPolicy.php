<?php

namespace App\Policies;

use App\Models\User;

use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Auth\Access\Response;
use Auth;
use Exception;

class UserPolicy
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
     * @param User $model
     * @return Response
     */
    public function view(User $user, User $model)
    {
        return ($user->isAdmin() || $user->isStaff()) && $user->company_id == $model->company_id ?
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
        return $this->isUserPermission() ?
            Response::allow() : Response::deny(__('validation.do_not_have_permissions'), 403);
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param User $user
     * @param User $model
     * @return Response
     */
    public function update(User $user, User $model)
    {
        return ($this->isUserPermission() || $user->id == $model->id) ?
            Response::allow() : Response::deny(__('validation.do_not_have_permissions'), 403);
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param User $user
     * @param User $model
     * @return Response
     */
    public function delete(User $user, User $model)
    {
        return ($this->isUserPermission() && $user->company_id == $model->company_id) ?
            Response::allow() : Response::deny(__('validation.do_not_have_permissions'), 403);
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param User $user
     * @param User $model
     * @return Response
     */
    public function restore(User $user, User $model)
    {
        return Response::deny(__('validation.do_not_have_permissions'), 403);
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param User $user
     * @param User $model
     * @return Response
     */
    public function forceDelete(User $user, User $model)
    {
        return $user->isAdmin() && $user->company_id == $model->company_id ?
            Response::allow() : Response::deny(__('validation.do_not_have_permissions'), 403);
    }

    /**
     * Determine whether the user can view main tasks admin info.
     *
     * @param User $user
     * @return Response
     */
    public function viewMainTasksAdmin(User $user)
    {
        return $user->company && $user->hasRole() ?
            Response::allow() : Response::deny(__('validation.do_not_have_permissions'), 403);
    }

    /**
     * @return Response
     */
    public function updateStatisticsSubscription()
    {
        return Auth::user()->isAdmin() || Auth::user()->isStaff() ?
            Response::allow() : Response::deny(__('validation.do_not_have_permissions'), 403);
    }

    /**
     * @return Response
     */
    public function subCompanyLogin()
    {
        $companies = Auth::user()->child_users->pluck('company')->merge(Auth::user()->parent_users->pluck('child_users')->flatten()->pluck('company'));

        return $companies->filter()->isNotEmpty() ?
            Response::allow() :  Response::deny(__('validation.do_not_have_permissions'), 403);
    }

    /**
    * @return Response
    */
    public function LoginCompanyCode()
    {
        $companies = Auth::user()->child_users->pluck('company')->merge(Auth::user()->parent_users->pluck('child_users')->flatten()->pluck('company'));

        return $companies->filter()->isNotEmpty() ?
            Response::allow() :  Response::deny(__('validation.do_not_have_permissions'), 403);
    }
    public function isUserPermission() {
        $workflowService = app('App\ARP\User\Services\UserService');
        return $workflowService->userPermissionAllowed();
    }
}
