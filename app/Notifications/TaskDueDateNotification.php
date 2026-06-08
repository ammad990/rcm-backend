<?php

namespace App\Notifications;

use App\Models\EmailTemplate;
use App\Models\User;

use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;
use App\Mail\TaskDueDateMail as Mailable;
use App\Models\Company;
use Illuminate\Support\Facades\Mail;


class TaskDueDateNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * @var string
     */
    private $emailTemplateName = 'Tasks due date';

    private $textCountDays;

    private $company;

    /**
     * TaskDueDateNotification constructor.
     *
     * @param $days
     * @return void
     */
    public function __construct($days, $company = null)
    {
        if($days == 0){
            $this->textCountDays = 'Today';
        } else {
            $this->textCountDays = "in $days days";
        }

        if($company){
            $this->company = $company;
        }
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
     * @param $notifiable
     * @throws Exception
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        $emailTemplate = $this->getEmailTemplate();
        $emailTemplate->subject = $emailTemplate->subject.' '. $this->textCountDays;
        foreach ($notifiable as $ownerId => $tasks){
            $owner = User::find($ownerId);
            if($owner && $owner->email_notifications){
                try {
                    Mail::to($owner->parent_users->isEmpty() ? $owner->email : $owner->parent_users->first()->email)
                        ->send(new Mailable($emailTemplate, $tasks, $owner, $this->textCountDays, $this->company));
                } catch (Exception $e) {
                    Log::warning($e->getMessage());
                }
            }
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

    /**
     * @return mixed
     * @throws Exception
     */
    private function getEmailTemplate()
    {
        $emailTemplate = EmailTemplate::firstWhere(['name' => $this->emailTemplateName]);
        if(!$emailTemplate){
            throw new Exception(__('exception.absent_email_template'), '404');
        }
        return $emailTemplate;
    }
}
