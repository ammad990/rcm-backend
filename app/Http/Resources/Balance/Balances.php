<?php

namespace App\Http\Resources\Balance;

use App\Models\ColorLabel;
use App\Models\NoteEMR;
use App\Models\Setting;
use App\Models\Task;
use App\Models\BucketDetail;
use App\Models\WorkflowBucket;
use App\Models\Workflow;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;
use Auth;
use App\Traits\BadgeTrait;
use App\Http\Resources\Resident\ResidentInfoResource;
use Illuminate\Support\Facades\DB;
use App\Models\Company;
use App\Traits\TableFilters;
use App\ARP\Company\Services\CompanyService;

class Balances extends JsonResource
{
    use BadgeTrait;
    use TableFilters;

    private $settings;

    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */

    public function getCompanyId()
    {
        $company = Company::where('id', Auth::user()->company_id)->first();
        $companyId = $company->external_id;

        return $companyId;
    }

    public function toArray($request)
    {
        $this->settings = Auth::user()->company->settings()->whereIn('code', [6, 7])->get();
        $notes = [];
        $bucketDetails = BucketDetail::where('balance_id', $this->balance_id)->get();

        if (CompanyService::is24BucketCompany($this->getCompanyId())) {
            $balance = [
                'id' => $this->balance_id,
                'total' => $this->balance_total,
                'balance_deleted_at' => $this->balance_deleted_at ?? null,
                'current' => $this->getBucketData('current', $bucketDetails),
                'bucket_30' => $this->getBucketData('bucket_30', $bucketDetails),
                'bucket_60' => $this->getBucketData('bucket_60', $bucketDetails),
                'bucket_90' => $this->getBucketData('bucket_90', $bucketDetails),
                'bucket_120' => $this->getBucketData('bucket_120', $bucketDetails),
                'bucket_150' => $this->getBucketData('bucket_150', $bucketDetails),
                'bucket_180' => $this->getBucketData('bucket_180', $bucketDetails),
                'bucket_210' => $this->getBucketData('bucket_210', $bucketDetails),
                'bucket_240' => $this->getBucketData('bucket_240', $bucketDetails),
                'bucket_270' => $this->getBucketData('bucket_270', $bucketDetails),
                'bucket_300' => $this->getBucketData('bucket_300', $bucketDetails),
                'bucket_330' => $this->getBucketData('bucket_330', $bucketDetails),
                'bucket_360' => $this->getBucketData('bucket_360', $bucketDetails),
                'bucket_390' => $this->getBucketData('bucket_390', $bucketDetails),
                'bucket_420' => $this->getBucketData('bucket_420', $bucketDetails),
                'bucket_450' => $this->getBucketData('bucket_450', $bucketDetails),
                'bucket_480' => $this->getBucketData('bucket_480', $bucketDetails),
                'bucket_510' => $this->getBucketData('bucket_510', $bucketDetails),
                'bucket_540' => $this->getBucketData('bucket_540', $bucketDetails),
                'bucket_570' => $this->getBucketData('bucket_570', $bucketDetails),
                'bucket_600' => $this->getBucketData('bucket_600', $bucketDetails),
                'bucket_630' => $this->getBucketData('bucket_630', $bucketDetails),
                'bucket_660' => $this->getBucketData('bucket_660', $bucketDetails),
                'bucket_690' => $this->getBucketData('bucket_690', $bucketDetails),
                'insurance_co' => $this->balances_insurance_co,
                'policy_number' => $this->balances_policy_number,
                'badge' => $this->prepareBalanceBadgeData(
                    [$this->balance_count_emr_notes,
                        $this->balance_count_notes,
                        $this->balance_count_task_notes],
                    json_decode($this->balance_count_users_watched_notes, true)
                ),
                'facility' => [
                    'id' => $this->facility_id,
                    'name' => $this->facility_name,
                    'address' => $this->facility_address,
                    'npi' => $this->facility_npi,
                    'tax_id' => $this->facility_tax_id,
                ],
                'resident' => [
                    'id' => $this->resident_id,
                    'first_name' => $this->resident_first_name,
                    'last_name' => $this->resident_last_name,
                    'resident_id' => $this->import_resident_id,
                    'birth_date' =>  Carbon::parse($this->resident_birth_date)->format('m/d/Y'),
                    'discharged_date' => $this->resident_discharged_date ? Carbon::parse($this->resident_discharged_date)->format('m/d/Y') : null,
                    'admit' => $this->resident_admit ? Carbon::parse($this->resident_admit)->format('m/d/Y') : null,
                    'medicaid_id' => $this->medicaid_id ?? null,
                    'medicare_beneficiary_id' => $this->medicare_beneficiary_id ?? null,
                    'contact' => [
                        'first_name' => $this->contact_first_name,
                        'last_name' => $this->contact_last_name,
                        'number' => $this->contact_number,
                    ],
                    'info' => $this->resident_info_created_at ? new ResidentInfoResource((object)[
                        "summary" => $this->resident_info_summary,
                        "creator_id" => $this->resident_info_creator_id,
                        "editor_id" => $this->resident_info_editor_id,
                        "created_at" => $this->resident_info_created_at,
                        "updated_at" => $this->resident_info_updated_at,
                    ]) : null,
                ],
                'payer' => [
                    'id' => $this->payer_id,
                    'desc' => $this->payer_desc,
                    'code' => $this->payer_code,
                    'code2' => $this->payer_code2,
                    'type' => $this->payer_type_name,
                ],
                'workflow' => $this->getWorkflows($this->balance_id),
            ];
        } else {
                $balance = [
                'id' => $this->balance_id,
                'total' => $this->balance_total,
                'balance_deleted_at' => $this->balance_deleted_at ?? null,
                'current' => $this->getBucketData('current', $bucketDetails),
                'bucket_30' => $this->getBucketData('bucket_30', $bucketDetails),
                'bucket_60' => $this->getBucketData('bucket_60', $bucketDetails),
                'bucket_90' => $this->getBucketData('bucket_90', $bucketDetails),
                'bucket_120' => $this->getBucketData('bucket_120', $bucketDetails),
                'bucket_150' => $this->getBucketData('bucket_150', $bucketDetails),
                'bucket_180' => $this->getBucketData('bucket_180', $bucketDetails),
                'bucket_210' => $this->getBucketData('bucket_210', $bucketDetails),
                'bucket_240' => $this->getBucketData('bucket_240', $bucketDetails),
                'bucket_270' => $this->getBucketData('bucket_270', $bucketDetails),
                'bucket_300' => $this->getBucketData('bucket_300', $bucketDetails),
                'bucket_330' => $this->getBucketData('bucket_330', $bucketDetails),
                'bucket_360' => $this->getBucketData('bucket_360', $bucketDetails),
                'insurance_co' => $this->balances_insurance_co,
                'policy_number' => $this->balances_policy_number,
                'badge' => $this->prepareBalanceBadgeData(
                    [$this->balance_count_emr_notes,
                        $this->balance_count_notes,
                        $this->balance_count_task_notes],
                    json_decode($this->balance_count_users_watched_notes, true)
                ),
                'facility' => [
                    'id' => $this->facility_id,
                    'name' => $this->facility_name,
                    'npi' => $this->facility_npi ?? null,
                    'tax_id' => $this->facility_tax_id ?? null,
                    'address' => $this->facility_address ?? null,
                ],
                'resident' => [
                    'id' => $this->resident_id,
                    'first_name' => $this->resident_first_name,
                    'last_name' => $this->resident_last_name,
                    'resident_id' => $this->import_resident_id,
                    'birth_date' =>  $this->resident_birth_date ? Carbon::parse($this->resident_birth_date)->format('m/d/Y'): null,
                    'discharged_date' => $this->resident_discharged_date ? Carbon::parse($this->resident_discharged_date)->format('m/d/Y'): null,
                    'admit' => $this->formatDate($this->resident_admit),
                    'medicaid_id' => $this->medicaid_id ?? null,
                    'medicare_beneficiary_id' => $this->medicare_beneficiary_id ?? null,
                    'contact' => [
                        'first_name' => $this->contact_first_name,
                        'last_name' => $this->contact_last_name,
                        'number' => $this->contact_number,
                    ],
                    'info' => $this->resident_info_created_at ? new ResidentInfoResource((object)[
                        "summary" => $this->resident_info_summary,
                        "creator_id" => $this->resident_info_creator_id,
                        "editor_id" => $this->resident_info_editor_id,
                        "created_at" => $this->resident_info_created_at,
                        "updated_at" => $this->resident_info_updated_at,
                    ]) : null,
                ],
                'payer' => [
                    'id' => $this->payer_id,
                    'desc' => $this->payer_desc,
                    'code' => $this->payer_code,
                    'code2' => $this->payer_code2,
                    'type' => $this->payer_type_name,
                ],
                'workflow' => $this->getWorkflows($this->balance_id),
            ];
        }
        $notes = $this->getNotes([$this->balance_id], $this->resident_id, $this->balance_id);
        if ($notes) {
            foreach ($notes as $note) {
                $balance['notes'][] = [
                    'id' => $note->id,
                    'text' => $note->message ?: ($note->note ?? ""),
                    'type' => property_exists($note, 'notable_type') ? $note->notable_type : $note->type,
                    'date' => $this->formatDate($note->created_at,'D m/d/Y h:i:sa'),
                    'created_at' => Carbon::parse($note->created_at),
                    'noteOwner' => $note->first_name . ' ' . $note->last_name,
                ];
            }
        }
        return $balance;
    }

    /**
     * @param $balanceId
     * @return \Illuminate\Support\Collection
     */
    public function getNotes($balancesId, $residentId, $balanceId = NULL)
    {
        $noteTask = DB::table('tasks')
            ->select(
                'notes.id',
                'notes.message',
                'notes.notable_type',
                'notes.created_at as created_at',
                'users.first_name',
                'users.last_name'
            )
            ->join('notes', 'tasks.id', '=', 'notes.notable_id')
            ->join('users', 'users.id', '=', 'notes.user_id');
        $noteTask->where('notes.notable_type', 'App\Models\Task')->distinct('notes.id');
        !$balanceId ?: $noteTask->where('tasks.balance_id', $balanceId);

        $noteResident = DB::table('notes')
            ->select(
                'notes.id',
                'notes.message',
                'notes.notable_type',
                'notes.created_at as created_at',
                'users.first_name',
                'users.last_name'
            )
            ->join('users', 'users.id', '=', 'notes.user_id')
            ->join('residents', 'notes.notable_id', '=', 'residents.id')
            ->where('notes.notable_type', "App\Models\Resident")
            ->whereIn('notes.notable_id', [$residentId])->distinct('notes.id');
        $noteEMR = NoteEMR::select(
            'notes_emr.id',
            'notes_emr.note',
            'notes_emr.type',
            'notes_emr.date as created_at',
            'notes_emr.created_by as first_name',
            DB::raw('" " as last_name')
        )
            ->where('resident_id', $residentId)
            ->where(function ($notes) use ($balanceId) {
                !$balanceId ?:
                    $notes->whereNull('balance_id')
                        ->orWhere('balance_id', $balanceId);
                if(Company::companyId()->external_id === 36){
                    $notes->where('data_source', NoteEMR::DATASOURCE);
                }
            })->distinct('notes_emr.id');

        $noteBalance = DB::table('notes')
            ->select('notes.id',
                'notes.message',
                'notes.notable_type',
                'notes.created_at as created_at',
                'users.first_name',
                'users.last_name'
            )
            ->join('users', 'users.id', '=', 'notes.user_id')
            ->join('balances', 'notes.notable_id', '=', 'balances.id')
            ->where('notes.notable_type', "App\Models\Balance")
            ->whereIn('notes.notable_id', $balancesId)->distinct('notes.id');

        return $noteTask->union($noteResident)->union($noteBalance)->union($noteEMR)->orderBy('created_at', 'desc')->get();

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

    /**
     * @param $bucketName
     * @param $bucketDetails
     * @return array
     */
    private function getBucketData($bucketName, $bucketDetails)
    {
        $query = \App\Models\BucketNotes::select(
            'bucket_notes.id',
            'bucket_notes.note',
            DB::raw("bucket_notes.created_at as created_date"),
            'users.first_name',
            'users.last_name'
        )
            ->where('balance_id', $this->balance_id)->where('balance_id', '!=', null)
            ->where('bucket_name_current', $bucketName)
            ->join('users', 'users.id', '=', 'bucket_notes.user_id')
            ->orderBy('bucket_notes.created_at', 'desc');

        $zeroOrCredit = $this->settings->where('code', 6)->where('state', 1)->first();
        $sharpZero = $this->settings->where('code', 7)->where('state', 1)->first();

        $countUserWatchedNote = 0;
        $countBucketNotes = 0;
        if ($bucketDetails && $bucketDetails->where('bucket_name_current', $bucketName)->count()) {
            $countBucketNotes = $bucketDetails->firstWhere('bucket_name_current', $bucketName)->count_bucket_notes;
            if ($zeroOrCredit && $this->{'balance_' . $bucketName} <= 0) {
                $countUserWatchedNote = [Auth::id() => [
                    'Bucket Notes' => [
                        'count' => $countBucketNotes
                    ]
                ]];
            } elseif ($sharpZero && $this->{'balance_' . $bucketName} == 0) {
                $countUserWatchedNote = [Auth::id() => [
                    'Bucket Notes' => [
                        'count' => $countBucketNotes
                    ]
                ]];
            } else {
                $countUserWatchedNote = $bucketDetails->firstWhere('bucket_name_current', $bucketName)->count_users_watched_notes;
            }
        }


        return [
            'balance' => $this->{'balance_' . $bucketName},
            'color' => $bucketDetails && $bucketDetails->where('bucket_name_current', $bucketName)->count() ? $bucketDetails->where('bucket_name_current', $bucketName)->first()->color : null,
            'color_label' => $bucketDetails && $bucketDetails->where('bucket_name_current', $bucketName)->count() ?
                $this->getColorLabel($bucketDetails, $bucketName)
                : null,
            'badge' => $bucketDetails && $bucketDetails->where('bucket_name_current', $bucketName)->count() ?
                $this->prepareBalanceBadgeData(
                    [$countBucketNotes],
                    $countUserWatchedNote
                ) : $this->prepareBalanceBadgeData([], 0),
            'bucketNote' => $query->get()->map(function ($note) {
                return [
                    'created_date' => Carbon::parse($note['created_date']),
                    'first_name' => $note['first_name'],
                    'id' => $note['id'],
                    'last_name' => $note['last_name'],
                    'note' => $note['note'],
                ];
            }),
            'bucketName' => $bucketName,
            'workflow'=>$this->getBucketWorkflows($this->balance_id, $bucketName),
        ];
    }

    private function getColorLabel(Collection $bucketDetail, $bucketName): ?ColorLabel
    {
        $first_bucket = $bucketDetail->where('bucket_name_current', $bucketName)->first();
        $color_label = ColorLabel::where('hex_color', $first_bucket->color)->where('company_id', $first_bucket->balance->company_id)->first();
        return $color_label ? $color_label : null;
    }
    private function getBucketWorkflows($balancesId, $bucketName)
    {
        $output = [];
        $workflowBuckets = WorkflowBucket::where('balance_id', $balancesId)
        ->where('bucket_name_current', $bucketName)
        ->with(['workflows' => function ($query) {
            $this->excludeWorkflow($query,'name');
         }])
        ->orderBy('id', 'desc')
        ->get();
        foreach ($workflowBuckets as $workflowBucket) {
            foreach ($workflowBucket->workflows as $workflow) {
                $tasks = $this->getTasks($workflow->id);
                $output[] = ['id'=>$workflow->id, 'name'=>$workflow->name, 'bucket_id'=>$workflow->bucket_id, 'tasks'=>$tasks];
            }
        }
    return $output;
    }
    private function getWorkflows($balancesId){
        $output = [];
        $workflows = Workflow::select('id', 'name')->where('balance_id',$balancesId);
        $this->excludeWorkflow($workflows,'name');
        $workflows = $workflows->orderBy('id', 'desc')->get();
        if($workflows){
            foreach ($workflows as $workflow) {
                $tasks = $this->getTasks($workflow->id);
                $output[] = ['id'=>$workflow->id, 'name'=>$workflow->name, 'bucket_id'=>$workflow->bucket_id, 'tasks'=>$tasks];
            }
        }
    return $output;
    }
    private function getTasks($workflowId){
        $taskData = [];
        $tasks = $workflowId ?
        Task::where(['workflow_id' => $workflowId, 'state' => Task::STATE_ACTIVE])->orderBy('order')->with('owner')->get() : null;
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
     return $taskData;
    }
}
