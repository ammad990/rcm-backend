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

class ResidentFacility extends Command
{
    protected $company_external_id;
    /** @var WorkflowService $workflowService */
    protected $workflowService;
    /** @var DbResidentRepository $residenceRepository */
    protected $residenceRepository;
    /** @var DbFacilityRepository $facilityRepository */
    protected $facilityRepository;

    /**
    * The name and signature of the console command.
    *
    * @var string
    */
    protected $signature = 'create:ResidentFacility {company_external_id}';

   /**
    * The console command description.
    *
    * @var string
    */
   protected $description = 'Create Resident Facilities for triggers';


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
        $this->company_external_id = $this->argument('company_external_id');
        $company  = Company::query()->where('external_id', '=', $this->company_external_id)->first();
        if(!$company){
            $this->info("Invalid Company Code!");
            return;
        }
        $facilities = Facility::where('company_id', $company->id)->where('enabled',1)->get();
        foreach($facilities as $facility){
            $code = $facility->code."_".$facility->code;  
            $resident = Resident::query()->where('company_id', $company->id)->where('facility_code_resident_id', $code)->first();
            if(!$resident){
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
            }
        }
    }
}