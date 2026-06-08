<?php

namespace App\Http\Resources\Task;

use App\ARP\Company\Services\CompanyService;
use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;
use App\Http\Resources\User\User as UserResource;
use App\Http\Resources\User\UserShort;
use App\Http\Resources\User\UserTaskOwnerResource;
use App\Models\Company;
use App\Models\User;
use App\Models\Task;
use App\ARP\Task\Services\TaskRecurringService;
/** @mixin Task */
class TaskInfo extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {
        $logsList = [];
        foreach ($this->logs_list as $log) {
            switch ($log->category) {
                case 'Task Notes' :
                    $task = null;
                    if($log->notable_id) {
                        $task = Task::find($log->notable_id ,['id as task_id','due_date','name','balance_id']);
                    }
                    if (empty($task)) {
                        if($log->created_at) {
                            $task = $this->getTaskNote($log->created_at);
                        }
                    }
                    $isRecurring = false;
                    if (!empty($task->task_id)) {
                        $isRecurring = TaskRecurringService::isRecurring($task->task_id);
                    }
                    $currentLog = [
                        'user_id' => $log->user_id,
                        'message' => $log->message,
                        'task_name' => $task->name ?? null,
                        'updated_at' => $this->formatDate($log->updated_at),
                        'deleted_at' => $this->formatDate($log->deleted_at),
                        'task_info'  => $task,
                        'task_id' => $task->task_id ?? null,
                        'main_task_id' => $log->notable_id,
                        'is_recurring' => $isRecurring,
                    ];
                    break;
                case 'Task Logs' :
                    $currentLog = [
                        'user_id' => $log->user_id,
                        'detail' => $log->detail,
                        'additional' => $log->additional ? $log->additional : null,
                        'event' => $log->event,
                        'updated_at' => $this->formatDate($log->updated_at),
                        'deleted_at' => null,
                    ];
                    break;
                case 'Attach File' :
                    $currentLog = [
                        'user_id' => $log->user_id,
                        'notable_name' => $log->notable_bucket_current,
                        'notable_date' => $log->notable_date,
                        'notable_balance' => $log->notable_balance,
                        'type' => $log->type,
                        'file_name' => $log->file_name,
                        'file_size' => $log->file_size,
                        'mime_type' => $log->mime_type,
                        'url' => $log->url,
                        'share_url' => $log->share_url,
                        'updated_at' => $this->formatDate($log->updated_at),
                        'deleted_at' => $this->formatDate($log->deleted_at),
                    ];
                    break;
                case 'Balance Notes' :
                    $currentLog = [
                        'balance_id' => $log->id,
                        'user_id' => $log->user_id,
                        'message' => $log->message,
                        'payer_desc' => $log->payer_desc,
                        'balance_total' => $log->balance_total,
                        'updated_at' => $this->formatDate($log->updated_at),
                        'deleted_at' => $this->formatDate($log->deleted_at),
                    ];
                    break;
                case 'Bucket Notes' :
                    $currentLog = [
                        'user_id' => $log->user_id,
                        'message' => $log->note,
                        'bucket_name' => $log->bucket_name_current,
                        'bucket_date' => $log->bucket_date,
                        'balance_total' => $log->bucket_balance,
                        'updated_at' => $this->formatDate($log->updated_at),
                        'deleted_at' => $this->formatDate($log->deleted_at),
                    ];
                    break;
                case 'Resident Notes' :
                    $task = null;
                    if($log->task_id) {
                        $task = Task::find($log->task_id ,['id as task_id','due_date','name','balance_id']);
                    }
                    if (empty($task)) {
                        if($log->created_at) {
                            $task = $this->getTaskNote($log->created_at);
                        }
                    }
                    $currentLog = [
                        'user_id' => $log->user_id,
                        'message' => $log->message,
                        'resident_first_name' => $log->resident_first_name,
                        'resident_last_name' => $log->resident_last_name,
                        'updated_at' => $this->formatDate($log->updated_at),
                        'deleted_at' => $this->formatDate($log->deleted_at),
                        'task_info'  => $task,
                        'note_type'  => $log->note_type ?? null,
                    ];
                    break;
                case 'EMR Notes' :
                    $currentLog = [
                        'resident_id' => $log->resident_id,
                        'balance_id' => $log->balance_id,
                        'type' => $log->type,
                        'note' => $log->note,
                        'isDeleted' => $log->isDeleted,
                        'user_id' => $log->user_id,
                        'created_by' => $log->created_by,
                    ];
                    break;
                case 'Workflow logs' :
                    $currentLog = [
                        'workflow_id' => $log->workflow_id,
                        'workflow_name' => $log->name,
                        'created_at' => $log->created_at,
                        'user_id' => $log->user_id,
                        'type' => $log->type,
                        'log_type' => $log->log_type,
                        'balance' => isset($log->balance) ? $log->balance : null,
                        'bucket_id' => isset($log->bucket_id) ? $log->bucket_id : null,
                        'balance_id' => isset($log->balance_id) ? $log->balance_id : null ,
                        'bucket_name_current' => isset($log->bucket_name_current) ? $log->bucket_name_current : null,
                        'bucket_period' => isset($log->bucketPeriod) ? $log->bucketPeriod : null,
                    ];
                    break;
                case 'Bucket logs':
                    $bucketBalance = json_decode($log->additional_data, true);
                    $bucketBalance['bucket_date'] = Carbon::parse($bucketBalance['bucket_date'])->toDateString();
                    $bucketBalance = array_combine(array_keys($bucketBalance), array_values($bucketBalance));
                    $description = $log->description;
                    $companyId = Company::companyId($this->company_id)['external_id'];
                    $is24Bucket = CompanyService::is24BucketCompany($companyId);
                    if($is24Bucket && $bucketBalance['bucket_name'] == 'bucket_660' && $bucketBalance['bucket_name_current'] ==='bucket_690' || !$is24Bucket && $bucketBalance['bucket_name'] == 'bucket_330' && $bucketBalance['bucket_name_current'] ==='bucket_360' ){
                        if($bucketBalance && $bucketBalance['bucket_name'] !=$bucketBalance['bucket_name_current']){
                            $description.=" due to the aging of the {$this->splitBucketNumber($bucketBalance['bucket_name'])} bucket into the {$this->splitBucketNumber($bucketBalance['bucket_name_current'])} bucket.";
                        }
                    }
                    $currentLog = array_merge([
                        'balance_id' => $log->log_type_id,
                        'description' => $description,
                        'user' => new UserShort($log->user),
                    ], $bucketBalance);

                    break;
            }

            if($log->category !== 'EMR Notes'){
                if($log->user_id){
                    $logUser = User::withTrashed()->find($log->user_id);
                    $currentLog['created_by'] = $logUser->first_name . ' ' . $logUser->last_name;
                }else{
                    $currentLog['created_by'] = $log->user_id == 0 ? $log->created_by : 'Unknown User';
                }
            }
            $currentLog['id'] = $log->id;
            $currentLog['category'] = $log->category;
            $currentLog['created_at'] = $this->formatDate($log->created_at);
            array_push($logsList, $currentLog);
        }
        $this->load(['resident.facility']);
        $data = [
            "id" => $this->id,
            "resident_id" => $this->resident_id,
            "balance_id" => $this->balance_id,
            "balance_deleted_at" => $this->balanceTrashInformation($this->balance),
            "facility_id" => $this->facility_id && $this->facility_id > 0 ? $this->facility_id : null,
            "name" => $this->name,
            "description" => $this->description,
            "owner" => new UserTaskOwnerResource(User::withTrashed()->find($this->owner_id)),
            "creator" => new UserTaskOwnerResource(User::withTrashed()->find($this->user_id)),
            "due_date" => $this->due_date,
            "status" => $this->status,
            "state" => $this->state,
            "order" =>$this->order,
            "workflow" =>  $this->workflow_id ? new TaskWorkflow( $this->workflow) : null,
            "notes" => TaskNote::collection($this->notes()->orderBy('created_at', 'desc')->get()),
            "logs" => TaskLog::collection($this->logs()->orderBy('created_at', 'desc')->get()),
            "logs_list" => $logsList,
            "association" => $this->association,
            "association_label" => $this->association_label,
            "resident" => $this->resident ?? null,
            "balance" => $this->balance ?? null,
            "payer_type" => $this->balance->payer->type ?? $this->payerType,
            "bucket" => $this->balance->bucketDetails ?? null,
            "currentBucket" => $this->bucket_name_current,
            "facility"  => $this->resident->facility ?? $this->taskFacility ?? null,
            "payer"  => $this->payer ?? null,
            "employee"  => $this->employee ?? null,
            "recurring" => $this->recurringTask ?? null,
            "is_recurring" => $this->recurringTask ? true : false,
        ];
        return $data;
    }

    private function formatDate($date)
    {
        return $date ? Carbon::parse($date)->format('D m/d/Y h:i:sa') : $date;
    }

    private function getTaskNote($date)
    {
        return Task::where('balance_id',$this->balance_id)
        ->whereNull('bucket_name')
        ->whereRaw("DATE_FORMAT(created_at, '%Y-%m-%d %H:%i') = ?", [
            Carbon::parse($date)->format('Y-m-d H:i')])
        ->select(['id as task_id','due_date','name'])->first();
    }
    private function balanceTrashInformation($balance) {
        if (!$balance) {
            return null;
        }
        return $balance->deleted_at ?   $balance->deleted_at->format('Y-m-d H:i:s') : null;
    }

    private function splitBucketNumber($bucketName){
        return str_replace('bucket_', '', $bucketName);
    }

}
