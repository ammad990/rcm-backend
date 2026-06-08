<?php

namespace App\Http\Resources\Workflow;

use App\Helpers\Util;
use App\Models\Note;
use App\Models\NoteEMR;
use App\Models\Task;
use App\Models\TaskTemplate;
use App\Models\Balance;
use App\Models\BucketNotes;
use App\Models\Company;
use App\Models\DataRelayNotes;
use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;
use App\Traits\BadgeTrait;
use Illuminate\Support\Facades\Auth;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class WorkflowsReport extends JsonResource
{
    use BadgeTrait;

    public $is_bucket;
    protected $company;
    private $settings;
    protected $queueTaskOrders;
    private $bucket_time;

    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {
        $this->company = Auth::user()->company;
        $this->is_bucket = $this->workflow_bucket_id ? true : false;
        $taskStatusesCode = App('App\ARP\Task\Services\TaskStatusesService')->getStatuses()->pluck('status.code')->toArray();
        $taskStatusesCode = array_map(function ($value) {
            return 'code_' . $value;
        }, $taskStatusesCode);
        $tasks = Task::withTrashed()->where(['workflow_id' => $this->workflow_id, 'state' => Task::STATE_ACTIVE])->orderBy('order')->get();
        $taskTemplate = TaskTemplate::where('workflow_template_id', $this->workflow_template_id);
        $balance = Balance::find($this->balance_id);
        $this->settings = $this->company->settings()->whereIn('code', [6, 7])->get();
        $bucket_time = isset($this->bucket_date) ? Carbon::parse($this->bucket_date)
            : ($this->is_bucket ? $this->getPeriod($this->bucket_name_current, $this->company->id, $this->company->external_id) : null);
        $this->bucket_time = $bucket_time;
        $tasks_one_time = Task::whereNull('workflow_id')
            ->where('state', Task::STATE_ACTIVE)
            ->where($this->balance_id ?
                ['balance_id' => $this->balance_id] :
                ['resident_id' => $this->resident_id, 'balance_id' => null])
            ->where(function ($query) use ($request) {
                !$request->get('assigned_me') ?: $query->where(['owner_id' => auth()->user()->id]);
            })
            ->orderBy('due_date')->get();

        $workflow = [
            'is_bucket' => $this->is_bucket,
            'id' => $this->workflow_id,
            'name' => $this->workflow_name,
            'description' => Util::sanitizeHtml($this->workflow_description),
            'due_date' => $this->formatDate($this->workflow_due_date, 'm/d/y'),
            'facility' => [
                'id' => $this->facility_id,
                'name' => $this->facility_name,
            ],
            'payer_name' => $this->payer_name,
            'payer_type' => $this->payer_type,
            'company' => $this->company_name,
            'employee' => $this->employee_first_name . ' ' . $this->employee_last_name,
            'resident' => [
                'id' => $this->resident_id,
                'resident_id' => $this->resident_id,
                'import_resident_id' => $this->import_resident_id,
                'first_name' => $this->resident_first_name,
                'last_name' => $this->resident_last_name,
                'workflowName' => $this->workflow_name
            ],
            'balance' => $balance ? [
                'id' => $this->balance_id,
                'total' => $this->balance_total,
                'bucket_info' => $this->is_bucket ? str_replace("bucket_", "", $this->bucket_name_current) : null,
                'bucket_time' => $bucket_time ? $bucket_time : null,
                'bucket_time_format' => $bucket_time ? $bucket_time->format("M 'y") : null,
                'bucket_date_csv' => $bucket_time ? $this->getExcelFormat($bucket_time) : null,
                'bucket_date' => $bucket_time ? $bucket_time->format("m/d/Y") : null,
            ] : [],
            'statuses' => array_fill_keys($taskStatusesCode, 0),
            'tasks_count' => $tasks->count(),
            'tasks' => [],
            'tasks_one_time' => [],
        ];
        if ($this->is_bucket) {
            $workflow['bucket_details'] = [
                'balanceResident' => $workflow['resident'],
                'balance_id' => $this->balance_id,
                'bucket_name' => $this->bucket_name_current,
                'bucket_total' => $this->balance_total,
                'facility' => $workflow['facility']['name'],
                'period' => $workflow['balance']['bucket_info'],
                'periodDate' => $workflow['balance']['bucket_time'],
                'resident' => $workflow['resident'],
                'workflowName' => $workflow['name'],
                'is_bucket' => $this->is_bucket,
            ];
        } else {
            $workflow['bucket_details'] = null;
        }
        $this->queueTaskOrders = $this->getQueueTasks($tasks->pluck('order'), $taskTemplate->pluck('order'));
        $templates = $taskTemplate->whereIn('order', $this->queueTaskOrders)->get();
        $templateMap = $templates->keyBy('order');
        $taskIds = collect($tasks->pluck('id'));
        $tasks->map(function ($task) use (&$workflow, $templateMap) {
            $taskData = [
                'id' => $task->id,
                'name' => $task->name,
                'is_deleted' => $task->deleted_at ? true : false,
                'description' => $task->description,
                'status' => $task->status,
                'due_date' => $task->due_date,
                'order' => $task->order,
                'owner_id' => $task->owner_id,
                'creator_id' => $task->user_id,
            ];
            if ($this->queueTaskOrders->isNotEmpty()) {
                foreach ($this->queueTaskOrders as $order) {
                    $template = $templateMap->get($order);
                    $queueTaskData = $this->setTaskDataForQueueTasks($taskData, $template);
                    $workflow['tasks'][$order - 1] = $queueTaskData;
                }
            }
            $workflow['tasks'][$task->order - 1] = $taskData;
            $workflow['statuses']['code_' . $task->status]++;
        });

        $tasks_one_time->map(function ($task) use (&$workflow) {
            $workflow['tasks_one_time'][] = [
                'id' => $task->id,
                'name' => $task->name,
                'is_deleted' => $task->deleted_at ? true : false,
                'description' => $task->description,
                'status' => $task->status,
                'due_date' => $task->due_date,
                'order' => $task->order,
                'owner_id' => $task->owner_id,
                'creator_id' => $task->user_id,
            ];
        });
        ksort($workflow['tasks']);
        $taskIds = $taskIds->merge($tasks_one_time->pluck('id'));
        $workflow = $this->getAllNotes($workflow, $request, $taskIds);
        return $workflow;
    }

    private function formatDate($date, $format = 'm/d/Y')
    {
        return $date ? Carbon::parse($date)->format($format) : $date;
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
        $taskData['id'] = mt_rand(100, 500);
        $taskData['template_id'] = $this->workflow_template_id;
        $taskData['name'] = $template->name ?? null;
        $taskData['due_date'] = $template->due_date ?? null;
        $taskData['order'] = $template->order ?? null;
        return $taskData;
    }

    private function getAllNotes($workflow, $request, $taskIds){
        $filters = $request->all();
        $has_extension = array_key_exists('file_extension', $filters);
        $note_types = isset($filters['report_note_type']) ? explode(',', $filters['report_note_type']) : [];
        $report_max_note = $filters['report_max_note'];
        $report_max_user_note = $filters['report_max_user_note'];
        $report_users = isset($filters['report_users']) ? explode(',', $filters['report_users']) : [];
        $report_positions = isset($filters['report_positions']) ? explode(',', $filters['report_positions']) : [];

        $balanceId = $workflow['balance']['id'] ?? null;
        if ($balanceId && ($this->is_bucket || $this->workflow_balance_id) && (($has_extension && (in_array('bucket_notes', $note_types) || count($note_types) === 0)) || !$has_extension)) {
            $bucketNotes = BucketNotes::where('balance_id', $balanceId);
            if($this->is_bucket){
                $bucketNotes->where('bucket_name_current', $this->bucket_name_current);
            }
            $bucketNotes = $bucketNotes->when(count($report_users) > 0, function ($query) use ($report_users) {
                $query->whereIn('user_id', $report_users);
            })->when(count($report_positions) > 0, function ($query) use ($report_positions) {
                $query->whereHas('user.positions', function ($subQuery) use ($report_positions) {
                    $subQuery->whereIn('position_id', $report_positions);
                });
            })->with('user:id,first_name,last_name')->orderByDesc('created_at')->distinct()->get()->each(function ($item) use ($workflow) {
                $item->message = $item->note;
                if($this->bucket_time && $workflow['balance']['bucket_time_format']){
                    $bucket_time =  $workflow['balance']['bucket_time_format'];
                }else{
                    $bucket_time = $this->getPeriod($item->bucket_name_current, $this->company->id, $this->company->external_id);
                    $bucket_time = $bucket_time->format("M 'y") ?? null;
                }
                $item->type = 'Bucket Note ('.$bucket_time.')';
                $item->created_by = $item->user_id ? $item->user->first_name . ' ' . $item->user->last_name : null;
            });

            if ($has_extension && $report_max_user_note && $report_max_user_note != -1) {
                $userCounts = [];
                $filteredItems = $bucketNotes->filter(function ($item) use ($report_max_user_note, &$userCounts) {
                    $userId = $item['user_id'];
                    $userCounts[$userId] = ($userCounts[$userId] ?? 0) + 1;
                    return $userCounts[$userId] <= $report_max_user_note;
                });
                $bucketNotes = $filteredItems->values();
            }
        } else {
            $bucketNotes = collect();
        }

        if ($balanceId && (($has_extension && in_array('balance_notes', $note_types)) || !$has_extension)) {
            $balanceNotes = Note::withTrashed()->with('user:id,first_name,last_name')
                ->whereHasMorph('notable', [Balance::class], function ($query) use ($balanceId) {
                    $query->where('notable_id', $balanceId);
                })->when(count($report_users) > 0, function ($query) use ($report_users) {
                    $query->whereIn('user_id', $report_users);
                })->when(count($report_positions) > 0, function ($query) use ($report_positions) {
                    $query->whereHas('user.positions', function ($subQuery) use ($report_positions) {
                        $subQuery->whereIn('position_id', $report_positions);
                    });
                })->get()->each(function ($item) {
                    $item->type = 'Balance Note';
                    $item->balance_id = $item->notable_id;
                    $item->created_by = $item->user_id ? $item->user->first_name . ' ' . $item->user->last_name : null;
                });

            if ($has_extension && $report_max_user_note && $report_max_user_note != -1) {
                $userCounts = [];
                $filteredItems = $balanceNotes->filter(function ($item) use ($report_max_user_note, &$userCounts) {
                    $userId = $item->user_id;
                    $userCounts[$userId] = ($userCounts[$userId] ?? 0) + 1;
                    return $userCounts[$userId] <= $report_max_user_note;
                });
                $balanceNotes = $filteredItems->values();
            }
        } else {
            $balanceNotes = collect();
        }

        $residentId = $workflow['resident']['id'] ?? null;

        if ($residentId && (($has_extension && in_array('resident_notes', $note_types)) || !$has_extension)) {
            $residentNotes = Note::withTrashed()->with('user:id,first_name,last_name')
                ->whereHasMorph('notable', 'App\\Models\\Resident', function ($query) use ($residentId) {
                    $query->where('notable_id', $residentId);
                })->when(count($report_users) > 0, function ($query) use ($report_users) {
                    $query->whereIn('user_id', $report_users);
                })->when(count($report_positions) > 0, function ($query) use ($report_positions) {
                    $query->whereHas('user.positions', function ($subQuery) use ($report_positions) {
                        $subQuery->whereIn('position_id', $report_positions);
                    });
                })->get()->each(function ($item) {
                    $item->type = 'Resident Note';
                    $item->created_by = $item->user_id ? $item->user->first_name . ' ' . $item->user->last_name : null;
                });

            if ($has_extension && $report_max_user_note && $report_max_user_note != -1) {
                $userCounts = [];
                $filteredItems = $residentNotes->filter(function ($item) use ($report_max_user_note, &$userCounts) {
                    $userId = $item->user_id;
                    $userCounts[$userId] = ($userCounts[$userId] ?? 0) + 1;
                    return $userCounts[$userId] <= $report_max_user_note;
                });
                $residentNotes = $filteredItems->values();
            }
        } else {
            $residentNotes = collect();
        }

        if ($balanceId && (($has_extension && in_array('emr_notes', $note_types)) || !$has_extension)) {
            if (collect(Company::COMPANYDataRelay)->contains($this->company->external_id)) {
                $emrNotes = DataRelayNotes::select('id', 'notes as message', 'activity_created_by as created_by', 'activity_date as date', 'activity_type as type', 'balance_id', 'resident_id')
                ->where('balance_id', $balanceId)
                ->orderByDesc('date')->distinct()->get()->each(function ($item) {
                    $item->type = 'EMR Note';
                    $item->created_at = $item->date;
                });
            } else  {
                $emrNotes = NoteEMR::where('balance_id', $balanceId)->orWhere('resident_id', $residentId)
                ->orderByDesc('created_at')->distinct()->get()->each(function ($item) {
                    $item->type = 'EMR Note';
                    $item->message = $item->note;
                    $item->created_at = $item->date;
                });
            }
        } else {
            $emrNotes = collect();
        }

        if (($has_extension && in_array('task_notes', $note_types)) || !$has_extension) {
            $taskNotes = Note::withTrashed()->with('user:id,first_name,last_name')
                ->whereHasMorph('notable', 'App\\Models\\Task', function ($query) use ($taskIds) {
                    $query->whereIn('notable_id', $taskIds);
                })->when(count($report_users) > 0, function ($query) use ($report_users) {
                    $query->whereIn('user_id', $report_users);
                })->when(count($report_positions) > 0, function ($query) use ($report_positions) {
                    $query->whereHas('user.positions', function ($subQuery) use ($report_positions) {
                        $subQuery->whereIn('position_id', $report_positions);
                    });
                })->get()->each(function ($item) {
                    $item->type = 'Task Note';
                    $item->created_by = $item->user_id ? $item->user->first_name . ' ' . $item->user->last_name : null;
                });

            if ($has_extension && $report_max_user_note && $report_max_user_note != -1) {
                $userCounts = [];
                $filteredItems = $taskNotes->filter(function ($item) use ($report_max_user_note, &$userCounts) {
                    $userId = $item->user_id;
                    $userCounts[$userId] = ($userCounts[$userId] ?? 0) + 1;
                    return $userCounts[$userId] <= $report_max_user_note;
                });
                $taskNotes = $filteredItems->values();
            }
        } else {
            $taskNotes = collect();
        }

        $notes = $emrNotes->merge($balanceNotes)->merge($taskNotes)->merge($residentNotes)->merge($bucketNotes)->sortByDesc(function($item){
            return strtotime($item->created_at);
        });

        $notes = $notes->when($has_extension && $report_max_note && $report_max_note != -1, function ($collection) use ($report_max_note) {
            return $collection->take($report_max_note);
        });
        $workflow['notes'] = $notes->values();
        return $workflow;
    }
}
