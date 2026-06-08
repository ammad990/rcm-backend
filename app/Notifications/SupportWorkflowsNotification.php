<?php

namespace App\Notifications;

use App\Models\Company;

use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;
use App\Mail\SupportMail as Mailable;
use Illuminate\Support\Facades\Mail;
use Auth;

class SupportWorkflowsNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * @var
     */
    private $data;

    /**
     * Create a new notification instance.
     *
     * @param $data
     *
     * @return void
     */
    public function __construct($data)
    {
        $this->data = $data;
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
        try {
            Mail::to($notifiable->to_email)
                ->send(new Mailable( $notifiable, $this->data, Company::find($this->data['company_id']), Auth::user()));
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
}
