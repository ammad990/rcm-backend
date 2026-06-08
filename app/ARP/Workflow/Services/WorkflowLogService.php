<?php

namespace App\ARP\Workflow\Services;

use App\ARP\Workflow\Repositories\DbWorkflowLog;
use App\ARP\Workflow\Repositories\WorkflowRepository;
use App\Models\WorkflowLog;
use App\Models\Workflow;
use App\Models\Balance;
use App\Models\WorkflowBucket;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class WorkflowLogService
{

    /**
     * @var WorkflowLog
     */
    protected $workflowLogRepository;
    public $additional = null;

    public function __construct(DbWorkflowLog $workflowLogRepository)
    {
        $this->workflowLogRepository = $workflowLogRepository;
    }

    public function createNewWorkflowLog(int $workflowId, string $type)
    {
        try {
            $balance = $this->getBalanceFromWorkflowId($workflowId);
            $workflowLogData = [
                'type' => $type,
                'workflows_id' => $workflowId,
                'users_id' => Auth::user()->id,
                'balance' => $balance,
                'additional' => $this->getBucketPeriod() ? $this->getBucketPeriod() : null
            ];
            return $this->workflowLogRepository->createNewLog($workflowLogData);
        } catch (\Exception $e) {
            Log::debug($e);
        }
    }

    /**
     * @param $workflowIds
     * @param string $event
     * @return mixed
     */
    public function createBulkWorkflowLogs($workflowIds, string $type)
    {
        $userId = Auth::id();

        return DB::transaction(function () use ($workflowIds, $type, $userId) {
            collect($workflowIds)->filter()->chunk(1000)->each(function ($chunk) use ($type, $userId) {
                $logs = $chunk->map(function ($workflowId) use ($type, $userId) {
                    $balance = $this->getBalanceFromWorkflowId($workflowId);
                    return [
                        'type' => $type,
                        'workflows_id' => $workflowId,
                        'users_id' => $userId,
                        'balance' => $balance,
                        'additional' => $this->getBucketPeriod() ? $this->getBucketPeriod() : null,
                        'created_at' => now()
                    ];
                })->all();

                DB::table('workflow_logs')->insert($logs);
            });
        });
    }

    public function getBalanceFromWorkflowId($workflowId)
    {

        $balance = null;
        $workflow = Workflow::withTrashed()->where('id', $workflowId)->first();

        if ($workflow) {
            if ($workflow->bucket_id) {
                $balanceObj = WorkflowBucket::where('id', $workflow->bucket_id)->first();
                if ($balanceObj) {
                    $balance = $balanceObj->bucket_balance;
                    $this->setBucketPeriod(['period' => $balanceObj->bucket_name_current]);
                }
            } elseif ($workflow->balance_id) {
                $balanceObj = Balance::select('total as balance')->where('id', $workflow->balance_id)->first();
                if ($balanceObj) {
                    $balance = $balanceObj->balance;
                }
            }
        }
        return $balance;
    }
    public function getByResidentId(int $residentId, $workflowId = null, bool $isResidentDetailPage = false)
    {
        return $this->workflowLogRepository->getByResidentId($residentId, $workflowId, $isResidentDetailPage);
    }
    public function getBucketLogs(int $residentId, $bucketName, $balanceId){
        return $this->workflowLogRepository->getBucketLogs($residentId, $bucketName, $balanceId);
    }
    public function getBalanceLogs(int $residentId, $balanceId){
        return $this->workflowLogRepository->getBalanceLogs($residentId, $balanceId);
    }

    public function getByWorkflowId(int $workflowId)
    {
        return $this->workflowLogRepository->getByWorkflowId($workflowId);
    }

    public function setBucketPeriod($period)
    {
        $this->additional = json_encode($period);
    }

    public function getBucketPeriod()
    {
        return $this->additional;
    }

}
