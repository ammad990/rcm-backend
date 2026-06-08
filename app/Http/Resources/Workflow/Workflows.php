<?php

namespace App\Http\Resources\Workflow;

use App\Helpers\Util;
use App\Http\Resources\Resident\ResidentInfoResource;
use App\Models\ColorLabel;
use App\Models\WorkflowBucket;
use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;
use App\Traits\BadgeTrait;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class Workflows extends JsonResource
{
    use BadgeTrait;

    public $is_bucket;
    protected $queueTaskOrders;

    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {
        $this->is_bucket = $this->workflow_bucket_id ? true : false;
        $taskStatusesCode = App('App\ARP\Task\Services\TaskStatusesService')->getStatuses(['enabled' => true])->pluck('status.code')->toArray();
        $taskStatusesCode = array_map(function ($value) {
            return 'code_' . $value;
        }, $taskStatusesCode);
        $tasks = $this->tasks->where('workflow_id', $this->workflow_id);
        $taskTemplate = $this->tasks_templates->where('workflow_template_id', $this->workflow_template_id);
        $taskTemplateDetails = $this->tasks_templates->where('workflow_template_id', $this->workflow_template_id);
        $balance = $this->balances->where('id', $this->balance_id)->first();
        $bucketDetails = $this->bucket_details->where('balance_id', $this->balance_id);
        $badges = $balance ? $this->balance_badges->where('balance_id', $this->balance_id)->first() : null;
        $residentInfo = $this->resident_info->where('resident_id', $this->resident_id)->first();
        $bucket_time = isset($this->bucket_date) ? Carbon::parse($this->bucket_date)
            : ($this->is_bucket ? $this->getPeriod($this->bucket_name_current, $this->company->id, $this->company->external_id) : null);

        $tasks_one_time = $this->tasks_one_time;
        if($this->balance_id){
            $tasks_one_time = $this->tasks_one_time->where('balance_id', $this->balance_id);
        }else{
            $tasks_one_time = $this->tasks_one_time->where('resident_id', $this->resident_id)->whereNull('balance_id');
        }
        $tasks_one_time = $tasks_one_time->sortBy('order');

        $balanceColorLabel = !$this->is_bucket && $balance ? $this->getBalanceColorDetails($balance) : null;

        $balanceBucketNotes = [];
        if($this->is_bucket){
            $balanceBucketNotes = $this->getBucketData($this->bucket_name_current, $bucketDetails)['bucketNote'];
        }elseif($balance){
            $balanceBucketNotes = $balance->getAllNotes(true, $this->company);
        }
        $workflow = [
            'is_bucket' => $this->is_bucket,
            'id' => $this->workflow_id,
            'name' => $this->workflow_name,
            'description' => Util::sanitizeHtml($this->workflow_description),
            'due_date' => $this->formatDate($this->workflow_due_date, 'm/d/y'),
            'facility' => [
                'id' => $this->facility_id,
                'name' => $this->facility_name,
                'address' => $this->facility_address,
                'npi' => $this->facility_npi,
                'tax_id' => $this->facility_tax_id
            ],
            'payer_name' => $this->payer_name,
            'payer_type' => $this->payer_type,
            'company' => $this->company_name,
            'employee' => $this->employee_first_name . ' ' . $this->employee_last_name,
            'employee_id' => $this->employee_id,
            'resident' => [
                'id' => $this->resident_id,
                'first_name' => $this->resident_first_name,
                'last_name' => $this->resident_last_name,
                'resident_id' => $this->import_resident_id,
                'birth_date' => $this->formatDate($this->resident_birth_date),
                'discharged_date' => $this->formatDate($this->resident_discharged_date, 'm/d/y'),
                'medicaid_id' => $this->medicaid_id ?? null,
                'medicare_beneficiary_id' => $this->medicare_beneficiary_id ?? null,
                'admit' => $this->formatDate($this->resident_admit),
                'contact' => [
                    'first_name' => $this->contact_first_name,
                    'last_name' => $this->contact_last_name,
                    'number' => $this->contact_number,
                ],
                'facility' => [
                    'id' => $this->facility_id,
                    'name' => $this->facility_name,
                    'address' => $this->facility_address,
                    'npi' => $this->facility_npi,
                    'tax_id' => $this->facility_tax_id
                ],
                'info' => new ResidentInfoResource($residentInfo),
                'workflowName' => $this->workflow_name
            ],
            'balance' => $balance ? [
                'id' => $this->balance_id,
                'total' => $this->balance_total,
                'balance_color' => $balanceColorLabel['balance_color'] ?? null,
                'balance_color_label' => $balanceColorLabel['balance_color_label'] ?? null,
                'bucket_info' => $this->is_bucket ? str_replace("bucket_", "", $this->bucket_name_current) : null,
                'bucket_time' => $bucket_time ? $bucket_time : null,
                'bucket_time_format' => $bucket_time ? $bucket_time->format("M 'y") : null,
                'bucket_date_csv' => $bucket_time ? $this->getExcelFormat($bucket_time) : null,
                'bucket_date' => $bucket_time ? $bucket_time->format("m/d/Y") : null,
                'insurance' => $this->balance_insurance_co,
                'policy_number' => $this->balance_policy_number,
                'badge' => $this->is_bucket ? $this->getBucketData($this->bucket_name_current, $bucketDetails)['badge'] : $this->prepareBalanceBadgeData(
                    [$this->balance_count_emr_notes,
                        $badges->count_balance_notes,
                        $badges->count_task_notes],
                    $badges->count_users_watched_notes
                ),
                'payer' => [
                    'id' => $this->payer_id,
                    'code' => $this->payer_code,
                    'code2' => $this->payer_code2,
                    'desc' => $this->payer_name,
                    'type' => $this->getPayerType($this->payer_type_id),
                ],
            ] : [],
            'statuses' => array_fill_keys($taskStatusesCode, 0),
            'tasks_count' => $tasks->count(),
            'tasks' => [],
            'tasks_one_time' => [],
            'notes' => $balanceBucketNotes,
            'workflow_association' => $this->workflow_association,
        ];
        if ($this->is_bucket) {
            $workflowBucket = [
                'balanceResident' => $workflow['resident'],
                'balance_id' => $this->balance_id,
                'bucket_color' => $this->is_bucket ? $this->getBucketData($this->bucket_name_current, $bucketDetails)['color'] : null,
                'bucket_color_label' => $this->is_bucket ? $this->getBucketData($this->bucket_name_current, $bucketDetails)['color_label'] : null,
                'bucket_name' => $this->bucket_name_current,
                'bucket_total' => $this->balance_total,
                'facility' => $workflow['facility']['name'],
                'insurance' => $workflow['balance']['insurance'],
                'insurance_co' => $workflow['balance']['insurance'],
                'payer' => $workflow['balance']['payer'],
                'payer_desc' => $workflow['balance']['payer']['desc'],
                'payer_type' => $workflow['balance']['payer']['type'],
                'period' => $workflow['balance']['bucket_info'],
                'periodDate' => $workflow['balance']['bucket_time'],
                'policy_number' => $workflow['balance']['policy_number'],
                'resident' => $workflow['resident'],
                'workflowName' => $workflow['name'],
                'is_bucket' => $this->is_bucket,
            ];
            $workflow['bucket_details'] = $workflowBucket;
        } else {
            $workflow['bucket_details'] = null;
        }
        /*
        * Queue Tasks are the one that has not been triggered yet
        * Need to check their orders to show on Front end as missing
        */
        $notes = $this->tasks_notes->whereIn('notable_id', $tasks->pluck('id'))->sortByDesc('created_at');
        $this->queueTaskOrders = $this->getQueueTasks($tasks->pluck('order'), $taskTemplate->pluck('order'));
        $templates = $taskTemplate->whereIn('order', $this->queueTaskOrders);
        $templateMap = $templates->keyBy('order');
        $tasks->map(function ($task) use (&$workflow, $templateMap, $notes) {
            $notes = $notes->where('notable_id', $task->id)->toArray();
            if (!empty($notes)) {
                foreach ($notes as $k => $note) {
                    $notes[$k]['created_at'] = Carbon::parse($note['created_at']) ?? null;
                    $notes[$k]['type'] = $note['notable_type'] ?? 'App\\Models\\Task';
                }
            }
            $taskData = [
                'id' => $task->id,
                'template_id' => $this->workflow_template_id,
                'name' => $task->name,
                'is_deleted' => (bool) $task->deleted_at,
                'description' => $task->description,
                'status' => $task->status,
                'due_date' => $task->due_date,
                'order' => $task->order,
                'owner_id' => $task->owner_id,
                'creator_id' => $task->user_id,
                'badge' => $this->prepareBadgeData($task->badge),
                'notes' => $notes
            ];
            if ($this->queueTaskOrders->isNotEmpty()) {
                foreach ($this->queueTaskOrders as $order) {
                    $template = $templateMap->get($order);
                    $queueTaskData = $this->setTaskDataForQueueTasks($taskData, $template);
                    $workflow['tasks'][$order - 1] = $queueTaskData;
                }
            }
            $workflow['tasks'][$task->order - 1] = $taskData;
            if(!$task->deleted_at){
                $workflow['statuses']['code_' . $task->status]++;
            }
        });

        //Added missing tasks if they are not yet triggered
        if($tasks->count() < $taskTemplateDetails->count()){
            $taskTemplateDetails->each(function ($template) use (&$workflow, $tasks) {
                if(!$tasks->contains('order', $template->order)){
                    $taskData = $this->setTaskDataForQueueTasks([], $template);
                    $workflow['tasks'][$template->order - 1] = $taskData;
                }
            });
        }

        // Extracted to a separate method
        $task_one_notes = $this->getTaskNotes($tasks_one_time);
        $tasks_one_time->map(function ($task) use (&$workflow, $task_one_notes) {
            $workflow['tasks_one_time'][] = [
                'id' => $task->id,
                'name' => $task->name,
                'is_deleted' => (bool) $task->deleted_at,
                'description' => $task->description,
                'status' => $task->status,
                'due_date' => $task->due_date,
                'order' => $task->order,
                'owner_id' => $task->owner_id,
                'creator_id' => $task->user_id,
                'badge' => $this->prepareBadgeData($task->badge),
                'notes' => $task_one_notes->where('notable_id', $task->id)->map(function ($note) {
                    return [
                        'date' => Carbon::parse($note->created_at)->format('M d Y') ?? null,
                        'id' => $note->id,
                        'text' => $note->message,
                        'type' => $note->notable_type ? $note->notable_type : $note->type,
                        'noteOwner' => $note->user->first_name . ' ' . $note->user->last_name,
                        'created_at' => Carbon::parse($note->created_at) ?? null,
                    ];
                })->toArray(),
            ];
        });
        ksort($workflow['tasks']);
        return $workflow;
    }

    private function formatDate($date, $format = 'm/d/Y')
    {
        return $date ? Carbon::parse($date)->format($format) : $date;
    }

    /**
     * @param $bucketName
     * @param $bucketDetails
     * @return array
     */
    private function getBucketData($bucketName, $bucketDetails)
    {
        $query = $this->bucket_notes->where('balance_id', $this->balance_id)->where('bucket_name_current', $bucketName)
            ->sortByDesc('bucket_notes.created_at');

            $zeroOrCredit = $this->settings->where('code', 6)->where('state', 1)->first();
        $sharpZero = $this->settings->where('code', 7)->where('state', 1)->first();

        $countUserWatchedNote = 0;
        $countBucketNotes = 0;

        if ($bucketDetails && $bucketDetails->where('bucket_name_current', $bucketName)->count()) {
            $countBucketNotes = $bucketDetails->firstWhere('bucket_name_current', $bucketName)->count_bucket_notes;
            if ($zeroOrCredit && property_exists($this, 'balance_' . $bucketName) && $this->{'balance_' . $bucketName} <= 0) {
                $countUserWatchedNote = [auth()->id() => [
                    'Bucket Notes' => [
                        'count' => $countBucketNotes
                    ]
                ]];
            } elseif ($sharpZero && property_exists($this, 'balance_' . $bucketName) && $this->{'balance_' . $bucketName} == 0) {
                $countUserWatchedNote = [auth()->id() => [
                    'Bucket Notes' => [
                        'count' => $countBucketNotes
                    ]
                ]];
            } else {
                $countUserWatchedNote = $bucketDetails->firstWhere('bucket_name_current', $bucketName)->count_users_watched_notes;
            }
        }


        return [
            'color' => $bucketDetails && $bucketDetails->where('bucket_name_current', $bucketName)->count() ? $bucketDetails->where('bucket_name_current', $bucketName)->first()->color : null,
            'color_label' => $bucketDetails && $bucketDetails->where('bucket_name_current', $bucketName)->count() ?
                $this->getColorLabel($bucketDetails, $bucketName)
                : null,
            'badge' => $bucketDetails && $bucketDetails->where('bucket_name_current', $bucketName)->count() ?
                $this->prepareBalanceBadgeData(
                    [$countBucketNotes],
                    $countUserWatchedNote
                ) : $this->prepareBalanceBadgeData([], 0),
            'bucketNote' => $query->map(function ($note) {
                return [
                    'date' => Carbon::parse($note['created_date'])->format('M d Y') ?? null,
                    'id' => $note['id'],
                    'text' => $note['message'] ?: $note['note'],
                    'type' => property_exists($note, 'notable_type') ? $note['notable_type'] : $note['type'] ?? 'Bucket Note',
                    'noteOwner' => $note['first_name'] . ' ' . $note['last_name'],
                    'created_at' => Carbon::parse($note['created_date']) ?? null,
                ];
            })->toArray()
        ];
    }

    private function getBalanceColorDetails($balance){
        $balanceColor = $this->balance_badges->where('balance_id', $balance->id)->first();
        $colorLabel = $this->color_labels->where('hex_color', $balanceColor->balance_color)->first();
        if ($colorLabel) {
            $colorLabel = $colorLabel->toArray();
            $colorLabel['label_date'] = Carbon::parse($colorLabel['created_at'])->format('D m/d/Y h:i:sa');
        }
        return ['balance_color' => $balanceColor->balance_color, 'balance_color_label' => $colorLabel];
    }

    private function getColorLabel($bucketDetail, $bucketName): ?ColorLabel
    {
        $first_bucket = $bucketDetail->where('bucket_name_current', $bucketName)->first();
        $color_label = $this->color_labels->where('hex_color', $first_bucket->color)->first();
        if ($color_label) {
            $filteredLogs = $this->color_label_change_logs->where('log_type_id', $this->balance_id)->filter(function ($log) use ($bucketName) {
                $additionalData = json_decode($log->additional_data, true);
                return isset($additionalData['bucket_name_current']) &&
                       $additionalData['bucket_name_current'] == $bucketName;
            });

            $colorLog = $filteredLogs->groupBy('log_type_id')->map(function ($logs) {
                return $logs->sortByDesc('created_at')->first();
            });
            $colorLog = $colorLog->first();
            if ($colorLog) {
                $color_label['label_date'] = Carbon::parse($colorLog->created_at)->format('D m/d/Y h:i:sa');
            }
        }
        return $color_label ? $color_label : null;
    }

    private function getBucketWorkflows($balancesId, $bucketName)
    {
        $output = [];
        $workflowBuckets = WorkflowBucket::where('balance_id', $balancesId)
            ->where('bucket_name_current', $bucketName)
            ->with(['workflows' => function ($query) {
                $this->excludeWorkflow($query, 'name');
            }])
            ->orderBy('id', 'desc')
            ->get();
        foreach ($workflowBuckets as $workflowBucket) {
            foreach ($workflowBucket->workflows as $workflow) {
                $tasks = $this->getTasks($workflow->id);
                $output[] = ['id' => $workflow->id, 'name' => $workflow->name, 'bucket_id' => $workflow->bucket_id, 'tasks' => $tasks];
            }
        }
        return $output;
    }

    /**
     * @param $payerId
     * @return PayerTypeName
     */
    public function getPayerType($id)
    {
        return $this->payer_type;
    }

    private function bucketTime($bucket_name_current): Carbon
    {
        $currentDate = Carbon::now();
        $bucket = str_replace("bucket_", "", $bucket_name_current);
        if (is_numeric($bucket)) {
            return $currentDate->subDays($bucket);
        }
        return $currentDate;

    }

    public function getPeriod($bucketName, $companyId, $companyCode)
    {
        App('App\ARP\Bucket\Services\BucketService')->setShiftDate(null);
        return App('App\ARP\Bucket\Services\BucketService')->getBucktDate($bucketName, $companyId, $companyCode);
    }

    public function getExcelFormat($date)
    {
        return Date::dateTimeToExcel($date->endOfMonth());
    }

    /*
    * Queue Tasks are the one that has not been triggered yet
    * Need to check their orders to show on Front end as missing
    */
    public function getQueueTasks($currentOrder, $allOrders)
    {
        $currentOrder = collect($currentOrder);
        $allOrders = collect($allOrders);
        if ($currentOrder->count() == $allOrders->count()) {
            return collect();
        }
        return $allOrders->diff($currentOrder);
    }

    public function setTaskDataForQueueTasks($taskData, $template)
    {
        $taskData = array_fill_keys(array_keys($taskData), null);
        $taskData['description'] = $template->description ?? null;
        $taskData['id'] = mt_rand(100, 500);
        $taskData['template_id'] = $this->workflow_template_id;
        $taskData['name'] = $template->name ?? null;
        $taskData['due_date'] = $template->due_date ?? null;
        $taskData['order'] = $template->order ?? null;
        return $taskData;
    }

    protected function getTaskNotes($tasks_one_time) {
        return $this->tasks_notes->whereIn('notable_id', $tasks_one_time->pluck('id'))->sortByDesc('created_at');
    }
}
