<?php

namespace App\ARP\Balance\Services;

use App\ARP\Workflow\Services\WorkflowLogService;
use App\Models\BucketDetail;
use App\Models\NoteEMR;
use App\Models\Company;
use App\Models\Workflow;
use App\Models\Task;
use App\Models\WorkflowBucket;
use App\Models\BucketNotes;
use App\Models\DataRelayNotes;

use App\ARP\Balance\Repositories\BalanceRepository;
use App\ARP\Workflow\Services\WorkflowService;
use App\ARP\Task\Repositories\LogRepository;
use App\ARP\Note\Repositories\NoteRepository;
use App\ARP\Note\Repositories\NoteEMRRepository;

use App\ARP\Task\Services\TaskStatusesService;
use App\ARP\Setting\Services\SettingService;
use App\ARP\Note\Services\NoteService;
use App\ARP\Company\Services\CompanyService;
use App\ARP\ColorLabelLog\ColorLabelLogService;
use App\ARP\Bucket\Services\BucketService;
use App\Traits\BadgeTrait;
use App\Traits\TableFilters;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
class BalanceServiceARAging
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
     * @var SettingService
     */
    protected $colorLabelLogService;
    /**
     * @var BucketService
     */
    protected $bucketService;

    /**
     * @var NoteService
     */
    protected $noteService;

    protected $currentCompanyID;

    protected $settings;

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
    public function __construct(BalanceRepository   $balanceRepository,
                                WorkflowService     $workflowService,
                                LogRepository       $logRepository,
                                NoteRepository      $noteRepository,
                                NoteEMRRepository   $noteEMRRepository,
                                TaskStatusesService $taskStatusesService,
                                WorkflowLogService  $workflowLogService,
                                SettingService      $settingService,
                                ColorLabelLogService $colorLabelLogService,
                                BucketService $bucketService,
                                NoteService         $noteService)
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
        $this->colorLabelLogService = $colorLabelLogService;
        $this->bucketService = $bucketService;
    }

    private function getCompanyId()
    {
        $company = Company::where('id', Auth::user()->company_id)->first();
        return ['internal_id' => $company->id, 'external_id' => $company->external_id];
    }

    /**
     * @param $balanceId
     * @return \Illuminate\Support\Collection
     */
    private function getNotes($balancesId, $residentId, $balanceId = null, $companyExternalId = null)
    {
        $commonSelect = [
            'notes.id',
            'notes.message',
            'notes.notable_type',
            'notes.created_at as created_at',
            'users.first_name',
            'users.last_name'
        ];

        $noteTask = DB::table('tasks')
            ->select(...$commonSelect)
            ->join('notes', 'tasks.id', '=', 'notes.notable_id')
            ->join('users', 'users.id', '=', 'notes.user_id')
            ->where('notes.notable_type', 'App\Models\Task')
            ->distinct('notes.id')
            ->when($balanceId, function ($query) use ($balanceId) {
                $query->where('tasks.balance_id', $balanceId);
            });

        $noteResident = DB::table('notes')
            ->select(...$commonSelect)
            ->join('users', 'users.id', '=', 'notes.user_id')
            ->join('residents', 'notes.notable_id', '=', 'residents.id')
            ->where('notes.notable_type', "App\Models\Resident")
            ->whereIn('notes.notable_id', [$residentId])
            ->distinct('notes.id');

        $noteEMR = NoteEMR::select(
            'notes_emr.id',
            'notes_emr.note',
            'notes_emr.type',
            'notes_emr.date as created_at',
            'notes_emr.created_by as first_name',
            DB::raw('" " as last_name')
        )
            ->where('resident_id', $residentId)
            ->where(function ($notes) use ($balanceId, $companyExternalId) {
                $notes->when($balanceId, function ($query) use ($balanceId, $companyExternalId) {
                    $query->whereNull('balance_id')->orWhere('balance_id', $balanceId);
                    if ($companyExternalId === 36) {
                        $query->where('data_source', NoteEMR::DATASOURCE);
                    }
                });
            })
            ->distinct('notes_emr.id');

        $noteBalance = DB::table('notes')
            ->select(...$commonSelect)
            ->join('users', 'users.id', '=', 'notes.user_id')
            ->join('balances', 'notes.notable_id', '=', 'balances.id')
            ->where('notes.notable_type', "App\Models\Balance")
            ->whereIn('notes.notable_id', $balancesId)
            ->distinct('notes.id');

        return $noteTask->union($noteResident)->union($noteBalance)->union($noteEMR)->orderBy('created_at', 'desc')->get();
    }


    private function getBulkNotes($balanceIds, $residentIds)
    {
        $dataRelayNotes = CompanyService::isDataRelayCompany(Company::companyId()->external_id);
        $commonSelect = [
            'notes.id',
            'notes.message',
            'notes.notable_type',
            'notes.created_at as created_at',
            'users.first_name',
            'users.last_name',
            DB::raw('"notes" as table_name'),
            DB::raw('"" as balance_id'),
        ];

        $noteTask = DB::table('tasks')
            ->select(
                'tasks.balance_id as grouped_id',
                ...$commonSelect
            )
            ->join('notes', 'tasks.id', '=', 'notes.notable_id')
            ->join('users', 'users.id', '=', 'notes.user_id')
            ->whereNull('notes.deleted_at')
            ->where('notes.notable_type', 'App\Models\Task')
            ->distinct('notes.id')
            ->whereIn('tasks.balance_id', $balanceIds);

        $noteResident = DB::table('notes')
            ->select(
                'notes.notable_id as grouped_id',
                ...$commonSelect
            )
            ->join('users', 'users.id', '=', 'notes.user_id')
            ->join('residents', 'notes.notable_id', '=', 'residents.id')
            ->whereNull('notes.deleted_at')
            ->where('notes.notable_type', "App\Models\Resident")
            ->whereIn('notes.notable_id', $residentIds)
            ->distinct('notes.id');

        if($dataRelayNotes) {
            $column = [
                'resident_id as grouped_id',
                'id',
                'notes as note',
                'activity_type as type',
                'activity_date as created_at',
                'activity_created_by as first_name',
                DB::raw('"" as last_name'),
                DB::raw('"notes_emr" as table_name'),
                'balance_id',
            ];
            $noteEMR = $this->noteService->getEMRNotes($column, $residentIds, $balanceIds);
        } else {
            $noteEMR = NoteEMR::select(
            'notes_emr.resident_id as grouped_id',
            'notes_emr.id',
            'notes_emr.note',
            'notes_emr.type',
            'notes_emr.date as created_at',
            'notes_emr.created_by as first_name',
            DB::raw('" " as last_name'),
            DB::raw('"notes_emr" as table_name'),
            'notes_emr.balance_id',
        )
            ->whereIn('resident_id', $residentIds)
            ->where(function ($notes) use ($balanceIds) {
                $notes->when($balanceIds, function ($query) use ($balanceIds) {
                    $query->whereNull('balance_id')->orWhereIn('balance_id', $balanceIds);
                    if (Company::companyId()->external_id === 36) {
                        $query->where('data_source', NoteEMR::DATASOURCE);
                    }
                });
            })
            ->distinct('notes_emr.id');
        }
        $noteBalance = DB::table('notes')
            ->select(
                'notes.notable_id as grouped_id',
                ...$commonSelect
            )
            ->join('users', 'users.id', '=', 'notes.user_id')
            ->join('balances', 'notes.notable_id', '=', 'balances.id')
            ->whereNull('notes.deleted_at')
            ->where('notes.notable_type', "App\Models\Balance")
            ->whereIn('notes.notable_id', $balanceIds)
            ->distinct('notes.id');

        $response = collect($noteTask->union($noteResident)->union($noteBalance)->union($noteEMR)->orderBy('created_at', 'desc')->get());
        return $response->groupBy('grouped_id');
    }


    private function getBucketData($bucketName, $item, $dataForBuckets)
    {
        $bucketDetails = $dataForBuckets->bucketsDetail[$item->balance_id] ?? [];
        $workflowBucket = $dataForBuckets->workflowBucketsGrouped[$item->balance_id][$bucketName] ?? [];
        $bucketNote = $dataForBuckets->noteBucketsGrouped[$item->balance_id][$bucketName] ?? [];
        $colorLabel = $this->bucketService->getBucketDetailByBucketName($bucketDetails, $bucketName);
        $color = $bucketDetails[$bucketName]['color'] ?? null;
        $bucketDetails = $bucketDetails[$bucketName] ?? null;
        $countUserWatchedNote = Arr::get($bucketDetails, 'count_users_watched_notes', 0);
        $countBucketNotes = Arr::get($bucketDetails, 'count_bucket_notes', 0);

        $zeroOrCredit = $this->settings->where('code', 6)->where('state', 1)->first();
        $sharpZero = $this->settings->where('code', 7)->where('state', 1)->first();

        if ($zeroOrCredit && $item->{'balance_' . $bucketName} <= 0) {
            $countUserWatchedNote = [Auth::id() => [
                'Bucket Notes' => [
                    'count' => $countBucketNotes
                ]
            ]];
        } elseif ($sharpZero && $item->{'balance_' . $bucketName} == 0) {
            $countUserWatchedNote = [Auth::id() => [
                'Bucket Notes' => [
                    'count' => $countBucketNotes
                ]
            ]];
        }

        return [
            'balance' => $item->{'balance_' . $bucketName},
            'color' => $color,
            'color_label' => $colorLabel,
            'badge' => $bucketDetails
                ? $this->prepareBalanceBadgeData([$countBucketNotes], $countUserWatchedNote)
                : $this->prepareBalanceBadgeData([], 0),
            'bucketNote' => $bucketNote ?? [],
            'bucketName' => $bucketName,
            'workflow' => $workflowBucket ?? [],
        ];
    }

    /**
     * @param $date
     * @param string $format
     * @return string
     */
    private function formatDate($date, $format = 'm/d/Y')
    {
        return $date ? Carbon::parse($date)->timezone(request()->header('timezone'))->format($format) : $date;
    }

    public function getGroupedBalanceBadges(array $balanceIds)
    {
        return DB::table('balance_badges')
            ->select(
                'balance_id',
                'count_balance_notes as balance_count_notes',
                'count_task_notes as balance_count_task_notes',
                'count_users_watched_notes as balance_count_users_watched_notes',
                'balance_color as balance_color'
            )
            ->whereIn('balance_id', $balanceIds)
            ->get()
            ->groupBy('balance_id');
    }

    public function getGroupedResidentsInfo(array $residentIds)
    {
        return DB::table('resident_info')
            ->select(
                'resident_info.resident_id',
                'resident_info.summary as resident_info_summary',
                'resident_info.creator_id as resident_info_creator_id',
                'resident_info.editor_id as resident_info_editor_id',
                'resident_info.created_at as resident_info_created_at',
                'resident_info.updated_at as resident_info_updated_at',
            )
            ->whereIn('resident_id', $residentIds)
            ->get()
            ->groupBy('resident_id');
    }

    public function getBalancesData($balancesData)
    {
        $this->currentCompanyID = $this->getCompanyId();
        $this->settings = Auth::user()->company->settings()->whereIn('code', [6, 7])->get();
        $data = [];
        $balanceIds = $this->getBalanceIds($balancesData);
        $residentIds = $this->getResidentIds($balancesData);
        $workflowsGrouped = $this->getWorkflows($balanceIds);

        $dataForBuckets = new \stdClass();
        $dataForBuckets->bucketsDetail = $this->bucketService->getBucketDetailsWithColors($balanceIds, $this->currentCompanyID['internal_id']);
        $dataForBuckets->workflowBucketsGrouped = $this->getBucketWorkflows($balanceIds);
        $dataForBuckets->noteBucketsGrouped = $this->getBucketNotes($balanceIds);
        $bulkNotes = $this->getBulkNotes(
            $balanceIds,
            $residentIds
        );
        $balancesBadges = $this->getGroupedBalanceBadges($balanceIds);
        $residentInfos = $this->getGroupedResidentsInfo($residentIds);
        $is_company_24_buckets = CompanyService::is24BucketCompanyByDbId($this->currentCompanyID['internal_id']);
        foreach ($balancesData as $item) {
            if (isset($item->balance_id)) {
                $badge = $balancesBadges[$item->balance_id][0] ?? (object) [
                    "balance_count_notes" => 0,
                    "balance_count_task_notes" => 0,
                    "balance_count_users_watched_notes" => null,
                    "balance_color" => null,
                ];

                $item->balance_color = $badge->balance_color;
                $item->balance_count_notes = $badge->balance_count_notes;
                $item->balance_count_task_notes = $badge->balance_count_task_notes;
                $item->balance_count_users_watched_notes = $badge->balance_count_users_watched_notes;

                $residentInfo = $residentInfos[$item->resident_id][0] ?? null;

                $bucketDetails = $dataForBuckets->bucketsDetail[$item->balance_id] ?? [];
                if ($is_company_24_buckets) {
                    $bucketColor = $item->balance_color ? $this->bucketService->getBucketDetailByBucketName($bucketDetails, 'total'): null;
                    $balance = [
                        'id' => $item->balance_id,
                        'total' => $item->balance_total,
                        'balance_color' => $bucketColor ? $bucketColor['hex_color']: null,
                        'balance_color_label' => $bucketColor,
                        'bucket_subTotal' => $item->bucket_subTotal,
                        'balance_deleted_at' => $item->balance_deleted_at ?? null,
                        'current' => $this->getBucketData('current', $item, $dataForBuckets),
                        'bucket_30' => $this->getBucketData('bucket_30', $item, $dataForBuckets),
                        'bucket_60' => $this->getBucketData('bucket_60', $item, $dataForBuckets),
                        'bucket_90' => $this->getBucketData('bucket_90', $item, $dataForBuckets),
                        'bucket_120' => $this->getBucketData('bucket_120', $item, $dataForBuckets),
                        'bucket_150' => $this->getBucketData('bucket_150', $item, $dataForBuckets),
                        'bucket_180' => $this->getBucketData('bucket_180', $item, $dataForBuckets),
                        'bucket_210' => $this->getBucketData('bucket_210', $item, $dataForBuckets),
                        'bucket_240' => $this->getBucketData('bucket_240', $item, $dataForBuckets),
                        'bucket_270' => $this->getBucketData('bucket_270', $item, $dataForBuckets),
                        'bucket_300' => $this->getBucketData('bucket_300', $item, $dataForBuckets),
                        'bucket_330' => $this->getBucketData('bucket_330', $item, $dataForBuckets),
                        'bucket_360' => $this->getBucketData('bucket_360', $item, $dataForBuckets),
                        'bucket_390' => $this->getBucketData('bucket_390', $item, $dataForBuckets),
                        'bucket_420' => $this->getBucketData('bucket_420', $item, $dataForBuckets),
                        'bucket_450' => $this->getBucketData('bucket_450', $item, $dataForBuckets),
                        'bucket_480' => $this->getBucketData('bucket_480', $item, $dataForBuckets),
                        'bucket_510' => $this->getBucketData('bucket_510', $item, $dataForBuckets),
                        'bucket_540' => $this->getBucketData('bucket_540', $item, $dataForBuckets),
                        'bucket_570' => $this->getBucketData('bucket_570', $item, $dataForBuckets),
                        'bucket_600' => $this->getBucketData('bucket_600', $item, $dataForBuckets),
                        'bucket_630' => $this->getBucketData('bucket_630', $item, $dataForBuckets),
                        'bucket_660' => $this->getBucketData('bucket_660', $item, $dataForBuckets),
                        'bucket_690' => $this->getBucketData('bucket_690', $item, $dataForBuckets),
                        'insurance_co' => $item->balances_insurance_co,
                        'policy_number' => $item->balances_policy_number,
                        'badge' => $this->prepareBalanceBadgeData(
                            [$item->balance_count_emr_notes,
                                $item->balance_count_notes,
                                $item->balance_count_task_notes],
                            json_decode($item->balance_count_users_watched_notes, true)
                        ),
                        'facility' => [
                            'id' => $item->facility_id,
                            'name' => $item->facility_name,
                            'npi' => isset($item->facility_npi) ? $item->facility_npi : null,
                            'tax_id' => isset($item->facility_tax_id) ? $item->facility_tax_id : null,
                            'address' => isset($item->facility_address) ? $item->facility_address : null,
                        ],
                        'resident' => [
                            'id' => $item->resident_id,
                            'first_name' => $item->resident_first_name,
                            'last_name' => $item->resident_last_name,
                            'resident_id' => $item->import_resident_id,
                            'birth_date' => Carbon::parse($item->resident_birth_date)->format('m/d/Y'),
                            'discharged_date' => $item->resident_discharged_date ? Carbon::parse($item->resident_discharged_date)->format('m/d/Y') : null,
                            'admit' => $item->resident_admit ? Carbon::parse($item->resident_admit)->format('m/d/Y') : null,
                            'medicaid_id' => $item->medicaid_id ?? null,
                            'medicare_beneficiary_id' => $item->medicare_beneficiary_id ?? null,
                            'contact' => [
                                'first_name' => $item->contact_first_name,
                                'last_name' => $item->contact_last_name,
                                'number' => $item->contact_number,
                            ],
                            'info' => $residentInfo,
                        ],
                        'payer' => [
                            'id' => $item->payer_id,
                            'desc' => $item->payer_desc,
                            'code' => $item->payer_code,
                            'code2' => $item->payer_code2,
                            'type' => $item->payer_type_name,
                            'type_id' => $item->payer_type_id,
                        ],
                        'workflow' => $workflowsGrouped[$item->balance_id] ?? [],
                    ];
                } else {
                    $bucketColor = $item->balance_color ? $this->bucketService->getBucketDetailByBucketName($bucketDetails, 'total'): null;
                    $balance = [
                        'id' => $item->balance_id,
                        'total' => $item->balance_total,
                        'balance_color' => $bucketColor ? $bucketColor['hex_color']: null,
                        'balance_color_label' => $bucketColor,
                        'bucket_subTotal' => $item->bucket_subTotal,
                        'balance_deleted_at' => $item->balance_deleted_at ?? null,
                        'current' => $this->getBucketData('current', $item, $dataForBuckets),
                        'bucket_30' => $this->getBucketData('bucket_30', $item, $dataForBuckets),
                        'bucket_60' => $this->getBucketData('bucket_60', $item, $dataForBuckets),
                        'bucket_90' => $this->getBucketData('bucket_90', $item, $dataForBuckets),
                        'bucket_120' => $this->getBucketData('bucket_120', $item, $dataForBuckets),
                        'bucket_150' => $this->getBucketData('bucket_150', $item, $dataForBuckets),
                        'bucket_180' => $this->getBucketData('bucket_180', $item, $dataForBuckets),
                        'bucket_210' => $this->getBucketData('bucket_210', $item, $dataForBuckets),
                        'bucket_240' => $this->getBucketData('bucket_240', $item, $dataForBuckets),
                        'bucket_270' => $this->getBucketData('bucket_270', $item, $dataForBuckets),
                        'bucket_300' => $this->getBucketData('bucket_300', $item, $dataForBuckets),
                        'bucket_330' => $this->getBucketData('bucket_330', $item, $dataForBuckets),
                        'bucket_360' => $this->getBucketData('bucket_360', $item, $dataForBuckets),
                        'insurance_co' => $item->balances_insurance_co,
                        'policy_number' => $item->balances_policy_number,
                        'badge' => $this->prepareBalanceBadgeData(
                            [$item->balance_count_emr_notes,
                                $item->balance_count_notes,
                                $item->balance_count_task_notes],
                            json_decode($item->balance_count_users_watched_notes, true)
                        ),
                        'facility' => [
                            'id' => $item->facility_id,
                            'name' => $item->facility_name,
                            'npi' => isset($item->facility_npi) ? $item->facility_npi : null,
                            'tax_id' => isset($item->facility_tax_id) ? $item->facility_tax_id : null,
                            'address' => isset($item->facility_address) ? $item->facility_address : null,
                        ],
                        'resident' => [
                            'id' => $item->resident_id,
                            'first_name' => $item->resident_first_name,
                            'last_name' => $item->resident_last_name,
                            'resident_id' => $item->import_resident_id,
                            'birth_date' => $item->resident_birth_date ? Carbon::parse($item->resident_birth_date)->format('m/d/Y') : null,
                            'discharged_date' => $item->resident_discharged_date ? Carbon::parse($item->resident_discharged_date)->format('m/d/Y') : null,
                            'admit' => $this->formatDate($item->resident_admit),
                            'medicaid_id' => $item->medicaid_id ?? null,
                            'medicare_beneficiary_id' => $item->medicare_beneficiary_id ?? null,
                            'contact' => [
                                'first_name' => $item->contact_first_name,
                                'last_name' => $item->contact_last_name,
                                'number' => $item->contact_number,
                            ],
                            'info' => $residentInfo,
                        ],
                        'payer' => [
                            'id' => $item->payer_id,
                            'desc' => $item->payer_desc,
                            'code' => $item->payer_code,
                            'code2' => $item->payer_code2,
                            'type' => $item->payer_type_name,
                            'type_id' => $item->payer_type_id,
                        ],
                        'workflow' => $workflowsGrouped[$item->balance_id] ?? [],
                    ];
                }

                $balanceNotes = $bulkNotes->get($item->balance_id) ?? collect([]);
                $residentNotes = collect($bulkNotes->get($item->resident_id, []))->filter(function ($note) use ($item) {
                    return $note->table_name !== 'notes_emr' || $note->balance_id === null || $note->balance_id == $item->balance_id;
                });

                $notes = $balanceNotes->merge($residentNotes);
                $notes = $notes->sortByDesc('created_at')->values();

                if ($notes) {
                    foreach ($notes as $note) {
                        $balance['notes'][] = [
                            'id' => $note->id,
                            'text' => $note->message ?: ($note->note ?? ""),
                            'type' => property_exists($note, 'notable_type') ? $note->notable_type : $note->type,
                            'date' => $this->formatDate($note->created_at, 'D m/d/Y h:ia'),
                            'created_at' => Carbon::parse($note->created_at),
                            'noteOwner' => $note->first_name . ' ' . $note->last_name,
                        ];
                    }
                }

                $data[] = $balance;
            }
        }




        return $data;
    }

    private function getBucketNotes($balanceIds)
    {
        $output = [];
        $notesBuckets = BucketNotes::select([
            'bucket_notes.id',
            'bucket_notes.balance_id',
            'bucket_notes.bucket_name_current',
            'bucket_notes.note',
            'bucket_notes.created_at as created_date',
            'users.first_name',
            'users.last_name'
        ])
            ->whereIn('balance_id', $balanceIds)
            ->join('users', 'users.id', '=', 'bucket_notes.user_id')
            ->orderBy('bucket_notes.created_at', 'desc')
            ->get()
            ->map(function ($note) {
                $note->created_date = Carbon::parse($note->created_date);
                return $note;
            });

        $output = collect($notesBuckets);

        // Group the data by balance_id
        $output = $output->groupBy('balance_id')->toArray();

        $outputGrouped = [];

        foreach ($output as $balanceId => $items) {
            foreach ($items as $item) {
                $temp = [];
                $temp = $item;
                // $outputGrouped[$balanceId][$item->bucket_name_current] = $item;
                $outputGrouped[$balanceId][$item['bucket_name_current']][] = $item;
            }
        }


        // return $output;


        return $outputGrouped;
    }

    private function getBucketWorkflows($balanceIds)
    {
        $output = [];
        $workflowBuckets = WorkflowBucket::select(
            'id',
            'balance_id',
            'bucket_name_current',
            'bucket_name',
        )->whereIn('balance_id', $balanceIds)
            ->with(['workflows' => function ($query) {
                $query->where('name', '!=' ,'-- Needs Workflow --')
                    ->select('id', 'name', 'bucket_id', 'workflow_template_id');
            }])
            ->orderBy('id', 'desc')
            ->get();

        $workflowIds = [];

        foreach ($workflowBuckets as $workflowBucket) {
            foreach ($workflowBucket->workflows as $workflow) {
                $workflowIds[] = $workflow->id;
                $output[] = [
                    'id' => $workflow->id,
                    'name' => $workflow->name,
                    'bucket_id' => $workflow->bucket_id,
                    'balance_id' => $workflowBucket->balance_id,
                    'bucket_name' => $workflowBucket->bucket_name,
                    'bucket_name_current' => $workflowBucket->bucket_name_current,
                    'workflow_template_id' => $workflow->workflow_template_id,
                ];
            }
        }

        $allTasks = Task::select(
            'tasks.id',
            'tasks.name',
            'tasks.order',
            'tasks.due_date',
            'tasks.status',
            'tasks.workflow_id',
            'users.first_name as owner_first_name',
            'users.last_name as owner_last_name',
            'users.deleted_at as owner_deleted_at')
            ->where([
                'tasks.state' => Task::STATE_ACTIVE,
            ])
            ->whereIn(
                'tasks.workflow_id',
                $workflowIds
            )
            ->leftJoin('users', function ($join) {
                $join->on('tasks.owner_id', '=', 'users.id')
                     ->whereNull('users.deleted_at');
            })
            ->orderBy('tasks.order')
            ->get()
            ->groupBy('workflow_id');


        $output = collect($output);

        $output = $output->groupBy('balance_id')->toArray();
        $outputGrouped = [];

        foreach ($output as $balanceId => $items) {
            foreach ($items as $item) {
                $outputGrouped[$balanceId][$item['bucket_name_current']][] = array_merge($item, [
                    'tasks' => $allTasks->get($item['id'])?->toArray() ?? []
                ]
            );
            }
        }

        return $outputGrouped;
    }

    private function getBalanceIds($balancesData)
    {
        $balanceIds = [];
        foreach ($balancesData as $item) {
            if (isset($item->balance_id)) {
                $balanceIds[] = $item->balance_id;
            }
        }
        return $balanceIds;
    }

    private function getResidentIds($balancesData)
    {
        $residentIds = [];
        foreach ($balancesData as $item) {
            if (isset($item->resident_id)) {
                $residentIds[] = $item->resident_id;
            }
        }
        return $residentIds;
    }



    private function getBucketsDetail($balanceIds)
    {
        $output = BucketDetail::whereIn('balance_id', $balanceIds)->get();

        $output = collect($output);

        // Group the data by balance_id
        $output = $output->groupBy('balance_id')->toArray();
        $outputGrouped = [];

        foreach ($output as $balanceId => $items) {
            foreach ($items as $item) {
                $outputGrouped[$balanceId][$item['bucket_name_current']] = $item;
            }
        }
        return $outputGrouped;
    }

    private function getTasks($workflowId)
    {
        $taskData = [];
        $tasks = $workflowId ?
            Task::where(['workflow_id' => $workflowId, 'state' => Task::STATE_ACTIVE])
                ->orderBy('order')
                ->with('owner')
                ->get() : null;

        if ($tasks) {
            $tasks->map(function ($task) use (&$taskData) {
                $taskData[] = [
                    'id' => $task->id,
                    'name' => $task->name,
                    'order' => $task->order,
                    'due_date' => $task->due_date,
                    'status' => $task->status,
                    'owner_first_name' => $task->owner->first_name,
                    'owner_last_name' => $task->owner->last_name,
                    'owner_deleted_at' => $task->owner->deleted_at,
                ];
            });
        }
        return $taskData;
    }


    private function getWorkflows($balanceIds)
    {
        $output = [];
        $workflows = Workflow::select('id', 'name', 'balance_id', 'workflow_template_id')
            ->whereIn('balance_id', $balanceIds)
            ->whereNotIn('name', ['-- Needs Workflow --'])
            ->orderBy('id', 'desc')
            ->with(['tasks' => function ($query) {
                $query->where(
                    'state', Task::STATE_ACTIVE
                )->select(
                    'tasks.id',
                    'tasks.name',
                    'tasks.order',
                    'tasks.due_date',
                    'tasks.status',
                    'tasks.owner_id',
                    'tasks.workflow_id',
                    'users.first_name as owner_first_name',
                    'users.last_name as owner_last_name',
                    'users.deleted_at as owner_deleted_at'
                )->leftJoin('users', function ($join) {
                    $join->on('tasks.owner_id', '=', 'users.id')->whereNull('users.deleted_at');
                });
            }])
            ->get();

        foreach ($workflows as $workflow) {
            $tasks = $workflow->tasks->map(function ($task) {
                return [
                    'id' => $task->id,
                    'name' => $task->name,
                    'order' => $task->order,
                    'due_date' => $task->due_date,
                    'status' => $task->status,
                    'owner_first_name' => $task->owner_first_name,
                    'owner_last_name' => $task->owner_last_name,
                    'owner_deleted_at' => $task->owner_deleted_at,
                ];
            });

            $output[] = [
                'id' => $workflow->id,
                'workflow_template_id' => $workflow->workflow_template_id,
                'name' => $workflow->name,
                'bucket_id' => $workflow->bucket_id,
                'balance_id' => $workflow->balance_id,
                'tasks' => $tasks->toArray(),
            ];
        }
        $output = collect($output);

        // Group the data by balance_id
        $output = $output->groupBy('balance_id')->toArray();



        $outputGrouped = [];

        foreach ($output as $balanceId => $items) {
            foreach ($items as $item) {
                $outputGrouped[$balanceId][] = $item;
            }
        }

        return $outputGrouped;
    }
}
