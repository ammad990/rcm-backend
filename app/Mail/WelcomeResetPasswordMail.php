<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class WelcomeResetPasswordMail extends Mailable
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
    private $password;

    /**
     * @var
     */
    private $token;

    /**
     * @var
     */
    private $url;

    /**
     * WelcomeResetPasswordMail constructor.
     *
     * @param $user
     * @param $password
     * @param $token
     * @param $url
     */
    public function __construct($emailTemplate, $user, $password, $token, $url)
    {
        $this->emailTemplate = $emailTemplate;
        $this->user = $user;
        $this->password = $password;
        $this->token = $token;
        $this->url = $url;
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
            ->from($this->emailTemplate->from_email, env('POWERED_BY'))
            ->markdown('emails.v2.welcome-reset-password')->with([
                'emailTemplate' => $this->emailTemplate,
                'user' => $this->user,
                'password' => $this->password,
                'token' => $this->token,
                'url'   => $this->url,
            ]);
        return $mail;
    }
}
