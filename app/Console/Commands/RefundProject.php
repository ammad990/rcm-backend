<?php

namespace App\Console\Commands;

use App\ARP\Import\Services\Imports\AbstractImport;
use App\ARP\Resident\Repositories\DbResidentRepository;
use App\ARP\Facility\Repositories\DbFacilityRepository;
use App\ARP\Workflow\Services\WorkflowService;
use App\Models\Company;
use App\Models\WorkflowTemplate;
use App\Models\Facility;
use Carbon\Carbon;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RefundProject extends Command
{
    const COMPANY_EXTERNAL_ID    = 36;//Legacy Healthcare (id: 36)
    const WORKFLOW_TEMPLATE_CODE = 627;//Select Refund Project

    /** @var WorkflowService $workflowService */
    protected $workflowService;
    /** @var DbResidentRepository $residenceRepository */
    protected $residenceRepository;
    /** @var DbFacilityRepository $facilityRepository */
    protected $facilityRepository;
    /** @var WorkflowTemplateRepository $workflowTemplateRepository */
    protected $workflowTemplateRepository;

    /**
    * The name and signature of the console command.
    *
    * @var string
    */
    protected $signature = 'trigger:RefundProject';

   /**
    * The console command description.
    *
    * @var string
    */
   protected $description = 'Select Refund Project';


   /**
    * Create a new command instance.
    *
    * @return void
    */
    public function __construct(WorkflowService $workflowService, DbResidentRepository $repositories, DbFacilityRepository $facilityRepository)
    {
        parent::__construct();
        $this->workflowService = $workflowService;
        $this->residenceRepository = $repositories;
        $this->facilityRepository = $facilityRepository;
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
        $workflowTemplate = WorkflowTemplate::query()->where('code', '=', self::WORKFLOW_TEMPLATE_CODE)->first();
        if (!$company || !$workflowTemplate) {
            return;
        }
        $facilities = Facility::where('company_id', $company->id)->where('enabled',1)->whereNotIn('code', [78,76,81,82,80,79,77,82])->get();
        $facilityCodes = [];
        foreach ($facilities as $facility) {
            $facilityCodes[] = $facility->code . '_' . $facility->code;
        }
        if(!$facilityCodes){
            return;
        }
        $residents = $this->residenceRepository->getResidenceFacilities($facilityCodes, $company->id);
        foreach ($residents as $resident) {
            if(!$resident->facility->enabled){
                continue;
            }
            try {
                DB::transaction(function () use ($resident, $workflowTemplate) {
                    $resident->update(['admit' => Carbon::now()]);
                    $this->workflowService->createWorkflowOnJobs($resident->facility, $workflowTemplate, $resident->refresh());
                });
            } catch (Exception $exception) {
                Log::alert("RefundProject: ".$exception->getMessage());
            }
        }
    }
}