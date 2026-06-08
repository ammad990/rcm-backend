<?php

namespace App\Console\Commands;

use App\Models\ColorLabelChangeLog;
use App\Models\Company;
use App\Models\WorkflowTemplate;
use App\Models\Workflow;
use App\Models\Task;
use Illuminate\Console\Command;
use Illuminate\Support\Str;
use App\ARP\Import\Services\Imports\AbstractImport;
use App\ARP\Workflow\Services\WorkflowTemplateService;
use App\Models\Resident;
use App\Models\User;
use App\Models\WorkflowDevelopmentRule;
use App\Models\TaskTemplate;

use App\ARP\Workflow\Repositories\WorkflowTemplateRepository;
use App\ARP\Workflow\Services\WorkflowService;
use App\ARP\Task\Services\TaskService;
use App\ARP\ChangeLog\Services\ChangeLogService;

use App\Traits\TableFilters;
use App\Traits\DateTrait;

class RemoveNeedWorkflows extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'remove:RemoveNeedWorkflows';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'It will remove Need workflow from the system';
    /**
     * @var TaskStatusesService
     */
    protected $workflowTemplateService;
        use TableFilters, DateTrait;

    /**
     * @var WorkflowTemplateRepository
     */
    protected $workflowTemplateRepository;

    /**
     * @var WorkflowService
     */
    protected $workflowService;

    /**
     * @var TaskService
     */
    protected $taskService;

    /**
     * @var ChangeLogService
     */
    private $changeLogService;
    /**
     * Create a new command instance.
     *
     * @return void
     */
    private $templateCode = 26;
    public function __construct(WorkflowTemplateService $workflowTemplateService,
        WorkflowTemplateRepository $workflowTemplateRepository,
        WorkflowService $workflowService,
        TaskService $taskService,
        ChangeLogService $changeLogService
    )
    {
        parent::__construct();
        $this->workflowTemplateService = $workflowTemplateService;
        $this->workflowTemplateRepository = $workflowTemplateRepository;
        $this->workflowService = $workflowService;
        $this->taskService = $taskService;
        $this->changeLogService = $changeLogService;
    }

    /**
     * Execute the console command.
     *
     * @return void
     */
    public function handle()
    {
        AbstractImport::authSystem();
        $companies = Company::get();
        foreach($companies as $company){
        $templates = WorkflowTemplate::where('code', $this->templateCode)->where('company_id', $company->id)->first();
        if($templates){
        $templateId[] = $templates['id'];
        $this->deleteWorkflowTemplates($templateId, $company->id);
        }
        }
    }

        /**
     * @param $workflowTemplatesIdForDelete
     */
    public function deleteWorkflowTemplates($workflowTemplatesIdForDelete, $companyId)
    {
        foreach ($workflowTemplatesIdForDelete as $id){

            $workflowTemplate = WorkflowTemplate::find($id);
            if($workflowTemplate){
            $workflowTemplate->taskTemplates->each(function ($taskTemplate){
                $this->changeLogService->createChangeLog($taskTemplate, 'delete');
            });
            $workflowTemplate->taskTemplates()->delete();
            $this->changeLogService->createChangeLog($workflowTemplate, 'delete');
            $workflowTemplate->delete();
            $workflows = Workflow::where(['company_id' => $companyId, 'workflow_template_id' => $id])->get();
            error_log('Company '.$companyId."  have workflows ".$workflows->count());
            if($workflows->count()){
                $workflows->each(function($workflow){
                    $workflow->tasks()->update(['state'=> Task::STATE_ARCHIVE]);
                    $workflow->delete();
                });
            }
        }
        }
    }

}