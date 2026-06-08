<?php
namespace App\Http\Resources\Task;

use App\ARP\Company\Services\CompanyService;
use App\Http\Resources\Resident\ResidentInfoResource;
use App\Models\BucketNotes;
use App\Traits\BadgeTrait;
use Arr;
use Auth;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class Tasks extends JsonResource
{
    use BadgeTrait;
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public $bucketNotes = [];

    protected $settings;


    // contructor
    public function __construct($resource)
    {
        parent::__construct($resource);
        $this->settings = Auth::user()->company->settings()->whereIn('code', [6, 7])->get();
    }

    public function toArray($request)
    {

        $bucketDetails     = ! $this->balance_id ? null : $this->bucket_details;
        $this->bucketNotes = $this->getBucketNotes($this->balance_id ?? null);

        $buckets = [
            'bucket_30'  => $this->getBucketData('bucket_30', $bucketDetails),
            'bucket_60'  => $this->getBucketData('bucket_60', $bucketDetails),
            'bucket_90'  => $this->getBucketData('bucket_90', $bucketDetails),
            'bucket_120' => $this->getBucketData('bucket_120', $bucketDetails),
            'bucket_150' => $this->getBucketData('bucket_150', $bucketDetails),
            'bucket_180' => $this->getBucketData('bucket_180', $bucketDetails),
            'bucket_210' => $this->getBucketData('bucket_210', $bucketDetails),
            'bucket_240' => $this->getBucketData('bucket_240', $bucketDetails),
            'bucket_270' => $this->getBucketData('bucket_270', $bucketDetails),
            'bucket_300' => $this->getBucketData('bucket_300', $bucketDetails),
            'bucket_330' => $this->getBucketData('bucket_330', $bucketDetails),
            'bucket_360' => $this->getBucketData('bucket_360', $bucketDetails),
        ];
        if(CompanyService::is24BucketCompany($this->company_external_id)){
            $columnBuckets24  = [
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
                'bucket_690' => $this->getBucketData('bucket_690', $bucketDetails)
            ];
            $buckets = array_merge($buckets, $columnBuckets24);
        }
        $response = [
            'id' =>  $this->task_id,
            'name' => $this->task_name,
            'description' => $this->task_description,
            'association' => $this->task_association,
            'association_label' => $this->task_association_label,
            'bucket_name' => $this->task_bucket_name,
            'status_code' => $this->task_status,
            'due_date' => Carbon::parse($this->task_due_date)->format('m/d/y'),
            'create_date' => ($this->task_create_date ? Carbon::parse($this->task_create_date)->format('D m/d/Y h:i:sa') : $this->task_create_date),
            'order' => $this->task_order,
            'creator_id' => $this->task_user_id,
            'badge' => $this->prepareBadgeData(json_decode($this->task_badge, true)),
            'task_staff_id' => $this->task_staff_id ? (int) $this->task_staff_id : null,
            'balance_color' => $this->getBucketData('total', $bucketDetails)['color'] ?? null,
            'balance_color_label' => $this->getBucketData('total', $bucketDetails)['color_label'] ?? null,
            'creator' => [
                'id' => $this->first_log_user ? $this->first_log_user->id : $this->creator_id,
                'first_name' => $this->first_log_user ? $this->first_log_user->first_name : $this->creator_first_name,
                'last_name' => $this->first_log_user ? $this->first_log_user->last_name : $this->creator_last_name,
                'deleted_at' => $this->first_log_user ? $this->first_log_user->deleted_at : $this->creator_deleted_at,
            ],
            'owner' => $this->owner_id ? [
                'id' => $this->owner_id,
                'first_name' => $this->owner_first_name,
                'last_name' => $this->owner_last_name,
                'deleted_at' => $this->owner_deleted_at,
            ] : [],
            'workflow' => $this->workflow_id ? [
                'id' => $this->workflow_id,
                'name' => $this->workflow_name,
                'description' => $this->workflow_description,
                'color' => $this->workflow_color,
                'template_id' => $this->workflow_template_id,
                //TODO write count in Workflow table
                "tasks" => $this->total_workflows,
            ] : [],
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
                'birth_date' =>  $this->formatDate($this->resident_birth_date),
                'discharged_date' =>  $this->formatDate($this->resident_discharged_date),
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
                    "editor_id" =>  $this->resident_info_editor_id,
                    "created_at" => $this->resident_info_created_at,
                    "updated_at" => $this->resident_info_updated_at,
                ]) : null,
            ],
            'balance' => $this->balance_deleted_at == null ? [
                'id' => $this->balance_id,
                'deleted_at' => $this->balance_deleted_at,
                'total' => $this->balance_total,
                'current' => $this->getBucketData('current', $bucketDetails),

                'insurance_co' => $this->balances_insurance_co,
                'policy_number' => $this->balances_policy_number,
                'badge' => $this->balance_deleted_at == null
                    ? $this->prepareBalanceBadgeData(
                        [$this->balance_count_emr_notes,
                            $this->balance_count_notes,
                            $this->balance_count_task_notes],
                        json_decode($this->balance_count_users_watched_notes, true)
                    )
                    : [
                        'total' => 0,
                        'new'   => 0
                    ],
                'payer' => [
                    'id' => $this->payer_id,
                    'desc' => $this->payer_desc,
                    'code' => $this->payer_code,
                    'code2' => $this->payer_code2,
                    'type'  => $this->payer_types_name,
                ],
                'balanceNotes' => $this->balanceNotes
            ] : [],
            'notes' => $this->notes,
        ];

        $response['balance'] = $this->balance_deleted_at == null ? array_merge($response['balance'], $buckets) : [];

        return $response;
    }

    /**
     * @param $date
     * @param string $format
     * @return string
     */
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
        $color = null;
        $label = null;
        $badge = [
            'total' => 0,
            'new'   => 0,
        ];
        $label_date  = null;
        $color_label = null;

        $countUserWatchedNoteValue = 0;
        $countBucketNotes          = 0;

        if (is_array($bucketDetails) && isset($bucketDetails[$this->balance_id][$bucketName])) {
            $countBucketNotes          = $bucketDetails[$this->balance_id][$bucketName]['count_bucket_notes'] ?? 0;
            $countUserWatchedNoteValue = $bucketDetails[$this->balance_id][$bucketName]['count_users_watched_notes'] ?? 0;
        }

        $zeroOrCredit = $this->settings->where('code', 6)->where('state', 1)->first();
        $sharpZero    = $this->settings->where('code', 7)->where('state', 1)->first();

        if ($zeroOrCredit && $this->{'balance_' . $bucketName} <= 0) {
            $countUserWatchedNote = [auth()->id() => [
                'Bucket Notes' => [
                    'count' => $countBucketNotes,
                ],
            ]];
        } elseif ($sharpZero && $this->{'balance_' . $bucketName} <= 0) {
            $countUserWatchedNote = [auth()->id() => [
                'Bucket Notes' => [
                    'count' => $countBucketNotes,
                ],
            ]];
        } else {
            $countUserWatchedNote = $countUserWatchedNoteValue;
        }

        $bucketNote = $this->bucketNotes[$this->balance_id][$bucketName] ?? [];
        if (isset($bucketDetails[$this->balance_id][$bucketName])) {
            $color = $bucketDetails[$this->balance_id][$bucketName]['color'];
            $label = $bucketDetails[$this->balance_id][$bucketName]['label'];
            $badge = $bucketDetails
            ? $this->prepareBalanceBadgeData([$countBucketNotes], $countUserWatchedNote)
            : $this->prepareBalanceBadgeData([], 0);
            $color_label = App('App\ARP\Bucket\Services\BucketService')->getBucketDetailByBucketName($bucketDetails[$this->balance_id], $bucketName);
        }
        if ($bucketName == 'total') {
            return [
                'color'       => $color ? $color : null,
                'color_label' => $color_label ? $color_label : null,
            ];
        }
        return [
            'balance'       => $this->{'balance_' . $bucketName},
            'color'         => $color,
            'badge'         => $badge,
            'bucketNote'    => $bucketNote ?? [],
            'color_label'   => $color_label,
            'bucketDetails' => $bucketDetails,
        ];
    }
    private function getBucketNotes($balanceId)
    {
        $output       = [];
        $notesBuckets = BucketNotes::select([
            'bucket_notes.id',
            'bucket_notes.balance_id',
            'bucket_notes.bucket_name_current',
            'bucket_notes.note',
            'bucket_notes.created_at as created_date',
            'users.first_name',
            'users.last_name',
        ])
            ->where('balance_id', $balanceId)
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
                $outputGrouped[$balanceId][$item['bucket_name_current']][] = $item;
            }
        }
        return $outputGrouped;
    }
}
