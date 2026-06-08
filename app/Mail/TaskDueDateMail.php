<?php

namespace App\Mail;

use App\Models\TaskTemplate;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Arr;

class TaskDueDateMail extends Mailable
{
    use Queueable, SerializesModels;

    private $emailTemplate;
    private $tasks;
    private $owner;
    private $textCountDays;
    private $company;
    private $noWorkflows = true; // this will be used to check if there are no workflows in the tasks so we can hide the workflow column in the email

    /**
     * TaskDueDateMail constructor.
     *
     * @param $emailTemplate
     * @param $tasks
     * @param $owner
     * @param $textCountDays
     */
    public function __construct($emailTemplate, $tasks, $owner, $textCountDays, $company = null)
    {
        $this->emailTemplate = $emailTemplate;
        $this->tasks = $tasks;
        $this->owner = $owner;
        $this->textCountDays = $textCountDays;
        $this->company = $company;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $company_name = $this->owner->parent_users->isEmpty() ? '' : ' ['.$this->owner->company->name.']';
        return $this
            ->subject($this->emailTemplate->subject.$company_name)
            ->from($this->emailTemplate->from_email, env('POWERED_BY'))
            ->markdown('emails.v2.tasks-due-date')->with([
                'emailTemplate' => $this->emailTemplate,
                'tasksData' => $this->geTasksData(),
                'owner' => $this->owner,
                'textCountDays' => $this->textCountDays,
                'noWorkflows' => $this->noWorkflows,
            ]);
    }

    private function geTasksData()
    {
        $tasksData = [];
        $workflowTemplateIds = $this->tasks->pluck('workflow.workflow_template_id')->unique()->filter()->toArray();
        $templateMaxOrders = $this->getTemplateMaxOrders($workflowTemplateIds);

        $this->tasks->each(function ($task) use(&$tasksData, $templateMaxOrders){
            $tasksData[] = $this->getTaskData($task, $templateMaxOrders);
        });

        $this->checkWorkflows($tasksData);

        $tasksData = array_values(Arr::sort($tasksData, function ($value) {
            return $value['balance_total'];
        }));

        return array_reverse($tasksData);
    }

    private function getTemplateMaxOrders($workflowTemplateIds)
    {
        return TaskTemplate::whereIn('workflow_template_id', $workflowTemplateIds)
            ->select('workflow_template_id', TaskTemplate::raw('MAX(`order`) as max_order'))
            ->groupBy('workflow_template_id')
            ->pluck('max_order', 'workflow_template_id')->toArray();
    }

    private function getTaskData($task, $templateMaxOrders)
    {
        $resident = $task->resident;
        $balance = $task->balance ? : null;
        $workflowUrl = $this->getWorkflowUrl($task, $resident);
        $maxOrder = $task->workflow ? $templateMaxOrders[$task->workflow->workflow_template_id] ?? 0 : 0;

        return [
            'task_id' => $task->id,
            'order' => $task->order,
            'task_name' => $task->name,
            'task_due_date' => Carbon::parse($task->due_date)->format('n/j/y'),
            'association_label' => $task->association_label,
            'resident_name' => $resident ? ucwords(strtolower($resident->first_name.' '.$resident->last_name)) : null,
            'resident_id' => $resident->id ?? null,
            'resident_id_from_import' => $resident->resident_id ?? null,
            'balance_total' => $balance ? $balance->total : '-',
            'workflow' => $task->workflow ? $task->workflow->toArray() : null,
            'payer' => $task->payer ? $task->payer->desc : null,
            'payer_type' => $task->payerType ? $task->payerType->name : null,
            'facility' => $task->taskFacility ? $task->taskFacility->name : null,
            'employee' => $task->employee ? ucwords(strtolower($task->employee->first_name.' '.$task->employee->last_name)) : null,
            'company' => $this->company ? $this->company->toArray() : null,
            'max_order' => $maxOrder,
            'workflow_url' => $workflowUrl,
            'task_url' => $this->getTaskUrl($task->id)
        ];
    }

    private function getTaskUrl($taskId)
    {
        return config('app.client_url') . '/pages/inbox;id=' . $taskId.';company_code='.$this->company->external_id;
    }

    private function getWorkflowUrl($task, $resident)
    {
        if ($task->workflow === null) {
            return null;
        }

        $params = http_build_query([
            'wf_id' => $task->workflow->workflow_template_id,
            'wf_name' => $task->workflow->name,
            'attached_to' => $task->association_label,
            'resident_id' => $resident->resident_id,
            'company_id' => $this->company->external_id
        ]);

        return config('app.client_url') . '/pages/workflows?' . $params;
    }

    private function checkWorkflows($tasksData)
    {
        foreach ($tasksData as $taskData) {
            if ($taskData['workflow'] !== null) {
                $this->noWorkflows = false;
                break;
            }
        }
    }
}
