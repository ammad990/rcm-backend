<?php

namespace App\Mail;

use App\Models\BucketNotes;
use App\Models\Company;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;


class MentionNoteMail extends Mailable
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
    private $note;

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
    public function __construct($emailTemplate, $author, $user, $note, $paramId, $url)
    {
        $this->emailTemplate = $emailTemplate;
        $this->author = $author;
        $this->user = $user;
        $this->note = $note;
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
        if ($this->note instanceof BucketNotes) {
            $message = $this->note->note;
            $paramValue = $this->note->balance_id;
            $paramAdd = ';bucket_name='.$this->note->bucket_name_current;
        } else {
            $message = $this->note->message;
            $paramValue = $this->note->notable_id;
            $paramAdd = '';
        }
        $mail = $this
            ->subject($this->author->first_name.' '.$this->author->last_name.' '.$this->emailTemplate->subject)
            ->from($this->emailTemplate->from_email, env('POWERED_BY'))
            ->markdown('emails.v2.mention-note')->with([
                'emailTemplate' => $this->emailTemplate,
                'author' => $this->author,
                'user' => $this->user,
                'company_code' => Company::select('external_id')->firstWhere('id', $this->user->company_id),
                'note' => $this->note,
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
