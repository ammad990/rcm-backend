<?php

namespace App\ARP\Note\Repositories;

use App\Models\NoteEMR;
use App\Models\Company;
use App\ARP\DbRepository;
use App\Models\DataRelayNotes;
use App\Models\Resident;
use App\ARP\Company\Services\CompanyService;

class DbNoteEMRRepository extends DbRepository implements NoteEMRRepository
{
    /** @var  Role $model */
    protected $model;

    /**
     * DbNoteEMRRepository constructor.
     * @param NoteEMR $model
     */
    public function __construct(NoteEMR $model)
    {
        parent::__construct($model);
    }

    public function searchBy($residentId, $balanceId = false, $search = false){

        if (CompanyService::isDataRelayCompany(Company::companyId()->external_id)) {
            return $this->dataRelayNotes($residentId, $balanceId, $search);
        }
            $notes = $this->model::where('resident_id', $residentId)
                ->where(function($notes) use ($balanceId) {
                    !$balanceId ? :
                    $notes->whereNull('balance_id')
                        ->orWhere('balance_id', $balanceId);
                })
                ->where(function($notes) use ($search) {
                    !$search ? :
                        $notes->where('note', 'like', '%'.$search.'%')
                            ->orWhere('created_by', 'like', '%'.$search.'%')
                            ->orWhere('type', 'like', '%'.$search.'%');
                })
                ->distinct();
            return $notes;
        }
        /*
        *Use to get EMR NOTES from PCC DataRelay
        *param $residentId
        *param $balanceId
        *param $search
        */
        public function dataRelayNotes($residentId, $balanceId = false, $search = false){
            
            $notes = DataRelayNotes::select('id', 'notes as note', 'activity_created_by as created_by', 'activity_date as date', 'activity_type as type', 'balance_id', 'resident_id',
                \DB::raw("CASE WHEN deleted = 'N' THEN null ELSE 1 END as isDeleted")
            )
            ->where('resident_id', $residentId);
            if ($balanceId) {
                $notes->where(function($query) use ($balanceId) {
                $query->whereNull('balance_id')
                  ->orWhere('balance_id', $balanceId);
                });
            }
            if ($search) {
                $searchParam = "%{$search}%";
                $notes->where(function($query) use ($searchParam) {
                $query->where('notes', 'like', $searchParam)
                  ->orWhere('activity_created_by', 'like', $searchParam)
                  ->orWhere('activity_type', 'like', $searchParam);
                });
            }
        $notes->distinct();
        return $notes;
        }
    }
