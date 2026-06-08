<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewFacilityMail extends Mailable
{
    use Queueable, SerializesModels;

    private $emailTemplate;
    private $facility;
    private $toEmail;
    private $user;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($emailTemplate, $facility, $user)
    {
        $this->emailTemplate = $emailTemplate;
        $this->facility = $facility;
        $this->user = $user;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $company_name = !$this->user || $this->user->parent_users->isEmpty() ? '' : ' ['.$this->user->company->name.']';
        $mail = $this
            ->subject($this->emailTemplate->subject.$company_name)
            ->from($this->emailTemplate->from_email, env('POWERED_BY'))
            ->markdown('emails.v2.new-facility')->with([
                'emailTemplate' => $this->emailTemplate,
                'facility' => $this->facility,
                'user' => $this->user,
            ]);

        return $mail;
    }
}
