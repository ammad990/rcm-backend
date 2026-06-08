<?php

namespace App\Notifications;

use App\Models\EmailTemplate;

use Illuminate\Bus\Queueable;
use Exception;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;
use App\Mail\MentionTaskMail as Mailable;

class MentionTaskNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * @var string
     */
    private $emailTemplateName = 'Mention Task';

    private $author;
    private $task;
    private $paramId;
    private $url;

    public function __construct($author, $task, $paramId, $url)
    {
        $this->author = $author;
        $this->task = $task;
        $this->paramId = $paramId;
        $this->url = $url;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        $emailTemplate = $this->getEmailTemplate();
        $token = app('auth.password.broker')->createToken($notifiable);
        $toEmail = $notifiable->parent_users->isEmpty() ? $notifiable->email : $notifiable->parent_users->first()->email;

        try {
            return (new Mailable(
                $emailTemplate,
                $this->author,
                $notifiable,
                $this->task,
                $this->paramId,
                $this->url
            ))->to($toEmail);
        } catch (Exception $e) {
            Log::warning($e->getMessage());
        }
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            //
        ];
    }

    private function getEmailTemplate()
    {
        $emailTemplate = EmailTemplate::where('name', $this->emailTemplateName)->get();
        if(!$emailTemplate->count()){
            throw new Exception(__('exception.absent_email_template'), '404');
        }
        return $emailTemplate->first();
    }
}
