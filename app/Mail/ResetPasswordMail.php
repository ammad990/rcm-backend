<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ResetPasswordMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @var
     */
    private $emailTemplate;

    /**
     * @var
     */
    public $user;

    /**
     * @var
     */
    public $token;

    /**
     * @var
     */
    public $url;

    /**
     * ResetPasswordMail constructor.
     * @param $token
     * @param $url
     */
    public function __construct($emailTemplate, $user, $token, $url)
    {
        $this->emailTemplate = $emailTemplate;
        $this->user = $user;
        $this->token = $token;
        $this->url   =  $url;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this
            ->subject($this->emailTemplate->subject)
            ->from($this->emailTemplate->from_email, env('POWERED_BY'))
            ->markdown('emails.v2.reset-password')->with([
                'emailTemplate' => $this->emailTemplate,
                'user' => $this->user,
                'token' => $this->token,
                'url'   => $this->url,
            ]);
    }
}
