<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Workflow;

use Illuminate\Auth\Access\Response;
use Illuminate\Auth\Access\HandlesAuthorization;

class WorkflowPolicy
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
     * @param Workflow $workflow
     * @return Response
     */
    public function view(User $user, Workflow $workflow)
    {
        return Response::deny(__('validation.do_not_have_permissions'), 403);
    }

    /**
     * Determine whether the user can create models.
     *
     * @param User $user
     * @return Response
     */
    public function createForResident(User $user)
    {
        return $this->canTriggerWorkflow() ?
            Response::allow() : Response::deny(__('validation.do_not_have_permissions'), 403);
    }

    /**
     * Determine whether the user can create models.
     *
     * @param User $user
     * @return Response
     */
    public function createForBalance(User $user)
    {
        return $this->canTriggerWorkflow() ?
            Response::allow() : Response::deny(__('validation.do_not_have_permissions'), 403);
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param User $user
     * @param Workflow $workflow
     * @return Response
     */
    public function update(User $user, Workflow $workflow)
    {
        return Response::deny(__('validation.do_not_have_permissions'), 403);
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param User $user
     * @param Workflow $workflow
     * @return Response
     */
    public function delete(User $user, Workflow $workflow)
    {
        return Response::deny(__('validation.do_not_have_permissions'), 403);
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param User $user
     * @param Workflow $workflow
     * @return Response
     */
    public function restore(User $user, Workflow $workflow)
    {
        return Response::deny(__('validation.do_not_have_permissions'), 403);
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param User $user
     * @param Workflow $workflow
     * @return Response
     */
    public function forceDelete(User $user, Workflow $workflow)
    {
        return Response::deny(__('validation.do_not_have_permissions'), 403);
    }

    private function hasCreatePermission(User $user): bool
    {
        return $user->isAdmin() || $user->isStaff();
    }

    public function createForFacility(User $user)
    {
        return $this->canTriggerWorkflow() ?
            Response::allow() : Response::deny(__('validation.do_not_have_permissions'), 403);
    }

    public function createForCompany(User $user)
    {
        return $this->canTriggerWorkflow() ? 
            Response::allow() : Response::deny(__('validation.do_not_have_permissions'), 403);
    }

    public function createForPayer(User $user)
    {
        return $this->canTriggerWorkflow() ?
            Response::allow() : Response::deny(__('validation.do_not_have_permissions'), 403);
    }

    public function createForPayerType(User $user)
    {
        return $this->canTriggerWorkflow() ?
            Response::allow() : Response::deny(__('validation.do_not_have_permissions'), 403);
    }

    public function createForStaff(User $user)
    {
        return $this->canTriggerWorkflow() ?
            Response::allow() : Response::deny(__('validation.do_not_have_permissions'), 403);
    }
    /**
     * Determine whether the user can delete the Workflow.
     *
     * @param Workflow $workflowId
     * @return Response
     */
    public function deleteWorkflow(User $user, Workflow $workflow)
    {
            $workflowService = app('App\ARP\Workflow\Services\WorkflowService');
            $allowed = $workflowService->userCanDeleteWorkflow($workflow->user_id);
            return $allowed ? Response::allow() : Response::deny(__('validation.do_not_have_permissions'), 403);
    }
    public function canTriggerWorkflow() {
        $workflowService = app('App\ARP\Workflow\Services\WorkflowService');
        return $workflowService->userCanTriggerWorkflow();
    }
}
