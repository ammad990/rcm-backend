<?php

namespace App\Models;

use App\Casts\Json;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    const AR_AGING_REPORT_CODE = 1;
    const ACTION_SUMMARY_REPORT_CODE = 2;
    const DETAILED_CENSUS_REPORT_CODE = 3;
    const OPTIMA_THERAPY_REPORT_CODE = 4;
    const PAYER_SETUP_INFORMATION_REPORT_CODE = 5;
    const RESIDENT_INSURANCE_SETUP_REPORT_CODE = 6;
    const DETAILED_CENSUS_NEW_REPORT_CODE = 7;
    const AR_BY_PAYER_CATEGORY_AND_PAYER_REPORT_CODE = 8;
    const APPOINTMENT_ANALYSIS_REPORT_CODE = 9;
    const FACILITY_ADDRESS_REPORT_CODE = 10;
    const ELIGIBILITY_TRANSACTION_HISTORY_REPORT_CODE = 11;
    const AR_AGING_KLEIN_REPORT_CODE = 12;
    const AR_AGING_HEALTHPAC_REPORT_CODE = 13;
    const CENTRAL_REACH_RECEIVABLES_WITH_DEFAULT_BUCKETS_REPORT_CODE = 14;
    const CENTRAL_REACH_CONTACTS_REPORT_CODE = 15;
    const CENTRAL_REACH_RECEIVABLES_WITH_BUCKETS_BY_DATE_OF_SERVICES_CODE = 16;
    const KLEIN_CENSUS_REPORT_CODE = 17;
    const CENTRAL_REACH_AUTHORIZATION_REPORT_CODE = 18;
    const PCC_UB_CLAIMS_STUCK_IN_TRIALS_CODE = 19;
    const PCC_UB_CLAIMS_IN_EDIT_SUBMIT_CODE = 20;
    const PCC_UB_CLAIMS_NOT_GENERATED_CODE = 21;
    const AR_AGING_24_REPORT_CODE = 22;
    const RESIDENT_LIST_REPORT_CODE = 23;
    const EMR_NOTES_REPORT_CODE = 24;
    const PCC_REPORT_TYPE = 'PCC';
    const CENTRALREACH_REPORT_TYPE = 'CR';
    const KLEIN_REPORT_TYPE = 'DKS';
    const PCC_DATARELAY_REPORT_TYPE = 'DR';
    const CLINICIENT_REPORT_TYPE = 'CC';
    const HEALTHPAC_REPORT_TYPE = 'HP';
    const OPTICALTHERAPY_REPORT_TYPE = 'HCS';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'report_name', 'archive_folder_name', 'site', 'code', 'attached_to', 'columns', 'company_id', 'report_full_name', 'report_type', 'detail'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'columns' => Json::class,
        'attached_to' => Json::class,
        'detail' => Json::class,
    ];

    /**
     *  The companies that belong to the report.
     */
    public function companies()
    {
        return $this->belongsToMany(Company::class);
    }
}
