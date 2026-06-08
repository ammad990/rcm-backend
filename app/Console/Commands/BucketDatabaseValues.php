<?php

namespace App\Console\Commands;

use App\ARP\Import\Services\Imports\AbstractImport;
use App\ARP\Workflow\Services\WorkflowBucketService;
use App\Models\WorkflowTemplate;
use Carbon\Carbon;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Arr;

class BucketDatabaseValues extends Command
{
    const WORKFLOW_STATE = WorkflowTemplate::STATE_ACTIVE;

    /** @var WorkflowBucketService $workflowBucketService */
    protected $workflowBucketService;
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'trigger:BucketDatabaseValues {--param=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Trigger Workflow from Databasse bucket values';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct(WorkflowBucketService $workflowBucketService)
    {
        parent::__construct();
        $this->workflowBucketService = $workflowBucketService;
    }

    /**
     * Execute the console command.
     *
     * @return void
     */
    public function handle()
    {
        $daily = true;
        $templateCode = $this->option('param');
        AbstractImport::authSystem();        
        $workflowTemplate = WorkflowTemplate::query()
        ->where('state', self::WORKFLOW_STATE);
        if(!empty($templateCode)){
            $workflowTemplate = $workflowTemplate->where('code', $templateCode);
        }else{
            $workflowTemplate = $workflowTemplate->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(business_rules, '$.cron_job_set')) = 'true'")
            ->whereRaw("JSON_CONTAINS_PATH(business_rules, 'one', '$.conditions')")
            ->where(function ($query) {
                $query->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(business_rules, '$.daily')) IS NULL")
                  ->orWhereRaw("JSON_UNQUOTE(JSON_EXTRACT(business_rules, '$.daily')) != 'false'");
            });
        }
        $workflowTemplate = $workflowTemplate->get();
        $workflowTemplate->each(function ($workflow) use ($templateCode, $daily) {
        if (!isset($workflow->business_rules['cron_job_set']) || !Arr::has($workflow->business_rules, 'conditions')) {
            return;
        }
        $dailyTrigger = isset($workflow->business_rules['daily']) ? $workflow->business_rules['daily'] : true;
        if (empty($templateCode) && $dailyTrigger !== true) {
            return;
        }
        /**
         * Trigger Database Workflows.
         * @param $workflowTemplate
         */
        $this->workflowBucketService->processDatabaseWorkflows($workflow);
        });
    }
}
