<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Database\Eloquent\SoftDeletes;

class Resident extends Model
{
    use SoftDeletes;
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'resident_id', 'facility_id', 'facility_code_resident_id', 'company_id',
        'first_name', 'last_name', 'middle_name', 'birth_date',
        'discharged_date', 'discharged_status', 'admit',
        'contact_number', 'contact_first_name', 'contact_last_name',
        'medicaid_id', 'medicare_beneficiary_id'
    ];

    /**
     * @param $value
     * @return bool|string
     */
    public function getBirthDateAttribute($value)
    {
        return $value ? Carbon::parse($value)->format('m/d/Y') : $value;
    }

    /**
     * @param $value
     * @return bool|string
     */
    public function getDischargedDateAttribute($value)
    {
        return $value ? Carbon::parse($value)->format('m/d/y') : $value;
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function residentInfo()
    {
        return $this->hasOne(ResidentInfo::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Get the facility that owns the resident.
     */
    public function facility()
    {
        return $this->belongsTo(Facility::class);
    }

    /**
     * Get the balances for the resident.
     */
    public function balances()
    {
        return $this->hasMany(Balance::class);
    }

    /**
     * Get all the workflows related with resident and/or resident's balances.
     */
    public function workflows()
    {
        return $this->hasMany(Workflow::class);
    }

    /**
     * Get all the workflows related only with resident, not with resident's balances.
     */
    public function workflowsSelf()
    {
        return $this->hasMany(Workflow::class)->where('balance_id', NULL);
    }

    /**
     * Get the notes for the resident.
     */
    public function notes()
    {
        return $this->morphMany(Note::class, 'notable');
    }

    /**
     * Get the notes related with resident and/or resident's balances.
     */
    public function notesEMR()
    {
        return $this->hasMany(NoteEMR::class)->orderBy('date', 'desc');
    }

    /**
     * Get the notes related only with resident, not with resident's balances.
     */
    public function notesEMRSelf()
    {
        return $this->hasMany(NoteEMR::class)->where('balance_id', NULL)->orderBy('date', 'desc');
    }

    public function bucketNotes()
    {
        return $this->hasManyThrough(BucketNotes::class, Balance::class)->withTrashedParents();
    }
    /**
     * @return HasManyThrough
     */
    public function bucketColorLogs(): HasManyThrough
    {
        return $this->hasManyThrough(ColorLabelChangeLog::class, Balance::class, 'resident_id', 'log_type_id', 'id', 'id')
            ->where('log_type_type', 'App\Models\Balance');
    }
}
