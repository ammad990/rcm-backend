<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;
use App\Models\Resident;
use App\Models\UserPermission;

use Illuminate\Auth\Access\Response;
use Illuminate\Auth\Access\HandlesAuthorization;

class TaskPolicy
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
     * @param Task $task
     * @return Response
     */
    public function view(User $user, Task $task)
    {
        $resident = Resident::where('id', $task->resident_id)->get()->first();
        $userFacilityIds = $user->facilities()->get()->pluck('id')->toArray();
        if(!$resident) {
            $resident = new Resident();
            $resident->facility_id = -1;
            $userFacilityIds[] = App('App\ARP\Task\Services\TaskService')->getNoFacility();
        }
        return (($user->isAdmin() && (($task->resident()->first() === null) || ($user->company_id == $task->resident()->first()->company_id)))
                || $user->id == $task->owner_id || in_array($resident->facility_id, $userFacilityIds) ) ?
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
        return Response::allow();
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param User $user
     * @param Task $task
     * @return Response
     */
    public function update(User $user, Task $task)
    {
        return ((($user->isAdmin() || $user->isStaff()) && (($task->resident()->first() === null) || ($user->company_id == $task->resident()->first()->company_id)))
            || $user->id == $task->owner_id) && $task->state == Task::STATE_ACTIVE ?
            Response::allow() : Response::deny(__('validation.do_not_have_permissions'), 403);
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param User $user
     * @param Task $task
     * @return Response
     */
    public function delete(User $user, Task $task)
    {
        return Response::deny(__('validation.do_not_have_permissions'), 403);
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param User $user
     * @param Task $task
     * @return Response
     */
    public function restore(User $user, Task $task)
    {
        return Response::deny(__('validation.do_not_have_permissions'), 403);
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param User $user
     * @param Task $task
     * @return Response
     */
    public function forceDelete(User $user, Task $task)
    {
        return Response::deny(__('validation.do_not_have_permissions'), 403);
    }

    /**
     * Determine whether the user can bulk update models.
     *
     * @param User $user
     * @return Response
     */
    public function updateBulk(User $user)
    {
        return Response::allow();
    }

    /**
     * Determine whether the user can bulk update models.
     *
     * @param User $user
     * @return Response
     */
    public function deleteBulk(User $user)
    {
        //this is here for some reason my new column was not coming through
        //in the user object so I had to re-fetch it
        //this issue seems to be related to the caching.
        $taskService  = app('App\ARP\Task\Services\TaskService');
        $deletePermissions = $taskService->userCanDeleteTask();
        if (in_array($deletePermissions, [UserPermission::DELETE_ALL_TASKS, UserPermission::DELETE_CREATED_USER_TASKS])) {
            return Response::allow();
        } else {
            return Response::deny(__('validation.do_not_have_permissions'), 403);
        }
    }
}
