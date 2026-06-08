<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Position extends Model
{
    const POSITION_BOM = 'BOM';
    const POSITION_BILLER = 'Biller';
    const POSITION_ADMINISTRATOR_NHA = 'Administrator (NHA)';
    const POSITION_ADMISSIONS = 'Admissions';
    const POSITION_COLLECTOR = 'Collector';
    const POSITION_WORK_COMP_SPECIALIST = 'Work Comp Specialist';
    const POSITION_LITIGATION_CLAIMS_SPECIALIST = 'Litigation Claims Specialist';
    const POSITION_BENEFITS_SPECIALIST = 'Benefits Specialist';
    const POSITION_PATIENT_AR_SPECIALIST = 'Patient AR Specialist';
    const POSITION_AUTHORIZATION_SPECIALIST = 'Authorization Specialist';
    const POSITION_AR_SPECIALIST = 'AR Specialist';
    const POSITION_MCO_BILLER = 'MCO Biller';
    const POSITION_MCR_BILLER = 'MCR Biller';
    const POSITION_CASE_MANAGER = 'Case Manager';
    const POSITION_MEDICAID_LIAISON = 'Medicaid Liaison';
    const POSITION_ADBOM = 'ADBOM';
    const POSITION_VENT_MANAGER = 'Vent Manager';
    const POSITION_MCD_SPECIALIST = 'MCD Specialist';
    const POSITION_CLINICAL_DIRECTOR = 'Clinical Director';
    const POSITION_DIR_OF_CLINICAL_STAFF_DEVELOPMENT = 'Dir. of Clinical Staff Development';
    const POSITION_INTAKE_COORDINATOR = 'Intake Coordinator';
    const POSITION_RECRUITER = 'Recruiter';
    const POSITION_SCHEDULER = 'Scheduler';
    const POSITION_QUALITY_ASSURANCE = 'Quality Assurance';
    const POSITION_AUTHORIZATION_DEPARTMENT = 'Authorization Department';
    const POSITION_DIRECTOR_OF_QA = 'Director of Q.A.';
    const POSITION_LIMPH = 'LIMPH';
    const POSITION_INTAKE_AUTHORIZATION = 'Intake Authorization';
    const POSITION_MEDICAID_SPECIALIST = 'Medicaid Specialist';
    const POSITION_PAYROLL = 'Payroll';
    const POSITION_ASSISTANT_CLINICAL_STAFF_DEVELOPMENT = 'Assistant Dir. of Clinical Staff Development';
    const POSITION_MCR_HMO_BILLER = 'MCR/HMO Biller';
    const POSITION_TRACKER = 'Tracker';
    const POSITION_TIER1_BILLER = 'Biller Tier 1';
    const POSITION_TIER2_BILLER = 'Biller Tier 2';
    const POSITION_TIER1_BILLER_TEAM_LEAD = 'Biller Tier 1 Team Lead';
    const POSITION_ADMISSIONS_DIRECTOR = 'Admissions Director';
    const POSITION_AR_MANAGER = 'AR Manager';
    const POSITION_AR_SPECIALIST_TIER1 = 'AR Specialist Tier 1';
    const POSITION_AR_SPECIALIST_TIER2 = 'AR Specialist Tier 2';
    const POSITION_STATE_DIRECTOR = 'State Director';
    const POSITION_CREDENTIALING = 'Credentialing';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'one_per_facility',
        'required_per_facility'
    ];

    /**
     * The users that belong to the position.
     */
    public function users()
    {
        return $this->belongsToMany(User::class, 'facility_user')->withTimestamps()->withPivot('facility_id');
    }

    /**
     * Get the role that owns the position.
     */
    public function role()
    {
        return $this->belongsToMany(Role::class)->withTimestamps();
    }
}
