<?php namespace App\ARP\Workflow\Repositories;

use App\Models\WorkflowTemplate;

use App\ARP\DbRepository;

use App\Traits\TableFilters;

use Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DbWorkflowLog extends DbRepository implements WorkflowLog
{
    use TableFilters;

    /** @var  \App\Models\WorkflowLog $model */
    protected $model;

    /**
     * @param \App\Models\WorkflowLog $model
     */
    public function __construct(\App\Models\WorkflowLog $model)
    {
        parent::__construct($model);
    }

    /**
     * @param $workflow
     * @return mixed
     */
    public function createNewLog($workflowLogData)
    {
        return \App\Models\WorkflowLog::create($workflowLogData);
    }


    public function getByResidentId(int $residentId, $workflowId = null, $isResidentDetailPage = false)
    {
        $query = DB::table('residents')
            ->select(
                'workflow_logs.type',
                'workflow_logs.created_at',
                'workflows.name',
                'workflows.deleted_at as delted_workflow',
                'workflows.bucket_id',
                'workflow_buckets.bucket_name_current',
                'workflow_buckets.bucket_balance',
                'workflow_logs.workflows_id',
                'users.id as user_id',
                'users.first_name as first_name',
                'users.last_name as last_name'
            )
            ->selectRaw('CASE
                    WHEN workflow_logs.type = "deleted_by_template" THEN "Workflow was deleted because the Workflow Template was deleted on the Workflow Templates page."
                    WHEN workflow_logs.type = "deleted" THEN "Workflow was deleted"
                    WHEN workflow_logs.type = "archived" THEN "Workflow (on the Bucket) was archived because the balance is $0.00"
                    WHEN workflow_logs.type = "created" THEN "Workflow was triggered"
                    WHEN workflow_logs.type = "done" THEN "Workflow was completed because all it\'s Tasks were marked \'Done \' or \'Not needed\'"
                    ELSE ""
                END AS type_details')
            ->join('workflows', 'workflows.resident_id', '=', 'residents.id')
            ->join('workflow_logs', 'workflow_logs.workflows_id', '=', 'workflows.id')
            ->leftJoin('workflow_buckets', 'workflows.bucket_id', '=', 'workflow_buckets.id')
            ->join('users', 'workflow_logs.users_id', '=', 'users.id')
            ->where('residents.id', $residentId);
            if (! $isResidentDetailPage) {
                $query->whereNull(['workflows.bucket_id', 'workflows.balance_id']);
            }
            if($workflowId){
                $query->where('workflows.id', $workflowId);
            }
            return $query->orderBy('created_at', 'desc');
    }
    /**
     * @param $residentId
     * @param $bucketName
     * @param $balanceId
     * @return mixed
     */

    public function getBucketLogs(int $residentId, $bucketName, $balanceId)
    {
        $workflowLogs = DB::table('workflows')
            ->select(
                'workflow_logs.type',
                'workflow_logs.created_at',
                'workflow_logs.balance as log_balance',
                'workflow_logs.additional',
                'workflows.name',
                'workflows.deleted_at as delted_workflow',
                'workflows.bucket_id',
                'workflow_buckets.bucket_name_current',
                'workflow_buckets.bucket_balance',
                'workflow_logs.workflows_id',
                'users.id as user_id',
                'users.first_name as first_name',
                'users.last_name as last_name'
            )
            ->selectRaw('CASE
                      WHEN workflow_logs.type = "deleted_by_template" THEN "Workflow was deleted because the Workflow Template was deleted on the Workflow Templates page."
                      WHEN workflow_logs.type = "deleted" THEN "Workflow was deleted"
                      WHEN workflow_logs.type = "archived" THEN "Workflow (on the Bucket) was archived because the balance is $0.00"
                      WHEN workflow_logs.type = "created" THEN "Workflow was triggered"
                      WHEN workflow_logs.type = "done" THEN "Workflow was completed because all it\'s Tasks were marked \'Done \' or \'Not needed\'"
                      ELSE ""
                  END AS type_details')
            ->join('residents', 'workflows.resident_id', '=', 'residents.id')
            ->join('workflow_logs', 'workflow_logs.workflows_id', '=', 'workflows.id')
            ->join('users', 'workflow_logs.users_id', '=', 'users.id')
            ->leftJoin('workflow_buckets', 'workflows.bucket_id', '=', 'workflow_buckets.id')
            ->whereNotNull('workflows.bucket_id')
            ->where('workflows.resident_id', $residentId)
            ->where('workflow_buckets.bucket_name_current', $bucketName)
            ->where('workflow_buckets.balance_id', $balanceId)
            ->orderBy('workflow_logs.created_at', 'desc');

        return $workflowLogs;
    }
    /**
     * @param $residentId
     * @param $balanceId
     * @return mixed
     */
    public function getBalanceLogs(int $residentId, $balanceId)
    {
        $balanceLogs =  DB::table('workflows')
                ->select('workflow_logs.type',
                    'workflow_logs.created_at',
                    'workflows.name',
                    'balances.total as total_balance',
                    'workflows.balance_id',
                    'workflows.deleted_at as delted_workflow',
                    'workflow_logs.workflows_id',
                    'users.id as user_id',
                    'users.first_name as first_name',
                    'users.last_name as last_name'
                )
                ->selectRaw('CASE
                          WHEN workflow_logs.type = "deleted_by_template" THEN "Workflow was deleted because the Workflow Template was deleted on the Workflow Templates page."
                          WHEN workflow_logs.type = "deleted" THEN "Workflow was deleted"
                          WHEN workflow_logs.type = "archived" THEN "Workflow (on the Bucket) was archived because the balance is $0.00"
                          WHEN workflow_logs.type = "created" THEN "Workflow was triggered"
                          WHEN workflow_logs.type = "done" THEN "Workflow was completed because all it\'s Tasks were marked \'Done \' or \'Not needed\'"
                          ELSE ""
                      END AS type_details')
                ->join('residents', 'workflows.resident_id', '=', 'residents.id')
                ->leftJoin('balances', 'balances.id', '=', 'workflows.balance_id')
                ->join('workflow_logs', 'workflow_logs.workflows_id', '=', 'workflows.id')
                ->join('users', 'workflow_logs.users_id', '=', 'users.id')
                ->where('residents.id', $residentId)
                ->where('workflows.balance_id', $balanceId)
                ->whereNull('workflows.bucket_id')
                ->orderBy('created_at', 'desc');
        return $balanceLogs;
    }
}
