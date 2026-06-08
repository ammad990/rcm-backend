<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Auth;

class TaskAssignedMail extends Mailable
{
    use Queueable, SerializesModels;

    private $emailTemplate;
    private $task;
    private $owner;
    private $creator;
    private $resident;
    private $workflow;
    private $balance;
    private $payer;
    private $isTypePayer;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($emailTemplate, $task, $owner, $creator, $resident, $workflow, $balance, $payer)
    {
        $this->emailTemplate = $emailTemplate;
        $this->task = $task;
        $this->owner = $owner;
        $this->creator = $creator;
        $this->resident = $resident;
        $this->workflow = $workflow;
        $this->balance = $balance;
        $this->payer = $payer;
       $this->isTypePayer = !empty($this->task->association_label) && in_array(strtolower($this->task->association_label), ['payer', 'payer type'], true);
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
            'task' => $this->task,
            'owner' => $this->owner,
            'creator' => $this->creator,
            'authUser' => Auth::user(),
            'resident' => $this->resident,
            'workflow' => $this->workflow,
            'balance' => $this->balance,
            'payer' => $this->payer,
        ];
        if ($this->isTypePayer){
            $mail = $this
                ->subject($this->emailTemplate->subject.$this->task->name.$company_name)
                ->from($this->emailTemplate->from_email, env('POWERED_BY'))
                ->markdown('emails.task-assigned-to-payer')->with($data);
        }else {
            $mail = $this
                ->subject($this->emailTemplate->subject . $this->task->name . $company_name)
                ->from($this->emailTemplate->from_email, env('POWERED_BY'))
                ->markdown('emails.task-assigned')->with($data);
        }

        return $mail;
    }
}
