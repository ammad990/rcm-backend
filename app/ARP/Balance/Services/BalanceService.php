<?php

namespace App\ARP\Balance\Services;

use App\ARP\AttachFile\Services\AttachFileService;
use App\ARP\Workflow\Services\WorkflowLogService;
use App\Http\Resources\Balance\BucketNotes;
use App\Models\Balance;
use App\Models\BucketDetail;
use App\Models\Facility;
use App\Models\FacilityUser;
use App\Models\Note;
use App\Models\NoteEMR;
use App\Models\Resident;
use App\Models\Setting;
use App\Models\User;
use App\Models\Task;
use App\Models\TaskStatuses;
use App\Models\DataRelayNotes;
use App\Models\Company;
use App\ARP\Balance\Repositories\BalanceRepository;
use App\ARP\Workflow\Services\WorkflowService;
use App\ARP\Task\Repositories\LogRepository;
use App\ARP\Note\Repositories\NoteRepository;
use App\ARP\Note\Repositories\NoteEMRRepository;

use App\ARP\Task\Services\TaskStatusesService;
use App\ARP\Setting\Services\SettingService;
use App\ARP\Note\Services\NoteService;
use App\ARP\Note\Services\MentionNoteService;
use App\ARP\Workflow\Services\WorkflowBucketService;
use App\ARP\Company\Services\CompanyService;

use App\Models\WorkflowTemplate;
use App\Traits\BadgeTrait;
use App\Traits\TableFilters;

use Illuminate\Support\Arr;
use Auth;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use App\Helpers\ARPCache;
use Illuminate\Support\Facades\Log;


class BalanceService
{
    use TableFilters, BadgeTrait;

    /**
     * @var BalanceRepository
     */
    private $balanceRepository;

    /**
     * @var WorkflowLogService
     */
    private $workflowLogService;

    /**
     * @var WorkflowService
     */
    private $workflowService;

    /**
     * @var LogRepository
     */
    protected $logRepository;

    /**
     * @var NoteRepository
     */
    protected $noteRepository;

    /**
     * @var NoteEMRRepository
     */
    protected $noteEMRRepository;

    /**
     * @var TaskStatusesService
     */
    protected $taskStatusesService;

    /**
     * @var SettingService
     */
    protected $settingService;

    /**
     * @var NoteService
     */
    protected $noteService;
    /**
     * @var NoteService
     */
    protected $companyService;
    /**
     * @var NoteService
     */
    protected $workflowBucketService;
    public $company;

    /**
     * BalanceService constructor.
     * @param BalanceRepository $balanceRepository
     * @param WorkflowService $workflowService
     * @param LogRepository $logRepository
     * @param NoteRepository $noteRepository
     * @param NoteEMRRepository $noteEMRRepository
     * @param TaskStatusesService $taskStatusesService
     * @param SettingService $settingService
     * @param NoteService $noteService
     */
    public function __construct(BalanceRepository     $balanceRepository,
                                WorkflowService       $workflowService,
                                LogRepository         $logRepository,
                                NoteRepository        $noteRepository,
                                NoteEMRRepository     $noteEMRRepository,
                                TaskStatusesService   $taskStatusesService,
                                WorkflowLogService    $workflowLogService,
                                SettingService        $settingService,
                                NoteService           $noteService,
                                WorkflowBucketService $workflowBucketService,
                                CompanyService $companyService
    )
    {
        $this->balanceRepository = $balanceRepository;
        $this->workflowService = $workflowService;
        $this->logRepository = $logRepository;
        $this->noteRepository = $noteRepository;
        $this->noteEMRRepository = $noteEMRRepository;
        $this->workflowLogService = $workflowLogService;

        $this->taskStatusesService = $taskStatusesService;
        $this->settingService = $settingService;
        $this->noteService = $noteService;
        $this->workflowBucketService = $workflowBucketService;
        $this->companyService = $companyService;
    }

    /**
     * @param array $filters
     * @return mixed
     */
    public function getBalances($filters = [], $hasWorkflow = false)
    {
        $filters = $this->prepareFilters($filters);

        $sortOrder = Arr::has($filters, 'sorting_id') ? Setting::find($filters['sorting_id'])->code :
            ($this->settingService->getTurnedSetting(Setting::CATEGORY_AR_AGING_SORTING) ?
                $this->settingService->getTurnedSetting(Setting::CATEGORY_AR_AGING_SORTING)->code : 4);

        switch ($sortOrder) {
            case 5:
                return $this->balanceRepository->fetchAllForRoleOrderByPayerTypePayerNameResidentName($filters, $hasWorkflow);
            case 4:
            default:
                return $this->balanceRepository->fetchAllForRole($filters, $hasWorkflow);
        }
    }

    /**
     * @param string $balanceId
     * @return mixed
     */
    public function getBalanceById($balanceId)
    {
        return $this->balanceRepository->fetchBalanceById($balanceId);
    }

    /**
     * @param $filters
     * @return mixed
     */
    public function getBalancesWithAdditionalData($filters)
    {
        $company = $this->companyService->getAuthUserCompany();
        $balances = $this->getBalances($filters, true);
        $has_extension = array_key_exists('file_extension', $filters);
        $note_types = isset($filters['report_note_type']) ? explode(',', $filters['report_note_type']) : [];
        $report_max_note = $filters['report_max_note'];
        $report_max_user_note = $filters['report_max_user_note'];
        $report_users = isset($filters['report_users']) ? explode(',', $filters['report_users']) : [];
        $report_positions = isset($filters['report_positions']) ? explode(',', $filters['report_positions']) : [];

        if (($has_extension && (in_array('bucket_notes', $note_types) || count($note_types) === 0)) || !$has_extension) {
            $bucketNotesByCompany = \App\Models\BucketNotes::whereHas('balance', function ($query) use ($company) {
                $query->where('company_id', $company->id);
            })->when(count($report_users) > 0, function ($query) use ($report_users) {
                $query->whereIn('user_id', $report_users);
            })->when(count($report_positions) > 0, function ($query) use ($report_positions) {
                $query->whereHas('user.positions', function ($subQuery) use ($report_positions) {
                    $subQuery->whereIn('position_id', $report_positions);
                });
            })->with('user')->orderByDesc('created_at')->distinct()->get()->each(function ($item) {
                $item->category = 'Bucket Notes';
                $item->created_by = $item->user_id ? $item->user->first_name . ' ' . $item->user->last_name : NULL;
            })->groupBy('balance_id');

            if ($has_extension && $report_max_user_note && $report_max_user_note != -1) {
                $newCollection = collect();

                $bucketNotesByCompany->each(function ($items, $objectId) use ($report_max_user_note, $newCollection) {
                    $userCounts = [];
                    $filteredItems = collect($items)->filter(function ($item) use ($report_max_user_note, &$userCounts) {
                        $userId = $item['user_id'];
                        $userCounts[$userId] = ($userCounts[$userId] ?? 0) + 1;
                        return $userCounts[$userId] <= $report_max_user_note;
                    });
                    $newCollection[$objectId] = $filteredItems->values();
                });
                $bucketNotesByCompany = $newCollection;
            }
        } else {
            $bucketNotesByCompany = collect();
        }

        if (($has_extension && in_array('balance_notes', $note_types)) || !$has_extension) {

            $balanceNotesByCompany = Note::withTrashed()->leftJoin('users', 'notes.user_id', '=', 'users.id')
                ->whereHasMorph('notable', [Balance::class], function ($query) use ($company) {
                    $query->where('company_id', $company->id);
                })->when(count($report_users) > 0, function ($query) use ($report_users) {
                    $query->whereIn('user_id', $report_users);
                })->when(count($report_positions) > 0, function ($query) use ($report_positions) {
                    logger('check position');
                    $query->whereHas('user.positions', function ($subQuery) use ($report_positions) {
                        $subQuery->whereIn('position_id', $report_positions);
                    });
                })->get()->each(function ($item) {
                    $item->category = 'Balance Notes';
                    $item->balance_id = $item->notable_id;
                    $item->created_by = $item->user_id ? $item->user->first_name . ' ' . $item->user->last_name : null;
                })->groupBy('notable_id');

            if ($has_extension && $report_max_user_note && $report_max_user_note != -1) {
                $newCollection = collect();
                $balanceNotesByCompany->each(function ($items, $objectId) use ($report_max_user_note, $newCollection) {
                    $userCounts = [];
                    $filteredItems = collect($items)->filter(function ($item) use ($report_max_user_note, &$userCounts) {
                        $userId = $item->user_id;
                        $userCounts[$userId] = ($userCounts[$userId] ?? 0) + 1;
                        return $userCounts[$userId] <= $report_max_user_note;
                    });
                    $newCollection[$objectId] = $filteredItems->values();
                });
                $balanceNotesByCompany = $newCollection;
            }
        } else {
            $balanceNotesByCompany = collect();
        }

        if (($has_extension && in_array('resident_notes', $note_types)) || !$has_extension) {
            $residentNotesByCompany = Note::withTrashed()->leftJoin('users', 'notes.user_id', '=', 'users.id')
                ->whereHasMorph('notable', [Resident::class], function ($query) use ($company) {
                    $query->where('company_id', $company->id);
                })->when(count($report_users) > 0, function ($query) use ($report_users) {
                    $query->whereIn('user_id', $report_users);
                })->when(count($report_positions) > 0, function ($query) use ($report_positions) {
                    logger('check position');
                    $query->whereHas('user.positions', function ($subQuery) use ($report_positions) {
                        $subQuery->whereIn('position_id', $report_positions);
                    });
                })->get()->each(function ($item) {
                    $item->category = 'Resident Notes';
                    $item->balance_id = $item->notable_id;
                    $item->created_by = $item->user_id ? $item->user->first_name . ' ' . $item->user->last_name : null;
                })->groupBy('notable_id');

            if ($has_extension && $report_max_user_note && $report_max_user_note != -1) {
                $newCollection = collect();
                $residentNotesByCompany->each(function ($items, $objectId) use ($report_max_user_note, $newCollection) {
                    $userCounts = [];
                    $filteredItems = collect($items)->filter(function ($item) use ($report_max_user_note, &$userCounts) {
                        $userId = $item->user_id;
                        $userCounts[$userId] = ($userCounts[$userId] ?? 0) + 1;
                        return $userCounts[$userId] <= $report_max_user_note;
                    });
                    $newCollection[$objectId] = $filteredItems->values();
                });
                $residentNotesByCompany = $newCollection;
            }
        } else {
            $residentNotesByCompany = collect();
        }

        if (($has_extension && in_array('emr_notes', $note_types)) || !$has_extension) {
            if ($this->companyService->isDataRelayCompany($company->external_id)) {
                $emrNotesByCompany = DataRelayNotes::select('id', 'notes as note', 'activity_created_by as created_by', 'activity_date as date', 'activity_type as type', 'balance_id', 'resident_id')
                ->whereNotNull('balance_id')
                ->where('balance_id', '!=', 0)
                ->where('company_id', $company->id)
                ->orderByDesc('date')->distinct()->get()->each(function ($item) {
                $item->category = 'EMR Notes';
                $item->created_at = $item->date;
            });
            } else  {
            $emrNotesByCompany = NoteEMR::whereHas('balance', function ($query) use ($company){
                $query->where('company_id', $company->id);
            })->orderByDesc('created_at')->distinct()->get()->each(function ($item) {
                $item->category = 'EMR Notes';
                $item->created_at = $item->date;
            });
            }
        } else {
            $emrNotesByCompany = collect();
        }

        $balanceEMRNotes = $emrNotesByCompany->groupBy('balance_id');
        $residentEMRNotes = $emrNotesByCompany->groupBy('resident_id');


        $bucketDetails = BucketDetail::select(['bucket_name_current', 'color', 'balance_id'])->whereHas('balance', function ($query) use ($company){
            $query->where('company_id', $company->id);
        })->whereNotNull('color')->get()->groupBy('balance_id');


        foreach ($balances as $key => $balance) {
            $balanceEMRNotes = Arr::get($balanceEMRNotes, $balance->balance_id, []);
            $residentEMRNotes = Arr::get($residentEMRNotes, $balance->resident_id, []);
            $balanceResidentNotes = Arr::get($residentNotesByCompany, $balance->resident_id, []);
            $balanceNotes = Arr::get($balanceNotesByCompany, $balance->balance_id, []);
            $balanceBucketNotes = Arr::get($bucketNotesByCompany, $balance->balance_id, []);

            $balance->notes = collect($balanceEMRNotes)->merge($residentEMRNotes)->merge($balanceResidentNotes)->merge($balanceNotes)->merge($balanceBucketNotes)
                ->sortByDesc(function($item){
                    return strtotime($item->created_at);
                });
            $balance->notes = $balance->notes->when($has_extension && $report_max_note && $report_max_note != -1, function ($collection) use ($report_max_note) {
                return $collection->take($report_max_note);
            });

            $balance->bucket_details = Arr::get($bucketDetails, $balance->balance_id, []);
        }

        return $balances;
    }

    /**
     * @param $balance
     * @param $filters
     * @return static
     */
    public function getBalanceInfo($balance, $filters = [])
    {
        $balanceInfo = collect();
        $categories = !empty($filters) && Arr::has($filters, 'categories') ? $filters['categories'] : [];
        $search = !empty($filters) && Arr::has($filters, 'search') ? $filters['search'] : null;
        $this->company = $this->companyService->getAuthUserCompany();
        if (in_array('Balance Notes', $categories)) {
            $balancesNotes = $this->noteRepository->notesByBalances([$balance->id], Arr::has($filters, 'search') ? $filters['search'] : NULL);
            $balancesNotes->each(function ($item) use ($balanceInfo) {
                $item->category = 'Balance Notes';
                $item->created_by = $item->user_id ? $item->first_name . ' ' . $item->last_name : NULL;
                $balanceInfo->push($item);
            });
        }

        if (in_array('Bucket Notes', $categories)) {
            $balanceBucketNotes = $balance->bucketNotes();
            if (Arr::has($filters, 'search')) {
                $chars = array("&", ",", "~", "!", "$", "'");
                $string_string = str_replace($chars, "", $filters['search']);
                $balanceBucketNotes
                    ->select('users.id', 'users.first_name', 'users.last_name', 'bucket_notes.*')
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

            $balanceBucketNotes->each(function ($item) use ($balanceInfo) {
                $item->category = 'Bucket Notes';
                $item->created_by = $item->user_id ? $item->user->first_name . ' ' . $item->user->last_name : NULL;
                $balanceInfo->push($item);
            });
        }

        if (in_array('Bucket attachments', $categories)) {
            AttachFileService::getBucketNotes($balanceInfo, $balance, $filters, Arr::has($filters, 'search') ? $filters['search'] : '');
        }

        if (in_array('Balance attachments', $categories)) {
            AttachFileService::getBalanceNotes($balanceInfo, $balance, $filters, Arr::has($filters, 'search') ? $filters['search'] : '');
        }

        if (in_array('Bucket logs', $categories)) {
            $colorLogs = $balance->colorLogs();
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
            $colorLogs->each(function ($item) use ($balanceInfo) {
                $item->category = 'Bucket logs';
                $item->additional_data = $this->getBucketDate($item, $this->company);
                $item->created_by = $item->user_id ? $item->user->first_name . ' ' . $item->user->last_name : NULL;
                $balanceInfo->push($item);
            });
        }
        if (in_array('Resident Notes', $categories)) {
            $residentNotes = $this->noteRepository->notesByResidents([$balance->resident_id], Arr::has($filters, 'search') ? $filters['search'] : NULL);
            $residentNotes->each(function ($item) use ($balanceInfo) {
                $item->category = 'Resident Notes';
                $item->created_by = $item->user_id !== null ? $item->first_name . ' ' . $item->last_name : NULL;
                $item->note_type = $item->note_type ? $item->note_type." (from the EMR) " : 'Patient Notes';
                $balanceInfo->push($item);
            });
        }

        if (in_array('EMR Notes', $categories)) {
            $notes = $this->noteEMRRepository->searchBy($balance->resident_id, $balance->id, Arr::get($filters, 'search'));
            $notes->each(function ($item) use ($balanceInfo, $balance) {
                $item->category = 'EMR Notes';
                $item->created_at = $item->date;
                $item->isDeleted ??= null;
                $balanceInfo->push($item);
            });

        }

        if (in_array('Task Notes', $categories)) {
            $taskNotes = $this->noteRepository->tasksNotes($balance->resident_id, NULL, NULL, NULL, false, Arr::has($filters, 'search') ? $filters['search'] : NULL);
            $taskNotes->each(function ($item) use ($balanceInfo) {
                $item->category = 'Task Notes';
                $item->created_by = $item->user_id ? $item->first_name . ' ' . $item->last_name : null;
                $balanceInfo->push($item);
            });
        }

        if (in_array('Workflow logs', $categories)) {
            $residentWorkflowLogs = $this->workflowLogService->getBalanceLogs($balance->resident->id, $balance->id);
            $searchLower = strtolower($search);

            $residentWorkflowLogs->each(function ($item) use ($balanceInfo, $searchLower) {
                $typeDetailsLower = strtolower($item->type_details);
                $nameLower = strtolower($item->name);
                if (strpos($typeDetailsLower, $searchLower) !== false || strpos($nameLower, $searchLower) !== false) {
                    $item->category = 'Workflow logs';
                    $item->id = null;
                    $item->bucket_id = null;
                    $item->log_type = 'Balance';
                    $item->balance_id = $item->balance_id ? $item->balance_id : null;
                    $item->workflow_id = $item->workflows_id;
                    $item->balance = $item->total_balance ? $item->total_balance : null;
                    $item->created_by = $item->first_name . ' ' . $item->last_name;
                    $balanceInfo->push($item);
                }
            });
        }

        if (in_array('Task logs', $categories)) {
            $tasksLogs = $this->logRepository->tasksLogs($balance->resident->id, $balance->id, NULL, 'Balance', Arr::has($filters, 'search') ? $filters['search'] : null );
            $tasksLogs->each(function ($item) use ($balanceInfo) {
                $item->category = 'Task logs';
                $item->additional_log = $item->additional;
                $item->created_by = $item->user_id ? $item->first_name . ' ' . $item->last_name : null;
                $balanceInfo->push($item);
            });
        }

        return $balanceInfo->sortByDesc(function($item){
            return strtotime($item->created_at);
        });
    }


    /**
     * @param $balance
     * @param array $filters
     */
    public function balanceWatched($balance, $filters = [])
    {
        $badge = $balance->badges->count_users_watched_notes;

        $categories = !empty($filters) && Arr::has($filters, 'categories') ? $filters['categories'] : [];

        empty($categories) || in_array('EMR Notes', $categories) ?
            $badge = $this->updateBalanceBadgeUserField($badge, 'EMR Notes', $balance) : null;

        empty($categories) || in_array('Balance Notes', $categories) ?
            $badge = $this->updateBalanceBadgeUserField($badge, 'Balance Notes', $balance) : null;

        empty($categories) || in_array('Task Notes', $categories) ?
            $badge = $this->updateBalanceBadgeUserField($badge, 'Task Notes', $balance) : null;

        $balance->badges()->update(['count_users_watched_notes' => $badge]);
    }

    /**
     * @param $companyId
     * @param $importStartTime
     */
    public function moveBalancesToArchive($companyId, $importStartTime)
    {
        $balances = $this->balanceRepository->toArchive($companyId, $importStartTime);
        if($balances->count() > 0) {
            $this->workflowService->moveToArchive($balances->pluck('id'));
        }
        $this->workflowService->archiveTasksByBalanceIds($balances->pluck('id')->toArray(), $companyId);
    }

    /**
     * @param array $filters
     * @return mixed
     */
    public function facilityBalancesTotal($filters = [])
    {
        $facilityBalancesTotal = $this->balanceRepository->facilityBalancesTotal($filters);
        $totalSum = $facilityBalancesTotal->sum('total');
        return data_set($facilityBalancesTotal, '*.totalSum', $totalSum);
    }

    /**
     * @param array $filters
     * @return mixed
     */
    public function payerBalancesTotal($filters = [])
    {
        $payerBalancesTotal = $this->balanceRepository->payerBalancesTotal($filters);
        $sumBalancesTotal = $this->payerBalancesTotalSum($filters)->pluck('total')[0];
        return data_set($payerBalancesTotal, '*.totalSum', $sumBalancesTotal);
    }

    /**
     * @param array $filters
     * @return mixed
     */
    public function payerBalancesTotalSum($filters = [])
    {
        return $this->balanceRepository->payerBalancesTotalSum($filters);
    }

    /**
     * @return mixed
     */
    public function maxBalanceAndBuckets()
    {
        return $this->balanceRepository->maxBalanceAndBuckets()->first();
    }

    /**
     * @param $balance
     * @param $request
     */
    public function updateBalance($balance, $request)
    {
        $note = false;
        $taskId = Arr::has($request, 'task_id') ? $request['task_id'] : null;
        !Arr::has($request, 'note') ?: $note = $this->noteService->createNote($balance, $request['note'], $taskId);
        if ($note) {
            $badge = $this->updateBalanceBadgeField($balance, $balance->badges, 'Balance Notes', $note);
            $balance->badges->update($badge->toArray());
            $mentionService = new MentionNoteService($note);
            $user = auth()->user();
            Log::info("AR Aging - Balance Details - Create new note at {$user->company?->name} ({$user->company?->external_id}) by {$user->email}");
            return $note->id;
        }
        return null;
    }


    public function clearProvidedColorCache($color)
    {
        $companyId = Auth::user()->company_id;

        $keyPatterns = [
            "BALANCE_CACHE_PAGINATED_",
            "BALANCE_CACHE_AGGREGATED_",
            "BALANCE_FILTERS_PAYER_TYPES_",
            "BALANCE_FILTERS_FACILITIES_",
            "BALANCE_FILTERS_INSURANCE_",
            "BALANCE_FILTERS_PAYERS_"
        ];

        foreach ($keyPatterns as $pattern) {
            $this->deleteKeysForPattern("{$pattern}{$companyId}", $color);
        }
    }

    private function deleteKeysForPattern($pattern, $color) {
        $this->deleteKeysContainingColor($pattern, $color);
    }


    /**
     * Delete keys from a Redis hash that contain the specified color in their key.
     *
     * @param string $cacheKey The Redis hash key.
     * @param string $color The color to search for in the keys.
     */
    private function deleteKeysContainingColor($cacheKey, $color)
    {
        $cacheKeys = ARPCache::hkeys($cacheKey);

        $keysToDelete = array_filter($cacheKeys, fn($key) => stripos($key, $color) !== false);

        if (!empty($keysToDelete)) {
            ARPCache::hdel($cacheKey, ...$keysToDelete);
        }
    }
    /**
     * Get Bucket dates based on bucket name current.
     *
     * @param JSON $item with color details.
     * @param Object $company The company details.
     */
    public function getBucketDate($item, $company) {
        // Static variable to cache bucket dates
        static $bucketDateCache = [];
        // Initialize bucket service
        $bucketService = APP('App\ARP\Bucket\Services\BucketService');
        $bucketService->setShiftDate(null);
        $bucketBalance = json_decode($item->additional_data, true);
        $bucketNameCurrent = $bucketBalance['bucket_name_current'];
        if (isset($bucketDateCache[$bucketNameCurrent])) {
            $date = $bucketDateCache[$bucketNameCurrent];
            $bucketBalance['bucket_date'] = $date;
        } else {
            //Apply only buckets not balances
            if($bucketNameCurrent !=='total') {
                $date = $bucketService->getBucktDate($bucketNameCurrent, $company->id, $company->external_id);
                $bucketDateCache[$bucketNameCurrent] = $date;
                $bucketBalance['bucket_date'] = $date;
            }
        }
        return json_encode($bucketBalance);
    }
    /**
     * Get Balance | Bucket workflows.
     *
     * @param Balance Object.
     */
    public function getGroupedWorkflows($companyId)
    {
        $bucketWf = \DB::table('workflow_buckets as wb')
            ->join('workflows as w', 'wb.id', '=', 'w.bucket_id')
            ->join('workflow_templates as wt', 'w.workflow_template_id', '=', 'wt.id')
            ->join('balances as b', 'wb.balance_id', '=', 'b.id')
            ->where('w.company_id', $companyId)
            ->whereNull('wt.deleted_at')
            ->whereNull('w.deleted_at')
            ->whereNull('b.deleted_at')
            ->groupBy('wb.bucket_name_current', 'w.workflow_template_id')
            ->select('wb.bucket_name_current', 'w.workflow_template_id', 'w.name')
            ->get();

        $balanceWf = \DB::table('workflows as w')
            ->join('workflow_templates as wt', 'w.workflow_template_id', '=', 'wt.id')
            ->join('balances as b', 'w.balance_id', '=', 'b.id')
            ->where('w.company_id', $companyId)
            ->where('wt.attached_to', 'Balance')
            ->whereNull('wt.deleted_at')
            ->whereNull('w.deleted_at')
            ->whereNull('b.deleted_at')
            ->groupBy('w.workflow_template_id')
            ->select('w.workflow_template_id', 'w.name')
            ->get();
        $groupedBuckets = $bucketWf->groupBy('bucket_name_current')->map(function ($workflows) {
            return $workflows->map(function ($workflow) {
                return [
                    'id' => $workflow->workflow_template_id,
                    'name' => $workflow->name,
                    'attached_to' => 'Bucket'
                ];
            });
        })->toArray();
        $groupedBalances = $balanceWf->map(function ($workflow) {
                return [
                    'id' => $workflow->workflow_template_id,
                    'name' => $workflow->name,
                    'attached_to' => 'Balance'
                ];
            })->toArray();
        return ['balances' => $groupedBalances, 'buckets' => $groupedBuckets];
    }
}
