<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    const FACILITY_ENABLED = 1;
    const FACILITY_DISABLED = 0;
    const LEGACY_CODES         = [40, 78, 16, 66, 68, 70, 21, 75, 67, 492, 74, 20, 162, 86];
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'code', 'npi', 'tax_id', 'company_id', 'enabled', 'address','city','state','zip', 'phone'
    ];

    /**
     * The users that belong to the facility.
     */
    public function users()
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }

    /**
     * The positions that belong to the facility.
     */
    public function positions()
    {
        return $this->belongsToMany(Position::class, 'facility_user')->withTimestamps();
    }

    /**
     * Get the company that owns the facility.
     */
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Get the residents for the company.
     */
    public function residents()
    {
        return $this->hasMany(Resident::class);
    }
    /**
     * The Workflows that belong to the facility.
     */
    public function workflows()
    {
        return $this->hasMany(Workflow::class);
    }
}
