<?php

namespace App\Mail;

use App\Models\EmailTemplate;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class InformAdminsAboutMissingFacilitiesMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public EmailTemplate $emailFrom;
    public string $baseUrl;

    public function __construct(public array $facilityNames, public $company, public $softwareName,
                                public $firstFacilityName, public $facilityPlural, public $fileUrl = null, public $softwareUrl = null)
    {
        $this->emailFrom = EmailTemplate::firstWhere(['name' => 'Support Workflows']);
        $this->baseUrl = config('app.client_url');
    }

    public function build(): self
    {
        $subject = "Facility {$this->firstFacilityName} " .
            ($this->facilityPlural ? "(and others) " : "") .
            "temporarily deactivated in AR Proactive ({$this->company->name})";

        return $this->subject($subject)
            ->from(
                $this->emailFrom->to_email ?? config('mail.from.address', 'workflows@arproactive.com'),
                $this->emailFrom->name ?? config('mail.from.name', 'Support Workflows')
            )->markdown('emails.inform-admins-about-missing-facilities');
    }
}
