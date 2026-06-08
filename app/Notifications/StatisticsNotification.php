<?php

namespace App\Notifications;

use App\Models\EmailTemplate;

use Auth;
use Exception;
use App\Mail\StatisticsMail as Mailable;
use Illuminate\Support\Facades\Mail;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

use App\ARP\Statistics\QuickChartStatistics;
use App\ARP\Task\Services\TaskService;
use App\ARP\Workflow\Services\WorkflowService;

class StatisticsNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * @var string
     */
    private $emailTemplateName = 'Dashboard Statistics';

    /**
     * @var TaskRepository
     */
    protected $taskService;

    /**
     * @var WorkflowService
     */
    protected $workflowService;

    /**
     * @var QuickChartStatistics
     */
    protected $quickChartStatistics;

    /**
     * StatisticsNotification constructor.
     */
    public function __construct()
    {
        $this->taskService = app('App\ARP\Task\Services\TaskService');
        $this->workflowService = app('App\ARP\Workflow\Services\WorkflowService');
        $this->quickChartStatistics = app('App\ARP\Statistics\QuickChartStatistics');
        $this->facilityService = app('App\ARP\Facility\Services\FacilityService');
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

        $notifiable->each(function ($user) use($emailTemplate) {
            Auth::login($user);
            $ARTotalSum = $this->workflowService->workflowNotArchivedBalancesTotalSum();
            $countTasksByUsers = $this->taskService->countTasksByUsers(['period' => 'week'])->take(10);
            $charts = $this->quickChartStatistics->getCharts();
            $facilities = $this->facilityService->getFacilities(['enabled' => 1]);
            Auth::logout();
            try {
                Mail::to($user->parent_users->isEmpty() ? $user->email : $user->parent_users->first()->email)
                    ->send(new Mailable($emailTemplate, $user, $ARTotalSum, $charts, $countTasksByUsers, $facilities));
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
