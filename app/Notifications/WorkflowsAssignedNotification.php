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
use App\Mail\WorkflowsAssignedMail as Mailable;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

class WorkflowsAssignedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    private $emailTemplateName = 'New Workflows Assigned';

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
     * @param $notifiable
     * @throws Exception
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        $owners = $this->getUsers($notifiable);
        $emailTemplate = $this->getEmailTemplate();
        foreach ($owners as $ownerId => $workflows){
            $owner = User::find($ownerId);
            if($owner && $owner->email_notifications){
                try {
                    Mail::to($owner->parent_users->isEmpty() ? $owner->email : $owner->parent_users->first()->email)->send(new Mailable($emailTemplate, $workflows, $owner));
                } catch (Exception $e) {
                    $email = $owner->parent_users->isEmpty() ? $owner->email : $owner->parent_users->first()->email;
                    file_put_contents(__DIR__.'/../../storage/logs/failed_notifications.log', date("Y-m-d h:i:sa").' '. $email.' '.$e->getMessage(), FILE_APPEND);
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
        $emailTemplate = EmailTemplate::where('name', $this->emailTemplateName)->get();
        if(!$emailTemplate->count()){
            throw new Exception(__('exception.absent_email_template'), '404');
        }
        return $emailTemplate->first();
    }

    /**
     * @param $workflows
     * @return array
     */
    private function getUsers($workflows){
        $owners = [];
        $workflows->each(function ($workflow) use(&$owners){
            $owner_ids = $workflow->tasks()->pluck('owner_id')->unique()->toArray();
            $owner_ids = array_filter($owner_ids);
            foreach ($owner_ids as $id){
                Arr::has($owners, $id) ? : $owners[$id] = collect();
                $owners[$id]->push($workflow);
            }
        });

        return $owners;
    }
}
