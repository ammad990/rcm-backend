<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Arr;

class SupportMail extends Mailable
{
    use Queueable, SerializesModels;

    private $emailTemplate;

    private $data;

    private $company;

    private $user;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($emailTemplate, $data,  $company, $user)
    {
        $this->emailTemplate = $emailTemplate;
        $this->data = $data;
        $this->company = $company;
        $this->user = $user;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $mail = $this
            ->subject($this->emailTemplate->subject)
            ->from($this->emailTemplate->from_email, $this->emailTemplate->from_name)
            ->markdown('emails.support-workflows')->with([
                'emailTemplate' => $this->emailTemplate,
                'data'   => $this->data,
                'company'   => $this->company,
                'user'   => $this->user,
            ]);

        if(Arr::has($this->data, 'attachments')) {
            foreach ($this->data['attachments'] as $file) {
                $mail->attach(storage_path('app/'.$file->path),  ['as' => $file->name]);
            }
        }

       return $mail;
    }
}
