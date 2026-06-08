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
use Illuminate\Support\Facades\Mail;
use App\Mail\NewFacilityMail as Mailable;
use App\ARP\User\Services\UserService;

class NewFacilityNotification extends Notification
{
    use Queueable;

    private $emailTemplateName = 'New Facility';
    private $emailTemplate;

    private $facility;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($facility)
    {
        $this->facility = $facility;
        $this->getEmailTemplate();
        $this->sendMailToCompanyMainAdmin();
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
     * @param $email
     */
    public function toMail($email, $user = null, $supportEmail=null)
    {
        try {
            Mail::to($email)
                ->cc($supportEmail ? [$supportEmail]: [])
                ->send(new Mailable($this->emailTemplate, $this->facility, $user));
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

    private function sendMailToSupport()
    {
        $emailTemplate = EmailTemplate::firstWhere(['name' => 'Support Workflows']);
        !$emailTemplate ? : $this->toMail($emailTemplate->to_email);
    }

    private function sendMailToCompanyMainAdmin()
    {
        $mainAdmin = app('App\ARP\User\Services\UserService')->getMainAdmin($this->facility->company_id);
        $user = $mainAdmin ? User::find($mainAdmin->user_id) : null;
        $email = $user ? $user->parent_users->isEmpty() ? $user->email : $user->parent_users->first()->email : null;
        $emailTemplate = EmailTemplate::firstWhere(['name' => 'Support Workflows']);
        !$user ? : $this->toMail($email, $user, $emailTemplate->to_email ?? null);
    }

    /**
     * @throws Exception
     */
    private function getEmailTemplate()
    {
        $this->emailTemplate = EmailTemplate::firstWhere(['name' => $this->emailTemplateName]);
        if(!$this->emailTemplate){
            throw new Exception(__('exception.absent_email_template'), '404');
        }
    }
}
