<?php

namespace App\Http\Resources\Balance;

use App\Http\Resources\User\UserShort;
use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;
use App\Models\Company;
use App\ARP\Company\Services\CompanyService;
use Illuminate\Support\Arr;
use App\Models\Note;
use App\Models\BucketNotes;
use App\Models\Task;
use App\ARP\Task\Services\TaskRecurringService;

class BalanceInfo extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {
        $data = [];

        switch ($this->category) {
            case 'Balance Notes' :
                $task = null;
                if($this->task_id) {
                    $task = Task::find($this->task_id ,['id as task_id','due_date','name','balance_id']);
                }
                if (empty($task)) {
                    $note = Note::find($this->id);
                    if(!empty($note)) {
                        $task = $this->getBalanceNoteTask($note);
                    }
                }
                $data = [
                    'balance_id' => $this->id,
                    'user_id' => $this->user_id,
                    'message' => $this->message,
                    'payer_desc' => $this->payer_desc,
                    'balance_total' => $this->balance_total,
                    'updated_at' => $this->formatDate($this->updated_at),
                    'deleted_at' => $this->formatDate($this->deleted_at),
                    'updated_at_formatted' => $this->formatDateISO($this->updated_at),
                    'task_info' =>  $task
                ];
                break;
            case 'Bucket Notes' :
                $task = null;
                if($this->task_id) {
                    $task = Task::find($this->task_id ,['id as task_id','due_date','name','balance_id']);
                }
                if (empty($task)) {
                    $note = BucketNotes::find($this->id);
                    if(!empty($note)) {
                        $task = $this->getBucketNoteTask($note);
                    }
                }
                $data = [
                    'user_id' => $this->user_id,
                    'message' => $this->note,
                    'bucket_name' => $this->bucket_name_current,
                    'bucket_date' => $this->bucket_date,
                    'balance_total' => $this->bucket_balance,
                    'updated_at' => $this->formatDate($this->updated_at),
                    'deleted_at' => $this->formatDate($this->deleted_at),
                    'updated_at_formatted' => $this->formatDateISO($this->updated_at),
                    'task_info' =>  $task,
                ];
                break;
            case 'Attach File' :
                $data = [
                    'user_id' => $this->user_id,
                    'notable_name' => $this->notable_bucket_current,
                    'notable_date' => $this->notable_date,
                    'notable_balance' => $this->notable_balance,
                    'type' => $this->type,
                    'file_name' => $this->file_name,
                    'file_size' => $this->file_size,
                    'mime_type' => $this->mime_type,
                    'url' => $this->url,
                    'share_url' => $this->share_url,
                    'updated_at' => $this->formatDate($this->updated_at),
                    'deleted_at' => $this->formatDate($this->deleted_at),
                ];
                break;
            case 'Resident Notes' :
                $task = null;
                if($this->task_id) {
                    $task = Task::find($this->task_id ,['id as task_id','due_date','name','balance_id']);
                }
                if (empty($task)) {
                    if($this->created_at != null) {
                        $task = $this->getResidentNoteTask($this->created_at);
                    }
                }
                $data = [
                    'user_id' => $this->user_id,
                    'message' => $this->message,
                    'resident_first_name' => $this->resident_first_name,
                    'resident_last_name' => $this->resident_last_name,
                    'updated_at' => $this->formatDate($this->updated_at),
                    'deleted_at' => $this->formatDate($this->deleted_at),
                    'task_info'  => $task,
                    'note_type'  => $this->note_type ?? null,
                ];
                break;
            case 'EMR Notes' :
                $data = [
                    'resident_id' => $this->resident_id,
                    'balance_id' => $this->balance_id,
                    'type' => $this->type,
                    'note' => $this->note,
                    'isDeleted' => $this->isDeleted,
                    'user_id' => $this->user_id
                ];
                break;
            case 'Task Notes' :
                $task = null;
                if($this->task_id) {
                    $task = Task::find($this->task_id ,['id as task_id','due_date','name','balance_id']);
                }
                if (empty($task)) {
                    if($this->created_at != null) {
                        $task = $this->getTaskNote($this->created_at);
                    }
                }
                $isRecurring = false;
                if (!empty($this->task_id)) {
                    $isRecurring = TaskRecurringService::isRecurring($this->task_id);
                }
                $data = [
                    'task_id' => $this->task_id,
                    'task_name' => $this->task_name,
                    'workflow_id' => $this->task_workflow_id,
                    'user_id' => $this->user_id,
                    'message' => $this->message,
                    'updated_at' => $this->formatDate($this->updated_at),
                    'deleted_at' => $this->formatDate($this->deleted_at),
                    'task_info' =>  $task,
                    'is_recurring' => $isRecurring,
                ];
                break;
            case 'Task logs':
                $data = [
                    'task_id' => $this->task_id,
                    'task_name' => $this->task_name,
                    'task_state' => $this->task_state,
                    'workflow_id' => $this->task_workflow_id,
                    'user_id' => $this->user_id,
                    'detail' => $this->detail,
                    'additional' => $this->additional_log ? $this->additional_log : null,
                    'event' => $this->event,
                ];
                break;
            case 'Workflow logs' :
                $data = [
                    'workflow_id' => $this->workflow_id,
                    'workflow_name' => $this->name,
                    'created_at' => $this->created_at,
                    'user_id' => $this->user_id,
                    'type' => $this->type,
                    'log_type' => $this->log_type,
                    'balance' => isset($this->balance) ? $this->balance : null,
                    'bucket_id' => isset($this->bucket_id) ? $this->bucket_id : null,
                    'balance_id' => isset($this->balance_id) ? $this->balance_id : null ,
                    'bucket_name_current' => isset($this->bucket_name_current) ? $this->bucket_name_current : null,
                    'bucket_period' => isset($this->bucketPeriod) ? $this->bucketPeriod : null,
                ];
                break;
            case 'Bucket logs':

                $bucketBalance = json_decode($this->additional_data, true);
                $bucketBalance['bucket_date'] = Carbon::parse($bucketBalance['bucket_date'])->toDateString();
                $bucketBalance = array_combine(array_keys($bucketBalance), array_values($bucketBalance));
                $description = $this->description;
                $companyId = Company::companyId($this->company_id)['external_id'];
                $is24Bucket = CompanyService::is24BucketCompany($companyId);
                if($is24Bucket && $bucketBalance['bucket_name'] == 'bucket_660' && $bucketBalance['bucket_name_current'] ==='bucket_690' || !$is24Bucket && $bucketBalance['bucket_name'] == 'bucket_330' && $bucketBalance['bucket_name_current'] ==='bucket_360' ){
                    if($bucketBalance && $bucketBalance['bucket_name'] !=$bucketBalance['bucket_name_current']){
                        $description.=" due to the aging of the {$this->splitBucketNumber($bucketBalance['bucket_name'])} bucket into the {$this->splitBucketNumber($bucketBalance['bucket_name_current'])} bucket.";
                    }
                }
                $data = array_merge([
                    'balance_id' => $this->log_type_id,
                    'description' => $description,
                    'user' => new UserShort($this->user),
                ], $bucketBalance);

                break;
        }
        $data['id'] = $this->id;
        $data['category'] = $this->category;
        $data['created_by'] = $this->created_by ?? '';
        $data['created_at'] = $this->formatDate($this->created_at);
        $data['created_at_formatted'] = $this->formatDateISO($this->created_at);
        return $data;
    }

    private function splitBucketNumber($bucketName){
        return str_replace('bucket_', '', $bucketName);
    }
    private function formatDate($date)
    {
        return $date ? Carbon::parse($date)->format('D m/d/Y h:i:sa') : $date;
    }

    private function formatDateISO($date)
    {
        return $date ? Carbon::parse($date)->format('Y-m-d h:i') : $date;
    }
    protected function getBalanceNoteTask(Note $note)
    {
        return $note->getTasks()->first();
    }

    protected function getBucketNoteTask(BucketNotes $note)
    {
        return $note->getTasks()->first();
    }

    private function getResidentNoteTask($date) {
        return Task::where('resident_id',$this->notable_id)
        ->where('association', "App\Models\Resident")
        ->whereRaw("DATE_FORMAT(created_at, '%Y-%m-%d %H:%i') = ?", [
            Carbon::parse($date)->format('Y-m-d H:i')])
        ->select(['id as task_id','due_date','name'])->first();
    }
    private function getTaskNote($date) {
        return Task::where('balance_id',$this->task_balance_id)
        ->whereNull('bucket_name')
        ->whereRaw("DATE_FORMAT(created_at, '%Y-%m-%d %H:%i') = ?", [
            Carbon::parse($date)->format('Y-m-d H:i')])
        ->select(['id as task_id','due_date','name'])->first();
    }
}
