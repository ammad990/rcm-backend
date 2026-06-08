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

class FacilityTrigger extends Command
{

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
    protected $signature = 'trigger:FacilityTrigger {--companyCode=} {--templateCode=}';

   /**
    * The console command description.
    *
    * @var string
    */
   protected $description = 'Trigger Workflow For Facilities';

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
        $companyCode = $this->option('companyCode');
        $templateCode = $this->option('templateCode');
        if(empty($companyCode) || empty($templateCode)){
            $this->info('Input params are invalid!');
            return;
        }
        AbstractImport::authSystem();
        $company  = Company::query()->where('external_id', '=', $companyCode)->first();
        $workflowTemplate = WorkflowTemplate::query()->where('company_id', $company->id)->where('code', '=', $templateCode)->where('state', 1)->first();
        if (!$company || !$workflowTemplate) {
            return;
        }
        $facilities = Facility::where('company_id', $company->id)->where('enabled',Facility::FACILITY_ENABLED)->get();
        if(!$facilities){
            return;
        }
        foreach($facilities as $facility){
            $code = $facility->code."_".$facility->code;
            $resident = Resident::query()->where('company_id', $company->id)->where('facility_code_resident_id', $code)->first();
            if(!$resident){
                $resident = $this->createFacilityResident($facility, $company, $code);
            }
            if(!$resident){
                $resident = Resident::query()->where('company_id', $company->id)->where('facility_id', $facility->id)->first();
            }
            try {
                DB::transaction(function () use ($resident, $facility, $workflowTemplate) {
                    $this->workflowService->createWorkflowOnJobs($facility, $workflowTemplate, $resident->refresh());
                });
            } catch (Exception $exception) {
                Log::alert("FacilityTrigger: ".$exception->getMessage());
            }
        }
    }
    /**
     * @param $facility
     * @param $company
     * @param $code
     * @return Resident Object
     */
    public function createFacilityResident($facility, $company, $code) {
        $residentData = [
                'resident_id' => $facility->code,
                'facility_code_resident_id' => $code,
                'last_name' => $facility->name,
                'facility_id' => $facility->id,
                'company_id' => $company->id,
            ];
            error_log('creating '. $code);
            $saveResident = $this->residenceRepository->createNew($residentData);
            $this->residenceRepository->save($saveResident);
            return $saveResident;
    }

}