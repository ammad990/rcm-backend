<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Auth;

class WorkflowAssignedMail extends Mailable
{
    use Queueable, SerializesModels;

    private $emailTemplate;
    private $workflow;
    private $owner;
    private $tasks;
    private $resident;
    private $balance;
    private $payer;
    private $isTypePayer;

    /**
     * WorkflowAssignedMail constructor.
     * @param $emailTemplate
     * @param $workflow
     * @param $owner
     * @param $tasks
     * @param $resident
     * @param $balance
     * @param $payer
     */
    public function __construct($emailTemplate, $workflow, $owner, $tasks, $resident, $balance, $payer)
    {
        $this->emailTemplate = $emailTemplate;
        $this->workflow = $workflow;
        $this->owner = $owner;
        $this->tasks = $tasks;
        $this->resident = $resident;
        $this->balance = $balance;
        $this->payer = $payer;
        $this->workflow->load('template');
        $this->isTypePayer = !empty($this->workflow->template->attached_to) && in_array(strtolower($this->workflow->template->attached_to), ['payer', 'payertype'], true);
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $company_name = $this->owner->parent_users->isEmpty() ? '' : ' ['.$this->owner->company->name.']';
        $data = [
            'emailTemplate' => $this->emailTemplate,
            'workflow' => $this->workflow,
            'owner' => $this->owner,
            'authUser' => Auth::user(),
            'tasks' => $this->tasks,
            'tasksData' => $this->getTasksData(),
            'resident' => $this->resident,
            'balance' => $this->balance,
            'payer' => $this->payer,
        ];
        if ($this->isTypePayer){
            $mail = $this
                ->subject($this->emailTemplate->subject.$this->workflow->name.$company_name)
                ->from($this->emailTemplate->from_email, env('POWERED_BY'))
                ->markdown('emails.workflow-assigned-payer')->with($data);
        }else {
            $mail = $this
                ->subject($this->emailTemplate->subject . $this->workflow->name . $company_name)
                ->from($this->emailTemplate->from_email, env('POWERED_BY'))
                ->markdown('emails.workflow-assigned')->with($data);
        }

        return $mail;
    }

    private function getTasksData()
    {
        $tasksData = [];

        $this->tasks->each(function ($task) use(&$tasksData) {
            $tasksData[] = [
                'name' => $task->name,
                'owner' => $task->owner ? $task->owner->first_name.' '.$task->owner->last_name : null,
                'due_date' => $task->due_date,
            ];
        });

        return $tasksData;
    }
}
