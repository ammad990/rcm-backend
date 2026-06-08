<?php

namespace App\Http\Controllers\API;

use App\Models\BucketDetail;
use App\Models\Company;
use App\Models\NoteEMR;
use App\Traits\BadgeTrait;
use Carbon\Carbon;
use Exception;
use Auth;
use DB;

use App\Http\Controllers\Controller;

use App\Models\Task;
use App\Models\WorkflowTemplate;
use App\Models\Log;
use App\ARP\Task\Repositories\TaskRepository;
use App\ARP\Task\Services\TaskService;
use App\ARP\Task\Services\TasksBulkEventService;
use App\ARP\Task\Services\TaskStatusesService;
use App\ARP\Company\Services\CompanyService;
use App\Http\Requests\Task\TaskIndexRequest;
use App\Http\Requests\Task\TaskStoreRequest;
use App\Http\Requests\Task\TaskUpdateRequest;
use App\Http\Requests\Task\TasksUpdateRequest;
use App\Http\Requests\Task\TasksUpdateByWorkflowsRequest;
use App\Http\Requests\Task\TasksGetCompletedByPeriodRequest;
use App\Http\Requests\Task\TaskInfoRequest;
use App\Http\Requests\Task\TasksDeleteRequest;
use App\ARP\Note\Services\NoteService;
use App\Http\Resources\Task\Tasks as TasksResource;
use App\Http\Resources\Task\Task as TaskResource;
use App\Http\Resources\Task\TaskInfo as TaskInfoResource;
use App\Http\Resources\Task\TasksCountByUser as TasksCountByUserResource;

use App\Notifications\TaskAssignedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use App\Models\Balance;
use Illuminate\Http\JsonResponse;
use App\ARP\Task\Services\TaskRecurringService;

/**
 * Class TaskController
 *
 * @group Task management
 *
 * @package App\Http\Controllers\API
 */
class TaskController extends Controller
{
    use BadgeTrait;

    /**
     * @var TaskRepository
     */
    protected $taskRepository;
    protected $taskStatusesService;

    /**
     * @var TaskService
     */
    private $taskService;

    private $tasksBulkEventService;

    /**
     * TaskController constructor.
     * @param TaskService $taskService
     * @param TaskRepository $taskRepository
     * @param TaskStatusesService $taskStatusesService
     */
    public function __construct(TaskService           $taskService,
                                TaskRepository        $taskRepository,
                                TaskStatusesService   $taskStatusesService,
                                TasksBulkEventService $tasksBulkEventService)
    {
        $this->taskRepository = $taskRepository;
        $this->taskService = $taskService;
        $this->taskStatusesService = $taskStatusesService;
        $this->tasksBulkEventService = $tasksBulkEventService;
    }

    /**
     * Display a listing of the resource.
     *
     * @urlParam page The current page number. Default 1
     * @urlParam per_page The count records on the page. Default 25
     * @urlParam statuses The array of statuses code. Default get tasks with statuses: Stack (0), Working (1)
     * @urlParam task The data for filter by task name
     * @urlParam description The data for filter by task description
     * @urlParam workflow The data for filter by workflow display name
     * @urlParam workflows The array of workflow names for filter by workflows name. If the workflow name is empty, filtered tasks without workflows
     * @urlParam detail The data for filter by payer description and workflow description
     * @urlParam resident The data for filter by resident: first name, last name, resident id
     * @urlParam owner The data for filter by owner: first name, last name. Default owner is auth user
     * @urlParam resident_id The data for filter by resident id
     * @urlParam facilities The array of facilities id for filter tasks by facilities
     * @urlParam search The data for search by : owner first name, owner last name, resident first name, resident last name, resident id, payer description, task name, workflow name
     * @urlParam sorting_id The id of settings with rules for sorting results
     *
     * @response {
     *  "current_page": 1,
     *  "data":[{
     *   "name": "Test task",
     *   "description": "Description for task",
     *   "status_code": "1",
     *   "due_date": "2020-05-11",
     *   "order": null,
     *   "creator_id": 74,
     *   "notes_allowed": true,
     *   "badge": {
     *      "total": 2,
     *      "new": 0
     *  },
     *   "owner": {
     *      "id": 74,
     *      "first_name": "Addison",
     *      "last_name": "Julian",
     *      "deleted_at": null
     *    },
     *   "workflow": {
     *      "id": 69772,
     *      "name": "Test Workflow",
     *      "description": "From: Private Pay Wisconsin <br>to: Hospice Private WI",
     *      "color": "#ffffff",
     *      "tasks": 1
     *    },
     *   "facility": {
     *      "id": 72,
     *      "name": "Edenbrook of Appleton"
     *   },
     *   "resident": {
     *      "id": 27575,
     *      "first_name": "JAMES",
     *      "last_name": "VANDENBOOGART",
     *      "resident_id": "10175",
     *      "birth_date": "1941-09-26",
     *      "discharge_date": "2019-07-02",
     *      "admit": "",
     *      "contact": {
     *          "first_name": "LISA",
     *          "last_name": "ALLISON",
     *          "number": "4242310"
     *      },
     *      "info": {
     *          "summary": "test info",
     *          "creator_id": 91,
     *          "editor_id": null,
     *          "created_at": "01/06/22, 1:17pm",
     *          "updated_at": "01/06/22, 2:45pm",
     *    }
     *   },
     *   "balance": {
     *      "id": 56070,
     *      "total": "26141.81",
     *      "current": "12533.51",
     *      "bucket_30": {
     *         "balance": "8269.62",
     *         "color": "#45678",
     *         "badge": {
     *             "total": 34,
     *             "new": 24
     *         }
     *      },
     *      "bucket_60": {
     *         "balance": "9109.04",
     *         "color": null,
     *         "badge": {
     *             "total": 0,
     *             "new": 0
     *         }
     *      },
     *      "bucket_90": {
     *         "balance": "8815.20",
     *         "color": null,
     *         "badge": {
     *             "total": 0,
     *             "new": 0
     *         }
     *      },
     *      "bucket_120": {
     *         "balance": "9295.04",
     *         "color": null,
     *         "badge": {
     *             "total": 0,
     *             "new": 0
     *         }
     *      },
     *      "bucket_150": {
     *         "balance": "9295.04",
     *         "color": null,
     *         "badge": {
     *             "total": 0,
     *             "new": 0
     *          }
     *      },
     *      "bucket_180": {
     *         "balance": "8995.20",
     *         "color": "#45674",
     *         "badge": {
     *             "total": 0,
     *             "new": 0
     *         }
     *      },
     *      "bucket_210": {
     *          "balance": "8704.49",
     *          "color": null,
     *          "badge": {
     *              "total": 0,
     *              "new": 0
     *          }
     *      },
     *      "bucket_240": {
     *          "balance": "8423.70",
     *          "color": null,
     *          "badge": {
     *              "total": 0,
     *              "new": 0
     *          }
     *      },
     *      "bucket_270": {
     *          "balance": "9544.49",
     *          "color": null,
     *          "badge": {
     *              "total": 0,
     *              "new": 0
     *          }
     *      },
     *      "bucket_300": {
     *          "balance": "10430.68",
     *          "color": null,
     *          "badge": {
     *              "total": 0,
     *              "new": 0
     *          }
     *      },
     *      "bucket_330": {
     *          "balance": "11374.52",
     *          "color": null,
     *          "badge": {
     *              "total": 0,
     *              "new": 0
     *          }
     *      },
     *      "bucket_360": {
     *          "balance": "43424.09",
     *          "color": null,
     *          "badge": {
     *              "total": 0,
     *              "new": 0
     *          }
     *      },
     *      "insurance_co": "BLUE CROSS BLUE SHIELD MINNESOTA (BCBS MN)",
     *      "policy_number": "ETB125012488001",
     *      "badge": {
     *          "total": 2,
     *          "new": 0
     *      },
     *      "payer": {
     *          "id": 244,
     *          "desc": "Medicare Wisconsin (WI)",
     *          "code": "PL",
     *          "code2": "MN"
     *          }
     *   }
     * }],
     * "first_page_url": "http://.../api/tasks?page=1",
     * "from": 1,
     * "last_page": 13,
     * "last_page_url": "http://.../api/tasks?page=13",
     * "next_page_url": "http://.../api/tasks?page=2",
     * "path": "http://.../api/tasks",
     * "per_page": "25",
     * "prev_page_url": null,
     * "to": 1,
     * "total": 1
     * }
     *
     * @return \Illuminate\Http\Response
     */
    public function index(TaskIndexRequest $request)
    {
        $tasks = $this->taskService->getTasks($request->all());
        $colorLabels = $this->taskService->getColorLabels();
        foreach ($tasks['data'] as $k => $v) {
            $tasks['data'][$k]->balance_color_label = $colorLabels->where('hex_color', $v->balance_color)->first();
        }
        $taskIds = array_map(function ($task) {
            return $task->task_id;
        }, $tasks['data']);
        $logs = DB::table('logs')->whereIn('task_id', $taskIds)->get();
        $userIds = $logs->pluck('user_id')->unique();
        $users = DB::table('users')->whereIn('id', $userIds)->get()->keyBy('id');
        $logsByTask = $logs->groupBy('task_id');
        $company = DB::table('companies')->where('id', Auth::user()->company_id)->first();
        $companyId = $company?->id;
        $companyExternalId = $company?->external_id;
        $notes = DB::table('notes')
            ->select('notes.id', 'notes.message', 'notes.notable_type', 'notes.created_at', 'notes.notable_id', 'users.first_name', 'users.last_name')
            ->where('notable_type', 'App\\Models\\Task')
            ->whereNull('notes.deleted_at')
            ->whereIn('notes.notable_id', $taskIds)
            ->join('users', 'users.id', '=', 'notes.user_id')
            ->orderBy('notes.created_at', 'desc')
            ->get()
            ->toArray();
        $notesByTask = [];
        foreach ($notes as $note) {
            $notesByTask[$note->notable_id][] = $note;
        }

        $taskBalanceIds = array_map(function ($task) {
            return $task->balance_id;
        }, $tasks['data']);
        $tasksNotes = DB::table('tasks')
            ->select(
                'notes.id',
                'notes.message',
                'notes.notable_type',
                'notes.created_at as created_at',
                'users.first_name',
                'users.last_name',
                'tasks.balance_id'
            )
            ->join('notes', 'tasks.id', '=', 'notes.notable_id')
            ->join('users', 'users.id', '=', 'notes.user_id')
            ->whereNull('notes.deleted_at')
            ->where('notes.notable_type', 'App\Models\Task')->distinct('notes.id')
            ->whereIn('tasks.balance_id', $taskBalanceIds)
            ->get()
            ->toArray();
        $notesByTaskBalance = [];
        foreach ($tasksNotes as $tasksNote) {
            $notesByTaskBalance[$tasksNote->balance_id][] = $tasksNote;
        }

        $taskResidentIds = array_map(function ($task) {
            return $task->resident_id;
        }, $tasks['data']);
        $notesByResidents = DB::table('notes')
            ->select(
                'notes.id',
                'notes.message',
                'notes.notable_type',
                'notes.created_at',
                'users.first_name',
                'users.last_name',
                'notes.notable_id'
            )
            ->join('users', 'users.id', '=', 'notes.user_id')
            ->join('residents', 'notes.notable_id', '=', 'residents.id')
            ->whereNull('notes.deleted_at')
            ->where('notes.notable_type', "App\Models\Resident")
            ->whereIn('notes.notable_id', $taskResidentIds)->distinct('notes.id')
            ->orderBy('notes.created_at', 'desc')
            ->get()
            ->toArray();
        $notesByNoteResident = [];
        foreach ($notesByResidents as $notesByResident) {
            $notesByNoteResident[$notesByResident->notable_id][] = $notesByResident;
        }
        $dataRelayNotes = CompanyService::isDataRelayCompany(Company::companyId()->external_id);
        $noteService = app('App\ARP\Note\Services\NoteService');
        if($dataRelayNotes) {
            $columns = [
                'id',
                'notes as note',
                'activity_type as type',
                'activity_date as created_at',
                'activity_created_by as first_name',
                'resident_id',
                'balance_id',
            ];
            $notesByEmrs = $noteService->getEMRNotes($columns, $taskResidentIds, $taskBalanceIds);
        } else {
            $notesByEmrs = NoteEMR::select(
            'notes_emr.id',
            'notes_emr.note',
            'notes_emr.type',
            'notes_emr.date as created_at',
            'notes_emr.created_by as first_name',
            'resident_id',
            'balance_id',
            DB::raw('" " as last_name')
        )
            ->whereIn('resident_id', $taskResidentIds)
            ->where(function ($notes) use ($taskBalanceIds, $companyExternalId) {
                $notes->whereNull('balance_id')
                    ->orWhere('balance_id', $taskBalanceIds);
                if ($companyExternalId === 36) {
                    $notes->where('data_source', NoteEMR::DATASOURCE);
                }
            })
            ->distinct('notes_emr.id');
        }
        $notesByEmrs = $notesByEmrs->orderBy('created_at', 'desc')->get();
        $notesByNoteEMR = [];
        foreach ($notesByEmrs as $notesByEmr) {
            $notesByNoteEMR[$notesByEmr->resident_id . '_' . $notesByEmr->balance_id][] = $notesByEmr;
        }
        $notesByBalances = DB::table('notes')
            ->select('notes.id',
                'notes.message',
                'notes.notable_type',
                'notes.created_at as created_at',
                'users.first_name',
                'users.last_name',
                'notes.notable_id'
            )
            ->join('users', 'users.id', '=', 'notes.user_id')
            ->join('balances', 'notes.notable_id', '=', 'balances.id')
            ->whereNull('notes.deleted_at')
            ->where('notes.notable_type', "App\Models\Balance")
            ->whereIn('notes.notable_id', $taskBalanceIds)->distinct('notes.id')
            ->orderBy('notes.created_at', 'desc')
            ->get()
            ->toArray();
        $notesByNoteBalance = [];
        foreach ($notesByBalances as $notesByBalance) {
            $notesByNoteBalance[$notesByBalance->notable_id][] = $notesByBalance;
        }

        $bucketDetails = BucketDetail::select(
            'bucket_details.id AS id',
            'bucket_details.balance_id AS balance_id',
            'bucket_details.user_id AS user_id',
            'bucket_details.bucket_balance AS bucket_balance',
            'bucket_details.color AS color',
            'bucket_details.count_bucket_notes AS count_bucket_notes',
            'bucket_details.count_users_watched_notes AS count_users_watched_notes',
            'bucket_details.created_at AS created_at',
            'bucket_details.bucket_name_current as bucket_name',
            'color_labels.label AS label',
            'color_labels.hex_color AS hex_color',
            'color_labels.company_id AS company_id',
            'color_labels.created_at AS color_labels_created_at',
            'color_labels.updated_at AS color_labels_updated_at',
            'color_labels.id AS color_labels_id',
            DB::raw('(SELECT MAX(created_at) FROM color_label_change_logs WHERE color_label_change_logs.log_type_id = bucket_details.balance_id AND JSON_UNQUOTE(JSON_EXTRACT(additional_data, "$.bucket_name_current")) = bucket_details.bucket_name_current) AS label_date')
        )
            ->leftJoin('color_labels', function ($join) use ($companyId) {
                $join->on('bucket_details.color', '=', 'color_labels.hex_color')
                    ->where('color_labels.company_id', '=', $companyId);
            })
            ->whereIn('bucket_details.balance_id', $taskBalanceIds)
            ->get()
            ->groupBy('balance_id')
            ->toArray();

        $taskWorkflowIds = array_map(function ($task) {
            return $task->workflow_id;
        }, $tasks['data']);
        $workflowTasks = DB::table('tasks')->whereIn('workflow_id', $taskWorkflowIds)->get()->groupBy('workflow_id');
        $bucketList = $this->taskRepository->getCompanyBucketList();

        foreach ($tasks['data'] as $key => $task) {
            $taskLogs = $logsByTask->get($task->task_id, collect());
            $firstLogUser = $taskLogs->isNotEmpty() ? $users->get($taskLogs->first()->user_id) : null;
            $task->first_log_user = $firstLogUser;
            $task->company_id = $companyId;
            $task->company_external_id = $companyExternalId;
            $task->notes = $notesByTask[$task->task_id] ?? [];
            $task->balanceNotes = [];
            $taskWorkflows = $workflowTasks->get($task->workflow_id, collect());
            $task->total_workflows = $taskWorkflows->isNotEmpty() ? $taskWorkflows->where('state', Task::STATE_ACTIVE)->count() : 0;

            if ($this->prepareBalanceBadgeData(
                    [$task->balance_count_emr_notes,
                        $task->balance_count_notes,
                        $task->balance_count_task_notes],
                    json_decode($task->balance_count_users_watched_notes, true)
                )['total'] !== 0) {

                $notes = [];
                if (isset($notesByTaskBalance[$task->balance_id])) {
                    $notes[] = $notesByTaskBalance[$task->balance_id];
                }
                if (isset($notesByNoteResident[$task->resident_id])) {
                    $notes[] = $notesByNoteResident[$task->resident_id];
                }
                $emrNoteKey = $task->resident_id . '_' . $task->balance_id;
                if (isset($notesByNoteEMR[$emrNoteKey])) {
                    $notes[] = $notesByNoteEMR[$emrNoteKey];
                }
                if (isset($notesByNoteBalance[$task->balance_id])) {
                    $notes[] = $notesByNoteBalance[$task->balance_id];
                }
                $resultNotes = [];
                $sortedNotes = [];
                if (count($notes) > 0) {
                    foreach ($notes as $allNotes) {
                        foreach ($allNotes as $note) {
                            $resultNotes[] = [
                                'id' => $note->id,
                                'text' => $note->message ?? $note->note ?? '',
                                'type' => property_exists($note, 'notable_type') ? $note->notable_type : $note->type,
                                'date' => Carbon::parse($note->created_at)->format('M d Y'),
                                'noteOwner' => $note->first_name . ' ' . $note->last_name,
                            ];
                        }
                        $sortedNotes = collect($resultNotes)->sortByDesc(function ($note) {
                            return Carbon::parse($note['date']);
                        })->values()->toArray();
                    }
                }
                $task->balanceNotes = $sortedNotes;
            }

            $outputGrouped = [];

            if (($task->balance_id) && (isset($bucketDetails[$task->balance_id]))) {
                foreach ($bucketDetails[$task->balance_id] as $item) {
                    $outputGrouped[$task->balance_id][$item['bucket_name']] = $item;
                }
            }

            $task->bucket_details = $outputGrouped;

            $residentId = $task->resident_id;
            if($task->task_association_label === 'Resident' && !is_null($residentId)) {
                $payerIds = $request->has('payer_name')
                ? json_decode($request->input('payer_name'), true)
                : null;
                $payerIds = (!empty($payerIds) && is_array($payerIds)) ? $payerIds : null;

                $payerTypeIds = $request->has('payer_type')
                    ? json_decode($request->input('payer_type'), true)
                    : null;
                $payerTypeIds = (!empty($payerTypeIds) && is_array($payerTypeIds)) ? $payerTypeIds : null;
                $balanceInfo = $this->taskRepository->getResidentBalanceDetails($residentId,$payerTypeIds,$payerIds);

                $delta = $this->taskRepository->computeResidentBalanceDelta($tasks['data'][$key], $balanceInfo, $bucketList);
                $this->taskRepository->patchCustomTotalsArray($tasks, $delta, $bucketList);
                $tasks['data'][$key]->balance_id = $balanceInfo->balance_id;
                $tasks['data'][$key]->balance_total = $balanceInfo->balance_total;
                $tasks['data'][$key]->balance_current = $balanceInfo->balance_current;
                foreach ($bucketList as $bucket) {
                    $tasks['data'][$key]->{"balance_bucket_{$bucket}"} = $balanceInfo->{"balance_bucket_{$bucket}"};
                }
            }
            /**
             * AW-4657 Removed patient information along with balance details if the task is associated with a Payer.
             */
            if(in_array($task->task_association_label, ['Payer', 'Payer Type'])) {
                $tasks['data'][$key]->resident_id = null;
                $tasks['data'][$key]->resident_first_name = null;
                $tasks['data'][$key]->resident_last_name = null;
                $tasks['data'][$key]->resident_resident_id = null;
                $tasks['data'][$key]->resident_birth_date = null;
                $tasks['data'][$key]->resident_discharge_date = null;
                $tasks['data'][$key]->resident_admit = null;

                $tasks['data'][$key]->balance_id = null;
                $tasks['data'][$key]->balance_total = null;
                $tasks['data'][$key]->balance_current = null;
                foreach ([...Balance::BUCKET12LIST,...Balance::BUCKET24LIST] as $bucket) {
                    $tasks['data'][$key]->{"balance_bucket_{$bucket}"} = null;
                }
            }
        }
        $tasks['data'] = TasksResource::collection($tasks['data']);
        return $tasks;
    }
    public function getResidentBalanceDetails($residentId,$payerTypeIds,$payerIds) {
        return $this->taskService->getResidentBalanceDetails($residentId,$payerTypeIds,$payerIds);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @bodyParam resident_id string required The resident id related with task
     * @bodyParam balance_id string optional The balance id of the resident related with task
     * @bodyParam name string required The name of the task
     * @bodyParam description string required The description for the task
     * @bodyParam owner_id string required The id of the user for assign task
     * @bodyParam due_date string The date when task must be completed
     *
     * @response {
     * "data":{
     *  "id": 41752,
     *  "resident_id": "44829",
     *  "balance_id": "84816",
     *  "name": "Task name",
     *  "description": "Task description",
     *  "owner": {
     *       "id": 75,
     *       "first_name": "Addison",
     *       "last_name": "Julian",
     *       "deleted_at": null,
     *       "email": "hfgf56ee4g@egdh.rtj",
     *       "phone": "977125463630",
     *       "role": [{
     *           "id": 1,
     *           "name": "staff"
     *           }],
     *       "positions": [{
     *           "role_id": 2,
     *           "position_id": 3,
     *           "position_name": "Biller",
     *           "facility_id": 2,
     *           "facility": {
     *               "id": 2,
     *               "name": "f3_63"
     *           }
     *       }]
     *  },
     *  "creator": {
     *       "id": 74,
     *       "first_name": "Jany",
     *       "last_name": "Julian",
     *       "email": "jany13@example.org",
     *       "phone": "+9771263085894",
     *       "role": [{
     *           "id": 1,
     *           "name": "admin"
     *       }],
     *       "positions": []
     *  },
     *  "due_date": "2020-05-09",
     *  "status": "Stuck",
     *  "order": null,
     *  "workflow": null,
     *  "notes_allowed": true,
     *  "notes": [],
     *  "logs": []
     *  }
     * }
     * @param TaskStoreRequest $request
     * @return TaskResource|\Illuminate\Contracts\Routing\ResponseFactory|\Illuminate\Http\Response
     */
    public function store(TaskStoreRequest $request)
    {
        $response = Gate::inspect('create', 'App\Task');
        if ($response->allowed()) {
            try {
                if (!$request->association) {
                    if ($request->balance_id) {
                        $request->merge(['association' => 'balance']);
                    } else {
                        $request->merge(['association' => 'resident']);
                    }
                }
                $period = isset($request['bucket_name']) ? $request['bucket_name'] : null;
                switch ($request->association) {
                    case 'resident':
                        $this->taskService->prepareAdditionalTaskData(WorkflowTemplate::ATTACHED_TO_RESIDENT, Log::EVENT_CREATE);
                        break;
                    case 'balance':
                        $this->taskService->prepareAdditionalTaskData(WorkflowTemplate::ATTACHED_TO_BALANCE, Log::EVENT_CREATE);
                        break;
                    case 'bucket':
                        $this->taskService->prepareAdditionalTaskData(WorkflowTemplate::ATTACHED_TO_BUCKET, Log::EVENT_CREATE, $period);
                        break;
                    case 'facility':
                        $this->taskService->prepareAdditionalTaskData(WorkflowTemplate::ATTACHED_TO_FACILITY, Log::EVENT_CREATE);
                        break;
                    case 'payer':
                        $this->taskService->prepareAdditionalTaskData(WorkflowTemplate::ATTACHED_TO_PAYER, Log::EVENT_CREATE);
                        break;
                    case 'payer_type':
                        $this->taskService->prepareAdditionalTaskData(WorkflowTemplate::ATTACHED_TO_PAYERTYPE, Log::EVENT_CREATE);
                        break;
                    case 'company':
                        $this->taskService->prepareAdditionalTaskData(WorkflowTemplate::ATTACHED_TO_COMPANY, Log::EVENT_CREATE);
                        break;
                    case 'employee':
                        $this->taskService->prepareAdditionalTaskData(WorkflowTemplate::ATTACHED_TO_STAFF, Log::EVENT_CREATE);
                        break;
                }
                $user = auth()->user();
                $task = $this->taskService->createTask($request->all());
                \Illuminate\Support\Facades\Log::info("Task - Create - create {$request->association} task {$task->id} at {$user->company?->name} ({$user->company?->external_id}) by {$user->email}");
                (new TaskAssignedNotification())->toMail($task);
                if ($task !== null) {
                    return response()->json(['message' => __('success.data_saved'), 'task_id' => $task->id], 200);
                }
                return response()->json(['message' => __('success.task_created')],200);
            } catch (Exception $e) {
                \Illuminate\Support\Facades\Log::error("Task - Create - Error" . $e->getMessage());
                return preg_match('/parameter is not a valid address. please check documentation\b/', json_encode($e->getMessage())) ?
                    response()->json(['message' => __('success.task_created') . ' ' . trans_choice('warning.send_email', 1)], 200) :
                    response()->json(['message' => $e->getMessage()], $e->getCode());
            }
            return new TaskResource($task);
        } else {
            return response()->json(['message' => $response->message()], $response->code());
        }
    }

    /**
     * Display the specified resource.
     *
     * @urlParam id required The ID of the task
     *
     * @response {
     * "data": {
     *  "id": 41752,
     *  "resident_id": "44829",
     *  "balance_id": "84816",
     *  "name": "Task name",
     *  "description": "Task description",
     *  "owner": {
     *       "id": 75,
     *       "first_name": "Addison",
     *       "last_name": "Julian",
     *       "deleted_at": null,
     *       "email": "hfgf56ee4g@egdh.rtj",
     *       "phone": "977125463630",
     *       "role": [{
     *           "id": 1,
     *           "name": "staff"
     *           }],
     *       "positions": [{
     *           "role_id": 2,
     *           "position_id": 3,
     *           "position_name": "Biller",
     *           "facility_id": 2,
     *           "facility": {
     *               "id": 2,
     *               "name": "f3_63"
     *           }
     *       }]
     *  },
     *  "creator": {
     *       "id": 74,
     *       "first_name": "Jany",
     *       "last_name": "Julian",
     *       "deleted_at": null,
     *       "email": "jany13@example.org",
     *       "phone": "+9771263085894",
     *       "role": [{
     *           "id": 1,
     *           "name": "admin"
     *       }],
     *       "positions": []
     *  },
     *  "due_date": "2020-05-09",
     *  "status": "Stuck",
     *  "state": 0,
     *  "order": 1,
     *  "notes_allowed": true,
     *  "workflow": {
     *       "id": 65045,
     *       "name": "Test Workflow",
     *       "description": "From: Private Pay Wisconsin <br>to: Hospice Private WI",
     *       "tasks": 10
     *  },
     *  "notes": [ {
     *       "id": 1,
     *       "message": "First note",
     *       "created_at": "09/01/20",
     *       "updated_at": "2020-05-12T10:26:54.000000Z",
     *       "user": {
     *           "id": 74,
     *           "first_name": "Addison",
     *           "last_name": "Julian",
     *           "deleted_at": null
     *       }
     *  }],
     *  "logs": [{
     *       "id": 1,
     *       "event": "due date",
     *       "detail": "2020-05-15 00:00:00-->2020-05-15 00:00:00",
     *       "date": "2020-05-12T11:02:39.000000Z",
     *       "user": {
     *           "id": 74,
     *           "first_name": "Addison",
     *           "last_name": "Julian",
     *           "deleted_at": null
     *       }
     *  }]
     *  }
     * }
     *
     * @param Task $task
     * @return TaskResource|\Illuminate\Http\JsonResponse
     */
    public function show(Task $task, TaskInfoRequest $request)
    {
        $response = Gate::inspect('view', $task);
        if ($response->allowed()) {
            return new TaskInfoResource($this->taskService->getTaskInfo($task, $request->all()));
        } else {
            return new JsonResponse(['message' => $response->message()], $response->code());
        }
    }

    /**
     * Mark the user watched notes for the task
     *
     * @response {}
     *
     * @param $task
     * @return \Illuminate\Http\JsonResponse
     */
    public function taskWatched(Task $task)
    {
        $response = Gate::inspect('view', $task);
        if ($response->allowed()) {
            $this->taskService->taskWatched($task);
            return response()->json([], 200);
        } else {
            return response()->json(['message' => $response->message()], $response->code());
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @urlParam owner_id The id of the user for assign task
     * @urlParam due_date The date when task must be completed
     * @urlParam status The execution status of task
     * @urlParam note The optional for the task
     *
     * @response {
     * "data": {
     *  "id": 41752,
     *  "resident_id": "44829",
     *  "balance_id": "84816",
     *  "name": "Task name",
     *  "description": "Task description",
     *  "owner": {
     *       "id": 75,
     *       "first_name": "Addison",
     *       "last_name": "Julian",
     *       "deleted_at": null,
     *       "email": "hfgf56ee4g@egdh.rtj",
     *       "phone": "977125463630",
     *       "role": [{
     *           "id": 1,
     *           "name": "staff"
     *           }],
     *        "positions": [{
     *            "role_id": 2,
     *            "position_id": 3,
     *            "position_name": "Biller",
     *            "facility_id": 2,
     *            "facility": {
     *                "id": 2,
     *                "name": "f3_63"
     *            }
     *        }]
     *   },
     *   "creator": {
     *        "id": 74,
     *        "first_name": "Jany",
     *        "last_name": "Julian",
     *        "deleted_at": null,
     *        "email": "jany13@example.org",
     *        "phone": "+9771263085894",
     *        "role": [{
     *            "id": 1,
     *            "name": "admin"
     *        }],
     *        "positions": []
     *   },
     *   "due_date": "2020-05-09",
     *   "status": "Stuck",
     *   "order": 1,
     *   "notes_allowed": true,
     *   "workflow": {
     *        "id": 65045,
     *        "name": "Test Workflow",
     *        "description": "From: Private Pay Wisconsin <br>to: Hospice Private WI",
     *        "tasks": 10
     *   },
     *   "notes": [ {
     *        "id": 1,
     *        "message": "First note",
     *        "date": "2020-05-12T10:26:54.000000Z",
     *        "user": {
     *            "id": 74,
     *            "first_name": "Addison",
     *            "last_name": "Julian"
     *        }
     *   }],
     *   "logs": [{
     *        "id": 1,
     *        "event": "due date",
     *        "detail": "2020-05-15 00:00:00-->2020-05-15 00:00:00",
     *        "date": "2020-05-12T11:02:39.000000Z",
     *        "user": {
     *            "id": 74,
     *            "first_name": "Addison",
     *            "last_name": "Julian"
     *        }
     *   }]
     *   }
     *}
     * @param TaskUpdateRequest $request
     * @param Task $task
     * @return TaskResource|\Illuminate\Contracts\Routing\ResponseFactory|\Illuminate\Http\Response
     */
    public function update(TaskUpdateRequest $request, Task $task)
    {
        if ($request->owner_id) {
            $user = auth()->user();
            \Illuminate\Support\Facades\Log::info("Task - Update - Change task owner to {$request->owner_id} from {$task->owner_id} at {$user->company?->name} ({$user->company?->external_id}) by {$user->email}", ['task_id' => $task->id, 'owner_id' => $task->owner_id]);
        }
        return $this->taskService->taskUpdate($task, $request->all());
    }
//
//    /**
//     * Remove the specified resource from storage.
//     *
//     * @param  \App\Task  $task
//     * @return \Illuminate\Http\Response
//     */
//    public function destroy(Task $task)
//    {
//        //
//    }

    /**
     * Update bulk of the tasks in storage.
     *
     * @urlParam ids The array ids of tasks
     * @urlParam status The execution status code of tasks
     * @urlParam owner_id The id of tasks new owner
     * @urlParam apply_to_all_users The boolean value. If 'true', statuses will updated without dependency who tasks owner (allowed for Admin role). Default value 'false'
     * @urlParam apply_to_all_tasks The boolean value. If 'true', task`s statuses will updated on all pages depends by filters. Default value 'false'
     * @urlParam filters The array with filter`s parameters which have used for getting tasks list. Default without filters, will have been applied for all available tasks. Example: &filters[facilities][0]=26&filters[inbox_sorting_id]=13
     * @urlParam note The optional for the task
     *
     * @response {
     *   "message": "Tasks successfully updated!",
     *   "ids": [424434, 44142]
     * }
     *
     * @param TasksUpdateRequest $request
     * @return \Illuminate\Http\JsonResponse
     * @throws Exception
     */
    public function updateBulk(TasksUpdateRequest $request)
    {
        $response = Gate::inspect('updateBulk', 'App\Task');
        $user = auth()->user();
        if ($response->allowed()) {
            try {
                $taskIds = $this->tasksBulkEventService->tasksBulkUpdate($request->all(), 'task');
                $totalTasks = count($taskIds);
                \Illuminate\Support\Facades\Log::info("Task Inbox - Update bulk: ({$totalTasks}) Tasks updated successfully at {$user->company?->name} ({$user->company?->external_id}) by {$user->email}", [
                    'task_ids' => $taskIds,
                    'request-payload' => $request->all(),
                ]);
            } catch (Exception $e) {
                \Illuminate\Support\Facades\Log::error('Task Inbox - Update bulk: Server error during update', [
                    'error' => $e->getMessage(),
                    'request' => $request->all(),
                ]);
                return response()->json(['message' => __('error.server_error')], 500);
            }
            return response()->json([
                'message' => trans_choice('success.tasks_list_updated', count($taskIds), ['updated' => count($taskIds), 'all' => $request->has('apply_to_all_tasks') ? 'all' : count($request->ids)]),
                'ids' => $taskIds
            ], 200);
        } else {
            \Illuminate\Support\Facades\Log::warning('Task Inbox - Update bulk: Authorization denied', [
                'message' => $response->message(),
                'code' => $response->code(),
            ]);
            return response()->json(['message' => $response->message()], $response->code());
        }
    }

    /**
     * Update bulk of the tasks in storage by their workflows.
     *
     * @urlParam ids required The array ids of workflows
     * @urlParam status The execution status code of tasks
     * @urlParam apply_to_all_users The boolean value. If 'true', statuses will updated without dependency who tasks owner (allowed for Admin role). Default value 'false'
     * @urlParam note The optional for the task
     *
     * @response {
     *   "message": "Tasks successfully updated!",
     *   "ids": [424434, 44142]
     * }
     *
     * @param TasksUpdateByWorkflowsRequest $request
     * @return \Illuminate\Http\JsonResponse
     * @throws Exception
     */
    public function updateByWorkflowsBulk(TasksUpdateByWorkflowsRequest $request)
    {
        $response = Gate::inspect('updateBulk', 'App\Task');
        $user = auth()->user();
        $company = "{$user->company?->name} ({$user->company?->external_id}) by {$user->email}";
        if ($response->allowed()) {
            try {
                $taskIds = $this->tasksBulkEventService->tasksBulkUpdate($request->all(), 'workflow');
                $totalTasks = count($taskIds);
                \Illuminate\Support\Facades\Log::info("Workflows - Bulk update - ($totalTasks) Tasks updated successfully at $company", [
                    'updated_count' => count($taskIds),
                    'task_ids' => $taskIds,
                ]);
            } catch (Exception $e) {
                \Illuminate\Support\Facades\Log::error("Workflows - Bulk update: Server error during update at $company" . $e->getMessage(), [
                    'error' => $e->getMessage(),
                    'request' => $request->all(),
                ]);
                return response()->json(['message' => __('error.server_error')], 500);
            }
            return response()->json([
                    'message' => trans_choice('success.tasks_updated', count($taskIds), ['updated' => count($taskIds)]),
                    'ids' => $taskIds]
                , 200);
        } else {
            \Illuminate\Support\Facades\Log::warning("Workflows - Bulk update: Authorization denied at $company", [
                'message' => $response->message(),
                'code' => $response->code(),
            ]);
            return response()->json(['message' => $response->message()], $response->code());
        }
    }

    public function countTasksByUsers(TasksGetCompletedByPeriodRequest $request)
    {
        $response = Gate::inspect('viewAny', 'App\Task');
        if ($response->allowed()) {
            return TasksCountByUserResource::collection($this->taskService->countTasksByUsers($request->all()));
        } else {
            return response()->json(['message' => $response->message()], $response->code());
        }
    }

    public function saveTaskNote(Request $request, Task $task)
    {
        $request->validate([
            'note' => 'string'
        ]);
        $taskId = $request->has('task_id') ? $request['task_id'] : null;
        $this->taskService->createTaskNote($task, $request->note, $taskId);
        $task = $task->load('notes');
        return response()->json(['task' => $task]);
    }

    public function deleteBulk(TasksDeleteRequest $request)
    {
        $response = Gate::inspect('deleteBulk', 'App\Task');
        if ($response->allowed()) {
            try {
                $taskIds = $this->tasksBulkEventService->tasksBulkDelete($request->all(), 'task');
            } catch (Exception $e) {
                return response()->json(['message' => __('error.server_error')], 500);
            }
            return response()->json([
                'message' => trans_choice('success.task_deleted', count($taskIds), ['updated' => count($taskIds), 'all' => $request->has('apply_to_all_tasks') ? 'all' : count($request->ids)]),
                'ids' => $taskIds
            ], 200);
        } else {
            return response()->json(['message' => $response->message()], $response->code());
        }
    }

    public function getTaskAssociation(Task $task)
    {
        $response = Gate::inspect('view', $task);
        if ($response->allowed()) {
            return response()->json(['data' => ['association_label' => $task->association_label, 'workflow' => $task->workflow_id]], 200);
        } else {
            return response()->json(['message' => $response->message()], $response->code());
        }
    }
    /**
     * Get dependent tasks for a given task when snooze time increases.
     *
     * @param  $filters
     * @param JSON response
     */
    public function changeTaskStatus(Request $request)
    {
        $data = $this->taskService->getDependentTasks($request->all());
        return new JsonResponse($data, 200);
    }

    public function taskRecurringUpdate(Request $request)
    {
        try {
            $requestData = $request->validate([
                'taskId'      => 'required|integer|exists:tasks,id',
                'recur_every' => 'required|string',
            ]);

            $taskRecurringService = app(TaskRecurringService::class);
            $taskRecurringService->taskRecurringUpsert($requestData);

            return response()->json([
                'success' => true,
                'message' => 'Changes saved'
            ], 200);

        } catch (Exception $e) {           

            return response()->json([
                'success' => false,
                'message' => 'Something went wrong. Please try again later.'
            ], 500);
        }
    }
}
