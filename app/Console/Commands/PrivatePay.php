<?php

namespace App\Console\Commands;

use App\ARP\Import\Services\Imports\AbstractImport;
use App\ARP\Resident\Repositories\DbResidentRepository;
use App\ARP\Facility\Repositories\DbFacilityRepository;
use App\ARP\Workflow\Services\WorkflowService;
use App\Models\Company;
use App\Models\WorkflowTemplate;
use App\Models\Facility;
use App\Models\Resident;
use Carbon\Carbon;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PrivatePay extends Command
{
    const COMPANY_EXTERNAL_ID    = 27; //Symphony Network
    const WORKFLOW_TEMPLATE_CODE = 590; //Private Pay (Statements)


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
    protected $signature = 'trigger:PrivatePay';

   /**
    * The console command description.
    *
    * @var string
    */
   protected $description = 'Private Pay (Statements) Report';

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
        $workflowTemplate = WorkflowTemplate::query()->where('state', 1)->where('code', '=', self::WORKFLOW_TEMPLATE_CODE)->first();
        if (!$company || !$workflowTemplate) {
            return;
        }
        $facilities = Facility::where('company_id', $company->id)->where('enabled',1)->get();
        if(!$facilities){
            return;
        }
        foreach($facilities as $facility){
            $code = $facility->code."_".$facility->code;
            $resident = Resident::query()->where('company_id', $company->id)->where('facility_code_resident_id', $code)->first();
            if(!$resident){
            $resident = Resident::query()->where('company_id', $company->id)->where('facility_id', $facility->id)->first();
            }
            try {
                DB::transaction(function () use ($resident, $facility, $workflowTemplate) {
                    $this->workflowService->createWorkflowOnJobs($facility, $workflowTemplate, $resident->refresh());
                });
            } catch (Exception $exception) {
                Log::alert("PrivatePay: ".$exception->getMessage());
            }
    }
    }
}