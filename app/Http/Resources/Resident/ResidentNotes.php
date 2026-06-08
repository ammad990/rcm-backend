<?php

namespace App\Http\Resources\Resident;

use App\Http\Resources\User\UserShort;
use App\Models\Balance;
use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;
use App\Models\Task;
use App\Models\Note;
use App\Models\BucketNotes;
use App\ARP\Task\Services\TaskRecurringService;
class ResidentNotes extends JsonResource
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
                    'task_info' =>  $task,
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
                    'balance_id' => $this->balance_id,
                    'user_id' => $this->user_id,
                    'message' => $this->note,
                    'payer_desc' => $this->payer_desc,
                    'bucket_name' => $this->bucket_name_current,
                    'balance_total' => $this->bucket_balance,
                    'bucket_date' => $this->bucket_date,
                    'updated_at' => $this->formatDate($this->updated_at),
                    'deleted_at' => $this->formatDate($this->deleted_at),
                    'task_info' =>  $task,
                ];
                break;
            case 'Attach File' :
                $data = [
                    'balance_id' => $this->balance_id,
                    'user_id' => $this->user_id,
                    'notable_id' => $this->balance_id,
                    'notable_bucket' => $this->notable_bucket,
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
                    'isDeleted' => $this->isDeleted,
                    'note' => $this->note,

                ];
                break;
            case 'Task Notes' :
                $task = null;
                if($this->note_task_id) {
                    $task = Task::find($this->note_task_id ,['id as task_id','due_date','name','balance_id']);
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
                    'task_state' => $this->task_state,
                    'workflow_id' => $this->task_workflow_id,
                    'balance_id' => $this->task_balance_id,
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
                    'workflow_id' => $this->task_workflow_id,
                    'balance_id' => $this->task_balance_id,
                    'user_id' => $this->user_id,
                    'detail' => $this->detail,
                    'additional' => $this->additional_log ? $this->additional_log : null,
                    'event' => $this->event,
                ];
                break;
            case 'Workflow logs' :
                $data = [
                    'workflow_id' => $this->id,
                    'workflow_name' => $this->name,
                    'created_at' => $this->created_at,
                    'user_id' => $this->user_id,
                    'type' => $this->type,
                    'bucket_id' => isset($this->bucket_id) ? $this->bucket_id : null,
                    'log_type' => $this->log_type,
                    'bucket_name_current' => isset($this->bucket_name_current) ? $this->bucket_name_current : null,
                    'bucket_period' => isset($this->bucket_id) ? intval(substr($this->bucket_name_current, strlen("bucket_"))) : null,
                    'balance' => isset($this->balance) ? $this->balance : null,
                    'balance_id' => isset($this->balance_id) ? $this->balance_id : null ,
                ];

                break;
            case 'Bucket logs':
                $additionalData = json_decode($this->additional_data, true);
                $additionalData = array_combine(array_keys($additionalData), array_values($additionalData));
                $balanceId = $additionalData['balance_id'] ?? null;
                $data = array_merge([
                    'description' => $this->description,
                    'user' => new UserShort($this->user),
                    'balance_id' => $this->balance_id,
                    'payer_desc' => !empty($balanceId)?$this->getPayerDescription($balanceId): null,
                ], $additionalData);
        }
        $data['id'] = $this->id;
        $data['category'] = $this->category;
        $data['created_by'] = $this->created_by ?? '';
        $data['created_at'] = $this->formatDate($this->created_at);

        return $data;
    }

    private function formatDate($date)
    {
        return $date ? Carbon::parse($date)->format('D m/d/Y h:i:sa') : $date;
    }

    protected function getBalanceNoteTask(Note $note)
    {
        return $note->getTasks()->first();
    }

    protected function getBucketNoteTask(BucketNotes $note)
    {
        return $note->getTasks()->first();
    }

    private function getResidentNoteTask($date) 
    {
        return Task::where('resident_id',$this->notable_id)
        ->where('association', "App\Models\Resident")
        ->whereRaw("DATE_FORMAT(created_at, '%Y-%m-%d %H:%i') = ?", [
            Carbon::parse($date)->format('Y-m-d H:i')])
        ->select(['id as task_id','due_date','name'])->first();
    }

    private function getTaskNote($date) 
    {
        return Task::where('balance_id',$this->task_balance_id)
        ->whereNull('bucket_name')
        ->whereRaw("DATE_FORMAT(created_at, '%Y-%m-%d %H:%i') = ?", [
            Carbon::parse($date)->format('Y-m-d H:i')])
        ->select(['id as task_id','due_date','name'])->first();
    }

    private function getPayerDescription($balanceId) 
    {
       return Balance::with(['payer:id,desc'])->find($balanceId)?->payer?->desc;
    }
}
