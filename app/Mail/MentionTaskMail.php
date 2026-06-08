<?php

namespace App\Mail;

use App\Models\BucketNotes;
use App\Models\Company;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;


class MentionTaskMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @var
     */
    private $emailTemplate;

    /**
     * @var
     */
    private $author;

    /**
     * @var
     */
    private $user;

    /**
     * @var
     */
    private $task;

    /**
     * @var
     */
    private $paramId;

    /**
     * @var
     */
    private $url;

    /**
     * @var
     */
    private $toEmail;

    /**
     * WelcomeResetPasswordMail constructor.
     *
     * @param $user
     */
    public function __construct($emailTemplate, $author, $user, $task, $paramId, $url)
    {
        $this->emailTemplate = $emailTemplate;
        $this->author = $author;
        $this->user = $user;
        $this->task = $task;
        $this->paramId = $paramId;
        $this->url = $url;
        $this->toEmail = $user->parent_users->isEmpty() ? $user->email : $user->parent_users->first()->email;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $message = $this->task->description;
        $paramValue = $this->task->id;
        $paramAdd = $this->task->id;
        $mail = $this
            ->subject($this->author->first_name.' '.$this->author->last_name.' '.$this->emailTemplate->subject)
            ->from($this->emailTemplate->from_email, env('POWERED_BY'))
            ->markdown('emails.v2.mention-task')->with([
                'emailTemplate' => $this->emailTemplate,
                'author' => $this->author,
                'user' => $this->user,
                'company_code' => Company::select('external_id')->firstWhere('id', $this->user->company_id),
                'task' => $this->task,
                'message' => $message,
                'paramId' => $this->paramId,
                'paramValue' => $paramValue,
                'paramAdd' => $paramAdd,
                'url' => $this->url,
                'toEmail' => $this->toEmail
            ]);
        return $mail;
    }
}
