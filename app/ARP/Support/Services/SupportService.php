<?php


namespace App\ARP\Support\Services;

use App\ARP\Support\Repositories\SupportRepository;

use Auth;
use App\Models\EmailTemplate;
use Exception;
use Illuminate\Support\Arr;
use App\Notifications\SupportWorkflowsNotification;


class SupportService
{
    /**
     * @var SupportRepository
     */
    private $supportRepository;

    /**
     * @var string
     */
    private $emailTemplateName = 'Support Workflows';

    /**
     * SupportService constructor.
     * @param SupportRepository $supportRepository
     */
    public function __construct(SupportRepository $supportRepository)
    {
        $this->supportRepository = $supportRepository;
    }

    /**
     * @param $data
     * @return \Illuminate\Notifications\Messages\MailMessage
     * @throws Exception
     */
    public function storeForm($data)
    {
        $emailTemplate = EmailTemplate::where('name', $this->emailTemplateName)->get();
        if(!$emailTemplate->count()){
            throw new Exception(__('exception.absent_email_template'), '404');
        }
        $emailTemplate = $emailTemplate->first();
        $data['email_template_id'] = $emailTemplate->id;
        Arr::has($data, 'company_id') ? : $data['company_id'] = Auth::user()->company_id;
        $data['user_id'] = Auth::user()->id;
        if(Arr::has($data, 'attachments')) {
            $data['attachments'] = $this->storeAttachments($data['attachments']);
        }

        $data = $this->supportRepository->createNew($data);
        $this->supportRepository->save($data);

        return (new SupportWorkflowsNotification($data))->toMail($emailTemplate);
    }

    /**
     * @param $files
     * @return false|string
     */
    private function storeAttachments($files){
        $attachments = [];
        foreach ($files as $file) {
            $attachments[] = [
                'name' => $file->getClientOriginalName(),
                'path' => $file->store('public/support'),
            ];
        }

        return json_encode($attachments);
    }
}
