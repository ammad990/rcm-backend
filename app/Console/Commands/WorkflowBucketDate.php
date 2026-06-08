<?php

namespace App\Console\Commands;

use App\ARP\Import\Services\Imports\AbstractImport;
use App\ARP\Resident\Repositories\DbResidentRepository;
use App\ARP\Facility\Repositories\DbFacilityRepository;
use App\ARP\Import\Repositories\DbImportRepository;
use App\ARP\Workflow\Services\WorkflowService;
use App\ARP\Bucket\Services\BucketService;
use App\Models\Company;
use App\Models\Balance;
use App\Models\WorkflowBucket;
use App\Models\Workflow;
use App\Models\Import;
use Carbon\Carbon;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Resources\Import\ImportLast as ImportLastResource;

class WorkflowBucketDate extends Command
{


    /** @var WorkflowService $workflowService */
    protected $workflowService;
    /** @var DbResidentRepository $residenceRepository */
    protected $residenceRepository;
    /** @var DbFacilityRepository $facilityRepository */
    protected $importRepository;
    /** @var WorkflowTemplateRepository $workflowTemplateRepository */
    protected $workflowTemplateRepository;
    /** @var WorkflowService $workflowService */
    protected $bucketService;
    protected $companyId;

    /**
    * The name and signature of the console command.
    *
    * @var string
    */
    protected $signature = 'update:WorkflowBucketDates {--param=}';

   /**
    * The console command description.
    *
    * @var string
    */
   protected $description = 'This will update Bucket Dates in Workflow Bucket Table';

   /**
    * Create a new command instance.
    *
    * @return void
    */
    public function __construct(
        WorkflowService $workflowService, 
        DbResidentRepository $repositories, 
        DbImportRepository $importRepository,
        BucketService $bucketService
        )
    {
        parent::__construct();
        $this->workflowService = $workflowService;
        $this->residenceRepository = $repositories;
        $this->importRepository = $importRepository;
        $this->bucketService = $bucketService;
    }

    /**
     * Execute the console command.
     *
     * @return void
     */
    public function handle()
    {
        $companyId = $this->option('param');
        if(!empty($companyId)){
            $companies[] = $companyId;
        }else{
            $companies = Company::get()->pluck('id');
        }
        $startTime = microtime(true);
        $totalCounts = 0;
        foreach($companies as $company){
        $buckets = WorkflowBucket::select('balances.company_id', 'workflow_buckets.id', 'workflow_buckets.bucket_name_current', 'workflows.deleted_at', 'companies.external_id')
            ->join('balances', 'balances.id', '=', 'workflow_buckets.balance_id')
            ->join('workflows', 'workflow_buckets.id', '=', 'workflows.bucket_id')
            ->join('companies', 'balances.company_id', '=', 'companies.id')
            ->whereNull('workflows.deleted_at')
            ->where('balances.company_id', $company)
            ->get();
        if($buckets){
            $totalCounts = $totalCounts+count($buckets);
            $this->bucketService->setShiftDate(null);
            $count = 0;
            $ids = [];
            $updateQuery = "UPDATE workflow_buckets SET bucket_date = CASE ";
            foreach($buckets as $bucket){
                $this->companyId =  $bucket->company_id;
                $companyCode = $bucket->external_id;
                if($bucket){
                    $bucketName = $bucket->bucket_name_current;
                    $count++;                   
                    $date = $this->bucketService->getBucktDate($bucketName, $this->companyId, $companyCode);
                    error_log('count '.$count."  ID ".$bucket->id." CompanyCode ".$companyCode);
                    if($date){
                        $date = $date->endOfMonth();
                        $updateQuery .= "WHEN id = $bucket->id THEN '$date' ";
                        $ids[] = $bucket->id;
                    }
                }
            }
            //Bulk update for each company
            if(count($ids) > 0){
                $idsString = implode(',', $ids);
                $updateQuery .= "ELSE bucket_date = NULL END
                WHERE id IN ($idsString)";
                DB::statement($updateQuery);
            }
        }
        }
        $endTime = microtime(true);
        $totalExecutionTime = $endTime - $startTime;
        error_log("Total execution time: {$totalExecutionTime} seconds for {$totalCounts} records");
    }
}