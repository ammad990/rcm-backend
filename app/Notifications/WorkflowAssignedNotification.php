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
use App\Mail\WorkflowAssignedMail as Mailable;
use Illuminate\Support\Facades\Mail;

class WorkflowAssignedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    private $emailTemplateName = 'New Workflow Assigned';

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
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
     * @throws Exception
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        $emailTemplate = $this->getEmailTemplate();
        $workflow = $notifiable;
        $tasks = $workflow->tasks();
        $owners = User::whereIn('id', $tasks->pluck('owner_id')->unique())->where(['email_notifications' => true]);
        $resident = $workflow->resident;
        $balance = $workflow->balance;
        $payer = $balance ? $balance->payer : null;

        $owners->each(function ($owner) use ($emailTemplate, $workflow, $tasks, $resident, $balance, $payer) {
            try {
                Mail::to($owner->parent_users->isEmpty() ? $owner->email : $owner->parent_users->first()->email)
                    ->send(new Mailable($emailTemplate, $workflow, $owner, $tasks, $resident, $balance, $payer));
            } catch (Exception $e) {
                Log::warning($e->getMessage());
            }
        });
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
