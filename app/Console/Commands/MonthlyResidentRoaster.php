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

class MonthlyResidentRoaster extends Command
{
    const COMPANY_EXTERNAL_ID    = 48; //Allure Healthcare Services (id: 48)
    const WORKFLOW_TEMPLATE_CODE = 462; //Monthly Resident Roster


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
    protected $signature = 'trigger:MonthlyResidentRoaster';

   /**
    * The console command description.
    *
    * @var string
    */
   protected $description = 'Monthly Resident Roster';
   protected $starts = 'ALLURE';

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
            if (strpos(strtolower($facility->name), strtolower($this->starts)) !== 0) {
               continue;
            }
            $code = $facility->code."_".$facility->code;
            $residents = Resident::query()->where('company_id', $company->id)->where('facility_code_resident_id', $code)->get();
            if(!$residents){
            return;
            }
        foreach ($residents as $resident) {
            try {
                DB::transaction(function () use ($resident, $workflowTemplate) {
                    $resident->update(['admit' => Carbon::now()]);
                    $this->workflowService->createWorkflowOnJobs($resident->facility, $workflowTemplate, $resident->refresh());
                });
            } catch (Exception $exception) {
                Log::alert("MonthlyResidentRoaster: ".$exception->getMessage());
            }
        }
    }
    }
}