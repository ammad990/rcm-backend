<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TestLayout extends Mailable
{
    use Queueable, SerializesModels;

    private $emailTemplate;
    private $user;
    private $password;
    private $token;
    private $url;

    /**
     * Create a new message instance.
     *
     * @return void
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
        return $this->markdown('emails.v2.welcome-reset-password')->with([
            'emailTemplate' => $this->emailTemplate,
            'user' => $this->user,
            'password' => $this->password,
            'token' => $this->token,
            'url'   => $this->url,
        ]);
    }
}
