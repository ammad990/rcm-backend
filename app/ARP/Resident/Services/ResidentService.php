<?php

namespace App\ARP\Resident\Services;

use App\ARP\AttachFile\Services\AttachFileService;
use App\ARP\Workflow\Services\WorkflowLogService;
use App\ARP\Workflow\Services\WorkflowBucketService;
use App\Models\User;
use App\Models\Resident;
use App\Models\Task;
use App\Models\TaskStatuses;
use App\Models\Workflow;
use App\Models\WorkflowBucket;
use App\Models\Company;
use App\ARP\Resident\Repositories\ResidentRepository;
use App\ARP\Task\Repositories\LogRepository;
use App\ARP\Note\Repositories\NoteRepository;
use App\ARP\Task\Services\TaskStatusesService;
use App\ARP\Note\Services\NoteService;
use App\ARP\Note\Repositories\NoteEMRRepository;
use App\ARP\Note\Services\MentionNoteService;

use App\Models\WorkflowTemplate;
use App\Traits\TableFilters;

use Carbon\Carbon;
use Illuminate\Support\Arr;
use Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ResidentService
{
    use TableFilters;

    /**
     * @var ResidentRepository
     */
    protected $residentRepository;

    /**
     * @var WorkflowLogService
     */
    protected $workflowLogService;
    /**
     * @var LogRepository
     */
    protected $logRepository;

    /**
     * @var NoteRepository
     */
    protected $noteRepository;

    /**
     * @var TaskStatusesService
     */
    protected $taskStatusesService;

    /**
     * @var NoteService
     */
    protected $noteService;

    /**
     * @var NoteEMRRepository
     */
    protected $noteEMRRepository;
    /**
     * @var NoteEMRRepository
     */
    protected $workflowBucketService;
    public $company;

    /**
     * ResidentService constructor.
     * @param ResidentRepository $residentRepository
     * @param LogRepository $logRepository
     * @param NoteRepository $noteRepository
     * @param NoteEMRRepository $noteEMRRepository
     * @param TaskStatusesService $taskStatusesService
     * @param NoteService $noteService
     */
    public function __construct(ResidentRepository  $residentRepository,
                                LogRepository       $logRepository,
                                NoteRepository      $noteRepository,
                                NoteEMRRepository   $noteEMRRepository,
                                TaskStatusesService $taskStatusesService,
                                WorkflowLogService  $workflowLogService,
                                NoteService         $noteService,
                                WorkflowBucketService $workflowBucketService
                                )
    {
        $this->residentRepository = $residentRepository;
        $this->logRepository = $logRepository;
        $this->noteRepository = $noteRepository;
        $this->noteEMRRepository = $noteEMRRepository;
        $this->workflowLogService = $workflowLogService;

        $this->taskStatusesService = $taskStatusesService;
        $this->noteService = $noteService;
        $this->workflowBucketService = $workflowBucketService;
    }

    /**
     * @param array $filters
     * @return mixed
     */
    public function getResidents($filters = [])
    {
        $filters = $this->prepareFilters($filters);
        return $this->residentRepository->fetchAllForRole($filters);
    }

    /**
     * @param $resident
     * @param $filters
     * @return static
     */
    public function getResidentNotes($resident, $filters)
    {
        $residentInfo = collect();
        $categories = !empty($filters) && Arr::has($filters, 'categories') ? $filters['categories'] : [];
        $this->company = Company::companyId(Auth::user()->company_id);

        if (in_array('Balance Notes', $categories)) {
            $balancesNotes = $this->noteRepository->notesByBalances($resident->balances()->withTrashed()->pluck('id'), Arr::has($filters, 'search') ? $filters['search'] : NULL);
            $balancesNotes->each(function ($item) use ($residentInfo) {
                $item->category = 'Balance Notes';
                $item->created_by = $item->user_id ? $item->first_name . ' ' . $item->last_name : NULL;
                $residentInfo->push($item);
            });
        }

        if (in_array('Bucket Notes', $categories)) {
            $balanceBucketNotes = $resident->bucketNotes();
            if (Arr::has($filters, 'search')) {
                $chars = array("&", ",", "~", "!", "$", "'");
                $string_string = str_replace($chars, "", $filters['search']);
                $balanceBucketNotes
                    ->join('users', 'users.id', '=', 'bucket_notes.user_id')
                    ->where(function ($notes) use ($string_string) {
                        $notes->where('note', 'like', '%' . $string_string . '%')
                            ->orWhere('bucket_balance', 'like', '%' . $string_string . '%')
                            ->orWhere('users.first_name', 'like', '%' . $string_string . '%')
                            ->orWhere('users.last_name', 'like', '%' . $string_string . '%')
                            ->orWhere('bucket_name_current', 'like', '%' . $string_string . '%')
                            ->orWhereRaw("CONCAT(DATE_FORMAT(bucket_notes.bucket_date, '%b'), ' ', DATE_FORMAT(bucket_notes.bucket_date, '%y')) LIKE ?", ['%' . $string_string . '%']);
                    })
                    ->distinct()->get();
            } else {
                $balanceBucketNotes->get();
            }

            $balanceBucketNotes->each(function ($item) use ($residentInfo) {
                $item->category = 'Bucket Notes';
                $item->created_by = $item->user_id ? $item->user->first_name . ' ' . $item->user->last_name : NULL;
                $item->payer_desc = $item->balance ? ($item->balance->payer? $item->balance->payer->desc: '') : '';
                $residentInfo->push($item);
            });

        }

        if (in_array('Bucket attachments', $categories)) {
            $resident->balances()->each(function($balance) use ($residentInfo, $filters) {
                AttachFileService::getBucketNotes($residentInfo, $balance, $filters, Arr::has($filters, 'search') ? $filters['search'] : '');
            });
        }

        if (in_array('Balance attachments', $categories)) {
            $resident->balances()->each(function($balance) use ($residentInfo, $filters) {
                AttachFileService::getBalanceNotes($residentInfo, $balance, $filters, Arr::has($filters, 'search') ? $filters['search'] : '');
            });
        }

        if (in_array('Bucket logs', $categories)) {
            $colorLogs = $resident->bucketColorLogs();
            if (Arr::has($filters, 'search')) {
                $chars = array("&", ",", "~", "!", "$", "'");
                $string_string = str_replace($chars, "", $filters['search']);
                $colorLogs->where(function ($colorLog) use ($string_string) {
                    $colorLog->where('description', 'like', "%{$string_string}%")
                        ->orWhereRaw("additional_data->>'$.bucket_balance' LIKE ?", [$string_string . '%'])
                        ->orWhereRaw("CONCAT(DATE_FORMAT(additional_data->>'$.bucket_date', '%b'), ' ', DATE_FORMAT(additional_data->>'$.bucket_date', '%y')) LIKE ?", ['%' . $string_string . '%']);
                })->get();
            } else {
                $colorLogs->get();
            }
            $balanceService = APP('App\ARP\Balance\Services\BalanceService');
            $colorLogs->each(function ($item) use ($residentInfo, $balanceService) {
                $item->category = 'Bucket logs';
                $item->additional_data = $balanceService->getBucketDate($item, $this->company);
                $bucketService = APP('App\ARP\Bucket\Services\BucketService');
                $item->created_by = $item->user_id ? $item->user->first_name . ' ' . $item->user->last_name : NULL;
                $residentInfo->push($item);
            });
        }

        if (in_array('Resident Notes', $categories)) {
            $residentNotes = $this->noteRepository->notesByResidents([$resident->id], Arr::has($filters, 'search') ? $filters['search'] : NULL);
            $residentNotes->each(function ($item) use ($residentInfo) {
                $item->category = 'Resident Notes';
                $item->created_by = $item->user_id !== null ? $item->first_name . ' ' . $item->last_name : null;
                $item->note_type = $item->note_type ? $item->note_type." (from the EMR) " : 'Patient Notes';
                $residentInfo->push($item);
            });
        }

        if (in_array('EMR Notes', $categories)) {
            $notes = $this->noteEMRRepository->searchBy($resident->id, false, Arr::get($filters, 'search'));

            $notes->each(function ($item) use ($residentInfo, $resident) {
                $item->category = 'EMR Notes';
                $item->created_at = $item->date;
                $item->isDeleted ??= null;
                $residentInfo->push($item);
            });
        }

        if (in_array('Task Notes', $categories)) {
            $tasksNotes = $this->noteRepository->tasksNotes($resident->id, NULL, NULL, NULL, false, Arr::has($filters, 'search') ? $filters['search'] : NULL);
            $tasksNotes->each(function ($item) use ($residentInfo) {
                $item->category = 'Task Notes';
                $item->created_by = $item->user_id ? $item->first_name . ' ' . $item->last_name : NULL;
                $residentInfo->push($item);
            });
        }

        if (in_array('Task logs', $categories)) {
            $residentLogs = $this->logRepository->tasksLogs($resident->id, NULL, NULL, 'Resident', Arr::has($filters, 'search') ? $filters['search'] : null);
            $residentLogs->each(function ($item) use ($residentInfo) {
                $item->category = 'Task logs';
                $item->additional_log = $this->getTaskAdditional($item);
                $item->created_by = $item->user_id ? $item->first_name . ' ' . $item->last_name : null;
                $residentInfo->push($item);
            });

        }
        if (in_array('Workflow logs', $categories)) {
            $residentWorkflows = $this->workflowLogService->getByResidentId($resident->id, null, true);

            Arr::has($filters, 'search') ?
                $residentWorkflows->where('workflows.name', 'like', '%' . $filters['search'] . '%')->get() :
                $residentWorkflows->get();

            $residentWorkflows->each(function ($item) use ($residentInfo) {
                $item->category = 'Workflow logs';
                $item->id = null;
                $item->log_type = 'Resident';
                $item->bucket_id = null;
                $item->balance_id = null;
                $item->workflow_id = $item->workflows_id;
                $item->balance = null;
                $item->created_by = $item->first_name . ' ' . $item->last_name;
                $residentInfo->push($item);
            });
        }



        return $residentInfo->sortByDesc(function($item){
            return strtotime($item->created_at);
        });
    }

    /**
     * @param $resident
     * @param $request
     */
    public function updateResidents($resident, $request)
    {
        $note = false;
        if (Arr::has($request, 'note')) {
            $note = $this->noteService->createNote($resident, $request['note']);
            if ($note) {
                $mentionService = new MentionNoteService($note, true);
            }
        }
    }
    /**
     * Create a new resident
     * @param array $data
     * @return Resident
     */
    public function createResident(array $data): Resident
    {
        $data['facility_code_resident_id'] = $this->generateFacilityCode($data);
        $data['company_id'] = Auth::user()->company_id;
        return Resident::create($data);
    }
    /**
     * Generate a unique facility code
     * @param array $data
     * @return string
     */
    private function generateFacilityCode(array $data): string
    {
        return $data['resident_id'] . "_" . $data['facility_code'];
    }
    /*
     * @param Task Logs
    */
    public function getTaskAdditional($logs) {
        if ($logs && $logs->additional) {
            $additionalData = json_decode($logs->additional);
            if ($logs->task_workflow_id) {
                $workflow = Workflow::find($logs->task_workflow_id);
                if ($workflow && $workflow->workflowBucket) {
                    $additionalData->period = $workflow->workflowBucket->bucket_name_current;
                }
            }
            $logs->additional = json_encode($additionalData);
        }
        return $logs->additional;
    }
}
