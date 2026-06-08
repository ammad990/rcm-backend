<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\ARP\Company\Services\CompanyService;
use App\ARP\Note\Services\NoteService;
use Illuminate\Support\Facades\DB;

class Balance extends Model
{
    const BUCKET12LIST = [30, 60, 90, 120, 150, 180, 210, 240, 270, 300, 330, 360];
    const BUCKET24LIST = [30, 60, 90, 120, 150, 180, 210, 240, 270, 300, 330, 360, 390, 420, 450, 480, 510, 540, 570, 600, 630, 660, 690];

    use SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'company_id',
        'resident_id',
        'facility_id',
        'payer_id',
        'total',
        'current',
        'bucket_30',
        'bucket_60',
        'bucket_90',
        'bucket_120',
        'bucket_150',
        'bucket_180',
        'bucket_210',
        'bucket_240',
        'bucket_270',
        'bucket_300',
        'bucket_330',
        'bucket_360',
        'bucket_390',
        'bucket_420',
        'bucket_450',
        'bucket_480',
        'bucket_510',
        'bucket_540',
        'bucket_570',
        'bucket_600',
        'bucket_630',
        'bucket_660',
        'bucket_690',
        'insurance_co',
        'policy_number',
        'deleted_at',
        'count_emr_notes',
        'deleted_at',
        'insurance_company_id'
    ];

    public static $orderable = [
        'total',
        'current',
        'bucket_30',
        'bucket_60',
        'bucket_90',
        'bucket_120',
        'bucket_150',
        'bucket_180',
        'bucket_210',
        'bucket_240',
        'bucket_270',
        'bucket_300',
        'bucket_330',
        'bucket_360',
        'bucket_390',
        'bucket_420',
        'bucket_450',
        'bucket_480',
        'bucket_510',
        'bucket_540',
        'bucket_570',
        'bucket_600',
        'bucket_630',
        'bucket_660',
        'bucket_690',
        'residents.last_name',
        'residents.first_name',
        'residents.resident_id',
        'residents.discharged_date',
        'residents.admit',
        'facility_id',
        'payers.desc',
        'payer_types.name',
        'facilities.name',
        'insurance_co',
        'bucket_subTotal'
    ];

    /**
     * Get the company that owns the balance.
     */
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Get the resident that owns the balance.
     */
    public function resident()
    {
        return $this->belongsTo(Resident::class);
    }

    /**
     * Get the payer that owns the balance.
     */
    public function payer()
    {
        return $this->belongsTo(Payer::class);
    }

    /**
     * Get the workflows for the balance.
     */
    public function workflows()
    {
        return $this->hasMany(Workflow::class);
    }

    /**
     * Get the notes for the balance.
     */
    public function notes()
    {
        return $this->morphMany(Note::class, 'notable')->with('user');
    }

    /**
     * Get the notes for the balance.
     */
    public function notesEMR()
    {
        return $this->hasMany(NoteEMR::class)->orderBy('date', 'desc');
    }
    /**
     * Get the notes for the balance for PCC DataRelay.
     */
    public function getDataRelayNotes()
    {
        return $this->hasMany(DataRelayNotes::class)->orderBy('activity_date', 'desc');
    }

    /**
     * Get the notes for the resident of balance.
     */
    public function notesEMRByResident()
    {
        return $this->hasManyThrough(NoteEMR::class, Resident::class, 'id', 'resident_id', 'resident_id')->whereNull('balance_id')->orderBy('date', 'desc');
    }

    /**
     * Get the notes for the resident of balance.
     */
    public function notesEMRByBalance()
    {
        return $this->hasMany(NoteEMR::class)->orderBy('date', 'desc');
    }

    /**
     * Get the tasks for the balance.
     */
    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function notesByTasks()
    {
        return $this->hasManyThrough(Note::class, Task::class, 'balance_id', 'notable_id', 'id', 'id');
    }

    /**
     * Get the badge associated with the balance.
     */
    public function badges()
    {
        return $this->hasOne(BalanceBadges::class);
    }

    /**
     * Get the notes for the balance by buckets.
     */
    public function bucketNotes()
    {
        return $this->hasMany(BucketNotes::class)->with('user');
    }

    /**
     * Get the buckets detail for the balance.
     */
    public function bucketDetails()
    {
        return $this->hasMany(BucketDetail::class);
    }

    /**
     * @return MorphMany
     */
    public function colorLogs(): MorphMany
    {
        return $this->morphMany(ColorLabelChangeLog::class, 'log_type');
    }
    /**
     * Get the workflow bucket for the balance.
     */
    public function WorkflowBucket()
    {
        return $this->hasMany(WorkflowBucket::class);
    }

    public function attachFiles()
    {
        return $this->morphMany(AttachFile::class, 'notable');
    }

    public function getAllNotes($returnUnformattedDate = false, $company = null)
    {
        $externalId = $company ? $company->external_id : Company::companyId()->external_id;
        $dataRelayNotes = CompanyService::isDataRelayCompany($externalId);
        $noteService = app('App\ARP\Note\Services\NoteService');
        $balanceId = $this->id;
        $query = DB::table('tasks')
            ->select(
                'notes.id',
                'notes.message',
                'notes.notable_type',
                'notes.created_at',
                'users.first_name',
                'users.last_name'
            )
            ->join('notes', 'tasks.id', '=', 'notes.notable_id')
            ->join('users', 'users.id', '=', 'notes.user_id')
            ->whereNull('notes.deleted_at')
            ->where('notes.notable_type', 'App\Models\Task')->distinct('notes.id');
        !$balanceId ?: $query->where('tasks.balance_id', $this->id);

        $notesByResidents = DB::table('notes')
            ->select(
                'notes.id',
                'notes.message',
                'notes.notable_type',
                'notes.created_at',
                'users.first_name',
                'users.last_name'
            )
            ->join('users', 'users.id', '=', 'notes.user_id')
            ->join('residents', 'notes.notable_id', '=', 'residents.id')
            ->where('notes.notable_type', "App\Models\Resident")
            ->whereNull('notes.deleted_at')
            ->whereIn('notes.notable_id', [$this->resident_id])->distinct('notes.id');


        $notesByBalances = DB::table('notes')
            ->select(
                'notes.id',
                'notes.message',
                'notes.notable_type',
                'notes.created_at',
                'users.first_name',
                'users.last_name'
            )
            ->join('users', 'users.id', '=', 'notes.user_id')
            ->join('balances', 'notes.notable_id', '=', 'balances.id')
            ->where('notes.notable_type', "App\Models\Balance")
            ->whereNull('notes.deleted_at')
            ->whereIn('notes.notable_id', [$this->id])->distinct('notes.id');
        if ($dataRelayNotes) {
            $columns = [
                'id',
                'notes as note',
                'activity_type as type',
                'activity_date as created_at',
                'activity_created_by as first_name',
                DB::raw('"" as last_name')
            ];
            $noteEMR = $noteService->getEMRNotes($columns, [$this->resident_id], [$balanceId]);
        } else {
            $noteEMR = NoteEMR::select(
                'notes_emr.id',
                'notes_emr.note',
                'notes_emr.type',
                'notes_emr.date as created_at',
                'notes_emr.created_by as first_name',
                DB::raw('" " as last_name')
            )
                ->where('resident_id', $this->resident_id)
                ->where(function ($notes) use ($balanceId, $externalId) {
                    !$balanceId ?:
                        $notes->whereNull('balance_id')
                        ->orWhere('balance_id', $balanceId);
                    if ($externalId === 36) {
                        $notes->where('data_source', NoteEMR::DATASOURCE);
                    }
                })->distinct('notes_emr.id');
        }

        $allData = $query->union($notesByResidents)->union($notesByBalances)->union($noteEMR)->orderBy('created_at', 'desc')->get();

        return $allData->map(function ($note) use ($returnUnformattedDate) {
            if ($returnUnformattedDate) {
                $noteDate = Carbon::parse($note->created_at);
            } else {
                $noteDate = $this->formatDate($note->created_at);
            }
            return [
                'id' => $note->id,
                'text' => $note->message ?? $note->note ?? '',
                'type' => property_exists($note, 'notable_type') ? $note->notable_type : $note->type,
                'date' => Carbon::parse($note->created_at)->format('M d Y'),
                'created_at' => $noteDate,
                'noteOwner' => $note->first_name . ' ' . $note->last_name,
                'created_at_iso' => Carbon::parse($note->created_at)
            ];
        })->toArray();
    }

    private function formatDate($date)
    {
        return $date ? Carbon::parse($date)->format('D m/d/Y h:i:sa') : $date;
    }

    public function facility()
    {
        return $this->belongsTo(Facility::class);
    }
}
