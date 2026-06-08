<?php

namespace App\Console\Commands;

use App\Models\Workflow;
use App\Models\Company;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class PaidBucketWorkflows extends Command
{
    const COMPANY_EXTERNAL_ID = 48;
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'remove:PaidBucketWorkflows';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This command will remove paid bucket workflows';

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
     * @return int
     */
    public function handle()
    {

        $companies = Company::get();
        foreach($companies as $company){
        $balances = DB::table('balances as b')
		    ->select('b.id', 'wb.id as bucket_id', 'wb.balance_id', 'wb.bucket_balance')
		    ->join('workflow_buckets as wb', 'b.id', '=', 'wb.balance_id')
		    ->whereNull('b.deleted_at')
		    ->where('b.company_id', $company->id)
		    ->where('wb.bucket_balance', 0)->get();
		if($balances){
			foreach($balances as $balance){
				error_log($balance->id." for company  = ".$company->external_id);
			$workflowsBuckets = Workflow::where('bucket_id', $balance->bucket_id)->get();
			if($workflowsBuckets){
				$workflowsBuckets->each(function ($workflows){
                $workflows->tasks()->delete();
                $workflows->delete();
            });
			}            
		}
		}
	}
    }
}
