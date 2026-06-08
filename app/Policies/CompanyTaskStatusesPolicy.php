<?php

namespace App\Policies;

use App\Models\CompanyTaskStatuses;
use App\Models\User;

use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Auth\Access\Response;

class CompanyTaskStatusesPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return $user->company && $user->hasRole() ?
            Response::allow() : Response::deny(__('validation.do_not_have_permissions'), 403);
    }

    public function view(User $user, CompanyTaskStatuses $companyTaskStatuses)
    {
        return $user->company && $user->hasRole() ?
            Response::allow() : Response::deny(__('validation.do_not_have_permissions'), 403);
    }

    public function create(User $user)
    {

    }

    public function update(User $user, CompanyTaskStatuses $companyTaskStatuses)
    {
        return $user->company && $user->hasRole() &&  $user->isAdmin() && auth()->user()->company_id == $companyTaskStatuses->company_id ?
            Response::allow() : Response::deny(__('validation.do_not_have_permissions'), 403);
    }

    public function delete(User $user, CompanyTaskStatuses $companyTaskStatuses)
    {

    }

    public function restore(User $user, CompanyTaskStatuses $companyTaskStatuses)
    {

    }

    public function forceDelete(User $user, CompanyTaskStatuses $companyTaskStatuses)
    {

    }
}
