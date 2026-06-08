<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Carbon\Carbon;

class StatisticsMail extends Mailable
{
    use Queueable, SerializesModels;

    private $user;

    private $emailTemplate;

    private $ARTotalSum;

    private $charts;

    private $ARPerIncompleteWorkflowChartUrl;

    private $countTasksByUsers;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($emailTemplate, $user, $ARTotalSum,  $charts, $countTasksByUsers, $facilities)
    {
        $this->emailTemplate = $emailTemplate;
        $this->user = $user;
        $this->ARTotalSum = $ARTotalSum;
        $this->charts = $charts;
        $this->countTasksByUsers = $countTasksByUsers;
        $this->facilities = $facilities;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $mail = $this
            ->subject($this->emailTemplate->subject.' - '.$this->user->company->name)
            ->from($this->emailTemplate->from_email, env('POWERED_BY'))
            ->markdown('emails.statistics')->with([
                'emailTemplate' => $this->emailTemplate,
                'ARTotalSum' => $this->ARTotalSum,
                'charts' => $this->charts,
                'countTasksByUsers' => $this->countTasksByUsers,
                'facilities' => $this->facilities,
                'date' => Carbon::now('CST')->format('m/d/Y, h:ia'),
            ]);

        return $mail;
    }
}
