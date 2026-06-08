<?php namespace App\ARP\Workflow\Repositories;

use App\Models\WorkflowBucket;
use App\Models\Workflow;
use App\Models\Task;
use App\Models\Balance;
use App\Models\WorkflowLog;
use App\ARP\DbRepository;
use App\Traits\TableFilters;
use DB;
use Auth;


class DbWorkflowBucketRepository extends DbRepository implements WorkflowBucketRepository
{
    use TableFilters;

    /** @var  User $model */
    protected $model;

    public function __construct(WorkflowBucket $model)
    {
        parent::__construct($model);
    }

    public function fetchAllForBucket($filters){

       $balanceId = $filters['balance_id'];
       $bucketType = $filters['bucket_type'];
       $limit = $filters['limit'];
       $query = DB::table('workflows')
        ->select(
            'workflows.id',
            'workflows.bucket_id',
            'workflows.balance_id',
            'workflows.name',
            'workflows.description',
            'workflows.user_id'
            )
        ->join('workflow_buckets', 'workflow_buckets.id', '=', 'workflows.bucket_id');
        $this->excludeWorkflow($query,'workflows.name');
        $query->where('workflow_buckets.balance_id', $balanceId);
        $query->where('workflow_buckets.bucket_name_current', $bucketType);
        $query->whereNull('workflows.deleted_at');
        $query->orderBy('workflows.bucket_id', 'desc');
        $query->distinct('workflows.id');
        if($filters['limit'] > 0){
            $result = $query->get()->take($limit);
        }else{
            $result = $query->get();
        }
        return $result;
    }
    /**
     ** This method is used as observer to check and update when balance updates
     * @param $balance Object
     */
    public function balanceUpdateWatch($balance, $model)
        {
            $bucketWorkflows = $model::where('balance_id', $balance->id)->get();
            if ($bucketWorkflows) {
                foreach ($bucketWorkflows as $bucket) {
                    $bucketId = $bucket->id;
                    $bucketName = $bucket->bucket_name_current;
                    $updateBalance = $balance->$bucketName;
                    $this->updateBucketBalance($bucketId, $updateBalance, $model);
                }
            }
        }
    /**
     * @param $bucketId
     * @param $bucketName
     * @param $updatedBalance
     */
    public function updateBucketBalance($bucketId, $updateBalance, $model)
        {
            $model::find($bucketId)->update(['bucket_balance' => $updateBalance]);
        }
    /**
     * @param $companyId
     * @return $query
     */
    public function fetchBucketDatabaseTrigger($companyId, $bucketName, $bucketNameCurrent)
    {

    $query = DB::table('balances')
    ->select(
        'balances.id as balance_id',
        'balances.company_id as company_id',
        DB::raw("'$bucketName' as bucket_name"),
        'color_labels.label as label',
        'color_labels.updated_at',
        'balances.resident_id',
        'payers.id as payer_id',
        'payer_types.id as payer_type_id',
        'payer_types.name as payer_type_name',
        'payers.desc as payer_name',
        DB::raw("balances.$bucketName as bucket_amount"),
        DB::raw('COUNT(bucket_notes.id) as notes_counts'),
        DB::raw("CAST($bucketName AS DECIMAL(10, 2)) - CAST(JSON_UNQUOTE(JSON_EXTRACT(balance_difference, '$.$bucketName')) AS DECIMAL(10, 2)) AS amount_difference")
    )
    ->leftJoin('payers', 'balances.payer_id', '=', 'payers.id')
    ->leftJoin('payer_types', 'payer_types.id', '=', 'payers.type_id')
    ->leftJoin('bucket_notes', function ($join) use($bucketName, $bucketNameCurrent) {
        $join->on('bucket_notes.balance_id', '=', 'balances.id')
            ->whereIn('bucket_notes.bucket_name_current', $bucketNameCurrent)
            ->whereNull('bucket_notes.deleted_at');
    })
    ->leftJoin('bucket_details', function ($join) use($bucketName, $bucketNameCurrent) {
        $join->on('balances.id', '=', 'bucket_details.balance_id')
            ->whereIn('bucket_details.bucket_name_current', $bucketNameCurrent);
    })
    ->leftJoin('color_labels', function ($join) use($companyId) {
        $join->on('bucket_details.color', '=', 'color_labels.hex_color')
            ->where('color_labels.company_id', '=', $companyId);
    })
    ->addSelect(DB::raw('(SELECT MAX(created_at) FROM color_label_change_logs WHERE color_label_change_logs.log_type_id = balances.id and JSON_UNQUOTE(JSON_EXTRACT(additional_data, "$.bucket_name_current"))  = bucket_details.bucket_name_current) as color_duration'))
    ->addSelect(DB::raw("(SELECT MAX(created_at) FROM bucket_notes WHERE bucket_notes.balance_id = balances.id and bucket_notes.bucket_name_current in ('$bucketName')) as notes_duration"))
    ->whereNull('balances.deleted_at')->where('balances.company_id', $companyId)->distinct('balances.id')->groupBy('balances.id');
    return $query;
    }

    public function fetchBucketDatabaseWithColorTrigger(){
        $query = DB::table('balances')
        ->select(
            'balances.id as balance_id',
            'bucket_details.color',
            'bucket_details.bucket_name_current as bucket_name',
            'bucket_details.count_bucket_notes as notes_counts',
            DB::raw('MAX(bucket_notes.created_at) as latest_notes_at'),
            'color_labels.label as label',
            'color_labels.updated_at',
            'balances.resident_id',
            'payers.id as payer_id',
            'payer_types.id as payer_type_id',
            'payer_types.name as payer_type_name'
        )
        ->join('bucket_details', 'balances.id', '=', 'bucket_details.balance_id')
        ->leftJoin('payers', 'balances.payer_id', '=', 'payers.id')
        ->leftJoin('payer_types', 'payers.type_id', '=', 'payer_types.id')
        ->leftJoin('bucket_notes', function ($join) {
            $join->on('bucket_notes.balance_id', '=', 'bucket_details.balance_id')
                ->on('bucket_notes.bucket_name_current', '=', 'bucket_details.bucket_name_current');
        })
        ->Join('color_labels', 'bucket_details.color', '=', 'color_labels.hex_color')
        ->addSelect(DB::raw('(SELECT MAX(created_at) FROM color_label_change_logs WHERE color_label_change_logs.log_type_id = balances.id and JSON_UNQUOTE(JSON_EXTRACT(additional_data, "$.bucket_name_current"))  = bucket_details.bucket_name_current) as color_duration'))->whereNull('balances.deleted_at')->where('balances.company_id', $companyId)->distinct('balances.id')->groupBy(
            'balances.id', 'bucket_details.color','bucket_details.bucket_name_current', 'bucket_details.count_bucket_notes', 'balances.resident_id'
        );
        return $query;
    }
    /**
     * @params BalanceId
     */
    public function archivePaidBuckets($balanceId, $model)
        {
            $tableName = (new $model)->getTable();
            $buckets = $model::where('balance_id', $balanceId)->where('bucket_balance', 0)->get();

            if ($buckets) {
                foreach ($buckets as $bucket) {
                    if($tableName == 'workflow_buckets') {
                        $workflowsBuckets = Workflow::where('bucket_id', $bucket->id)->get();
                        $workflowsBuckets->each(function ($workflow) {
                            $workflow->tasks()->update(['state' => Task::STATE_ARCHIVE]);
                            $workflow->tasks()->delete();
                            $workflow->delete();

                            // Log the Archived workflows
                            app('App\ARP\Workflow\Services\WorkflowLogService')
                                ->createNewWorkflowLog($workflow->id, WorkflowLog::EVENT_ARCHIVED);
                        });
                    }
                    // Delete Manual Tasks
                    $manualTask = Task::where('balance_id', $bucket->balance_id)
                        ->where('bucket_name_current', $bucket->bucket_name_current);

                    $manualTask->update(['state' => Task::STATE_ARCHIVE]);
                    $manualTask->delete();
                }
            }
        }
    public function getBalanceWithCompany($companyId, $model)
        {   // Get the table name from the model
            $tableName = (new $model)->getTable();
            $balances = DB::table('balances')
                ->select('balances.*', "$tableName.id as bucket_id")
                ->join($tableName, 'balances.id', '=', "$tableName.balance_id")
                ->where('balances.company_id', $companyId)
                ->whereNull('balances.deleted_at')
                ->get();

            foreach ($balances as $balance) {
                $this->balanceUpdateWatch($balance, $model);
                $this->archivePaidBuckets($balance->id, $model);
            }
        }
    /**
     * @params query
     * @params BucketName
     */
    public function matchWithWorkflowName($query, $bucketName) {
        $bucketName = $bucketName[0];
        $query= $query->join('workflow_buckets', function ($join) use($bucketName) {
                $join->on('balances.id', '=', 'workflow_buckets.balance_id')
                    ->whereIn('workflow_buckets.bucket_name_current', [$bucketName]);
                })->join('workflows', 'workflow_buckets.id', '=', 'workflows.bucket_id')
                ->addSelect(DB::raw("(SELECT MAX(created_at) FROM workflow_buckets WHERE balance_id = balances.id and workflow_buckets.bucket_name_current in ('$bucketName')) as bucket_duration"));
        return $query;
    }
}
