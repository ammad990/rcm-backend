<?php

namespace App\ARP\Task\Repositories;

use App\Models\Log;

use App\ARP\DbRepository;
use App\Models\WorkflowBucket;
use Illuminate\Support\Facades\DB;

class DbLogRepository extends DbRepository implements LogRepository
{
    /** @var  Role $model */
    protected $model;

    /**
     * DbLogRepository constructor.
     * @param Log $model
     */
    public function __construct(Log $model)
    {
        parent::__construct($model);
    }


    /**
     * @param null $residentId
     * @param null $balanceId
     * @param null $workflwId
     * @param null $taskId
     * @param bool $onlyByResident
     * @param null $search
     * @return \Illuminate\Support\Collection
     */
   public function tasksLogs($residentId = NULL, $balanceId = NULL, $bucketId = NULL, $type = NULL, $search = NULL, $bucketName = NULL)
    {
        /*
        * AW-4233
        * Optimize query to make it faster
        * OR condition is slowing down the query
        * Changed OR condition with UNION to make is fast
        */
        $query1 = $this->taskLogsQuery();
        $query2 = clone $query1;
        if ($type == 'Bucket') {
            $bucketId = $bucketId ? $bucketId : 0;
            $query1->whereNull('workflows.balance_id')
                ->where('workflows.bucket_id', $bucketId);
            $query = $this->applyUnionConditions($query1, $query2, $bucketName, $balanceId);
        } elseif ($type == 'Balance') {
            $query1->where(function ($query) use ($residentId, $balanceId) {
                $query->whereNull('workflows.bucket_id');
                $query->where('workflows.resident_id', $residentId);
            });
            $query = $this->applyUnionConditions($query1, $query2, $bucketName, $balanceId);
        } else {
            $query =  $query1->where('tasks.resident_id', $residentId);
        }
        // Apply search filter
        if ($search) {
            $searchLower = strtolower($search);
            return $query->distinct('logs.id')->get()->filter(function ($item) use ($searchLower) {
                $taskName = strtolower('Task '.$item->task_name. ' '.$item->event);
                $taskEvent = strtolower($item->event);
                $taskDetail = strtolower($item->log_detail);
                $userName = strtolower($item->user_name);
                return strpos($taskName, $searchLower) !== false
                    || strpos($taskDetail, $searchLower) !== false
                    || strpos($userName, $searchLower) !== false
                    || strpos($taskEvent, $searchLower);
            });
        }
        return $query->distinct('logs.id')->get();
    }

    public function taskLogsQuery() {

        $query =  DB::table('tasks')
            ->select('tasks.id as task_id',
                'tasks.name as task_name',
                'tasks.workflow_id as task_workflow_id',
                'tasks.balance_id as task_balance_id',
                'tasks.state as task_state',
                'logs.id',
                'logs.detail',
                'logs.additional',
                'logs.event',
                'logs.user_id',
                'logs.created_at',
                'users.first_name',
                'users.last_name'
            );
        $query->selectRaw("CONCAT(users.first_name,' ', users.last_name) as user_name");
        $query->selectRaw('CASE
            WHEN logs.event = "status" THEN
                CONCAT_WS(", ",
                    CASE
                        WHEN FIND_IN_SET("1", REPLACE(logs.detail, "-->", ",")) THEN "Stuck"
                        ELSE ""
                    END,
                    CASE
                        WHEN FIND_IN_SET("2", REPLACE(logs.detail, "-->", ",")) THEN "Working"
                        ELSE ""
                    END,
                    CASE
                        WHEN FIND_IN_SET("3", REPLACE(logs.detail, "-->", ",")) THEN "Done"
                        ELSE ""
                    END,
                    CASE
                        WHEN FIND_IN_SET("4", REPLACE(logs.detail, "-->", ",")) THEN "Not Needed"
                        ELSE ""
                    END
                )
            ELSE logs.detail
            END AS log_detail');
        $query->join('logs', 'tasks.id', '=', 'logs.task_id')
            ->join('users', 'users.id', '=', 'logs.user_id')
            ->leftJoin('workflows', 'workflows.id', '=', 'tasks.workflow_id');
            return $query;
    }
    public function applyUnionConditions($query1, $query2, $bucketName, $balanceId) {
        $query2->where('tasks.bucket_name_current', $bucketName);
        $query2->where('tasks.balance_id', $balanceId);
        return $query1->union($query2);
    }

}
