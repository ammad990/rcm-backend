<?php

namespace App\Console\Commands;

use App\ARP\Import\Services\Imports\AbstractImport;
use App\ARP\Resident\Repositories\DbResidentRepository;
use App\ARP\Workflow\Services\WorkflowService;
use App\Models\Company;
use App\Models\WorkflowTemplate;
use Carbon\Carbon;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class WorkflowTemplateRuleActionSummaryCommand extends Command
{
    const FACILITY_CODES         = [40, 78, 16];
    const COMPANY_EXTERNAL_ID    = 36;  //Legacy
    const WORKFLOW_TEMPLATE_CODE = 257; //Action Summary Report

    /** @var WorkflowService $workflowService */
    protected $workflowService;

    /** @var DbResidentRepository $residenceRepository */
    protected $residenceRepository;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'trigger:ActionSummaryWorkflow';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Action Summary Report';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct(WorkflowService $workflowService, DbResidentRepository $repositories)
    {
        parent::__construct();
        $this->workflowService = $workflowService;
        $this->residenceRepository = $repositories;
    }

    /**
     * Execute the console command.
     *
     * @return void
     */
    public function handle()
    {
        AbstractImport::authSystem();
        $company  = Company::query()->where('external_id', '=', self::COMPANY_EXTERNAL_ID)->first();
        $workflowTemplate = WorkflowTemplate::query()->where('state', 1)->where('code', '=', self::WORKFLOW_TEMPLATE_CODE)->first();

        if (!$company || !$workflowTemplate) {
            return;
        }

        $residents = $this->residenceRepository->getResidenceFacilities([
            self::FACILITY_CODES[0].'_'.self::FACILITY_CODES[0],
            self::FACILITY_CODES[1].'_'.self::FACILITY_CODES[1],
            self::FACILITY_CODES[2].'_'.self::FACILITY_CODES[2],
        ], $company->id);

        foreach ($residents as $resident) {
            try {
                DB::transaction(function () use ($resident, $workflowTemplate) {
                    $resident->update(['admit' => Carbon::now()]);
                    $this->workflowService->createWorkflowOnJobs($resident->facility, $workflowTemplate, $resident->refresh());
                });
            } catch (Exception $exception) {
                Log::alert("WorkflowTemplateRuleActionSummaryCommand: ".$exception->getMessage());
            }
        }
    }
}
