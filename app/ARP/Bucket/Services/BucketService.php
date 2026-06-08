<?php

namespace App\ARP\Bucket\Services;

use App\ARP\Balance\Services\BalanceService;
use App\ARP\ColorLabelLog\ColorLabelLogService;
use App\ARP\Note\Repositories\NoteEMRRepository;
use App\ARP\Note\Repositories\NoteRepository;
use App\ARP\Note\Services\NoteService;
use App\ARP\Task\Repositories\LogRepository;
use App\ARP\Task\Services\TaskStatusesService;
use App\ARP\Workflow\Services\WorkflowBucketService;
use App\Models\Balance;
use App\Models\BucketDetail;
use App\Models\ColorLabel;
use App\Models\Task;
use App\Models\TaskStatuses;
use App\Models\User;
use App\Models\WorkflowTemplate;
use App\Models\WorkflowLog;
use App\Models\Company;
use App\ARP\Workflow\Services\WorkflowLogService;
use App\ARP\Import\Services\ImportService;
use App\Http\Resources\Import\ImportLast as ImportLastResource;
use Illuminate\Support\Arr;
use App;
use Auth;
use Illuminate\Support\Facades\DB;
use App\ARP\AttachFile\Services\AttachFileService;
use App\Models\ColorLabelChangeLog;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class BucketService
{

    protected $colorLabelLogService;
    protected $logRepository;
    protected $noteEMRRepository;
    protected $taskStatusesService;
    protected $noteService;
    protected $noteRepository;
    protected $workflowBucketService;

    protected $balanceService;

    /**
     * @var WorkflowLogService
     */
    protected $workflowLogService;
    public $shiftDate = null;
    public $bucketDate;


    /**
     * BucketService constructor.
     */
    public function __construct(ColorLabelLogService $colorLabelLogService,
                                LogRepository        $logRepository,
                                NoteRepository       $noteRepository,
                                NoteEMRRepository    $noteEMRRepository,
                                TaskStatusesService  $taskStatusesService,
                                WorkflowLogService  $workflowLogService,
                                NoteService          $noteService,
                                WorkflowBucketService $workflowBucketService,
                                ImportService $importService,
                                BalanceService $balanceService
                                )
    {
        $this->colorLabelLogService = $colorLabelLogService;
        $this->logRepository = $logRepository;
        $this->noteEMRRepository = $noteEMRRepository;
        $this->taskStatusesService = $taskStatusesService;
        $this->workflowLogService = $workflowLogService;
        $this->noteService = $noteService;
        $this->noteRepository = $noteRepository;
        $this->workflowBucketService = $workflowBucketService;
        $this->importService = $importService;
        $this->balanceService = $balanceService;
    }

    /**
     * @param $balance
     * @param $request
     * @return mixed
     */
    public function getBucket(Balance $balance, $request)
    {
        $categories = !empty($request) && Arr::has($request, 'categories') ? $request['categories'] : [];
        $search = !empty($request) && Arr::has($request, 'search') ? $request['search'] : null;
        $bucketInfo = collect();
        $bucketNameFilter = Arr::has($request, 'bucket_name') ? $request['bucket_name'] : null;
        if($bucketNameFilter) {
            $company = Company::companyId(Auth::user()->company_id);
            $bucketDate = $this->getBucktDate($bucketNameFilter, $company->id, $company->external_id);
        } else {
            $bucketDate = null;
        }
        if (!empty($categories) && in_array('Bucket logs', $categories)) {
            $color_logs = $balance->colorLogs()->where([
                'additional_data->bucket_name_current' => $request['bucket_name']
            ]);

            if ($search) {
                $chars = array("&", ",", "~", "!", "$", "'");
                $string_string = str_replace($chars, "", $search);
                $color_logs->where(function ($colorLog) use ($string_string) {
                    $colorLog->where('description', 'like', "%{$string_string}%")
                        ->orWhereRaw("additional_data->>'$.bucket_balance' LIKE ?", [$string_string . '%'])
                        ->orWhereRaw("CONCAT(DATE_FORMAT(additional_data->>'$.bucket_date', '%b'), ' ', DATE_FORMAT(additional_data->>'$.bucket_date', '%y')) LIKE ?", ['%' . $string_string . '%']);
                })->get();
            } else {
                $color_logs->orderByDesc('created_at')->get();
            }
            $color_logs->each(function ($item) use ($bucketInfo, $bucketDate) {
                $item->category = 'Bucket logs';
                $item->additional_data = $bucketDate ? $this->getBucketAdditional($item, $bucketDate) : $item->additional_data;
                $item->created_by = $item->user_id ? $item->user->first_name . ' ' . $item->user->last_name : NULL;
                $bucketInfo->push($item);
            });
        }

        if (!empty($categories) && in_array('Bucket Notes', $categories)) {
            $bucket_notes = $balance->bucketNotes()->withTrashed()->where([
                'bucket_name_current' => $request['bucket_name']
            ]);

            if ($search) {
                $chars = array("&", ",", "~", "!", "$", "'");
                $string_string = str_replace($chars, "", $search);
                $bucket_notes->select('users.id', 'users.first_name', 'users.last_name', 'bucket_notes.*')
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
                $bucket_notes->orderByDesc('created_at')->get();
            }

            $bucket_notes->each(function ($item) use ($bucketInfo) {
                $item->category = 'Bucket Notes';
                $item->created_by = $item->user_id ? $item->user->first_name . ' ' . $item->user->last_name : NULL;
                $bucketInfo->push($item);
            });
        }

        if (!empty($categories) && in_array('Bucket attachments', $categories)) {
            AttachFileService::getBucketNotes($bucketInfo, $balance, $request, $search);
        }

        if (!empty($categories) && in_array('Balance attachments', $categories)) {
            AttachFileService::getBalanceNotes($bucketInfo, $balance, $request, $search);
        }

        if (!empty($categories) && in_array('Balance Notes', $categories)) {
            $balancesNotes = $this->noteRepository->notesByBalances([$balance->id], $search);
            $balancesNotes->each(function ($item) use ($bucketInfo) {
                $item->category = 'Balance Notes';
                $item->created_by = $item->user_id ? $item->first_name . ' ' . $item->last_name : NULL;
                $bucketInfo->push($item);
            });
        }

        if (!empty($categories) && in_array('Resident Notes', $categories)) {
            $resident_notes = $this->noteRepository->notesByResidents([$balance->resident->id], $search);
            $resident_notes->each(function ($item) use ($bucketInfo) {
                $item->category = 'Resident Notes';
                $item->created_by = $item->user_id !== null ? $item->first_name . ' ' . $item->last_name : NULL;
                $item->note_type = $item->note_type ? $item->note_type." (from the EMR) " : 'Patient Notes';
                $bucketInfo->push($item);
            });
        }

        if (!empty($categories) && in_array('EMR Notes', $categories)) {
            $emr_notes = $this->noteEMRRepository->searchBy($balance->resident->id, $balance->id, $search);
            $emr_notes->each(function ($item) use ($bucketInfo) {
                $item->category = 'EMR Notes';
                $item->created_by = $item->user_id ? $item->first_name . ' ' . $item->last_name : $item->created_by ?? NULL;
                $item->created_at = $item->date;
                $item->isDeleted ??= null;
                $bucketInfo->push($item);
            });
        }

        if (!empty($categories) && in_array('Task Notes', $categories)) {
            $tas_notes = $this->noteRepository->tasksNotes($balance->resident->id, NULL, NULL, NULL, false, $search);
            $tas_notes->each(function ($item) use ($bucketInfo) {
                $item->category = 'Task Notes';
                $item->created_by = $item->user_id ? $item->first_name . ' ' . $item->last_name : NULL;
                $bucketInfo->push($item);
            });
        }

        if (!empty($categories) && in_array('Task logs', $categories)) {
            $bucketId = $this->workflowBucketService->getBucketId($balance->id, $bucketNameFilter);
            $tasksLogs = $this->logRepository->tasksLogs($balance->resident->id, $balance->id, $bucketId, 'Bucket', Arr::has($request, 'search') ? $request['search'] : null, $bucketNameFilter);

            $tasksLogs->each(function ($item) use ($bucketInfo, $bucketNameFilter) {
                $item->category = 'Task logs';
                $item->additional_log = $this->getTaskAdditional($item->additional, $bucketNameFilter);
                $item->created_by = $item->user_id ? $item->first_name . ' ' . $item->last_name : null;
                $bucketInfo->push($item);
            });
        }

        if (in_array('Workflow logs', $categories)) {
            $residentWorkflows = $this->workflowLogService->getBucketLogs($balance->resident->id, $bucketNameFilter, $balance->id);
            $searchLower = strtolower($search);
            $residentWorkflows->each(function ($item) use ($bucketInfo, $searchLower) {
                $typeDetailsLower = strtolower($item->type_details);
                $nameLower = strtolower($item->name);
                if (strpos($typeDetailsLower, $searchLower) !== false || strpos($nameLower, $searchLower) !== false) {
                    $item->category = 'Workflow logs';
                    $item->log_type = 'Bucket';
                    $item->id = null;
                    $item->workflow_id = $item->workflows_id;
                    $item->bucket_id = $item->bucket_id ? $item->bucket_id : null;
                    $item->bucket_name = $item->bucket_name_current ? $item->bucket_name_current : null;
                    $item->balance_id = null;
                    $item->created_by = $item->first_name . ' ' . $item->last_name;
                    $item->balance = ($item->log_balance ? $item->log_balance : $item->bucket_balance);
                    $item->bucketPeriod = $this->getBucketPeriod($item);
                    $bucketInfo->push($item);
                }

            });
        }

        $sortedBucketInfo = $bucketInfo->sortByDesc(function ($item) {
            return strtotime($item->created_at);
        });

        $balance->bucket = (object)[
            'bucket_name' => $request['bucket_name'],
            'details' => $balance->bucketDetails()->firstWhere([
                'bucket_name_current' => $request['bucket_name']
            ]),
            'bucket_info' => $sortedBucketInfo
        ];

        return $balance;
    }

    /**
     * @param Balance $balance
     * @param $request
     * @return bool|\Illuminate\Database\Eloquent\Model|\Illuminate\Database\Eloquent\Relations\HasMany|int|object
     */
    public function saveBucketDetail(Balance $balance, $request)
    {
        $user = auth()->user();
        $data = [
            'user_id' => $user->id,
            'bucket_name' => $request['bucket_name'],
            'bucket_name_current' => $request['bucket_name'],
            'bucket_balance' => $request['bucket_balance'] ?? $balance->{$request['bucket_name']},
        ];

        !Arr::has($request, 'color') ?: $data['color'] = $request['color'];

        $existingBucket = $balance->bucketDetails()
            ->where('bucket_name_current', $request['bucket_name'])
            ->first();
        $oldColor = $existingBucket?->color;

        $bucket = $balance->bucketDetails()->updateOrCreate(
            ['bucket_name_current' => $request['bucket_name']],
            $data
        );

        if (Arr::has($request, 'color') && $oldColor !== $request['color']) {
            $this->balanceService->clearProvidedColorCache($request['color']);

            Log::info("AR Aging - Bucket Color - Applied new color '{$request['color']}' to {$bucket->bucket_name_current} ({$bucket->balance_id}) at " .
                $user->company?->name . " (" . $user->company?->external_id . ") by " . $user->email
            );

            $this->colorLabelLogService->saveBalanceLog(
                $balance,
                $bucket,
                $oldColor,
                $request['color'],
                $request['bucket_date'] ?? null
            );
        }

        return $bucket;
    }

    public function getBucketDetailsWithColors($balanceIds, $companyId)
    {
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
            DB::raw('(SELECT MAX(labeled_at) FROM color_label_change_logs WHERE log_type = "'.ColorLabelChangeLog::TYPE_COLOR_CHANGED.'" AND color_label_change_logs.log_type_id = bucket_details.balance_id AND JSON_UNQUOTE(JSON_EXTRACT(additional_data, "$.bucket_name_current")) = bucket_details.bucket_name_current) AS label_date')
        )
            ->leftJoin('color_labels', function ($join) use ($balanceIds, $companyId) {
                $join->on('bucket_details.color', '=', 'color_labels.hex_color')
                    ->where('color_labels.company_id', '=', $companyId);
            })
            ->whereIn('bucket_details.balance_id', $balanceIds)
            ->orderBy('bucket_details.id', 'desc')
            ->get();
        $output = $bucketDetails->groupBy('balance_id')->toArray();
        $outputGrouped = [];

        foreach ($output as $balanceId => $items) {
            foreach ($items as $item) {
                $outputGrouped[$balanceId][$item['bucket_name']] = $item;
            }
        }
        return $outputGrouped;
    }

    public function getBucketDetailByBucketName($bucketDetails, $bucketName)
    {
        $colorLabel = null;
        if (isset($bucketDetails[$bucketName]) && $bucketDetails[$bucketName]['label'] && $bucketDetails[$bucketName]['label_date']) {
            $colorLabel = [
                "label" => $bucketDetails[$bucketName]['label'],
                "created_at" => $bucketDetails[$bucketName]['color_labels_created_at'],
                "updated_at" => $bucketDetails[$bucketName]['color_labels_updated_at'],
                "label_date" => Carbon::parse($bucketDetails[$bucketName]['label_date'])->format('D m/d/Y h:i:sa'),
                "company_id" => $bucketDetails[$bucketName]['company_id'],
                "id" => $bucketDetails[$bucketName]['color_labels_id'],
                "hex_color" => $bucketDetails[$bucketName]['hex_color'],
            ];
        }
        return $colorLabel;
    }

    public function getBucketPeriod($data)
    {
        $period = $data->bucket_name_current;
        return preg_replace('/[^0-9]/', '', $period);
    }
    public function getTaskAdditional($logs, $bucketName) {
        if ($bucketName && $logs) {
            $decodedLogs = json_decode($logs);
            if ($decodedLogs !== null) {
                $decodedLogs->period = $bucketName;
                $logs = json_encode($decodedLogs);
            }
        }
        return $logs;
    }

    public function getRowShift($companyId){
        return new ImportLastResource([
                'last_import' => $this->importService->getLastImportARAgingReport($companyId),
                'last_color_shift' => $this->importService->getLastColorShiftARAgingReport($companyId)
            ]);
    }
    public function convertDate($dateAgo = null, $companyId)
    {

        if(!$this->getShiftDate()){
            $export = $this->getRowShift($companyId);
            $this->setShiftDate($export);
        }else{
            $export = $this->getShiftDate();
        }
        $colorShiftedAt = null;
        $exportedAt = null;
        if($export &&  $export['last_color_shift'] && $export['last_color_shift']['color_shifted_at']){
            $colorShiftedAt = $export['last_color_shift']['color_shifted_at'];
        }
        if($export &&  $export['last_import'] && $export['last_import']['exported_at']){
            $exportedAt = $export['last_import']['exported_at'];
        }
        $baseDate = $colorShiftedAt ? $colorShiftedAt : $exportedAt;
        $dateTime = Carbon::parse($baseDate);
        if ($dateAgo !== null) {
            $dateTime->subMonths($dateAgo);
        }
        return $dateTime;
    }

    public function getBucktDate($bucketName, $companyId, $companyCode)
    {
        if($bucketName =='current'){
            $period = 0;
        }else{
            $period = str_replace("bucket_", "", $bucketName);
        }
        return $this->convertDate(($period / 30), $companyId) ?? null;
    }
    public function setShiftDate($date){
        $this->shiftDate = $date;
    }
    public function getShiftDate(){
        return $this->shiftDate;
    }
    /**
     * Get Bucket dates based on bucket name current.
     *
     * @param JSON $item with color details.
     * @param Date $bucketDate The bucket date for bucket.
     */
    public function getBucketAdditional($item, $bucketDate) {
        $bucketBalance = json_decode($item->additional_data, true);
        $bucketBalance['bucket_date'] = $bucketDate;
        return json_encode($bucketBalance);
    }
}
