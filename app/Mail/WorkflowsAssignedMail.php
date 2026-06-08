<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Arr;

class WorkflowsAssignedMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    private $emailTemplate;
    private $workflows;
    private $owner;

    /**
     * WorkflowsAssignedMail constructor.
     * @param $emailTemplate
     * @param $workflows
     * @param $owner
     */
    public function __construct($emailTemplate, $workflows, $owner)
    {
        $this->emailTemplate = $emailTemplate;
        $this->workflows = $workflows;
        $this->owner = $owner;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $company_name = $this->owner->parent_users->isEmpty() ? '' : ' ['.$this->owner->company->name.']';
        $mail = $this
            ->subject($this->emailTemplate->subject.$company_name)
            ->from($this->emailTemplate->from_email, env('POWERED_BY'))
            ->markdown('emails.workflows-assigned')->with([
                'emailTemplate' => $this->emailTemplate,
                'workflowsData' => $this->getWorkflowsData(),
                'owner' => $this->owner
            ]);

        return $mail;
    }

    private function getWorkflowsData()
    {
        $workflowsData = [];
        $this->workflows->each(function ($workflow) use(&$workflowsData) {
            $resident = $workflow->resident;
            $balance = $workflow->balance ? : null;
            $workflowsData[] = [
                'workflow_id' => $workflow->id,
                'workflow_name' => $workflow->name,
                'resident_name' => ucwords(strtolower($resident->first_name.' '.$resident->last_name)),
                'resident_id' => $resident->id,
                'resident_id_from_import' => $resident->resident_id,
                'balance_total' => $balance ? $balance->total : '-',
            ];
        });

        $workflowsData = array_values(Arr::sort($workflowsData, function ($value) {
            return $value['balance_total'];
        }));

        return array_reverse($workflowsData);
    }
}
