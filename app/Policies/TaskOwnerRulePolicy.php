<?php

namespace App\Policies;

use App\Models\TaskOwnerRule;
use App\Models\User;

use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Auth\Access\Response;

class TaskOwnerRulePolicy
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
     * @param TaskOwnerRule $taskOwnerRule
     * @return Response
     */
    public function view(User $user, TaskOwnerRule $taskOwnerRule)
    {
        return Response::allow();
    }

    /**
     * Determine whether the user can create models.
     *
     * @param User $user
     * @return Response
     */
    public function create(User $user)
    {
        return $user->workflow_templates_editor ? Response::allow() :
         Response::deny(__('validation.do_not_have_permissions'), 403);
    }

    /**
     * Determine whether the user can update the model.
     *
    /**
     * @param User $user
     * @param TaskOwnerRule $taskOwnerRule
     * @return Response
     */
    public function update(User $user, TaskOwnerRule $taskOwnerRule)
    {
        return $user->workflow_templates_editor ? Response::allow() :
            Response::deny(__('validation.do_not_have_permissions'), 403);
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param User $user
     * @param TaskOwnerRule $taskOwnerRule
     * @return Response
     */
    public function delete(User $user, TaskOwnerRule $taskOwnerRule)
    {
        return Response::deny(__('validation.do_not_have_permissions'), 403);
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param User $user
     * @param TaskOwnerRule $taskOwnerRule
     * @return Response
     */
    public function restore(User $user, TaskOwnerRule $taskOwnerRule)
    {
        return Response::deny(__('validation.do_not_have_permissions'), 403);
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param User $user
     * @param TaskOwnerRule $taskOwnerRule
     * @return Response
     */
    public function forceDelete(User $user, TaskOwnerRule $taskOwnerRule)
    {
        return Response::deny(__('validation.do_not_have_permissions'), 403);
    }
}
