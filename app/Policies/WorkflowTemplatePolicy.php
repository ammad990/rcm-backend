<?php

namespace App\Policies;

use App\Models\User;
use App\Models\WorkflowTemplate;

use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Auth\Access\Response;

class WorkflowTemplatePolicy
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
     * @param WorkflowTemplate $workflowTemplate
     * @return Response
     */
    public function view(User $user, WorkflowTemplate $workflowTemplate)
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

        return $this->isWorkflowTemplateEditor() ? Response::allow() :
                Response::deny(__('validation.do_not_have_permissions'), 403);
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param User $user
     * @param WorkflowTemplate $workflowTemplate
     * @return Response
     */
    public function update(User $user, WorkflowTemplate $workflowTemplate): Response
    {
        $allow = $this->isWorkflowTemplateEditor()
            && $user->company_id = $workflowTemplate->company_id;

        if ($workflowTemplate->name == WorkflowTemplate::NAME_NEEDS_WORKFLOW) {
            return Response::deny(__('validation.cannot_edit_default_templates'), 403);;
        }

        return $allow
            ? Response::allow()
            : Response::deny(__('validation.do_not_have_permissions'), 403);
    }

    /**
     * Determine whether the user can update the models.
     *
     * @param User $user
     * @return Response
     */
    public function updateAll(User $user)
    {
        return $this->isWorkflowTemplateEditor() ? Response::allow() :
            Response::deny(__('validation.do_not_have_permissions'), 403);
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param User $user
     * @param WorkflowTemplate $workflowTemplate
     * @return bool
     */
    public function delete(User $user, WorkflowTemplate $workflowTemplate)
    {
        return ($this->isWorkflowTemplateEditor() &&  $user->company_id = $workflowTemplate->company_id) ? Response::allow() : Response::deny(__('validation.do_not_have_permissions'), 403);
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param User $user
     * @param WorkflowTemplate $workflowTemplate
     * @return bool
     */
    public function restore(User $user, WorkflowTemplate $workflowTemplate)
    {
        return $this->isWorkflowTemplateEditor() &&  $user->company_id = $workflowTemplate->company_id ? Response::allow() :
                Response::deny(__('validation.do_not_have_permissions'), 403);
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param User $user
     * @param WorkflowTemplate $workflowTemplate
     * @return Response
     */
    public function forceDelete(User $user, WorkflowTemplate $workflowTemplate)
    {
        return Response::deny(__('validation.do_not_have_permissions'), 403);
    }

    public function isWorkflowTemplateEditor() {
        $templateService = app('App\ARP\Workflow\Services\WorkflowTemplateService');
        return $templateService->userCanEditTemplate();
    }
}
