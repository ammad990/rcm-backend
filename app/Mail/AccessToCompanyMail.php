<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AccessToCompanyMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @var
     */
    private $emailTemplate;

    /**
     * @var
     */
    private $user;

    /**
     * @var
     */
    private $company;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($emailTemplate, $user, $company)
    {
        $this->emailTemplate = $emailTemplate;
        $this->user = $user;
        $this->company = $company;

    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $mail = $this
            ->subject($this->emailTemplate->subject.' to '.$this->company->name.' (id '.$this->company->external_id.') in AR Workflow Automation!')
            ->from($this->emailTemplate->from_email, env('POWERED_BY'))
            ->markdown('emails.v2.access-to-company')->with([
                'emailTemplate' => $this->emailTemplate,
                'user' => $this->user,
                'company' => $this->company,
            ]);
        return $mail;
    }
}
