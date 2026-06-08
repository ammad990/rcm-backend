<?php
namespace App\Console\Commands;

use App\Http\Resources\Workflow\Workflows as WorkflowsResource;
use App\Models\WorkflowBucket;
use Illuminate\Console\Command;

class WorkflowBucketFillBucketDate extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fix:WorkflowBucketFillEmptyBucketDate
                            {--runSync=false : Whether the job should be queued}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Populate the bucket date for all workflow buckets.';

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
     * @return mixed
     */
    public function handle()
    {
        $workflows = WorkflowBucket::where('bucket_date', null)->with(
            'balance', 'balance.company'
        )->get();

        $periods = [];

        foreach ($workflows as $workflow) {
            if ($workflow->balance) {
                $company_id          = $workflow->balance->company_id;
                $company_external_id = $workflow->balance->company->external_id;
                $workflowResource    = new WorkflowsResource($workflow);

                $period_key = $workflow->bucket_name_current . '_' . $company_id . '_' . $company_external_id;

                if (! isset($periods[$period_key])) {
                    $periods[$period_key] = $workflowResource->getPeriod($workflow->bucket_name_current, $company_id, $company_external_id);
                }

                $workflow->bucket_date = $periods[$period_key];
                $workflow->save();

                dump('Workflow bucket date updated for workflow ID: ' . $workflow->id);
            } else {
                dump('No balance found for workflow bucket with ID: ' . $workflow->id);
            }
        }
    }
}
