<?php

namespace App\Console\Commands;

use App\Models\Company;
use App\Models\Task;
use App\Models\Workflow;
use App\Models\WorkflowBucket;
use Illuminate\Console\Command;
use Illuminate\Support\Str;
use App\ARP\Import\Services\Imports\AbstractImport;
use App\Models\Resident;


class FixTasksBalanceForBuckets extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fix:FixTasksBalanceForBuckets';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'It will fix all balance id in task table for buckets attachment';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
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
        $workflows = Workflow::where('company_id', $company->id)->whereNull('balance_id')->whereNotNull('bucket_id')->get();
        if($workflows){
            $this->fixTasksBalanceIds($workflows);        
        }
        }
    }

        /**
     * @param $workflowForBuckets
     */
    public function fixTasksBalanceIds($workflows)
    { 
        $workflows->each(function($workflow){
            if($workflow->tasks()->count() > 0){
                $bucket = WorkflowBucket::where('id', $workflow->bucket_id)->first();
                if($bucket){
                    $workflow->tasks()->update(['balance_id'=> $bucket->balance_id]);
                }
            }                   
        });

    }

}