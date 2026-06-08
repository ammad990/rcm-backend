<?php

namespace App\Notifications;

use App\Models\EmailTemplate;

use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;
use App\Mail\TaskAssignedMail as Mailable;
use Illuminate\Support\Facades\Mail;

class TaskAssignedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    private $emailTemplateName = 'New Task Assigned';

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct()
    {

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
     */
    public function toMail($notifiable)
    {
        $emailTemplate = $this->getEmailTemplate();

        $task = $notifiable;
        $owner = $task->owner;
        $creator = $task->user;
        $resident = $task->resident;
        $workflow = $task->workflow;
        $balance = $task->balance;
        $payer = $balance ? $balance->payer : null;

        if($owner && $owner->email_notifications){
            try {
                Mail::to($owner->parent_users->isEmpty() ? $owner->email : $owner->parent_users->first()->email)
                ->send(new Mailable($emailTemplate, $task, $owner, $creator, $resident, $workflow, $balance, $payer));
            } catch (Exception $e) {
                Log::warning($e->getMessage());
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

    private function getEmailTemplate()
    {
        $emailTemplate = EmailTemplate::where('name', $this->emailTemplateName)->get();
        if(!$emailTemplate->count()){
            throw new Exception(__('exception.absent_email_template'), '404');
        }
        return $emailTemplate->first();
    }
}
