<?php

namespace App\ARP\Note\Repositories;

use App\Models\Note;

use App\ARP\DbRepository;

use Illuminate\Support\Facades\DB;

class DbNoteRepository extends DbRepository implements NoteRepository
{
    /** @var  Role $model */
    protected $model;

    /**
     * DbNoteRepository constructor.
     * @param Note $model
     */
    public function __construct(Note $model)
    {
        parent::__construct($model);
    }

    /**
     * @param null $residentId
     * @param null $balanceId
     * @param null $workflwId
     * @param null $taskId
     * @param bool $onlyByResident
     * @param null $search
     * @return \Illuminate\Support\Collection
     */
    public function tasksNotes($residentId = null, $balanceId = null, $workflwId = null, $taskId = null, $onlyByResident = false, $search = null)
    {
        $query = DB::table('tasks')
            ->select('tasks.id as task_id',
                'tasks.name as task_name',
                'tasks.state as task_state',
                'tasks.workflow_id as task_workflow_id',
                'tasks.balance_id as task_balance_id',
                'notes.id',
                'notes.user_id',
                'notes.message',
                'notes.created_at',
                'notes.updated_at',
                'notes.deleted_at',
                'users.first_name',
                'users.last_name',
                'notes.task_id as note_task_id',
            )
            ->join('notes', 'tasks.id', '=', 'notes.notable_id')
            ->join('users', 'users.id', '=', 'notes.user_id');

        $query->where('notes.notable_type', 'App\Models\Task');
        !$residentId ? : $query->where('tasks.resident_id', $residentId);
        !$balanceId ? : $query->where('tasks.balance_id', $balanceId);
        !$workflwId ? : $query->where('tasks.workflow_id', $workflwId);
        !$taskId ? : $query->where('tasks.id', $taskId);
        !$onlyByResident ? : $query->where('tasks.balance_id', null);

        !$search ?: $query->where(function($query) use ($search) {
            $query->where('tasks.name', 'LIKE', '%' . $search . '%')
                ->orWhere('notes.message', 'LIKE', '%' . $search . '%')
                ->orWhere(DB::raw("CONCAT(users.first_name,' ', users.last_name)"), 'LIKE', '%' . $search . '%');
        });
        return $query->distinct('notes.id')->whereNull('notes.deleted_at')->get();
    }

    /**
     * @param array $modelIds
     * @param null $modelName
     * @param null $search
     * @return \Illuminate\Support\Collection
     */
    public function notesByModel($modelIds = [], $modelName = null, $search = null)
    {
        $query = DB::table('notes')
            ->select('notes.id',
                'notes.user_id',
                'notes.message',
                'notes.created_at',
                'notes.updated_at',
                'notes.deleted_at',
                'users.first_name',
                'users.last_name',
                'notes.task_id',
            )
            ->join('users', 'users.id', '=', 'notes.user_id')
            ->where('notes.notable_type', "App\\Models\\$modelName")
            ->whereIn('notes.notable_id', $modelIds)
            ->whereNull('notes.deleted_at');

        !$search ?: $query->where(function($query) use ($search) {
            $query->where('notes.message', 'LIKE', '%' . $search . '%')
                ->orWhere(DB::raw("CONCAT(users.first_name,' ', users.last_name)"), 'LIKE', '%' . $search . '%');
        });
        return $query->distinct('notes.id')->get();
    }

    /**
     * @param array $balancesId
     * @param null $search
     * @return \Illuminate\Support\Collection
     */
    public function notesByBalances($balancesId = [], $search = null)
    {
        $query = DB::table('notes')
            ->select('notes.id',
                'notes.user_id',
                'notes.message',
                'notes.created_at',
                'notes.updated_at',
                'notes.deleted_at',
                'users.first_name',
                'users.last_name',
                'payers.id as payer_id',
                'payers.desc as payer_desc',
                'balances.total as balance_total',
                'notes.task_id',
            )
            ->join('users', 'users.id', '=', 'notes.user_id')
            ->join('balances', 'notes.notable_id', '=', 'balances.id')
            ->join('payers', 'balances.payer_id', '=', 'payers.id')
            ->where('notes.notable_type', "App\Models\Balance")
            ->whereIn('notes.notable_id', $balancesId)
            ->whereNull('notes.deleted_at');

        !$search ?: $query->where(function($query) use ($search) {
            $query->where('notes.message', 'LIKE', '%' . $search . '%')
                ->orWhere(DB::raw("CONCAT(users.first_name,' ', users.last_name)"), 'LIKE', '%' . $search . '%');
        });
        return $query->distinct('notes.id')->get();
    }

    /**
     * @param array $balancesId
     * @param null $search
     * @return \Illuminate\Support\Collection
     */
    public function notesByResidents($balancesId = [], $search = null)
    {
        $query = DB::table('notes')
            ->select('notes.id',
                'notes.user_id',
                'notes.message',
                'notes.created_at',
                'notes.updated_at',
                'notes.deleted_at',
                'notes.notable_id',
                'users.first_name',
                'users.last_name',
                'residents.first_name as resident_first_name',
                'residents.last_name as resident_last_name',
                'notes.task_id',
                DB::raw("NULL as note_type"),
            )
            ->join('users', 'users.id', '=', 'notes.user_id')
            ->join('residents', 'notes.notable_id', '=', 'residents.id')
            ->where('notes.notable_type', "App\Models\Resident")
            ->whereIn('notes.notable_id', $balancesId)
            ->whereNull('notes.deleted_at');

        !$search ? : $query->where(function($query) use ($search) {
            $query->where('notes.message', 'LIKE', '%' . $search . '%')
                ->orWhere(DB::raw("CONCAT(users.first_name,' ', users.last_name)"), 'LIKE', '%' . $search . '%');
        });

        $generalNotes = $this->combineGeneralNotes($balancesId, $search);
        $query->unionAll($generalNotes);
        return $query->distinct('notes.id')->get();
    }
    /**
     * Introduced new table as general_notes to pull all patients EMR Notes
     * Combining patient notes from AR DB and General Notes DB
     * Ticket Reference AW-4317
     * @param array $balancesId
     * @param null $search
     * @return \Illuminate\Support\Collection
     */
    public function combineGeneralNotes($balancesId = [], $search = null) {
        $generalNotes = DB::table('general_notes as gn')
            ->select(
                'gn.id',
                 DB::raw("0 as user_id"),
                'gn.noteText as message',
                'gn.effectiveDate as created_at',
                'gn.revisedDate as updated_at',
                'gn.deleted_at',
                'residents.id as notable_id',
                'gn.revisedBy as first_name',
                 DB::raw("NULL as last_name"),
                'gn.firstName as resident_first_name',
                'gn.lastName as resident_last_name',
                 DB::raw("NULL as task_id"),
                'gn.noteType as note_type'
            )
            // Join to residents using concatenated facility_code + resident_code
            ->join('residents', function($join) {
                $join->on(DB::raw("CONCAT(gn.facility_code, '_', gn.code)"), '=', 'residents.facility_code_resident_id');
            })
            ->join('companies', 'residents.company_id', '=', 'companies.id')
            ->whereColumn('gn.company_id', '=', 'companies.external_id')
            ->whereIn('residents.id', $balancesId)
            ->whereNull('gn.deleted_at');

        if ($search) {
            $generalNotes->where(function ($query) use ($search) {
                $query->where('gn.noteText', 'LIKE', '%' . $search . '%')
                      ->orWhere('gn.revisedBy', 'LIKE', '%' . $search . '%');
            });
        }

        return $generalNotes;
    }

}
