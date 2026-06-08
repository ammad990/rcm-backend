<?php

namespace Database\Seeders;

use App\Models\WorkflowReports;
use App\Models\Report;
use Illuminate\Database\Seeder;
use Symfony\Component\Console\Output\ConsoleOutput;
use Illuminate\Support\Arr;

class WorkflowReportsSeed extends Seeder
{
    /**
     * @var array[]
     *
     * code - the unique number for the column 'code' Workflow Reports table
     * report type - the type of report to check if its for EMR or Databae values
     * columns - the columns mapping of report for display in the Front end
     */
    private $reports = [
        [
            'code' => Report::AR_AGING_REPORT_CODE,
            'report_type' => 'EMR',
            'columns' => [
                    [
                        'title' => 'Facility Name',
                        'value' => 'Facility Name',
                        'id' => 'facility_name',
                        'type' => 'text'
                    ],[
                        'title' => 'Facility Code',
                        'value' => 'Facility Code',
                        'id' => 'facility_code',
                        'type' => 'text'
                    ],[
                        'title' => 'Contact Last Name',
                        'value' => 'Contact Last Name',
                        'id' => 'contact_last_name',
                        'type' => 'text'
                    ],[
                        'title' => 'Contact First Name',
                        'value' => 'Contact First Name',
                        'id' => 'contact_first_name',
                        'type' => 'text'
                    ],[
                        'title' => 'Contact Number',
                        'value' => 'Contact Number',
                        'id' => 'contact_number',
                        'type' => 'text'
                    ],[
                        'title' => 'Client Last Name',
                        'value' => 'Client Last Name',
                        'id' => 'client_last_name',
                        'type' => 'text'
                    ],[
                        'title' => 'Client First Name',
                        'value' => 'Client First Name',
                        'id' => 'client_first_name',
                        'type' => 'text'
                    ],[
                        'title' => 'Client Middle Name',
                        'value' => 'Client Middle Name',
                        'id' => 'client_middle_name',
                        'type' => 'text'
                    ],[
                        'title' => 'Client ID',
                        'value' => 'Client ID',
                        'id' => 'client_id',
                        'type' => 'text'
                    ],[
                        'title' => 'Date of Birth',
                        'value' => 'Date of Birth',
                        'id' => 'dob',
                        'type' => 'date'
                    ],[
                        'title' => 'Discharge Date',
                        'value' => 'Discharge Date',
                        'id' => 'discharge_date',
                        'type' => 'date'
                    ],[
                        'title' => 'Payer Code',
                        'value' => 'Payer Code',
                        'id' => 'payer_code',
                        'type' => 'text'
                    ],[
                        'title' => 'Payer Code2',
                        'value' => 'Payer Code2',
                        'id' => 'payer_code2',
                        'type' => 'text'
                    ],[
                        'title' => 'Payer Desc',
                        'value' => 'Payer Desc',
                        'id' => 'payer_desc',
                        'type' => 'text'
                    ],[
                        'title' => 'Payer Type',
                        'value' => 'Payer Type',
                        'id' => 'payer_type',
                        'type' => 'text'
                    ],[
                        'title' => 'Payer Account',
                        'value' => 'Payer Account',
                        'id' => 'payer_account',
                        'type' => 'text'
                    ],[
                        'title' => 'Insurance Co',
                        'value' => 'Insurance Co',
                        'id' => 'insurance_co',
                        'type' => 'text'
                    ],[
                        'title' => 'Policy Number',
                        'value' => 'Policy Number',
                        'id' => 'policy_number',
                        'type' => 'text'
                    ],[
                        'title' => 'As Of Date',
                        'value' => 'As Of Date',
                        'id' => 'as_of_date',
                        'type' => 'date'
                    ],[
                        'title' => 'Total',
                        'value' => 'Total',
                        'id' => 'total',
                        'type' => 'number'
                    ],[
                        'title' => 'Future Cash',
                        'value' => 'Future Cash',
                        'id' => 'future_cash',
                        'type' => 'number'
                    ],[
                        'title' => 'Current',
                        'value' => 'Current',
                        'id' => 'current',
                        'type' => 'number'
                    ],[
                        'title' => 'Bucket 30',
                        'value' => '30',
                        'id' => 'bucket_30',
                        'type' => 'number'
                    ],[
                        'title' => 'Bucket 60',
                        'value' => '60',
                        'id' => 'bucket_60',
                        'type' => 'number'
                    ],[
                        'title' => 'Bucket 90',
                        'value' => '90',
                        'id' => 'bucket_90',
                        'type' => 'number'
                    ],[
                        'title' => 'Bucket 120',
                        'value' => '120',
                        'id' => 'bucket_120',
                        'type' => 'number'
                    ],[
                        'title' => 'Bucket 150',
                        'value' => '150',
                        'id' => 'bucket_150',
                        'type' => 'number'
                    ],[
                        'title' => 'Bucket 180',
                        'value' => '180',
                        'id' => 'bucket_180',
                        'type' => 'number'
                    ],[
                        'title' => 'Bucket 210',
                        'value' => '210',
                        'id' => 'bucket_210',
                        'type' => 'number'
                    ],[
                        'title' => 'Bucket 240',
                        'value' => 'Bucket #9',
                        'id' => 'bucket_240',
                        'type' => 'number'
                    ],[
                        'title' => 'Bucket 270',
                        'value' => 'Bucket #10',
                        'id' => 'bucket_230',
                        'type' => 'number'
                    ],[
                        'title' => 'Bucket 300',
                        'value' => 'Bucket #11',
                        'id' => 'bucket_300',
                        'type' => 'number'
                    ],[
                        'title' => 'Bucket 330',
                        'value' => 'Bucket #12',
                        'id' => 'bucket_330',
                        'type' => 'number'
                    ],[
                        'title' => 'Bucket 360',
                        'value' => 'Bucket #13',
                        'id' => 'bucket_360',
                        'type' => 'number'
                    ]
                ],
        ],[
            'code' => Report::AR_AGING_24_REPORT_CODE,
            'report_type' => 'EMR',
            'columns' => [
                    [
                        'title' => 'Facility Name',
                        'value' => 'Facility Name',
                        'id' => 'facility_name',
                        'type' => 'text'
                    ],[
                        'title' => 'Facility Code',
                        'value' => 'Facility Code',
                        'id' => 'facility_code',
                        'type' => 'text'
                    ],[
                        'title' => 'Contact Last Name',
                        'value' => 'Contact Last Name',
                        'id' => 'contact_last_name',
                        'type' => 'text'
                    ],[
                        'title' => 'Contact First Name',
                        'value' => 'Contact First Name',
                        'id' => 'contact_first_name',
                        'type' => 'text'
                    ],[
                        'title' => 'Contact Number',
                        'value' => 'Contact Number',
                        'id' => 'contact_number',
                        'type' => 'text'
                    ],[
                        'title' => 'Client Last Name',
                        'value' => 'Client Last Name',
                        'id' => 'client_last_name',
                        'type' => 'text'
                    ],[
                        'title' => 'Client First Name',
                        'value' => 'Client First Name',
                        'id' => 'client_first_name',
                        'type' => 'text'
                    ],[
                        'title' => 'Client Middle Name',
                        'value' => 'Client Middle Name',
                        'id' => 'client_middle_name',
                        'type' => 'text'
                    ],[
                        'title' => 'Client ID',
                        'value' => 'Client ID',
                        'id' => 'client_id',
                        'type' => 'text'
                    ],[
                        'title' => 'Date of Birth',
                        'value' => 'Date of Birth',
                        'id' => 'dob',
                        'type' => 'date'
                    ],[
                        'title' => 'Discharge Date',
                        'value' => 'Discharge Date',
                        'id' => 'discharge_date',
                        'type' => 'date'
                    ],[
                        'title' => 'Payer Code',
                        'value' => 'Payer Code',
                        'id' => 'payer_code',
                        'type' => 'text'
                    ],[
                        'title' => 'Payer Code2',
                        'value' => 'Payer Code2',
                        'id' => 'payer_code2',
                        'type' => 'text'
                    ],[
                        'title' => 'Payer Desc',
                        'value' => 'Payer Desc',
                        'id' => 'payer_desc',
                        'type' => 'text'
                    ],[
                        'title' => 'Payer Type',
                        'value' => 'Payer Type',
                        'id' => 'payer_type',
                        'type' => 'text'
                    ],[
                        'title' => 'Payer Account',
                        'value' => 'Payer Account',
                        'id' => 'payer_account',
                        'type' => 'text'
                    ],[
                        'title' => 'Insurance Co',
                        'value' => 'Insurance Co',
                        'id' => 'insurance_co',
                        'type' => 'text'
                    ],[
                        'title' => 'Policy Number',
                        'value' => 'Policy Number',
                        'id' => 'policy_number',
                        'type' => 'text'
                    ],[
                        'title' => 'As Of Date',
                        'value' => 'As Of Date',
                        'id' => 'as_of_date',
                        'type' => 'date'
                    ],[
                        'title' => 'Total',
                        'value' => 'Total',
                        'id' => 'total',
                        'type' => 'number'
                    ],[
                        'title' => 'Future Cash',
                        'value' => 'Future Cash',
                        'id' => 'future_cash',
                        'type' => 'number'
                    ],[
                        'title' => 'Current',
                        'value' => 'Current',
                        'id' => 'current',
                        'type' => 'number'
                    ],[
                        'title' => 'Bucket 30',
                        'value' => '30',
                        'id' => 'bucket_30',
                        'type' => 'number'
                    ],[
                        'title' => 'Bucket 60',
                        'value' => '60',
                        'id' => 'bucket_60',
                        'type' => 'number'
                    ],[
                        'title' => 'Bucket 90',
                        'value' => '90',
                        'id' => 'bucket_90',
                        'type' => 'number'
                    ],[
                        'title' => 'Bucket 120',
                        'value' => '120',
                        'id' => 'bucket_120',
                        'type' => 'number'
                    ],[
                        'title' => 'Bucket 150',
                        'value' => '150',
                        'id' => 'bucket_150',
                        'type' => 'number'
                    ],[
                        'title' => 'Bucket 180',
                        'value' => '180',
                        'id' => 'bucket_180',
                        'type' => 'number'
                    ],[
                        'title' => 'Bucket 210',
                        'value' => '210',
                        'id' => 'bucket_210',
                        'type' => 'number'
                    ],[
                        'title' => 'Bucket 240',
                        'value' => 'Bucket #9',
                        'id' => 'bucket_240',
                        'type' => 'number'
                    ],[
                        'title' => 'Bucket 270',
                        'value' => 'Bucket #10',
                        'id' => 'bucket_230',
                        'type' => 'number'
                    ],[
                        'title' => 'Bucket 300',
                        'value' => 'Bucket #11',
                        'id' => 'bucket_300',
                        'type' => 'number'
                    ],[
                        'title' => 'Bucket 330',
                        'value' => 'Bucket #12',
                        'id' => 'bucket_330',
                        'type' => 'number'
                    ],[
                        'title' => 'Bucket 360',
                        'value' => 'Bucket #13',
                        'id' => 'bucket_360',
                        'type' => 'number'
                    ],[
                        'title' => 'Bucket 390',
                        'value' => 'Bucket #14',
                        'id' => 'bucket_390',
                        'type' => 'number'
                    ],[
                        'title' => 'Bucket 420',
                        'value' => 'Bucket #15',
                        'id' => 'bucket_420',
                        'type' => 'number'
                    ],[
                        'title' => 'Bucket 450',
                        'value' => 'Bucket #16',
                        'id' => 'bucket_450',
                        'type' => 'number'
                    ],[
                        'title' => 'Bucket 480',
                        'value' => 'Bucket #17',
                        'id' => 'bucket_480',
                        'type' => 'number'
                    ],[
                        'title' => 'Bucket 510',
                        'value' => 'Bucket #18',
                        'id' => 'bucket_510',
                        'type' => 'number'
                    ],[
                        'title' => 'Bucket 540',
                        'value' => 'Bucket #19',
                        'id' => 'bucket_540',
                        'type' => 'number'
                    ],[
                        'title' => 'Bucket 570',
                        'value' => 'Bucket #20',
                        'id' => 'bucket_570',
                        'type' => 'number'
                    ],[
                        'title' => 'Bucket 600',
                        'value' => 'Bucket #21',
                        'id' => 'bucket_600',
                        'type' => 'number'
                    ],[
                        'title' => 'Bucket 630',
                        'value' => 'Bucket #22',
                        'id' => 'bucket_630',
                        'type' => 'number'
                    ],[
                        'title' => 'Bucket 660',
                        'value' => 'Bucket #23',
                        'id' => 'bucket_660',
                        'type' => 'number'
                    ],[
                        'title' => 'Bucket 690',
                        'value' => 'Bucket #24',
                        'id' => 'bucket_690',
                        'type' => 'number'
                    ],
                ],
        ],
        [
            'code' => Report::ACTION_SUMMARY_REPORT_CODE,
            'report_type' => 'EMR',
            'columns' => [
                [
                  "title" => "Facility Code",
                  "value" => "Facility Code",
                  "id" => "facility_code",
                  "type" => "text"
                ],
                [
                  "title" => "Facility Name",
                  "value" => "Facility Name",
                  "id" => "facility_name",
                  "type" => "text"
                ],[
                  "title" => "Resident First Name",
                  "value" => "Resident First Name",
                  "id" => "resident_first_name",
                  "type" => "text"
                ],[
                  "title" => "Resident Last Name",
                  "value" => "Resident Last Name",
                  "type" => "text"
                ],[
                  "title" => "Resident Number",
                  "value" => "Resident Number",
                  "id" => "resident_number",
                  "type" => "number"
                ],[
                  "title" => "Action Code",
                  "value" => "Action Code",
                  "id" => "action_code",
                  "type" => "text"
                ],[
                  "title" => "Action Code Description",
                  "value" => "Action Code Description",
                  "id" => "action_code_description",
                  "type" => "text"
                ],[
                  "title" => "Discharge Status",
                  "value" => "Discharge Status",
                  "id" => "discharge_status",
                  "type" => "text"
                ],[
                  "title" => "Prior Location",
                  "value" => "Prior Location",
                  "id" => "prior_location",
                  "type" => "text"
                ],[
                  "title" => "Location",
                  "value" => "Location",
                  "id" => "location",
                  "type" => "text"
                ],[
                  "title" => "Effective Date",
                  "value" => "Effective Date",
                  "id" => "effective_date",
                  "type" => "date"
                ],[
                  "title" => "Effective Time",
                  "value" => "Effective Time",
                  "id" => "effective_time",
                  "type" => "text"
                ],[
                  "title" => "Prior Payer",
                  "value" => "Prior Payer",
                  "id" => "prior_payer",
                  "type" => "text"
                ],[
                  "title" => "Payer",
                  "value" => "Payer",
                  "id" => "payer",
                  "type" => "text"
                ],[
                  "title" => "Insurance Company",
                  "value" => "Insurance Company",
                  "id" => "insurance_company",
                  "type" => "text"
                ],[
                  "title" => "Insurance Address Line1",
                  "value" => "Insurance Address Line1",
                  "id" => "insurance_address_line1",
                  "type" => "text"
                ],[
                  "title" => "Insurance Address Line2",
                  "value" => "Insurance Address Line2",
                  "id" => "insurance_address_line2",
                  "type" => "text"
                ],[
                  "title" => "Insurance Address City",
                  "value" => "Insurance Address City",
                  "id" => "insurance_address_city",
                  "type" => "text"
                ],[
                  "title" => "Insurance Address County",
                  "value" => "Insurance Address County",
                  "id" => "insurance_address_county",
                  "type" => "text"
                ],[
                  "title" => "Insurance Address State",
                  "value" => "Insurance Address State",
                  "id" => "insurance_address_state",
                  "type" => "text"
                ],[
                  "title" => "Insurance Address Country",
                  "value" => "Insurance Address Country",
                  "id" => "insurance_address_country",
                  "type" => "text"
                ],[
                  "title" => "Insurance Address Zip Code",
                  "value" => "Insurance Address Zip Code",
                  "id" => "insurance_address_zip_code",
                  "type" => "text"
                ],[
                  "title" => "Unit",
                  "value" => "Unit",
                  "id" => "unit",
                  "type" => "text"
                ],[
                  "title" => "Created Date",
                  "value" => "Created Date",
                  "id" => "created_date",
                  "type" => "date"
                ],[
                  "title" => "Created Time",
                  "value" => "Created Time",
                  "id" => "created_time",
                  "type" => "date"
                ],[
                  "title" => "To/From Location",
                  "value" => "To/From Location",
                  "id" => "to_from_location",
                  "type" => "text"
                ],[
                  "title" => "To/From Type",
                  "value" => "To/From Type",
                  "id" => "to_from_type",
                  "type" => "text"
                ],[
                  "title" => "Comments",
                  "value" => "Comments",
                  "id" => "comments",
                  "type" => "text"
                ]
            ]
        ],[
            'code' => Report::DETAILED_CENSUS_REPORT_CODE,
            'report_type' => 'EMR',
            'columns' => [
                [
                  "title" => "Facility Name",
                  "value" => "Facility Name",
                  "id" => "facility_name",
                  "type" => "text"
                ],[
                  "title" => "Resident ID Number",
                  "value" => "ResidentResidentID Number",
                  "id" => "residentid_number",
                  "type" => "number"
                ],[
                  "title" => "Number Of Days",
                  "value" => "# of Days",
                  "id" => "number_of_days",
                  "type" => "number"
                ],[
                  "title" => "Payer Code",
                  "value" => "PayerCode",
                  "id" => "payercode",
                  "type" => "text"
                ],[
                  "title" => "Care Level",
                  "value" => "CareLevel",
                  "id" => "care_level",
                  "type" => "text"
                ],[
                  "title" => "Alt Care Level",
                  "value" => "AltCareLevel",
                  "id" => "altcarelevel",
                  "type" => "text"
                ]
            ]
        ], 
        [
            'code' => Report::OPTIMA_THERAPY_REPORT_CODE,
            'report_type' => 'EMR',
            'columns' => [
                [
                'title' => 'Patient',
                'value' => 'Patient',
                'id' => 'patient',
                'type' => 'text',
                ],
                [
                'title' => 'Payer Type',
                'value' => 'Payer Type',
                'id' => 'payer_type',
                'type' => 'text',
                ],
                [
                'title' => 'Paying Agency',
                'value' => 'Paying Agency',
                'id' => 'paying_agency',
                'type' => 'text',
                ],
                [
                'title' => 'MRN',
                'value' => 'MRN',
                'id' => 'mrn',
                'type' => 'text',
                ],
                [
                'title' => 'Admit Date',
                'value' => 'Admit Date',
                'id' => 'admit_date',
                'type' => 'date',
                ],
                [
                'title' => 'EOC',
                'value' => 'EOC',
                'id' => 'eoc',
                'type' => 'text',
                ],
                [
                'title' => 'SOC',
                'value' => 'SOC',
                'id' => 'soc',
                'type' => 'text',
                ]
            ]
        ],
        [
            'code' => Report::PAYER_SETUP_INFORMATION_REPORT_CODE,
            'report_type' => 'EMR',
            'columns' => [
                [
                    'title' => 'Facility Name',
                    'value' => 'Facility Name',
                    'id' => 'facility_name',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Name And ID',
                    'value' => 'NameAndID',
                    'id' => 'nameandid',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Effective Date',
                    'value' => 'EffectiveDate',
                    'id' => 'effectivedate',
                    'type' => 'date',
                    ],
                    [
                    'title' => 'Payer Level',
                    'value' => 'PayerLevel',
                    'id' => 'payerlevel',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Payer',
                    'value' => 'Payer',
                    'id' => 'payer',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Advance',
                    'value' => 'Advance',
                    'id' => 'advance',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Bill Form',
                    'value' => 'BillForm',
                    'id' => 'billform',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Contra Adjust',
                    'value' => 'ContraAdjust',
                    'id' => 'contraadjust',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Use Amount',
                    'value' => 'UseAmount',
                    'id' => 'useamount',
                    'type' => 'number',
                    ],
                    [
                    'title' => 'G/L Account',
                    'value' => 'G/LAccount',
                    'id' => 'g/laccount',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Amount',
                    'value' => 'Amount',
                    'id' => 'amount',
                    'type' => 'number',
                    ],
                    [
                    'title' => 'Freq',
                    'value' => 'Freq',
                    'id' => 'freq',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Method',
                    'value' => 'Method',
                    'id' => 'method',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Amt. / %',
                    'value' => 'Amt. / %',
                    'id' => 'amt',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Once Reached',
                    'value' => 'OnceReached',
                    'id' => 'oncereached',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'GL Acct.',
                    'value' => 'GLAcct.',
                    'id' => 'glacct',
                    'type' => 'text',
                    ]            
                ]            
            ],
            [
            'code' => Report::RESIDENT_INSURANCE_SETUP_REPORT_CODE,
            'report_type' => 'EMR',
            'columns' => [
                [
                    'title' => 'Facility Name',
                    'value' => 'Facility Name',
                    'id' => 'facility_name',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Resident Last Name',
                    'value' => 'Resident Last Name',
                    'id' => 'resident_last_name',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Resident First Name',
                    'value' => 'Resident First Name',
                    'id' => 'resident_first_name',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Resident ID',
                    'value' => 'Resident ID',
                    'id' => 'resident_id',
                    'type' => 'number',
                    ],
                    [
                    'title' => 'Payer Desc',
                    'value' => 'Payer Desc',
                    'id' => 'payer_desc',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Effective Date',
                    'value' => 'Effective Date',
                    'id' => 'effective_date',
                    'type' => 'date',
                    ],
                    [
                    'title' => 'Address Ineffective Date',
                    'value' => 'Address Ineffective Date',
                    'id' => 'address_ineffective_date',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Company Name',
                    'value' => 'Company Name',
                    'id' => 'company_name',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Policy Number',
                    'value' => 'Policy Number',
                    'id' => 'policy_number',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Group Name',
                    'value' => 'Group Name',
                    'id' => 'group_name',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Plan Name',
                    'value' => 'Plan Name',
                    'id' => 'plan_name',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Number',
                    'value' => 'Number',
                    'id' => 'number',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Authorization Number',
                    'value' => 'Authorization Number',
                    'id' => 'authorization_number',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'P Rel',
                    'value' => 'P Rel',
                    'id' => 'p_rel',
                    'type' => 'text',
                    ],
                ]
            
            ],
            [
            'code' => Report::DETAILED_CENSUS_NEW_REPORT_CODE,
            'report_type' => 'EMR',
            'columns' => [
                    [
                    'title' => 'Facility Name',
                    'value' => 'Facility Name',
                    'id' => 'facility_name',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Facility Code',
                    'value' => 'Facility Code',
                    'id' => 'facility_code',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Resident Name',
                    'value' => 'Resident Name',
                    'id' => 'resident_name',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Resident Number',
                    'value' => 'Resident Number',
                    'id' => 'resident_number',
                    'type' => 'number',
                    ],
                    [
                    'title' => 'Admission Date',
                    'value' => 'Admission Date',
                    'id' => 'admission_date',
                    'type' => 'date',
                    ],
                    [
                    'title' => 'Discharge Date',
                    'value' => 'Discharge Date',
                    'id' => 'discharge_date',
                    'type' => 'date',
                    ],
                    [
                    'title' => 'Room',
                    'value' => 'Room',
                    'id' => 'room',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Room Rate',
                    'value' => 'Room Rate',
                    'id' => 'room_rate',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Number of Days',
                    'value' => '# of Days',
                    'id' => 'number_of_days',
                    'type' => 'number',
                    ],
                    [
                    'title' => 'Payer Code',
                    'value' => 'Payer Code',
                    'id' => 'payer_code',
                    'type' => 'number',
                    ],
                    [
                    'title' => 'Payer Name',
                    'value' => 'Payer Name',
                    'id' => 'payer_name',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Care Level',
                    'value' => 'Care Level',
                    'id' => 'care_level',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Alt. Care Level',
                    'value' => 'Alt. Care Level',
                    'id' => 'alt_care_level',
                    'type' => 'text',
                    ],
            
                ]
            
            ],
            [
            'code' => Report::AR_BY_PAYER_CATEGORY_AND_PAYER_REPORT_CODE,
            'report_type' => 'EMR',
            'columns' => [
                    [
                    'title' => 'Facility Name',
                    'value' => 'Facility Name',
                    'id' => 'facility_name',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Payer Category',
                    'value' => 'PayerCategory',
                    'id' => 'payercategory',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Payer Category Total Due',
                    'value' => 'PayerCategory_TotalDue',
                    'id' => 'payercategory_totaldue',
                    'type' => 'number',
                    ],
                    [
                    'title' => 'Payer Category NotCurrently Billed',
                    'value' => 'PayerCategory_NotCurrentlyBilled',
                    'id' => 'payercategory_notcurrentlybilled',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Payer Category Current',
                    'value' => 'PayerCategory_Current',
                    'id' => 'payercategory_current',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Payer Category 31-60 Days',
                    'value' => 'PayerCategory_31-60Days',
                    'id' => 'payercategory_31-60days',
                    'type' => 'number',
                    ],
                    [
                    'title' => 'Payer Category 61-90 Days',
                    'value' => 'PayerCategory_61-90Days',
                    'id' => 'payercategory_61-90days',
                    'type' => 'number',
                    ],
                    [
                    'title' => 'Payer Category 91-120 Days',
                    'value' => 'PayerCategory_91-120Days',
                    'id' => 'payercategory_91-120days',
                    'type' => 'number',
                    ],
                    [
                    'title' => 'Payer Category 121-150 Days',
                    'value' => 'PayerCategory_121-150Days',
                    'id' => 'payercategory_121-150days',
                    'type' => 'number',
                    ],
                    [
                    'title' => 'Payer Category 151-360 Days',
                    'value' => 'PayerCategory_151-360Days',
                    'id' => 'payercategory_151-360days',
                    'type' => 'number',
                    ],
                    [
                    'title' => 'Payer Category 361+Days',
                    'value' => 'PayerCategory_361+Days',
                    'id' => 'payercategory_361+days',
                    'type' => 'number',
                    ],
                    [
                    'title' => 'Payer Category Unapplied Payments',
                    'value' => 'PayerCategory_UnappliedPayments',
                    'id' => 'payercategory_unappliedpayments',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Payer',
                    'value' => 'Payer',
                    'id' => 'payer',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Payer Total Due',
                    'value' => 'Payer_TotalDue',
                    'id' => 'payer_totaldue',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Payer Not Currently Billed',
                    'value' => 'Payer_NotCurrentlyBilled',
                    'id' => 'payer_notcurrentlybilled',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Payer Current',
                    'value' => 'Payer_Current',
                    'id' => 'payer_current',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Payer 31-60 Days',
                    'value' => 'Payer_31-60Days',
                    'id' => 'payer_31-60days',
                    'type' => 'number',
                    ],
                    [
                    'title' => 'Payer 61-90 Days',
                    'value' => 'Payer_61-90Days',
                    'id' => 'payer_61-90days',
                    'type' => 'number',
                    ],
                    [
                    'title' => 'Payer 91-120 Days',
                    'value' => 'Payer_91-120Days',
                    'id' => 'payer_91-120days',
                    'type' => 'number',
                    ],
                    [
                    'title' => 'Payer 121-150 Days',
                    'value' => 'Payer_121-150Days',
                    'id' => 'payer_121-150days',
                    'type' => 'number',
                    ],
                    [
                    'title' => 'Payer 151-360 Days',
                    'value' => 'Payer_151-360Days',
                    'id' => 'payer_151-360days',
                    'type' => 'number',
                    ],
                    [
                    'title' => 'Payer 361+Days',
                    'value' => 'Payer_361+Days',
                    'id' => 'payer_361+days',
                    'type' => 'number',
                    ],
                    [
                    'title' => 'Payer Unapplied Payments',
                    'value' => 'Payer_UnappliedPayments',
                    'id' => 'payer_unappliedpayments',
                    'type' => 'number',
                    ],
                    [
                    'title' => 'Patient',
                    'value' => 'Patient',
                    'id' => 'patient',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Patient Total Due',
                    'value' => 'Patient_TotalDue',
                    'id' => 'patient_totaldue',
                    'type' => 'number',
                    ],
                    [
                    'title' => 'Patient Not Currently Billed',
                    'value' => 'Patient_NotCurrentlyBilled',
                    'id' => 'patient_notcurrentlybilled',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Patient Current',
                    'value' => 'Patient_Current',
                    'id' => 'patient_current',
                    'type' => 'number',
                    ],
                    [
                    'title' => 'Patient 31-60 Days',
                    'value' => 'Patient_31-60Days',
                    'id' => 'patient_31-60days',
                    'type' => 'number',
                    ],
                    [
                    'title' => 'Patient 61-90 Days',
                    'value' => 'Patient_61-90Days',
                    'id' => 'patient_61-90days',
                    'type' => 'number',
                    ],
                    [
                    'title' => 'Patient 91-120 Days',
                    'value' => 'Patient_91-120Days',
                    'id' => 'patient_91-120days',
                    'type' => 'number',
                    ],
                    [
                    'title' => 'Patient 121-150 Days',
                    'value' => 'Patient_121-150Days',
                    'id' => 'patient121-150days',
                    'type' => 'number',
                    ],
                    [
                    'title' => 'Patient 151-360 days',
                    'value' => 'Patient_151-360_days',
                    'id' => 'patient_151-360_days',
                    'type' => 'number',
                    ],
                    [
                    'title' => 'Patient 361+Days',
                    'value' => 'Patient_361+Days',
                    'id' => 'patient_361+days',
                    'type' => 'number',
                    ],
                    [
                    'title' => 'Patient Unapplied Payments',
                    'value' => 'Patient_UnappliedPayments',
                    'id' => 'patient_unappliedpayments',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'ARBalance Total Due',
                    'value' => 'ARBalance_TotalDue',
                    'id' => 'arbalance_totaldue',
                    'type' => 'number',
                    ],
                    [
                    'title' => 'ARBalance NotCurrently Billed',
                    'value' => 'ARBalance_NotCurrentlyBilled',
                    'id' => 'arbalance_notcurrentlybilled',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'ARBalance Current',
                    'value' => 'ARBalance_Current',
                    'id' => 'arbalance_current',
                    'type' => 'number',
                    ],
                    [
                    'title' => 'ARBalance 31-60 Days',
                    'value' => 'ARBalance_31-60Days',
                    'id' => 'arbalance_31-60days',
                    'type' => 'number',
                    ],
                    [
                    'title' => 'ARBalance 61-90 Days',
                    'value' => 'ARBalance_61-90Days',
                    'id' => 'arbalance_61-90days',
                    'type' => 'number',
                    ],
                    [
                    'title' => 'ARBalance 91-120 Days',
                    'value' => 'ARBalance_91-120Days',
                    'id' => 'arbalance_91-120days',
                    'type' => 'number',
                    ],
                    [
                    'title' => 'ARBalance 121-150 Days',
                    'value' => 'ARBalance_121-150Days',
                    'id' => 'arbalance_121-150days',
                    'type' => 'number',
                    ],
                    [
                    'title' => 'ARBalance 151-360 Days',
                    'value' => 'ARBalance_151-360Days',
                    'id' => 'arbalance_151-360days',
                    'type' => 'number',
                    ],
                    [
                    'title' => 'ARBalance 361+Days',
                    'value' => 'ARBalance_361+Days',
                    'id' => 'arbalance_361+days',
                    'type' => 'number',
                    ],
                    [
                    'title' => 'ARBalance Unapplied Payments',
                    'value' => 'ARBalance_UnappliedPayments',
                    'id' => 'arbalance_unappliedpayments',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'ARBalance NotCurrently Billed',
                    'value' => 'ARBalance_%NotCurrentlyBilled',
                    'id' => 'arbalance_notcurrentlybilled',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'ARBalance Current',
                    'value' => 'ARBalance_%Current',
                    'id' => 'arbalance_current',
                    'type' => 'number',
                    ],
                    [
                    'title' => 'ARBalance %31-60 Days',
                    'value' => 'ARBalance_%31-60Days',
                    'id' => 'arbalance_31-60days',
                    'type' => 'number',
                    ],
                    [
                    'title' => 'ARBalance %61-90 Days',
                    'value' => 'ARBalance_%61-90Days',
                    'id' => 'arbalance_61-90days',
                    'type' => 'number',
                    ],
                    [
                    'title' => 'ARBalance %91-120 Days',
                    'value' => 'ARBalance_%91-120Days',
                    'id' => 'arbalance_91-120days',
                    'type' => 'number',
                    ],
                    [
                    'title' => 'ARBalance %121-150 Days',
                    'value' => 'ARBalance_%121-150Days',
                    'id' => 'arbalance_121-150days',
                    'type' => 'number',
                    ],
                    [
                    'title' => 'ARBalance %151-360 Days',
                    'value' => 'ARBalance_%151-360Days',
                    'id' => 'arbalance_151-360days',
                    'type' => 'number',
                    ],
                    [
                    'title' => 'ARBalance %361+Days',
                    'value' => 'ARBalance_%361+Days',
                    'id' => 'arbalance_361+days',
                    'type' => 'number',
                    ],
                    [
                    'title' => 'ARBalance %UnappliedPayments',
                    'value' => 'ARBalance_%UnappliedPayments',
                    'id' => 'arbalance_unappliedpayments',
                    'type' => 'text',
                    ],            
                ]
            
            ],
            [
            'code' => Report::FACILITY_ADDRESS_REPORT_CODE,
            'report_type' => 'EMR',
            'columns' => [
                [
                'title' => 'Facility ID',
                'value' => 'FacilityId',
                'id' => 'facilityid',
                'type' => 'text',
                ],
                [
                'title' => 'Facility Name',
                'value' => 'FacilityName',
                'id' => 'facilityname',
                'type' => 'text',
                ],
                [
                'title' => 'Address',
                'value' => 'Address',
                'id' => 'address',
                'type' => 'text',
                ],
                [
                'title' => 'City',
                'value' => 'City',
                'id' => 'city',
                'type' => 'text',
                ],
                [
                'title' => 'State',
                'value' => 'State',
                'id' => 'state',
                'type' => 'text',
                ],
                [
                'title' => 'Zip',
                'value' => 'Zip',
                'id' => 'zip',
                'type' => 'text',
                ],
                [
                'title' => 'Telephone',
                'value' => 'Telephone',
                'id' => 'telephone',
                'type' => 'text',
                ],            
            ]
            
        ],
        [
            'code' => Report::APPOINTMENT_ANALYSIS_REPORT_CODE,
            'report_type' => 'EMR',
            'columns' => [
                [
                'title' => 'Facility Name',
                'value' => 'Facility Name',
                'id' => 'facility_name',
                'type' => 'text',
                ],
                [
                'title' => 'Resident',
                'value' => 'Resident',
                'id' => 'resident',
                'type' => 'text',
                ],
                [
                'title' => 'Payer Type',
                'value' => 'Payer Type',
                'id' => 'payer_type',
                'type' => 'text',
                ],
                [
                'title' => 'Company Name',
                'value' => 'Company Name',
                'id' => 'company_name',
                'type' => 'text',
                ],
                [
                'title' => 'Member ID',
                'value' => 'Member ID',
                'id' => 'member_id',
                'type' => 'number',
                ],
                [
                'title' => 'From Date',
                'value' => 'From Date',
                'id' => 'from_date',
                'type' => 'date',
                ],
                [
                'title' => 'Thru Date',
                'value' => 'Thru Date',
                'id' => 'thru_date',
                'type' => 'date',
                ],
                [
                'title' => 'Status',
                'value' => 'Status',
                'id' => 'status',
                'type' => 'text',
                ],
                [
                'title' => 'Type',
                'value' => 'Type',
                'id' => 'type',
                'type' => 'text',
                ],
                [
                'title' => 'Response Date',
                'value' => 'Response Date',
                'id' => 'response_date',
                'type' => 'date',
                ],
                [
                'title' => 'Requested By',
                'value' => 'Requested By',
                'id' => 'requested_by',
                'type' => 'text',
                ],
                [
                'title' => 'Method',
                'value' => 'Method',
                'id' => 'method',
                'type' => 'text',
                ],
            
            ]
            
        ],
        [
            'code' => Report::APPOINTMENT_ANALYSIS_REPORT_CODE,
            'report_type' => 'EMR',
            'columns' => [                    
                    [
                    'title' => 'Clinic Name',
                    'value' => 'Clinic Name',
                    'id' => 'clinic_name',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Treating Therapist',
                    'value' => 'Treating Therapist',
                    'id' => 'treating_therapist',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Patient First Name',
                    'value' => 'Patient First Name',
                    'id' => 'patient_first_name',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Program Type',
                    'value' => 'ProgramType',
                    'id' => 'programtype',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Billing Therapist Name',
                    'value' => 'Billing Therapist Name',
                    'id' => 'billing_therapist_name',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Appointment Start Date',
                    'value' => 'Appointment Start Date',
                    'id' => 'appointment_start_date',
                    'type' => 'date',
                    ],
                    [
                    'title' => 'Appointment Start Time',
                    'value' => 'Appointment Start Time',
                    'id' => 'appointment_start_time',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Appointment ID',
                    'value' => 'Appointment ID',
                    'id' => 'appointment_id',
                    'type' => 'number',
                    ],
                    [
                    'title' => 'Copay Due',
                    'value' => 'CopayDue',
                    'id' => 'copaydue',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Arrival Time',
                    'value' => 'Arrival Time',
                    'id' => 'arrival_time',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Visit Duration',
                    'value' => 'Visit Duration',
                    'id' => 'visit_duration',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Patient ID',
                    'value' => 'Patient ID',
                    'id' => 'patient_id',
                    'type' => 'number',
                    ],
                    [
                    'title' => 'Patient Balance Due',
                    'value' => 'Patient Balance Due',
                    'id' => 'patient_balance_due',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Case',
                    'value' => 'Case',
                    'id' => 'case',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Case ID',
                    'value' => 'Case ID',
                    'id' => 'case_id',
                    'type' => 'number',
                    ],
                    [
                    'title' => 'External Case ID',
                    'value' => 'External Case ID',
                    'id' => 'external_case_id',
                    'type' => 'number',
                    ],
                    [
                    'title' => 'Appointment Note',
                    'value' => 'Appointment Note',
                    'id' => 'appointment_note',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Documented Charges',
                    'value' => 'Documented Charges',
                    'id' => 'documented_charges',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Total Claim Charges',
                    'value' => 'Total Claim Charges',
                    'id' => 'total_claim_charges',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Age',
                    'value' => 'Age',
                    'id' => 'age',
                    'type' => 'number',
                    ],
                    [
                    'title' => 'Appointment Length',
                    'value' => 'Appointment Length',
                    'id' => 'appointment_length',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Patient Name',
                    'value' => 'Patient Name',
                    'id' => 'patient_name',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Patient Gender',
                    'value' => 'Patient Gender',
                    'id' => 'patient_gender',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Patient Relationship to Guarantor',
                    'value' => 'Patient Relationship to Guarantor',
                    'id' => 'patient_relationship_to_guarantor',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Guarantor',
                    'value' => 'Guarantor',
                    'id' => 'guarantor',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Patient Last Name',
                    'value' => 'Patient Last Name',
                    'id' => 'patient_last_name',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Patient Address',
                    'value' => 'Patient Address',
                    'id' => 'patient_address',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Patient Address 2',
                    'value' => 'Patient Address 2',
                    'id' => 'patient_address_2',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Patient City',
                    'value' => 'Patient City',
                    'id' => 'patient_city',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Patient State',
                    'value' => 'Patient State',
                    'id' => 'patient_state',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Patient Zip Code',
                    'value' => 'Patient Zip Code',
                    'id' => 'patient_zip_code',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Patient Date of Birth',
                    'value' => 'Patient Date of Birth',
                    'id' => 'patient_date_of_birth',
                    'type' => 'date',
                    ],
                    [
                    'title' => 'ApptCategory',
                    'value' => 'ApptCategory',
                    'id' => 'apptcategory',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Appointment Status',
                    'value' => 'Appointment Status',
                    'id' => 'appointment_status',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Appointment Type',
                    'value' => 'Appointment Type',
                    'id' => 'appointment_type',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Patient Phone',
                    'value' => 'Patient Phone',
                    'id' => 'patient_phone',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Patient Cell Phone Number',
                    'value' => 'Patient Cell Phone Number',
                    'id' => 'patient_cell_phone_number',
                    'type' => 'number',
                    ],
                    [
                    'title' => 'Patient Email',
                    'value' => 'Patient Email',
                    'id' => 'patient_email',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Supervising Therapist',
                    'value' => 'Supervising Therapist',
                    'id' => 'supervising_therapist',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Documented Units',
                    'value' => 'Documented Units',
                    'id' => 'documented_units',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Posted and Charged Units',
                    'value' => 'Posted and Charged Units',
                    'id' => 'posted_and_charged_units',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Billing Therapist Signed Date',
                    'value' => 'Billing Therapist Signed Date',
                    'id' => 'billing_therapist_signed_date',
                    'type' => 'date',
                    ],
                    [
                    'title' => 'Billing Therapist Signed Time',
                    'value' => 'Billing Therapist Signed Time',
                    'id' => 'billing_therapist_signed_time',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Treating Therapist Discipline',
                    'value' => 'Treating Therapist Discipline',
                    'id' => 'treating_therapist_discipline',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Referring MD',
                    'value' => 'Referring MD',
                    'id' => 'referring_md',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Referral Source',
                    'value' => 'Referral Source',
                    'id' => 'referral_source',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Referral Name',
                    'value' => 'Referral Name',
                    'id' => 'referral_name',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Copay Collected',
                    'value' => 'Copay Collected',
                    'id' => 'copay_collected',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Employer Name',
                    'value' => 'Employer Name',
                    'id' => 'employer_name',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Primary Authorization Number',
                    'value' => 'Primary Authorization Number',
                    'id' => 'primary_authorization_number',
                    'type' => 'number',
                    ],
                    [
                    'title' => 'Primary Insurance Payer',
                    'value' => 'Primary Insurance Payer',
                    'id' => 'primary_insurance_payer',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'PrimaryPayerCategory',
                    'value' => 'PrimaryPayerCategory',
                    'id' => 'primarypayercategory',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Primary Insurance Member ID',
                    'value' => 'Primary Insurance Member ID',
                    'id' => 'primary_insurance_member_id',
                    'type' => 'number',
                    ],
                    [
                    'title' => 'Secondary Authorization Number',
                    'value' => 'Secondary Authorization Number',
                    'id' => 'secondary_authorization_number',
                    'type' => 'number',
                    ],
                    [
                    'title' => 'Secondary Insurance Payer',
                    'value' => 'Secondary Insurance Payer',
                    'id' => 'secondary_insurance_payer',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Secondary Payer Category',
                    'value' => 'Secondary Payer Category',
                    'id' => 'secondary_payer_category',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Secondary Insurance Member ID',
                    'value' => 'Secondary Insurance Member ID',
                    'id' => 'secondary_insurance_member_id',
                    'type' => 'number',
                    ],
                    [
                    'title' => 'Tertiary Insurance Payer',
                    'value' => 'Tertiary Insurance Payer',
                    'id' => 'tertiary_insurance_payer',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Tertiary Payer Category',
                    'value' => 'Tertiary Payer Category',
                    'id' => 'tertiary_payer_category',
                    'type' => 'text',
                    ],
                    [
                    'title' => 'Tertiary Insurance Member ID',
                    'value' => 'Tertiary Insurance Member ID',
                    'id' => 'tertiary_insurance_member_id',
                    'type' => 'number',
                    ],
                    [
                    'title' => 'Resource Name',
                    'value' => 'Resource Name',
                    'id' => 'resource_name',
                    'type' => 'text',
                    ],            
                ]
            
        ],
        [
            'code' => Report::ELIGIBILITY_TRANSACTION_HISTORY_REPORT_CODE,
            'report_type' => 'EMR',
            'columns' => [
                [
                'title' => 'Facility Name',
                'value' => 'Facility Name',
                'id' => 'facility_name',
                'type' => 'text',
                ],
                [
                'title' => 'Resident',
                'value' => 'Resident',
                'id' => 'resident',
                'type' => 'text',
                ],
                [
                'title' => 'Payer Type',
                'value' => 'Payer Type',
                'id' => 'payer_type',
                'type' => 'text',
                ],
                [
                'title' => 'Company Name',
                'value' => 'Company Name',
                'id' => 'company_name',
                'type' => 'text',
                ],
                [
                'title' => 'Member ID',
                'value' => 'Member ID',
                'id' => 'member_id',
                'type' => 'number',
                ],
                [
                'title' => 'From Date',
                'value' => 'From Date',
                'id' => 'from_date',
                'type' => 'date',
                ],
                [
                'title' => 'Thru Date',
                'value' => 'Thru Date',
                'id' => 'thru_date',
                'type' => 'date',
                ],
                [
                'title' => 'Status',
                'value' => 'Status',
                'id' => 'status',
                'type' => 'text',
                ],
                [
                'title' => 'Type',
                'value' => 'Type',
                'id' => 'type',
                'type' => 'text',
                ],
                [
                'title' => 'Response Date',
                'value' => 'Response Date',
                'id' => 'response_date',
                'type' => 'date',
                ],
                [
                'title' => 'Requested By',
                'value' => 'Requested By',
                'id' => 'requested_by',
                'type' => 'text',
                ],
                [
                'title' => 'Method',
                'value' => 'Method',
                'id' => 'method',
                'type' => 'text',
                ],            
            ]            
        ],
        [
            'code' => Report::AR_AGING_KLEIN_REPORT_CODE,
            'report_type' => 'EMR',
            'columns' => [
                [
                'title' => 'ARP Company ID',
                'value' => 'ARP_Company_ID',
                'id' => 'arp_company_id',
                'type' => 'number',
                ],
                [
                'title' => 'Klein Company ID',
                'value' => 'Klein_Company_ID',
                'id' => 'klein_company_id',
                'type' => 'number',
                ],
                [
                'title' => 'Company Name',
                'value' => 'Company_Name',
                'id' => 'company_name',
                'type' => 'text',
                ],
                [
                'title' => 'Balance ID',
                'value' => 'Balance_ID',
                'id' => 'balance_id',
                'type' => 'number',
                ],
                [
                'title' => 'Facility ID',
                'value' => 'Facility_ID',
                'id' => 'facility_id',
                'type' => 'number',
                ],
                [
                'title' => 'Facility Name',
                'value' => 'Facility_Name',
                'id' => 'facility_name',
                'type' => 'text',
                ],
                [
                'title' => 'Payor Code',
                'value' => 'Payor_Code',
                'id' => 'payor_code',
                'type' => 'text',
                ],
                [
                'title' => 'Payor Name',
                'value' => 'Payor_Name',
                'id' => 'payor_name',
                'type' => 'text',
                ],
                [
                'title' => 'Payor Group ID',
                'value' => 'Payor_Group_ID',
                'id' => 'payor_group_id',
                'type' => 'number',
                ],
                [
                'title' => 'Resident System No',
                'value' => 'Resident_System_No',
                'id' => 'resident_system_no',
                'type' => 'number',
                ],
                [
                'title' => 'Resident Last Name',
                'value' => 'Resident_Last_Name',
                'id' => 'resident_last_name',
                'type' => 'text',
                ],
                [
                'title' => 'Resident First Name',
                'value' => 'Resident_First_Name',
                'id' => 'resident_first_name',
                'type' => 'text',
                ],
                [
                'title' => 'Resident Middle Name',
                'value' => 'Resident_Middle_Name',
                'id' => 'resident_middle_name',
                'type' => 'text',
                ],
                [
                'title' => 'Resident Birth Date',
                'value' => 'Resident_Birth_Date',
                'id' => 'resident_birth_date',
                'type' => 'date',
                ],
                [
                'title' => 'Resident DC Date',
                'value' => 'Resident_DC_Date',
                'id' => 'resident_dc_date',
                'type' => 'text',
                ],
                [
                'title' => 'Resident Insurance Number',
                'value' => 'Resident_Insurance_Number',
                'id' => 'resident_insurance_number',
                'type' => 'number',
                ],
                [
                'title' => 'Prev Balance',
                'value' => 'Prev_Balance',
                'id' => 'prev_balance',
                'type' => 'number',
                ],
                [
                'title' => 'M12',
                'value' => 'M12',
                'id' => 'm12',
                'type' => 'text',
                ],
                [
                'title' => 'M11',
                'value' => 'M11',
                'id' => 'm11',
                'type' => 'text',
                ],
                [
                'title' => 'M10',
                'value' => 'M10',
                'id' => 'm10',
                'type' => 'text',
                ],
                [
                'title' => 'M09',
                'value' => 'M09',
                'id' => 'm09',
                'type' => 'text',
                ],
                [
                'title' => 'M08',
                'value' => 'M08',
                'id' => 'm08',
                'type' => 'text',
                ],
                [
                'title' => 'M07',
                'value' => 'M07',
                'id' => 'm07',
                'type' => 'text',
                ],
                [
                'title' => 'M06',
                'value' => 'M06',
                'id' => 'm06',
                'type' => 'text',
                ],
                [
                'title' => 'M05',
                'value' => 'M05',
                'id' => 'm05',
                'type' => 'text',
                ],
                [
                'title' => 'M04',
                'value' => 'M04',
                'id' => 'm04',
                'type' => 'text',
                ],
                [
                'title' => 'M03',
                'value' => 'M03',
                'id' => 'm03',
                'type' => 'text',
                ],
                [
                'title' => 'M02',
                'value' => 'M02',
                'id' => 'm02',
                'type' => 'text',
                ],
                [
                'title' => 'M01',
                'value' => 'M01',
                'id' => 'm01',
                'type' => 'text',
                ],
                [
                'title' => 'Balance',
                'value' => 'Balance',
                'id' => 'balance',
                'type' => 'number',
                ],            
            ]            
        ],
        [
            'code' => Report::AR_AGING_HEALTHPAC_REPORT_CODE,
            'report_type' => 'EMR',
            'columns' => [
                [
                'title' => 'CODE',
                'value' => 'CODE',
                'id' => 'code',
                'type' => 'text',
                ],
                [
                'title' => 'DESCRIPTION',
                'value' => 'DESCRIPTION',
                'id' => 'description',
                'type' => 'text',
                ],
                [
                'title' => 'SERVICE DT',
                'value' => 'SERVICE DT',
                'id' => 'service_dt',
                'type' => 'text',
                ],
                [
                'title' => 'BALANCE',
                'value' => 'BALANCE',
                'id' => 'balance',
                'type' => 'text',
                ],
                [
                'title' => 'PATIENT DUE',
                'value' => 'PATIENT DUE',
                'id' => 'patient_due',
                'type' => 'text',
                ],
                [
                'title' => 'INSURANCE DUE',
                'value' => 'INSURANCE DUE',
                'id' => 'insurance_due',
                'type' => 'text',
                ],
                [
                'title' => '0 TO 30',
                'value' => '0 TO 30',
                'id' => '0_to_30',
                'type' => 'text',
                ],
                [
                'title' => '31 TO 60',
                'value' => '31 TO 60',
                'id' => '31_to_60',
                'type' => 'text',
                ],
                [
                'title' => '61 TO 90',
                'value' => '61 TO 90',
                'id' => '61_to_90',
                'type' => 'text',
                ],
                [
                'title' => '91 TO 120',
                'value' => '91 TO 120',
                'id' => '91_to_120',
                'type' => 'text',
                ],
                [
                'title' => '121 TO 150',
                'value' => '121 TO 150',
                'id' => '121_to_150',
                'type' => 'text',
                ],
                [
                'title' => '151 TO 180',
                'value' => '151 TO 180',
                'id' => '151_to_180',
                'type' => 'text',
                ],
                [
                'title' => '181 TO 210',
                'value' => '181 TO 210',
                'id' => '181_to_210',
                'type' => 'text',
                ],
                [
                'title' => '211 TO 240',
                'value' => '211 TO 240',
                'id' => '211_to_240',
                'type' => 'text',
                ],
                [
                'title' => '241 TO 270',
                'value' => '241 TO 270',
                'id' => '241_to_270',
                'type' => 'text',
                ],
                [
                'title' => '271 TO 300',
                'value' => '271 TO 300',
                'id' => '271_to_300',
                'type' => 'text',
                ],
                [
                'title' => '301 TO 330',
                'value' => '301 TO 330',
                'id' => '301_to_330',
                'type' => 'text',
                ],
                [
                'title' => '331 TO 360',
                'value' => '331 TO 360',
                'id' => '331_to_360',
                'type' => 'text',
                ],
                [
                'title' => 'OVER 360',
                'value' => 'OVER 360',
                'id' => 'over_360',
                'type' => 'text',
                ],
                [
                'title' => 'BALANCE %',
                'value' => 'BALANCE %',
                'id' => 'balance_',
                'type' => 'text',
                ],
                [
                'title' => 'PATIENT BAL %',
                'value' => 'PATIENT BAL %',
                'id' => 'patient_bal_%',
                'type' => 'text',
                ],
                [
                'title' => 'INSURANCE BAL %',
                'value' => 'INSURANCE BAL %',
                'id' => 'insurance_bal_',
                'type' => 'text',
                ],
                [
                'title' => 'TO 30 %',
                'value' => 'TO 30 %',
                'id' => 'to_30_',
                'type' => 'text',
                ],
                [
                'title' => 'TO 60 %',
                'value' => 'TO 60 %',
                'id' => 'to_60_',
                'type' => 'text',
                ],
                [
                'title' => 'TO 90 %',
                'value' => 'TO 90 %',
                'id' => 'to_90_',
                'type' => 'text',
                ],
                [
                'title' => 'TO 120 %',
                'value' => 'TO 120 %',
                'id' => 'to_120_',
                'type' => 'text',
                ],
                [
                'title' => 'TO 150 %',
                'value' => 'TO 150 %',
                'id' => 'to_150_',
                'type' => 'text',
                ],
                [
                'title' => 'TO 180 %',
                'value' => 'TO 180 %',
                'id' => 'to_180_',
                'type' => 'text',
                ],
                [
                'title' => 'TO 210 %',
                'value' => 'TO 210 %',
                'id' => 'to_210_',
                'type' => 'text',
                ],
                [
                'title' => 'TO 240 %',
                'value' => 'TO 240 %',
                'id' => 'to_240_',
                'type' => 'text',
                ],
                [
                'title' => 'TO 270 %',
                'value' => 'TO 270 %',
                'id' => 'to_270_',
                'type' => 'text',
                ],
                [
                'title' => 'TO 300 %',
                'value' => 'TO 300 %',
                'id' => 'to_300_',
                'type' => 'text',
                ],
                [
                'title' => 'TO 330 %',
                'value' => 'TO 330 %',
                'id' => 'to_330_',
                'type' => 'text',
                ],
                [
                'title' => 'TO 360 %',
                'value' => 'TO 360 %',
                'id' => 'to_360_',
                'type' => 'text',
                ],
                [
                'title' => 'OVER 360',
                'value' => 'OVER 360',
                'id' => 'over_360',
                'type' => 'text',
                ],            
            ]            
        ],
        [
            'code' => Report::CENTRAL_REACH_RECEIVABLES_WITH_DEFAULT_BUCKETS_REPORT_CODE,
            'report_type' => 'EMR',
            'columns' => [
                [
                'title' => 'Id',
                'value' => 'Id',
                'id' => 'id',
                'type' => 'text',
                ],
                [
                'title' => 'Insurance Type',
                'value' => 'InsuranceType',
                'id' => 'insurancetype',
                'type' => 'text',
                ],
                [
                'title' => 'Payor ID',
                'value' => 'PayorId',
                'id' => 'payorid',
                'type' => 'text',
                ],
                [
                'title' => 'Payor Name',
                'value' => 'PayorName',
                'id' => 'payorname',
                'type' => 'text',
                ],
                [
                'title' => 'Payor Nick Name',
                'value' => 'PayorNickName',
                'id' => 'payornickname',
                'type' => 'text',
                ],
                [
                'title' => 'Plan Name',
                'value' => 'PlanName',
                'id' => 'planname',
                'type' => 'text',
                ],
                [
                'title' => 'Client ID',
                'value' => 'ClientId',
                'id' => 'clientid',
                'type' => 'text',
                ],
                [
                'title' => 'Client Name',
                'value' => 'ClientName',
                'id' => 'clientname',
                'type' => 'text',
                ],
                [
                'title' => 'Client First Name',
                'value' => 'ClientFirstName',
                'id' => 'clientfirstname',
                'type' => 'text',
                ],
                [
                'title' => 'Client Last Name',
                'value' => 'ClientLastName',
                'id' => 'clientlastname',
                'type' => 'text',
                ],
                [
                'title' => 'Client Contact Labels',
                'value' => 'ClientContactLabels',
                'id' => 'clientcontactlabels',
                'type' => 'text',
                ],
                [
                'title' => 'Provider ID',
                'value' => 'ProviderId',
                'id' => 'providerid',
                'type' => 'text',
                ],
                [
                'title' => 'Provider Name',
                'value' => 'ProviderName',
                'id' => 'providername',
                'type' => 'text',
                ],
                [
                'title' => 'Provider First Name',
                'value' => 'ProviderFirstName',
                'id' => 'providerfirstname',
                'type' => 'text',
                ],
                [
                'title' => 'Provider Last Name',
                'value' => 'ProviderLastName',
                'id' => 'providerlastname',
                'type' => 'text',
                ],
                [
                'title' => 'Procedure Code ID',
                'value' => 'ProcedureCodeId',
                'id' => 'procedurecodeid',
                'type' => 'text',
                ],
                [
                'title' => 'Procedure Code',
                'value' => 'ProcedureCode',
                'id' => 'procedurecode',
                'type' => 'text',
                ],
                [
                'title' => 'First Claim ID',
                'value' => 'FirstClaimId',
                'id' => 'firstclaimid',
                'type' => 'text',
                ],
                [
                'title' => 'First Claim Date',
                'value' => 'FirstClaimDate',
                'id' => 'firstclaimdate',
                'type' => 'date',
                ],
                [
                'title' => 'Last Claim Id',
                'value' => 'LastClaimId',
                'id' => 'lastclaimid',
                'type' => 'text',
                ],
                [
                'title' => 'Last Claim Date',
                'value' => 'LastClaimDate',
                'id' => 'lastclaimdate',
                'type' => 'date',
                ],
                [
                'title' => 'First Invoice ID',
                'value' => 'FirstInvoiceId',
                'id' => 'firstinvoiceid',
                'type' => 'text',
                ],
                [
                'title' => 'First Invoice Date',
                'value' => 'FirstInvoiceDate',
                'id' => 'firstinvoicedate',
                'type' => 'date',
                ],
                [
                'title' => 'Last Invoice ID',
                'value' => 'LastInvoiceId',
                'id' => 'lastinvoiceid',
                'type' => 'text',
                ],
                [
                'title' => 'Last Invoice Date',
                'value' => 'LastInvoiceDate',
                'id' => 'lastinvoicedate',
                'type' => 'date',
                ],
                [
                'title' => 'Billing Entry Labels',
                'value' => 'BillingEntryLabels',
                'id' => 'billingentrylabels',
                'type' => 'text',
                ],
                [
                'title' => 'Service Date',
                'value' => 'ServiceDate',
                'id' => 'servicedate',
                'type' => 'date',
                ],
                [
                'title' => 'First Billed',
                'value' => 'FirstBilled',
                'id' => 'firstbilled',
                'type' => 'text',
                ],
                [
                'title' => 'Insurance Service Date_0_30',
                'value' => 'InsuranceServiceDate_0_30',
                'id' => 'insuranceservicedate_0_30',
                'type' => 'text',
                ],
                [
                'title' => 'Insurance Service Date_30_60',
                'value' => 'InsuranceServiceDate_30_60',
                'id' => 'insuranceservicedate_30_60',
                'type' => 'text',
                ],
                [
                'title' => 'Insurance Service Date_60_90',
                'value' => 'InsuranceServiceDate_60_90',
                'id' => 'insuranceservicedate_60_90',
                'type' => 'text',
                ],
                [
                'title' => 'Insurance Service Date_90_120',
                'value' => 'InsuranceServiceDate_90_120',
                'id' => 'insuranceservicedate_90_120',
                'type' => 'text',
                ],
                [
                'title' => 'Insurance Service Date_120_180',
                'value' => 'InsuranceServiceDate_120_180',
                'id' => 'insuranceservicedate_120_180',
                'type' => 'text',
                ],
                [
                'title' => 'Insurance Service Date_180_365',
                'value' => 'InsuranceServiceDate_180_365',
                'id' => 'insuranceservicedate_180_365',
                'type' => 'text',
                ],
                [
                'title' => 'Insurance Service Date_365',
                'value' => 'InsuranceServiceDate_365',
                'id' => 'insuranceservicedate_365',
                'type' => 'text',
                ],
                [
                'title' => 'Patient Service Date_0_30',
                'value' => 'PatientServiceDate_0_30',
                'id' => 'patientservicedate_0_30',
                'type' => 'text',
                ],
                [
                'title' => 'Patient Service Date_30_60',
                'value' => 'PatientServiceDate_30_60',
                'id' => 'patientservicedate_30_60',
                'type' => 'text',
                ],
                [
                'title' => 'Patient Service Date_60_90',
                'value' => 'PatientServiceDate_60_90',
                'id' => 'patientservicedate_60_90',
                'type' => 'text',
                ],
                [
                'title' => 'Patient Service Date_90_120',
                'value' => 'PatientServiceDate_90_120',
                'id' => 'patientservicedate_90_120',
                'type' => 'text',
                ],
                [
                'title' => 'Patient Service Date_120_180',
                'value' => 'PatientServiceDate_120_180',
                'id' => 'patientservicedate_120_180',
                'type' => 'text',
                ],
                [
                'title' => 'Patient Service Date_180_365',
                'value' => 'PatientServiceDate_180_365',
                'id' => 'patientservicedate_180_365',
                'type' => 'text',
                ],
                [
                'title' => 'Patient Service Date_365',
                'value' => 'PatientServiceDate_365',
                'id' => 'patientservicedate_365',
                'type' => 'text',
                ],
                [
                'title' => 'Insurance First Billed_0_30',
                'value' => 'InsuranceFirstBilled_0_30',
                'id' => 'insurancefirstbilled_0_30',
                'type' => 'text',
                ],
                [
                'title' => 'Insurance First Billed_30_60',
                'value' => 'InsuranceFirstBilled_30_60',
                'id' => 'insurancefirstbilled_30_60',
                'type' => 'text',
                ],
                [
                'title' => 'Insurance First Billed_60_90',
                'value' => 'InsuranceFirstBilled_60_90',
                'id' => 'insurancefirstbilled_60_90',
                'type' => 'text',
                ],
                [
                'title' => 'Insurance First Billed_90_120',
                'value' => 'Insurance First Billed_90_120',
                'id' => 'insurancefirstbilled_90_120',
                'type' => 'text',
                ],
                [
                'title' => 'Insurance First Billed_120_180',
                'value' => 'InsuranceFirstBilled_120_180',
                'id' => 'insurancefirstbilled_120_180',
                'type' => 'text',
                ],
                [
                'title' => 'Insurance First Billed_180_365',
                'value' => 'InsuranceFirstBilled_180_365',
                'id' => 'insurancefirstbilled_180_365',
                'type' => 'text',
                ],
                [
                'title' => 'Insurance First Billed_365',
                'value' => 'InsuranceFirstBilled_365',
                'id' => 'insurancefirstbilled_365',
                'type' => 'text',
                ],
                [
                'title' => 'PatientFirstBilled_0_30',
                'value' => 'PatientFirstBilled_0_30',
                'id' => 'patientfirstbilled_0_30',
                'type' => 'text',
                ],
                [
                'title' => 'Patient First Billed_30_60',
                'value' => 'PatientFirstBilled_30_60',
                'id' => 'patientfirstbilled_30_60',
                'type' => 'text',
                ],
                [
                'title' => 'Patient First Billed_60_90',
                'value' => 'PatientFirstBilled_60_90',
                'id' => 'patientfirstbilled_60_90',
                'type' => 'text',
                ],
                [
                'title' => 'Patient First Billed_90_120',
                'value' => 'PatientFirstBilled_90_120',
                'id' => 'patientfirstbilled_90_120',
                'type' => 'text',
                ],
                [
                'title' => 'Patient First Billed_120_180',
                'value' => 'PatientFirstBilled_120_180',
                'id' => 'patientfirstbilled_120_180',
                'type' => 'text',
                ],
                [
                'title' => 'Patient First Billed_180_365',
                'value' => 'PatientFirstBilled_180_365',
                'id' => 'patientfirstbilled_180_365',
                'type' => 'text',
                ],
                [
                'title' => 'Patient First Billed_365',
                'value' => 'PatientFirstBilled_365',
                'id' => 'patientfirstbilled_365',
                'type' => 'text',
                ],
                [
                'title' => 'Charges Insurance',
                'value' => 'ChargesInsurance',
                'id' => 'chargesinsurance',
                'type' => 'text',
                ],
                [
                'title' => 'Chagres Agreed Insurance',
                'value' => 'ChagresAgreedInsurance',
                'id' => 'chagresagreedinsurance',
                'type' => 'text',
                ],
                [
                'title' => 'Charges Patient',
                'value' => 'ChargesPatient',
                'id' => 'chargespatient',
                'type' => 'text',
                ],
                [
                'title' => 'Payments Insurance',
                'value' => 'PaymentsInsurance',
                'id' => 'paymentsinsurance',
                'type' => 'text',
                ],
                [
                'title' => 'Payments Patient',
                'value' => 'PaymentsPatient',
                'id' => 'paymentspatient',
                'type' => 'text',
                ],
                [
                'title' => 'Sales Adjustments Insurance',
                'value' => 'SalesAdjustmentsInsurance',
                'id' => 'salesadjustmentsinsurance',
                'type' => 'text',
                ],
                [
                'title' => 'Sales Adjustments Patient',
                'value' => 'SalesAdjustmentsPatient',
                'id' => 'salesadjustmentspatient',
                'type' => 'text',
                ],
                [
                'title' => 'Bad Debt Insurance',
                'value' => 'BadDebtInsurance',
                'id' => 'baddebtinsurance',
                'type' => 'text',
                ],
                [
                'title' => 'Bad Debt Patient',
                'value' => 'BadDebtPatient',
                'id' => 'baddebtpatient',
                'type' => 'text',
                ],
                [
                'title' => 'Last Billed',
                'value' => 'LastBilled',
                'id' => 'lastbilled',
                'type' => 'text',
                ],
                [
                'title' => 'Days Since Date Of Service',
                'value' => 'DaysSinceDateOfService',
                'id' => 'dayssincedateofservice',
                'type' => 'text',
                ],
                [
                'title' => 'Days Since First Billed',
                'value' => 'DaysSinceFirstBilled',
                'id' => 'dayssincefirstbilled',
                'type' => 'text',
                ],
                [
                'title' => 'Days Since Last Billed',
                'value' => 'DaysSinceLastBilled',
                'id' => 'dayssincelastbilled',
                'type' => 'text',
                ],
                [
                'title' => 'Charge Rate',
                'value' => 'ChargeRate',
                'id' => 'chargerate',
                'type' => 'text',
                ],
                [
                'title' => 'Charge Rate Agreed',
                'value' => 'ChargeRateAgreed',
                'id' => 'chargerateagreed',
                'type' => 'text',
                ],
                [
                'title' => 'Group ID',
                'value' => 'GroupId',
                'id' => 'groupid',
                'type' => 'text',
                ],
                [
                'title' => 'Group Count',
                'value' => 'GroupCount',
                'id' => 'groupcount',
                'type' => 'text',
                ],
                [
                'title' => 'Creation Date',
                'value' => 'CreationDate',
                'id' => 'creationdate',
                'type' => 'date',
                ],
                [
                'title' => 'Time Worked From',
                'value' => 'TimeWorkedFrom',
                'id' => 'timeworkedfrom',
                'type' => 'text',
                ],
                [
                'title' => 'Time Worked To',
                'value' => 'TimeWorkedTo',
                'id' => 'timeworkedto',
                'type' => 'text',
                ],
                [
                'title' => 'Drive Time Charges',
                'value' => 'DriveTimeCharges',
                'id' => 'drivetimecharges',
                'type' => 'text',
                ],
                [
                'title' => 'Mileage Charges',
                'value' => 'MileageCharges',
                'id' => 'mileagecharges',
                'type' => 'text',
                ],
                [
                'title' => 'Client Location Name',
                'value' => 'ClientLocationName',
                'id' => 'clientlocationname',
                'type' => 'text',
                ],
                [
                'title' => 'Client Location Address Line1',
                'value' => 'ClientLocationAddressLine1',
                'id' => 'clientlocationaddressline1',
                'type' => 'text',
                ],
                [
                'title' => 'Client Location Address Line2',
                'value' => 'ClientLocationAddressLine2',
                'id' => 'clientlocationaddressline2',
                'type' => 'text',
                ],
                [
                'title' => 'Client Location City',
                'value' => 'ClientLocationCity',
                'id' => 'clientlocationcity',
                'type' => 'text',
                ],
                [
                'title' => 'Client Location State Province',
                'value' => 'ClientLocationStateProvince',
                'id' => 'clientlocationstateprovince',
                'type' => 'text',
                ],
                [
                'title' => 'Client Location Zip Postal Code',
                'value' => 'ClientLocationZipPostalCode',
                'id' => 'clientlocationzippostalcode',
                'type' => 'text',
                ],
                [
                'title' => 'Provider Location Name',
                'value' => 'ProviderLocationName',
                'id' => 'providerlocationname',
                'type' => 'text',
                ],
                [
                'title' => 'Provider Location Address Line1',
                'value' => 'ProviderLocationAddressLine1',
                'id' => 'providerlocationaddressline1',
                'type' => 'text',
                ],
                [
                'title' => 'Provider Location Address Line2',
                'value' => 'ProviderLocationAddressLine2',
                'id' => 'providerlocationaddressline2',
                'type' => 'text',
                ],
                [
                'title' => 'Provider Location City',
                'value' => 'ProviderLocationCity',
                'id' => 'providerlocationcity',
                'type' => 'text',
                ],
                [
                'title' => 'Provider Location State Province',
                'value' => 'ProviderLocationStateProvince',
                'id' => 'providerlocationstateprovince',
                'type' => 'text',
                ],
                [
                'title' => 'Provider Location Zip PostalCode',
                'value' => 'ProviderLocationZipPostalCode',
                'id' => 'providerlocationzippostalcode',
                'type' => 'text',
                ],
                [
                'title' => 'Service Location Name',
                'value' => 'ServiceLocationName',
                'id' => 'servicelocationname',
                'type' => 'text',
                ],
                [
                'title' => 'Service Location Address Line1',
                'value' => 'ServiceLocationAddressLine1',
                'id' => 'servicelocationaddressline1',
                'type' => 'text',
                ],
                [
                'title' => 'Service Location Address Line2',
                'value' => 'ServiceLocationAddressLine2',
                'id' => 'servicelocationaddressline2',
                'type' => 'text',
                ],
                [
                'title' => 'Service Location City',
                'value' => 'ServiceLocationCity',
                'id' => 'servicelocationcity',
                'type' => 'text',
                ],
                [
                'title' => 'Service Location State Province',
                'value' => 'ServiceLocationStateProvince',
                'id' => 'servicelocationstateprovince',
                'type' => 'text',
                ],
                [
                'title' => 'Service Location Zip PostalCode',
                'value' => 'ServiceLocationZipPostalCode',
                'id' => 'servicelocationzippostalcode',
                'type' => 'text',
                ],
                [
                'title' => 'Units',
                'value' => 'Units',
                'id' => 'units',
                'type' => 'text',
                ],            
            ]            
        ],
        [
            'code' => Report::CENTRAL_REACH_CONTACTS_REPORT_CODE,
            'report_type' => 'EMR',
            'columns' => [
                [
                'title' => 'rn',
                'value' => 'rn',
                'id' => 'rn',
                'type' => 'text',
                ],
                [
                'title' => 'Id',
                'value' => 'Id',
                'id' => 'id',
                'type' => 'text',
                ],
                [
                'title' => 'Img Profile',
                'value' => 'ImgProfile',
                'id' => 'imgprofile',
                'type' => 'text',
                ],
                [
                'title' => 'Credentials',
                'value' => 'Credentials',
                'id' => 'credentials',
                'type' => 'text',
                ],
                [
                'title' => 'First Name',
                'value' => 'FirstName',
                'id' => 'firstname',
                'type' => 'text',
                ],
                [
                'title' => 'Last Name',
                'value' => 'LastName',
                'id' => 'lastname',
                'type' => 'text',
                ],
                [
                'title' => 'Permission ID',
                'value' => 'PermissionId',
                'id' => 'permissionid',
                'type' => 'text',
                ],
                [
                'title' => 'Email',
                'value' => 'Email',
                'id' => 'email',
                'type' => 'text',
                ],
                [
                'title' => 'Last Login Date',
                'value' => 'LastLoginDate',
                'id' => 'lastlogindate',
                'type' => 'date',
                ],
                [
                'title' => 'Guardian First Name',
                'value' => 'GuardianFirstName',
                'id' => 'guardianfirstname',
                'type' => 'text',
                ],
                [
                'title' => 'Guardian Last Name',
                'value' => 'GuardianLastName',
                'id' => 'guardianlastname',
                'type' => 'text',
                ],
                [
                'title' => 'Type ID',
                'value' => 'TypeId',
                'id' => 'typeid',
                'type' => 'text',
                ],
                [
                'title' => 'Is Active',
                'value' => 'IsActive',
                'id' => 'isactive',
                'type' => 'text',
                ],
                [
                'title' => 'Last Deactivated On',
                'value' => 'LastDeactivatedOn',
                'id' => 'lastdeactivatedon',
                'type' => 'text',
                ],
                [
                'title' => 'Last Deactivated By',
                'value' => 'LastDeactivatedBy',
                'id' => 'lastdeactivatedby',
                'type' => 'text',
                ],
                [
                'title' => 'Last Reactivated On',
                'value' => 'LastReactivatedOn',
                'id' => 'lastreactivatedon',
                'type' => 'text',
                ],
                [
                'title' => 'Last Reactivated By',
                'value' => 'LastReactivatedBy',
                'id' => 'lastreactivatedby',
                'type' => 'text',
                ],
                [
                'title' => 'Creation Date',
                'value' => 'CreationDate',
                'id' => 'creationdate',
                'type' => 'text',
                ],
                [
                'title' => 'Created By Contact ID',
                'value' => 'CreatedByContactId',
                'id' => 'createdbycontactid',
                'type' => 'text',
                ],
                [
                'title' => 'Created By Name',
                'value' => 'CreatedByName',
                'id' => 'createdbyname',
                'type' => 'text',
                ],
                [
                'title' => 'Type',
                'value' => 'Type',
                'id' => 'type',
                'type' => 'text',
                ],
                [
                'title' => 'Labels',
                'value' => 'Labels',
                'id' => 'labels',
                'type' => 'text',
                ],
                [
                'title' => 'Address Line1',
                'value' => 'AddressLine1',
                'id' => 'addressline1',
                'type' => 'text',
                ],
                [
                'title' => 'Address Line2',
                'value' => 'AddressLine2',
                'id' => 'addressline2',
                'type' => 'text',
                ],
                [
                'title' => 'City',
                'value' => 'City',
                'id' => 'city',
                'type' => 'text',
                ],
                [
                'title' => 'State Province',
                'value' => 'StateProvince',
                'id' => 'stateprovince',
                'type' => 'text',
                ],
                [
                'title' => 'Zip Postal Code',
                'value' => 'ZipPostalCode',
                'id' => 'zippostalcode',
                'type' => 'text',
                ],
                [
                'title' => 'Country',
                'value' => 'Country',
                'id' => 'country',
                'type' => 'text',
                ],
                [
                'title' => 'Phone Home',
                'value' => 'PhoneHome',
                'id' => 'phonehome',
                'type' => 'text',
                ],
                [
                'title' => 'Phone Cell',
                'value' => 'PhoneCell',
                'id' => 'phonecell',
                'type' => 'text',
                ],
                [
                'title' => 'Phone Work',
                'value' => 'PhoneWork',
                'id' => 'phonework',
                'type' => 'text',
                ],
                [
                'title' => 'Phone Fax',
                'value' => 'PhoneFax',
                'id' => 'phonefax',
                'type' => 'text',
                ],
                [
                'title' => 'Home Address Line1',
                'value' => 'HomeAddressLine1',
                'id' => 'homeaddressline1',
                'type' => 'text',
                ],
                [
                'title' => 'Home Address Line2',
                'value' => 'HomeAddressLine2',
                'id' => 'homeaddressline2',
                'type' => 'text',
                ],
                [
                'title' => 'Home City',
                'value' => 'HomeCity',
                'id' => 'homecity',
                'type' => 'text',
                ],
                [
                'title' => 'Home State Province',
                'value' => 'HomeStateProvince',
                'id' => 'homestateprovince',
                'type' => 'text',
                ],
                [
                'title' => 'Home Zip Postal Code',
                'value' => 'HomeZipPostalCode',
                'id' => 'homezippostalcode',
                'type' => 'text',
                ],
                [
                'title' => 'Home Country',
                'value' => 'HomeCountry',
                'id' => 'homecountry',
                'type' => 'text',
                ],
                [
                'title' => 'Home Phone Home',
                'value' => 'HomePhoneHome',
                'id' => 'homephonehome',
                'type' => 'text',
                ],
                [
                'title' => 'Home Phone Cell',
                'value' => 'HomePhoneCell',
                'id' => 'homephonecell',
                'type' => 'text',
                ],
                [
                'title' => 'Home Phone Work',
                'value' => 'HomePhoneWork',
                'id' => 'homephonework',
                'type' => 'text',
                ],
                [
                'title' => 'Primary Location ID',
                'value' => 'PrimaryLocationId',
                'id' => 'primarylocationid',
                'type' => 'text',
                ],
                [
                'title' => 'Primary Location Name',
                'value' => 'PrimaryLocationName',
                'id' => 'primarylocationname',
                'type' => 'text',
                ],
                [
                'title' => 'Birth Date',
                'value' => 'BirthDate',
                'id' => 'birthdate',
                'type' => 'date',
                ],
                [
                'title' => 'Gender',
                'value' => 'Gender',
                'id' => 'gender',
                'type' => 'text',
                ],
                [
                'title' => 'Principals',
                'value' => 'Principals',
                'id' => 'principals',
                'type' => 'text',
                ],
                [
                'title' => 'Primary Insurance Verification Status Code',
                'value' => 'PrimaryInsuranceVerificationStatusCode',
                'id' => 'primaryinsuranceverificationstatuscode',
                'type' => 'text',
                ],
                [
                'title' => 'Primary Insurance Last Verified',
                'value' => 'PrimaryInsuranceLastVerified',
                'id' => 'primaryinsurancelastverified',
                'type' => 'text',
                ],
                [
                'title' => 'Secondary Insurance Verification StatusCode',
                'value' => 'SecondaryInsuranceVerificationStatusCode',
                'id' => 'secondaryinsuranceverificationstatuscode',
                'type' => 'text',
                ],
                [
                'title' => 'Secondary Insurance Last Verified',
                'value' => 'SecondaryInsuranceLastVerified',
                'id' => 'secondaryinsurancelastverified',
                'type' => 'text',
                ],
                [
                'title' => 'Tertiary Insurance Verification Status Code',
                'value' => 'TertiaryInsuranceVerificationStatusCode',
                'id' => 'tertiaryinsuranceverificationstatuscode',
                'type' => 'text',
                ],
                [
                'title' => 'Tertiary Insurance Last Verified',
                'value' => 'Tertiary Insurance Last Verified',
                'id' => 'tertiaryinsurancelastverified',
                'type' => 'text',
                ],
                [
                'title' => 'Guarantor First Name',
                'value' => 'GuarantorFirstName',
                'id' => 'guarantorfirstname',
                'type' => 'text',
                ],
                [
                'title' => 'Guarantor Last Name',
                'value' => 'GuarantorLastName',
                'id' => 'guarantorlastname',
                'type' => 'text',
                ],
                [
                'title' => 'Hire Date',
                'value' => 'Hire Date',
                'id' => 'hiredate',
                'type' => 'text',
                ],
                [
                'title' => 'Termination Date',
                'value' => 'TerminationDate',
                'id' => 'terminationdate',
                'type' => 'text',
                ],
                [
                'title' => 'Additional Email',
                'value' => 'AdditionalEmail',
                'id' => 'additionalemail',
                'type' => 'text',
                ],
                [
                'title' => 'SSO Connection Status',
                'value' => 'SSOConnectionStatus',
                'id' => 'ssoconnectionstatus',
                'type' => 'text',
                ],            
            ]            
        ],
        [
            'code' => Report::CENTRAL_REACH_RECEIVABLES_WITH_BUCKETS_BY_DATE_OF_SERVICES_CODE,
            'report_type' => 'EMR',
            'columns' => [
                [
                'title' => 'ID',
                'value' => 'Id',
                'id' => 'id',
                'type' => 'text',
                ],
                [
                'title' => 'Insurance Type',
                'value' => 'InsuranceType',
                'id' => 'insurancetype',
                'type' => 'text',
                ],
                [
                'title' => 'Payor ID',
                'value' => 'PayorId',
                'id' => 'payorid',
                'type' => 'text',
                ],
                [
                'title' => 'Payor Name',
                'value' => 'PayorName',
                'id' => 'payorname',
                'type' => 'text',
                ],
                [
                'title' => 'Payor Nick Name',
                'value' => 'PayorNickName',
                'id' => 'payornickname',
                'type' => 'text',
                ],
                [
                'title' => 'Plan Name',
                'value' => 'PlanName',
                'id' => 'planname',
                'type' => 'text',
                ],
                [
                'title' => 'Client ID',
                'value' => 'ClientId',
                'id' => 'clientid',
                'type' => 'text',
                ],
                [
                'title' => 'Client Name',
                'value' => 'ClientName',
                'id' => 'clientname',
                'type' => 'text',
                ],
                [
                'title' => 'Client First Name',
                'value' => 'ClientFirstName',
                'id' => 'clientfirstname',
                'type' => 'text',
                ],
                [
                'title' => 'Client Last Name',
                'value' => 'ClientLastName',
                'id' => 'clientlastname',
                'type' => 'text',
                ],
                [
                'title' => 'Client Contact Labels',
                'value' => 'ClientContactLabels',
                'id' => 'clientcontactlabels',
                'type' => 'text',
                ],
                [
                'title' => 'Provider ID',
                'value' => 'ProviderId',
                'id' => 'providerid',
                'type' => 'text',
                ],
                [
                'title' => 'Provider Name',
                'value' => 'ProviderName',
                'id' => 'providername',
                'type' => 'text',
                ],
                [
                'title' => 'Provider First Name',
                'value' => 'ProviderFirstName',
                'id' => 'providerfirstname',
                'type' => 'text',
                ],
                [
                'title' => 'Provider Last Name',
                'value' => 'ProviderLastName',
                'id' => 'providerlastname',
                'type' => 'text',
                ],
                [
                'title' => 'Procedure Code ID',
                'value' => 'ProcedureCodeId',
                'id' => 'procedurecodeid',
                'type' => 'text',
                ],
                [
                'title' => 'Procedure Code',
                'value' => 'ProcedureCode',
                'id' => 'procedurecode',
                'type' => 'text',
                ],
                [
                'title' => 'First Claim ID',
                'value' => 'FirstClaimId',
                'id' => 'firstclaimid',
                'type' => 'text',
                ],
                [
                'title' => 'First Claim Date',
                'value' => 'FirstClaimDate',
                'id' => 'firstclaimdate',
                'type' => 'date',
                ],
                [
                'title' => 'Last Claim ID',
                'value' => 'LastClaimId',
                'id' => 'lastclaimid',
                'type' => 'text',
                ],
                [
                'title' => 'Last Claim Date',
                'value' => 'LastClaimDate',
                'id' => 'lastclaimdate',
                'type' => 'date',
                ],
                [
                'title' => 'First Invoice ID',
                'value' => 'FirstInvoiceId',
                'id' => 'firstinvoiceid',
                'type' => 'text',
                ],
                [
                'title' => 'First Invoice Date',
                'value' => 'FirstInvoiceDate',
                'id' => 'firstinvoicedate',
                'type' => 'date',
                ],
                [
                'title' => 'Last Invoice ID',
                'value' => 'LastInvoiceId',
                'id' => 'lastinvoiceid',
                'type' => 'text',
                ],
                [
                'title' => 'Last Invoice Date',
                'value' => 'LastInvoiceDate',
                'id' => 'lastinvoicedate',
                'type' => 'date',
                ],
                [
                'title' => 'Billing Entry Labels',
                'value' => 'BillingEntryLabels',
                'id' => 'billingentrylabels',
                'type' => 'text',
                ],
                [
                'title' => 'Service Date',
                'value' => 'ServiceDate',
                'id' => 'servicedate',
                'type' => 'date',
                ],
                [
                'title' => 'First Billed',
                'value' => 'FirstBilled',
                'id' => 'firstbilled',
                'type' => 'text',
                ],
                [
                'title' => 'Insurance Service Date 0_30',
                'value' => 'InsuranceServiceDate_0_30',
                'id' => 'insuranceservicedate_0_30',
                'type' => 'text',
                ],
                [
                'title' => 'Insurance Service Date 30_60',
                'value' => 'InsuranceServiceDate_30_60',
                'id' => 'insuranceservicedate_30_60',
                'type' => 'text',
                ],
                [
                'title' => 'Insurance Service Date 60_90',
                'value' => 'InsuranceServiceDate_60_90',
                'id' => 'insuranceservicedate_60_90',
                'type' => 'text',
                ],
                [
                'title' => 'Insurance Service Date 90_120',
                'value' => 'InsuranceServiceDate_90_120',
                'id' => 'insuranceservicedate_90_120',
                'type' => 'text',
                ],
                [
                'title' => 'Insurance Service Date 120_150',
                'value' => 'InsuranceServiceDate_120_150',
                'id' => 'insuranceservicedate_120_150',
                'type' => 'text',
                ],
                [
                'title' => 'Insurance Service Date 150_180',
                'value' => 'InsuranceServiceDate_150_180',
                'id' => 'insuranceservicedate_150_180',
                'type' => 'text',
                ],
                [
                'title' => 'Insurance Service Date 180_210',
                'value' => 'InsuranceServiceDate_180_210',
                'id' => 'insuranceservicedate_180_210',
                'type' => 'text',
                ],
                [
                'title' => 'Insurance Service Date 210_240',
                'value' => 'InsuranceServiceDate_210_240',
                'id' => 'insuranceservicedate_210_240',
                'type' => 'text',
                ],
                [
                'title' => 'Insurance Service Date 240_270',
                'value' => 'InsuranceServiceDate_240_270',
                'id' => 'insuranceservicedate_240_270',
                'type' => 'text',
                ],
                [
                'title' => 'Insurance Service Date 270_300',
                'value' => 'InsuranceServiceDate_270_300',
                'id' => 'insuranceservicedate_270_300',
                'type' => 'text',
                ],
                [
                'title' => 'Insurance Service Date 300_330',
                'value' => 'InsuranceServiceDate_300_330',
                'id' => 'insuranceservicedate_300_330',
                'type' => 'text',
                ],
                [
                'title' => 'Insurance Service Date 330_365',
                'value' => 'InsuranceServiceDate_330_365',
                'id' => 'insuranceservicedate_330_365',
                'type' => 'text',
                ],
                [
                'title' => 'Insurance Service Date 365',
                'value' => 'InsuranceServiceDate_365',
                'id' => 'insuranceservicedate_365',
                'type' => 'text',
                ],
                [
                'title' => 'Patient Service Date 0_30',
                'value' => 'PatientServiceDate_0_30',
                'id' => 'patientservicedate_0_30',
                'type' => 'text',
                ],
                [
                'title' => 'Patient Service Date 30_60',
                'value' => 'PatientServiceDate_30_60',
                'id' => 'patientservicedate_30_60',
                'type' => 'text',
                ],
                [
                'title' => 'Patient Service Date 60_90',
                'value' => 'PatientServiceDate_60_90',
                'id' => 'patientservicedate_60_90',
                'type' => 'text',
                ],
                [
                'title' => 'Patient Service Date 90_120',
                'value' => 'PatientServiceDate_90_120',
                'id' => 'patientservicedate_90_120',
                'type' => 'text',
                ],
                [
                'title' => 'Patient Service Date 120_150',
                'value' => 'PatientServiceDate_120_150',
                'id' => 'patientservicedate_120_150',
                'type' => 'text',
                ],
                [
                'title' => 'Patient Service Date 150_180',
                'value' => 'PatientServiceDate_150_180',
                'id' => 'patientservicedate_150_180',
                'type' => 'text',
                ],
                [
                'title' => 'Patient Service Date 180_210',
                'value' => 'PatientServiceDate_180_210',
                'id' => 'patientservicedate_180_210',
                'type' => 'text',
                ],
                [
                'title' => 'Patient Service Date 210_240',
                'value' => 'PatientServiceDate_210_240',
                'id' => 'patientservicedate_210_240',
                'type' => 'text',
                ],
                [
                'title' => 'Patient Service Date 240_270',
                'value' => 'PatientServiceDate_240_270',
                'id' => 'patientservicedate_240_270',
                'type' => 'text',
                ],
                [
                'title' => 'Patient Service Date 270_300',
                'value' => 'PatientServiceDate_270_300',
                'id' => 'patientservicedate_270_300',
                'type' => 'text',
                ],
                [
                'title' => 'Patient Service Date 300_330',
                'value' => 'PatientServiceDate_300_330',
                'id' => 'patientservicedate_300_330',
                'type' => 'text',
                ],
                [
                'title' => 'Patient Service Date 330_365',
                'value' => 'PatientServiceDate_330_365',
                'id' => 'patientservicedate_330_365',
                'type' => 'text',
                ],
                [
                'title' => 'Patient Service Date 365',
                'value' => 'PatientServiceDate_365',
                'id' => 'patientservicedate_365',
                'type' => 'text',
                ],
                [
                'title' => 'Insurance First Billed 0_30',
                'value' => 'InsuranceFirstBilled_0_30',
                'id' => 'insurancefirstbilled_0_30',
                'type' => 'text',
                ],
                [
                'title' => 'Insurance First Billed 30_60',
                'value' => 'InsuranceFirstBilled_30_60',
                'id' => 'insurancefirstbilled_30_60',
                'type' => 'text',
                ],
                [
                'title' => 'Insurance First Billed 60_90',
                'value' => 'InsuranceFirstBilled_60_90',
                'id' => 'insurancefirstbilled_60_90',
                'type' => 'text',
                ],
                [
                'title' => 'Insurance First Billed 90_120',
                'value' => 'InsuranceFirstBilled_90_120',
                'id' => 'insurancefirstbilled_90_120',
                'type' => 'text',
                ],
                [
                'title' => 'Insurance First Billed 120_150',
                'value' => 'InsuranceFirstBilled_120_150',
                'id' => 'insurancefirstbilled_120_150',
                'type' => 'text',
                ],
                [
                'title' => 'Insurance First Billed 150_180',
                'value' => 'InsuranceFirstBilled_150_180',
                'id' => 'insurancefirstbilled_150_180',
                'type' => 'text',
                ],
                [
                'title' => 'Insurance First Billed 180_210',
                'value' => 'InsuranceFirstBilled_180_210',
                'id' => 'insurancefirstbilled_180_210',
                'type' => 'text',
                ],
                [
                'title' => 'Insurance First Billed 210_240',
                'value' => 'InsuranceFirstBilled_210_240',
                'id' => 'insurancefirstbilled_210_240',
                'type' => 'text',
                ],
                [
                'title' => 'Insurance First Billed 240_270',
                'value' => 'InsuranceFirstBilled_240_270',
                'id' => 'insurancefirstbilled_240_270',
                'type' => 'text',
                ],
                [
                'title' => 'Insurance First Billed 270_300',
                'value' => 'InsuranceFirstBilled_270_300',
                'id' => 'insurancefirstbilled_270_300',
                'type' => 'text',
                ],
                [
                'title' => 'Insurance First Billed 300_330',
                'value' => 'InsuranceFirstBilled_300_330',
                'id' => 'insurancefirstbilled_300_330',
                'type' => 'text',
                ],
                [
                'title' => 'Insurance First Billed 330_365',
                'value' => 'InsuranceFirstBilled_330_365',
                'id' => 'insurancefirstbilled_330_365',
                'type' => 'text',
                ],
                [
                'title' => 'Insurance First Billed 365',
                'value' => 'InsuranceFirstBilled_365',
                'id' => 'insurancefirstbilled_365',
                'type' => 'text',
                ],
                [
                'title' => 'Patient First Billed 0_30',
                'value' => 'PatientFirstBilled_0_30',
                'id' => 'patientfirstbilled_0_30',
                'type' => 'text',
                ],
                [
                'title' => 'Patient First Billed 30_60',
                'value' => 'PatientFirstBilled_30_60',
                'id' => 'patientfirstbilled_30_60',
                'type' => 'text',
                ],
                [
                'title' => 'Patient First Billed 60_90',
                'value' => 'PatientFirstBilled_60_90',
                'id' => 'patientfirstbilled_60_90',
                'type' => 'text',
                ],
                [
                'title' => 'Patient First Billed 90_120',
                'value' => 'PatientFirstBilled_90_120',
                'id' => 'patientfirstbilled_90_120',
                'type' => 'text',
                ],
                [
                'title' => 'Patient First Billed 120_150',
                'value' => 'PatientFirstBilled_120_150',
                'id' => 'patientfirstbilled_120_150',
                'type' => 'text',
                ],
                [
                'title' => 'Patient First Billed 150_180',
                'value' => 'PatientFirstBilled_150_180',
                'id' => 'patientfirstbilled_150_180',
                'type' => 'text',
                ],
                [
                'title' => 'Patient First Billed 180_210',
                'value' => 'PatientFirstBilled_180_210',
                'id' => 'patientfirstbilled_180_210',
                'type' => 'text',
                ],
                [
                'title' => 'Patient First Billed 210_240',
                'value' => 'PatientFirstBilled_210_240',
                'id' => 'patientfirstbilled_210_240',
                'type' => 'text',
                ],
                [
                'title' => 'Patient First Billed 240_270',
                'value' => 'PatientFirstBilled_240_270',
                'id' => 'patientfirstbilled_240_270',
                'type' => 'text',
                ],
                [
                'title' => 'Patient First Billed 270_300',
                'value' => 'PatientFirstBilled_270_300',
                'id' => 'patientfirstbilled_270_300',
                'type' => 'text',
                ],
                [
                'title' => 'Patient First Billed 300_330',
                'value' => 'PatientFirstBilled_300_330',
                'id' => 'patientfirstbilled_300_330',
                'type' => 'text',
                ],
                [
                'title' => 'Patient First Billed 330_365',
                'value' => 'PatientFirstBilled_330_365',
                'id' => 'patientfirstbilled_330_365',
                'type' => 'text',
                ],
                [
                'title' => 'Patient First Billed 365',
                'value' => 'PatientFirstBilled_365',
                'id' => 'patientfirstbilled_365',
                'type' => 'text',
                ],
                [
                'title' => 'Charges Insurance',
                'value' => 'ChargesInsurance',
                'id' => 'chargesinsurance',
                'type' => 'text',
                ],
                [
                'title' => 'Charges Agreed Insurance',
                'value' => 'ChargesAgreedInsurance',
                'id' => 'chargesagreedinsurance',
                'type' => 'text',
                ],
                [
                'title' => 'Charges Patient',
                'value' => 'ChargesPatient',
                'id' => 'chargespatient',
                'type' => 'text',
                ],
                [
                'title' => 'Payments Insurance',
                'value' => 'PaymentsInsurance',
                'id' => 'paymentsinsurance',
                'type' => 'text',
                ],
                [
                'title' => 'Payments Patient',
                'value' => 'PaymentsPatient',
                'id' => 'paymentspatient',
                'type' => 'text',
                ],
                [
                'title' => 'Sales Adjustments Insurance',
                'value' => 'SalesAdjustmentsInsurance',
                'id' => 'salesadjustmentsinsurance',
                'type' => 'text',
                ],
                [
                'title' => 'Sales Adjustments Patient',
                'value' => 'SalesAdjustmentsPatient',
                'id' => 'salesadjustmentspatient',
                'type' => 'text',
                ],
                [
                'title' => 'Bad Debt Insurance',
                'value' => 'BadDebtInsurance',
                'id' => 'baddebtinsurance',
                'type' => 'text',
                ],
                [
                'title' => 'Bad Debt Patient',
                'value' => 'BadDebtPatient',
                'id' => 'baddebtpatient',
                'type' => 'text',
                ],
                [
                'title' => 'Last Billed',
                'value' => 'LastBilled',
                'id' => 'lastbilled',
                'type' => 'text',
                ],
                [
                'title' => 'Days Since Date Of Service',
                'value' => 'DaysSinceDateOfService',
                'id' => 'dayssincedateofservice',
                'type' => 'text',
                ],
                [
                'title' => 'Days Since First Billed',
                'value' => 'DaysSinceFirstBilled',
                'id' => 'dayssincefirstbilled',
                'type' => 'text',
                ],
                [
                'title' => 'Days Since Last Billed',
                'value' => 'DaysSinceLastBilled',
                'id' => 'dayssincelastbilled',
                'type' => 'text',
                ],
                [
                'title' => 'Charge Rate',
                'value' => 'ChargeRate',
                'id' => 'chargerate',
                'type' => 'text',
                ],
                [
                'title' => 'Charge Rate Agreed',
                'value' => 'ChargeRateAgreed',
                'id' => 'chargerateagreed',
                'type' => 'text',
                ],
                [
                'title' => 'Group ID',
                'value' => 'GroupId',
                'id' => 'groupid',
                'type' => 'text',
                ],
                [
                'title' => 'Group Count',
                'value' => 'GroupCount',
                'id' => 'groupcount',
                'type' => 'text',
                ],
                [
                'title' => 'Creation Date',
                'value' => 'CreationDate',
                'id' => 'creationdate',
                'type' => 'date',
                ],
                [
                'title' => 'Time Worked From',
                'value' => 'TimeWorkedFrom',
                'id' => 'timeworkedfrom',
                'type' => 'text',
                ],
                [
                'title' => 'Time Worked To',
                'value' => 'TimeWorkedTo',
                'id' => 'timeworkedto',
                'type' => 'text',
                ],
                [
                'title' => 'Drive Time Charges',
                'value' => 'DriveTimeCharges',
                'id' => 'drivetimecharges',
                'type' => 'text',
                ],
                [
                'title' => 'Mileage Charges',
                'value' => 'MileageCharges',
                'id' => 'mileagecharges',
                'type' => 'text',
                ],
                [
                'title' => 'Client Location Name',
                'value' => 'ClientLocationName',
                'id' => 'clientlocationname',
                'type' => 'text',
                ],
                [
                'title' => 'Client Location Address Line1',
                'value' => 'ClientLocationAddressLine1',
                'id' => 'clientlocationaddressline1',
                'type' => 'text',
                ],
                [
                'title' => 'Client Location Address Line2',
                'value' => 'ClientLocationAddressLine2',
                'id' => 'clientlocationaddressline2',
                'type' => 'text',
                ],
                [
                'title' => 'Client Location City',
                'value' => 'ClientLocationCity',
                'id' => 'clientlocationcity',
                'type' => 'text',
                ],
                [
                'title' => 'Client Location State Province',
                'value' => 'ClientLocationStateProvince',
                'id' => 'clientlocationstateprovince',
                'type' => 'text',
                ],
                [
                'title' => 'Client Location Zip PostalCode',
                'value' => 'ClientLocationZipPostalCode',
                'id' => 'clientlocationzippostalcode',
                'type' => 'text',
                ],
                [
                'title' => 'Provider Location Name',
                'value' => 'ProviderLocationName',
                'id' => 'providerlocationname',
                'type' => 'text',
                ],
                [
                'title' => 'Provider Location Address Line1',
                'value' => 'ProviderLocationAddressLine1',
                'id' => 'providerlocationaddressline1',
                'type' => 'text',
                ],
                [
                'title' => 'Provider Location Address Line2',
                'value' => 'ProviderLocationAddressLine2',
                'id' => 'providerlocationaddressline2',
                'type' => 'text',
                ],
                [
                'title' => 'Provider Location City',
                'value' => 'ProviderLocationCity',
                'id' => 'providerlocationcity',
                'type' => 'text',
                ],
                [
                'title' => 'Provider Location State Province',
                'value' => 'ProviderLocationStateProvince',
                'id' => 'providerlocationstateprovince',
                'type' => 'text',
                ],
                [
                'title' => 'Provider Location Zip Postal Code',
                'value' => 'ProviderLocationZipPostalCode',
                'id' => 'providerlocationzippostalcode',
                'type' => 'text',
                ],
                [
                'title' => 'Service Location Name',
                'value' => 'ServiceLocationName',
                'id' => 'servicelocationname',
                'type' => 'text',
                ],
                [
                'title' => 'Service Location Address Line1',
                'value' => 'ServiceLocationAddressLine1',
                'id' => 'servicelocationaddressline1',
                'type' => 'text',
                ],
                [
                'title' => 'Service Location Address Line2',
                'value' => 'ServiceLocationAddressLine2',
                'id' => 'servicelocationaddressline2',
                'type' => 'text',
                ],
                [
                'title' => 'Service Location City',
                'value' => 'ServiceLocationCity',
                'id' => 'servicelocationcity',
                'type' => 'text',
                ],
                [
                'title' => 'Service Location State Province',
                'value' => 'ServiceLocationStateProvince',
                'id' => 'servicelocationstateprovince',
                'type' => 'text',
                ],
                [
                'title' => 'Service Location Zip Postal Code',
                'value' => 'ServiceLocationZipPostalCode',
                'id' => 'servicelocationzippostalcode',
                'type' => 'text',
                ],
                [
                'title' => 'Units',
                'value' => 'Units',
                'id' => 'units',
                'type' => 'text',
                ],            
            ]            
        ],
        [
            'code' => Report::KLEIN_CENSUS_REPORT_CODE,
            'report_type' => 'EMR',
            'columns' => [
                [
                'title' => 'Internal Facility ID',
                'value' => 'internalfacilityid',
                'id' => 'internalfacilityid',
                'type' => 'text',
                ],
                [
                'title' => 'Facility Name',
                'value' => 'facilityname',
                'id' => 'facilityname',
                'type' => 'text',
                ],
                [
                'title' => 'C First',
                'value' => 'cfirst',
                'id' => 'cfirst',
                'type' => 'text',
                ],
                [
                'title' => 'C Middle',
                'value' => 'cmiddle',
                'id' => 'cmiddle',
                'type' => 'text',
                ],
                [
                'title' => 'C Last',
                'value' => 'clast',
                'id' => 'clast',
                'type' => 'text',
                ],
                [
                'title' => 'nsystemno',
                'value' => 'nsystemno',
                'id' => 'nsystemno',
                'type' => 'text',
                ],
                [
                'title' => 'C Name',
                'value' => 'cname',
                'id' => 'cname',
                'type' => 'text',
                ],
                [
                'title' => 'N Days',
                'value' => 'ndays',
                'id' => 'ndays',
                'type' => 'text',
                ],
                [
                'title' => 'D Start',
                'value' => 'dstart',
                'id' => 'dstart',
                'type' => 'text',
                ],
                [
                'title' => 'D Stop',
                'value' => 'dstop',
                'id' => 'dstop',
                'type' => 'text',
                ],
                [
                'title' => 'C Type',
                'value' => 'ctype',
                'id' => 'ctype',
                'type' => 'text',
                ],
                [
                'title' => 'C Payor',
                'value' => 'cpayor',
                'id' => 'cpayor',
                'type' => 'text',
                ],
                [
                'title' => 'cco payor',
                'value' => 'ccopayor',
                'id' => 'ccopayor',
                'type' => 'text',
                ],
                [
                'title' => 'Crater ugscd',
                'value' => 'craterugscd',
                'id' => 'craterugscd',
                'type' => 'text',
                ],
                [
                'title' => 'sched',
                'value' => 'csched',
                'id' => 'csched',
                'type' => 'text',
                ],
                [
                'title' => 'nbaserate',
                'value' => 'nbaserate',
                'id' => 'nbaserate',
                'type' => 'text',
                ],
                [
                'title' => 'N Copay',
                'value' => 'ncopay',
                'id' => 'ncopay',
                'type' => 'text',
                ],
                [
                'title' => 'Cass Type',
                'value' => 'casstype',
                'id' => 'casstype',
                'type' => 'text',
                ],
                [
                'title' => 'nprrate',
                'value' => 'nprrate',
                'id' => 'nprrate',
                'type' => 'text',
                ],
                [
                'title' => 'ccounty',
                'value' => 'ccounty',
                'id' => 'ccounty',
                'type' => 'text',
                ],
                [
                'title' => 'dadm',
                'value' => 'dadm',
                'id' => 'dadm',
                'type' => 'text',
                ],
                [
                'title' => 'ddis',
                'value' => 'ddis',
                'id' => 'ddis',
                'type' => 'text',
                ],
                [
                'title' => 'lbtend',
                'value' => 'lbtend',
                'id' => 'lbtend',
                'type' => 'text',
                ],
                [
                'title' => 'nratepct',
                'value' => 'nratepct',
                'id' => 'nratepct',
                'type' => 'text',
                ],
                [
                'title' => 'cresdent id',
                'value' => 'cresdentid',
                'id' => 'cresdentid',
                'type' => 'text',
                ],
                [
                'title' => 'cresstay id',
                'value' => 'cresstayid',
                'id' => 'cresstayid',
                'type' => 'text',
                ],
                [
                'title' => 'crespay id',
                'value' => 'crespayid',
                'id' => 'crespayid',
                'type' => 'text',
                ],
                [
                'title' => 'lfirst 20',
                'value' => 'lfirst20',
                'id' => 'lfirst20',
                'type' => 'text',
                ],
                [
                'title' => 'L Pending',
                'value' => 'lpending',
                'id' => 'lpending',
                'type' => 'text',
                ],
                [
                'title' => 'C Disunit',
                'value' => 'cdisunit',
                'id' => 'cdisunit',
                'type' => 'text',
                ],
                [
                'title' => 'C Disunitid',
                'value' => 'cdisunitid',
                'id' => 'cdisunitid',
                'type' => 'text',
                ],
                [
                'title' => 'cspratetype id',
                'value' => 'cspratetypeid',
                'id' => 'cspratetypeid',
                'type' => 'text',
                ],
                [
                'title' => 'cpayorrefnum',
                'value' => 'cpayorrefnum',
                'id' => 'cpayorrefnum',
                'type' => 'text',
                ],
                [
                'title' => 'cauthno',
                'value' => 'cauthno',
                'id' => 'cauthno',
                'type' => 'text',
                ],
                [
                'title' => 'cpayor name',
                'value' => 'cpayorname',
                'id' => 'cpayorname',
                'type' => 'text',
                ],
                [
                'title' => 'Payer Type',
                'value' => 'payertype',
                'id' => 'payertype',
                'type' => 'text',
                ],
                [
                'title' => 'C Payor Grid',
                'value' => 'cpayorgrid',
                'id' => 'cpayorgrid',
                'type' => 'text',
                ],
                [
                'title' => 'chmo type',
                'value' => 'chmotype',
                'id' => 'chmotype',
                'type' => 'text',
                ],
                [
                'title' => 'ARP Company ID',
                'value' => 'ARP_Company_ID',
                'id' => 'arp_company_id',
                'type' => 'text',
                ],
                [
                'title' => 'Klein Company ID',
                'value' => 'Klein_Company_ID',
                'id' => 'klein_company_id',
                'type' => 'text',
                ],
                [
                'title' => 'Company Name',
                'value' => 'Company_Name',
                'id' => 'company_name',
                'type' => 'text',
                ],            
            ]            
        ],
        [
            'code' => Report::CENTRAL_REACH_AUTHORIZATION_REPORT_CODE,
            'report_type' => 'EMR',
            'columns' => [
                [
                'title' => 'ID',
                'value' => 'Id',
                'id' => 'id',
                'type' => 'text',
                ],
                [
                'title' => 'Resource ID',
                'value' => 'ResourceId',
                'id' => 'resourceid',
                'type' => 'text',
                ],
                [
                'title' => 'Is Active',
                'value' => 'IsActive',
                'id' => 'isactive',
                'type' => 'text',
                ],
                [
                'title' => 'Allow Over Bill Hours',
                'value' => 'AllowOverBillHours',
                'id' => 'allowoverbillhours',
                'type' => 'text',
                ],
                [
                'title' => 'Allow Over Bill Units',
                'value' => 'AllowOverBillUnits',
                'id' => 'allowoverbillunits',
                'type' => 'text',
                ],
                [
                'title' => 'Allow Over Bill Amount',
                'value' => 'AllowOverBillAmount',
                'id' => 'allowoverbillamount',
                'type' => 'text',
                ],
                [
                'title' => 'Allow Over Bill Visits',
                'value' => 'AllowOverBillVisits',
                'id' => 'allowoverbillvisits',
                'type' => 'text',
                ],
                [
                'title' => 'Allow Over Bill Hours Total',
                'value' => 'AllowOverBillHoursTotal',
                'id' => 'allowoverbillhourstotal',
                'type' => 'text',
                ],
                [
                'title' => 'Allow Over Bill Units Total',
                'value' => 'AllowOverBillUnitsTotal',
                'id' => 'allowoverbillunitstotal',
                'type' => 'text',
                ],
                [
                'title' => 'Allow Over Bill Amount Total',
                'value' => 'AllowOverBillAmountTotal',
                'id' => 'allowoverbillamounttotal',
                'type' => 'text',
                ],
                [
                'title' => 'Allow Over Bill Visits Total',
                'value' => 'AllowOverBillVisitsTotal',
                'id' => 'allowoverbillvisitstotal',
                'type' => 'text',
                ],
                [
                'title' => 'Enable Validation',
                'value' => 'EnableValidation',
                'id' => 'enablevalidation',
                'type' => 'text',
                ],
                [
                'title' => 'Authorization Number',
                'value' => 'AuthorizationNumber',
                'id' => 'authorizationnumber',
                'type' => 'text',
                ],
                [
                'title' => 'Tasks Completed',
                'value' => 'TasksCompleted',
                'id' => 'taskscompleted',
                'type' => 'text',
                ],
                [
                'title' => 'Tasks',
                'value' => 'Tasks',
                'id' => 'tasks',
                'type' => 'text',
                ],
                [
                'title' => 'Num Tasks Overdue',
                'value' => 'NumTasksOverdue',
                'id' => 'numtasksoverdue',
                'type' => 'text',
                ],
                [
                'title' => 'Num Tasks Day Match',
                'value' => 'NumTasksDayMatch',
                'id' => 'numtasksdaymatch',
                'type' => 'text',
                ],
                [
                'title' => 'Num Tasks Week Match',
                'value' => 'NumTasksWeekMatch',
                'id' => 'numtasksweekmatch',
                'type' => 'text',
                ],
                [
                'title' => 'Service Codes',
                'value' => 'ServiceCodes',
                'id' => 'servicecodes',
                'type' => 'text',
                ],
                [
                'title' => 'Follow Up Service Codes',
                'value' => 'FollowUpServiceCodes',
                'id' => 'followupservicecodes',
                'type' => 'text',
                ],
                [
                'title' => 'Follow Up Start Date',
                'value' => 'FollowUpStartDate',
                'id' => 'followupstartdate',
                'type' => 'date',
                ],
                [
                'title' => 'Follow Up End Date',
                'value' => 'FollowUpEndDate',
                'id' => 'followupenddate',
                'type' => 'date',
                ],
                [
                'title' => 'Follow Up ID',
                'value' => 'FollowUpId',
                'id' => 'followupid',
                'type' => 'text',
                ],
                [
                'title' => 'Follow Up Resource ID',
                'value' => 'FollowUpResourceId',
                'id' => 'followupresourceid',
                'type' => 'text',
                ],
                [
                'title' => 'Follow Up Authorization Number',
                'value' => 'FollowUpAuthorizationNumber',
                'id' => 'followupauthorizationnumber',
                'type' => 'number',
                ],
                [
                'title' => 'client ID',
                'value' => 'clientId',
                'id' => 'clientid',
                'type' => 'text',
                ],
                [
                'title' => 'client Name',
                'value' => 'clientName',
                'id' => 'clientname',
                'type' => 'text',
                ],
                [
                'title' => 'Client Full Name',
                'value' => 'ClientFullName',
                'id' => 'clientfullname',
                'type' => 'text',
                ],
                [
                'title' => 'frequency',
                'value' => 'frequency',
                'id' => 'frequency',
                'type' => 'text',
                ],
                [
                'title' => 'manager ID',
                'value' => 'managerId',
                'id' => 'managerid',
                'type' => 'text',
                ],
                [
                'title' => 'manager Name',
                'value' => 'managerName',
                'id' => 'managername',
                'type' => 'text',
                ],
                [
                'title' => 'implementer ID',
                'value' => 'implementerId',
                'id' => 'implementerid',
                'type' => 'text',
                ],
                [
                'title' => 'implementer Name',
                'value' => 'implementerName',
                'id' => 'implementername',
                'type' => 'text',
                ],
                [
                'title' => 'Payor ID',
                'value' => 'PayorId',
                'id' => 'payorid',
                'type' => 'text',
                ],
                [
                'title' => 'Payor',
                'value' => 'Payor',
                'id' => 'payor',
                'type' => 'text',
                ],
                [
                'title' => 'Actual Start Date',
                'value' => 'ActualStartDate',
                'id' => 'actualstartdate',
                'type' => 'date',
                ],
                [
                'title' => 'Actual End Date',
                'value' => 'ActualEndDate',
                'id' => 'actualenddate',
                'type' => 'date',
                ],
                [
                'title' => 'Authorized Hours Month',
                'value' => 'AuthorizedHoursMonth',
                'id' => 'authorizedhoursmonth',
                'type' => 'text',
                ],
                [
                'title' => 'Authorized Amount Month',
                'value' => 'AuthorizedAmountMonth',
                'id' => 'authorizedamountmonth',
                'type' => 'text',
                ],
                [
                'title' => 'Authorized Units Month',
                'value' => 'AuthorizedUnitsMonth',
                'id' => 'authorizedunitsmonth',
                'type' => 'text',
                ],
                [
                'title' => 'Authorized Visits Month',
                'value' => 'AuthorizedVisitsMonth',
                'id' => 'authorizedvisitsmonth',
                'type' => 'text',
                ],
                [
                'title' => 'Authorized Amount All',
                'value' => 'AuthorizedAmountAll',
                'id' => 'authorizedamountall',
                'type' => 'text',
                ],
                [
                'title' => 'Authorized Hours All',
                'value' => 'AuthorizedHoursAll',
                'id' => 'authorizedhoursall',
                'type' => 'text',
                ],
                [
                'title' => 'Authorized Units All',
                'value' => 'AuthorizedUnitsAll',
                'id' => 'authorizedunitsall',
                'type' => 'text',
                ],
                [
                'title' => 'Authorized Visits All',
                'value' => 'AuthorizedVisitsAll',
                'id' => 'authorizedvisitsall',
                'type' => 'text',
                ],
                [
                'title' => 'Worked Visits Month',
                'value' => 'WorkedVisitsMonth',
                'id' => 'workedvisitsmonth',
                'type' => 'text',
                ],
                [
                'title' => 'Worked Units Month',
                'value' => 'WorkedUnitsMonth',
                'id' => 'workedunitsmonth',
                'type' => 'text',
                ],
                [
                'title' => 'Worked Amount Month',
                'value' => 'WorkedAmountMonth',
                'id' => 'workedamountmonth',
                'type' => 'text',
                ],
                [
                'title' => 'Worked Amount Agreed Month',
                'value' => 'WorkedAmountAgreedMonth',
                'id' => 'workedamountagreedmonth',
                'type' => 'text',
                ],
                [
                'title' => 'Worked Hours Month',
                'value' => 'WorkedHoursMonth',
                'id' => 'workedhoursmonth',
                'type' => 'text',
                ],
                [
                'title' => 'Worked Visits All',
                'value' => 'WorkedVisitsAll',
                'id' => 'workedvisitsall',
                'type' => 'text',
                ],
                [
                'title' => 'Worked Units All',
                'value' => 'WorkedUnitsAll',
                'id' => 'workedunitsall',
                'type' => 'text',
                ],
                [
                'title' => 'Worked Amount All',
                'value' => 'WorkedAmountAll',
                'id' => 'workedamountall',
                'type' => 'text',
                ],
                [
                'title' => 'Worked Amount Agreed All',
                'value' => 'WorkedAmountAgreedAll',
                'id' => 'workedamountagreedall',
                'type' => 'text',
                ],
                [
                'title' => 'Worked Hours All',
                'value' => 'WorkedHoursAll',
                'id' => 'workedhoursall',
                'type' => 'text',
                ],
                [
                'title' => 'Worked Visits Auth Range',
                'value' => 'WorkedVisitsAuthRange',
                'id' => 'workedvisitsauthrange',
                'type' => 'text',
                ],
                [
                'title' => 'Worked Units Auth Range',
                'value' => 'WorkedUnitsAuthRange',
                'id' => 'workedunitsauthrange',
                'type' => 'text',
                ],
                [
                'title' => 'Worked Amount Auth Range',
                'value' => 'WorkedAmountAuthRange',
                'id' => 'workedamountauthrange',
                'type' => 'text',
                ],
                [
                'title' => 'Worked Amount Agreed Auth Range',
                'value' => 'WorkedAmountAgreedAuthRange',
                'id' => 'workedamountagreedauthrange',
                'type' => 'text',
                ],
                [
                'title' => 'Worked Hours Auth Range',
                'value' => 'WorkedHoursAuthRange',
                'id' => 'workedhoursauthrange',
                'type' => 'text',
                ],
                [
                'title' => 'Scheduled Visits Month',
                'value' => 'ScheduledVisitsMonth',
                'id' => 'scheduledvisitsmonth',
                'type' => 'text',
                ],
                [
                'title' => 'Scheduled Hours Month',
                'value' => 'ScheduledHoursMonth',
                'id' => 'scheduledhoursmonth',
                'type' => 'text',
                ],
                [
                'title' => 'Scheduled Units Month',
                'value' => 'ScheduledUnitsMonth',
                'id' => 'scheduledunitsmonth',
                'type' => 'text',
                ],
                [
                'title' => 'Scheduled Visits Month Pending',
                'value' => 'ScheduledVisitsMonthPending',
                'id' => 'scheduledvisitsmonthpending',
                'type' => 'text',
                ],
                [
                'title' => 'Scheduled Hours Month Pending',
                'value' => 'ScheduledHoursMonthPending',
                'id' => 'scheduledhoursmonthpending',
                'type' => 'text',
                ],
                [
                'title' => 'Scheduled Units Month Pending',
                'value' => 'ScheduledUnitsMonthPending',
                'id' => 'scheduledunitsmonthpending',
                'type' => 'text',
                ],
                [
                'title' => 'Scheduled Visits Pending All',
                'value' => 'ScheduledVisitsPendingAll',
                'id' => 'scheduledvisitspendingall',
                'type' => 'text',
                ],
                [
                'title' => 'Scheduled Hours Pending All',
                'value' => 'ScheduledHoursPendingAll',
                'id' => 'scheduledhourspendingall',
                'type' => 'text',
                ],
                [
                'title' => 'Scheduled Units Pending All',
                'value' => 'ScheduledUnitsPendingAll',
                'id' => 'scheduledunitspendingall',
                'type' => 'text',
                ],
                [
                'title' => 'Scheduled Visits Pending Auth Range',
                'value' => 'ScheduledVisitsPendingAuthRange',
                'id' => 'scheduledvisitspendingauthrange',
                'type' => 'text',
                ],
                [
                'title' => 'Scheduled Hours Pending Auth Range',
                'value' => 'ScheduledHoursPendingAuthRange',
                'id' => 'scheduledhourspendingauthrange',
                'type' => 'text',
                ],
                [
                'title' => 'Scheduled Units Pending Auth Range',
                'value' => 'ScheduledUnitsPendingAuthRange',
                'id' => 'scheduledunitspendingauthrange',
                'type' => 'text',
                ],
                [
                'title' => 'Scheduled Amount Month',
                'value' => 'ScheduledAmountMonth',
                'id' => 'scheduledamountmonth',
                'type' => 'text',
                ],
                [
                'title' => 'Scheduled Amount Agreed Month',
                'value' => 'ScheduledAmountAgreedMonth',
                'id' => 'scheduledamountagreedmonth',
                'type' => 'text',
                ],
                [
                'title' => 'Scheduled Visits All',
                'value' => 'ScheduledVisitsAll',
                'id' => 'scheduledvisitsall',
                'type' => 'text',
                ],
                [
                'title' => 'Scheduled Hours All',
                'value' => 'ScheduledHoursAll',
                'id' => 'scheduledhoursall',
                'type' => 'text',
                ],
                [
                'title' => 'Scheduled Units All',
                'value' => 'ScheduledUnitsAll',
                'id' => 'scheduledunitsall',
                'type' => 'text',
                ],
                [
                'title' => 'Scheduled Amount All',
                'value' => 'ScheduledAmountAll',
                'id' => 'scheduledamountall',
                'type' => 'text',
                ],
                [
                'title' => 'Scheduled Amount Agreed All',
                'value' => 'ScheduledAmountAgreedAll',
                'id' => 'scheduledamountagreedall',
                'type' => 'text',
                ],
                [
                'title' => 'Scheduled Visits Auth Range',
                'value' => 'ScheduledVisitsAuthRange',
                'id' => 'scheduledvisitsauthrange',
                'type' => 'text',
                ],
                [
                'title' => 'Scheduled Hours Auth Range',
                'value' => 'ScheduledHoursAuthRange',
                'id' => 'scheduledhoursauthrange',
                'type' => 'text',
                ],
                [
                'title' => 'Scheduled Units Auth Range',
                'value' => 'ScheduledUnitsAuthRange',
                'id' => 'scheduledunitsauthrange',
                'type' => 'text',
                ],
                [
                'title' => 'Scheduled Amount Auth Range',
                'value' => 'ScheduledAmountAuthRange',
                'id' => 'scheduledamountauthrange',
                'type' => 'text',
                ],
                [
                'title' => 'Scheduled Amount Agreed Auth Range',
                'value' => 'ScheduledAmountAgreedAuthRange',
                'id' => 'scheduledamountagreedauthrange',
                'type' => 'text',
                ],
                [
                'title' => 'Converted Visits Month',
                'value' => 'ConvertedVisitsMonth',
                'id' => 'convertedvisitsmonth',
                'type' => 'text',
                ],
                [
                'title' => 'Converted Hours Month',
                'value' => 'ConvertedHoursMonth',
                'id' => 'convertedhoursmonth',
                'type' => 'text',
                ],
                [
                'title' => 'Converted Units Month',
                'value' => 'ConvertedUnitsMonth',
                'id' => 'convertedunitsmonth',
                'type' => 'text',
                ],
                [
                'title' => 'Converted Amount Month',
                'value' => 'ConvertedAmountMonth',
                'id' => 'convertedamountmonth',
                'type' => 'text',
                ],
                [
                'title' => 'Converted Amount Agreed Month',
                'value' => 'ConvertedAmountAgreedMonth',
                'id' => 'convertedamountagreedmonth',
                'type' => 'text',
                ],
                [
                'title' => 'Converted Visits All',
                'value' => 'ConvertedVisitsAll',
                'id' => 'convertedvisitsall',
                'type' => 'text',
                ],
                [
                'title' => 'Converted Hours All',
                'value' => 'ConvertedHoursAll',
                'id' => 'convertedhoursall',
                'type' => 'text',
                ],
                [
                'title' => 'Converted Units All',
                'value' => 'ConvertedUnitsAll',
                'id' => 'convertedunitsall',
                'type' => 'text',
                ],
                [
                'title' => 'Converted Amount All',
                'value' => 'ConvertedAmountAll',
                'id' => 'convertedamountall',
                'type' => 'text',
                ],
                [
                'title' => 'Converted Amount Agreed All',
                'value' => 'ConvertedAmountAgreedAll',
                'id' => 'convertedamountagreedall',
                'type' => 'text',
                ],
                [
                'title' => 'Converted Visits Auth Range',
                'value' => 'ConvertedVisitsAuthRange',
                'id' => 'convertedvisitsauthrange',
                'type' => 'text',
                ],
                [
                'title' => 'Converted Hours Auth Range',
                'value' => 'ConvertedHoursAuthRange',
                'id' => 'convertedhoursauthrange',
                'type' => 'text',
                ],
                [
                'title' => 'Converted Units Auth Range',
                'value' => 'ConvertedUnitsAuthRange',
                'id' => 'convertedunitsauthrange',
                'type' => 'text',
                ],
                [
                'title' => 'Converted Amount Auth Range',
                'value' => 'ConvertedAmountAuthRange',
                'id' => 'convertedamountauthrange',
                'type' => 'text',
                ],
                [
                'title' => 'Converted Amount Agreed Auth Range',
                'value' => 'ConvertedAmountAgreedAuthRange',
                'id' => 'convertedamountagreedauthrange',
                'type' => 'text',
                ],
                [
                'title' => 'start Date',
                'value' => 'startDate',
                'id' => 'startdate',
                'type' => 'date',
                ],
                [
                'title' => 'end Date',
                'value' => 'endDate',
                'id' => 'enddate',
                'type' => 'date',
                ],
                [
                'title' => 'Pending Amount All',
                'value' => 'PendingAmountAll',
                'id' => 'pendingamountall',
                'type' => 'text',
                ],
                [
                'title' => 'Pending Amount Agreed All',
                'value' => 'PendingAmountAgreedAll',
                'id' => 'pendingamountagreedall',
                'type' => 'text',
                ],
                [
                'title' => 'Pending Visits All',
                'value' => 'PendingVisitsAll',
                'id' => 'pendingvisitsall',
                'type' => 'text',
                ],
                [
                'title' => 'Pending Hours All',
                'value' => 'PendingHoursAll',
                'id' => 'pendinghoursall',
                'type' => 'text',
                ],
                [
                'title' => 'Pending Units All',
                'value' => 'PendingUnitsAll',
                'id' => 'pendingunitsall',
                'type' => 'text',
                ],
                [
                'title' => 'Pending Amount Month',
                'value' => 'PendingAmountMonth',
                'id' => 'pendingamountmonth',
                'type' => 'text',
                ],
                [
                'title' => 'Pending Amount Agreed Month',
                'value' => 'PendingAmountAgreedMonth',
                'id' => 'pendingamountagreedmonth',
                'type' => 'text',
                ],
                [
                'title' => 'Pending Visits Month',
                'value' => 'PendingVisitsMonth',
                'id' => 'pendingvisitsmonth',
                'type' => 'text',
                ],
                [
                'title' => 'Pending Hours Month',
                'value' => 'PendingHoursMonth',
                'id' => 'pendinghoursmonth',
                'type' => 'text',
                ],
                [
                'title' => 'Pending Units Month',
                'value' => 'PendingUnitsMonth',
                'id' => 'pendingunitsmonth',
                'type' => 'text',
                ],
                [
                'title' => 'Pending Amount Auth Range',
                'value' => 'PendingAmountAuthRange',
                'id' => 'pendingamountauthrange',
                'type' => 'text',
                ],
                [
                'title' => 'Pending Amount Agreed Auth Range',
                'value' => 'PendingAmountAgreedAuthRange',
                'id' => 'pendingamountagreedauthrange',
                'type' => 'text',
                ],
                [
                'title' => 'Pending Visits Auth Range',
                'value' => 'PendingVisitsAuthRange',
                'id' => 'pendingvisitsauthrange',
                'type' => 'text',
                ],
                [
                'title' => 'Pending Hours Auth Range',
                'value' => 'PendingHoursAuthRange',
                'id' => 'pendinghoursauthrange',
                'type' => 'text',
                ],
                [
                'title' => 'Pending Units Auth Range',
                'value' => 'PendingUnitsAuthRange',
                'id' => 'pendingunitsauthrange',
                'type' => 'text',
                ],
                [
                'title' => 'Remaining Amount All',
                'value' => 'RemainingAmountAll',
                'id' => 'remainingamountall',
                'type' => 'text',
                ],
                [
                'title' => 'Remaining Amount Agreed All',
                'value' => 'RemainingAmountAgreedAll',
                'id' => 'remainingamountagreedall',
                'type' => 'text',
                ],
                [
                'title' => 'Remaining Visits All',
                'value' => 'RemainingVisitsAll',
                'id' => 'remainingvisitsall',
                'type' => 'text',
                ],
                [
                'title' => 'Remaining Hours All',
                'value' => 'RemainingHoursAll',
                'id' => 'remaininghoursall',
                'type' => 'text',
                ],
                [
                'title' => 'Remaining Units All',
                'value' => 'RemainingUnitsAll',
                'id' => 'remainingunitsall',
                'type' => 'text',
                ],
                [
                'title' => 'Remaining Amount Month',
                'value' => 'RemainingAmountMonth',
                'id' => 'remainingamountmonth',
                'type' => 'text',
                ],
                [
                'title' => 'Remaining Amount Agreed Month',
                'value' => 'RemainingAmountAgreedMonth',
                'id' => 'remainingamountagreedmonth',
                'type' => 'text',
                ],
                [
                'title' => 'Remaining Visits Month',
                'value' => 'RemainingVisitsMonth',
                'id' => 'remainingvisitsmonth',
                'type' => 'text',
                ],
                [
                'title' => 'Remaining Hours Month',
                'value' => 'RemainingHoursMonth',
                'id' => 'remaininghoursmonth',
                'type' => 'text',
                ],
                [
                'title' => 'Remaining Units Month',
                'value' => 'RemainingUnitsMonth',
                'id' => 'remainingunitsmonth',
                'type' => 'text',
                ],
                [
                'title' => 'Remaining Amount Auth Range',
                'value' => 'RemainingAmountAuthRange',
                'id' => 'remainingamountauthrange',
                'type' => 'text',
                ],
                [
                'title' => 'Remaining Amount Agreed Auth Range',
                'value' => 'RemainingAmountAgreedAuthRange',
                'id' => 'remainingamountagreedauthrange',
                'type' => 'text',
                ],
                [
                'title' => 'Remaining Visits Auth Range',
                'value' => 'RemainingVisitsAuthRange',
                'id' => 'remainingvisitsauthrange',
                'type' => 'text',
                ],
                [
                'title' => 'Remaining Hours Auth Range',
                'value' => 'RemainingHoursAuthRange',
                'id' => 'remaininghoursauthrange',
                'type' => 'text',
                ],
                [
                'title' => 'Remaining Units Auth Range',
                'value' => 'RemainingUnitsAuthRange',
                'id' => 'remainingunitsauthrange',
                'type' => 'text',
                ],
                [
                'title' => 'Utilization Amount All',
                'value' => 'UtilizationAmountAll',
                'id' => 'utilizationamountall',
                'type' => 'text',
                ],
                [
                'title' => 'Utilization Amount Agreed All',
                'value' => 'UtilizationAmountAgreedAll',
                'id' => 'utilizationamountagreedall',
                'type' => 'text',
                ],
                [
                'title' => 'Utilization Visits All',
                'value' => 'UtilizationVisitsAll',
                'id' => 'utilizationvisitsall',
                'type' => 'text',
                ],
                [
                'title' => 'Utilization Hours All',
                'value' => 'UtilizationHoursAll',
                'id' => 'utilizationhoursall',
                'type' => 'text',
                ],
                [
                'title' => 'Utilization Units All',
                'value' => 'UtilizationUnitsAll',
                'id' => 'utilizationunitsall',
                'type' => 'text',
                ],
                [
                'title' => 'Utilization Amount Month',
                'value' => 'UtilizationAmountMonth',
                'id' => 'utilizationamountmonth',
                'type' => 'text',
                ],
                [
                'title' => 'Utilization Amount Agreed Month',
                'value' => 'UtilizationAmountAgreedMonth',
                'id' => 'utilizationamountagreedmonth',
                'type' => 'text',
                ],
                [
                'title' => 'Utilization Visits Month',
                'value' => 'UtilizationVisitsMonth',
                'id' => 'utilizationvisitsmonth',
                'type' => 'text',
                ],
                [
                'title' => 'Utilization Hours Month',
                'value' => 'UtilizationHoursMonth',
                'id' => 'utilizationhoursmonth',
                'type' => 'text',
                ],
                [
                'title' => 'Utilization Units Month',
                'value' => 'UtilizationUnitsMonth',
                'id' => 'utilizationunitsmonth',
                'type' => 'text',
                ],
                [
                'title' => 'Utilization Amount Auth Range',
                'value' => 'UtilizationAmountAuthRange',
                'id' => 'utilizationamountauthrange',
                'type' => 'text',
                ],
                [
                'title' => 'Utilization Amount Agreed Auth Range',
                'value' => 'UtilizationAmountAgreedAuthRange',
                'id' => 'utilizationamountagreedauthrange',
                'type' => 'text',
                ],
                [
                'title' => 'Utilization Visits Auth Range',
                'value' => 'UtilizationVisitsAuthRange',
                'id' => 'utilizationvisitsauthrange',
                'type' => 'text',
                ],
                [
                'title' => 'Utilization Hours Auth Range',
                'value' => 'UtilizationHoursAuthRange',
                'id' => 'utilizationhoursauthrange',
                'type' => 'text',
                ],
                [
                'title' => 'Utilization Units Auth Range',
                'value' => 'UtilizationUnitsAuthRange',
                'id' => 'utilizationunitsauthrange',
                'type' => 'text',
                ],
                [
                'title' => 'Client Labels',
                'value' => 'ClientLabels',
                'id' => 'clientlabels',
                'type' => 'text',
                ],
                [
                'title' => 'Work Week',
                'value' => 'WorkWeek',
                'id' => 'workweek',
                'type' => 'text',
                ],
                [
                'title' => 'Client Accepted Hours',
                'value' => 'ClientAcceptedHours',
                'id' => 'clientacceptedhours',
                'type' => 'text',
                ],
                [
                'title' => 'Client Accepted Hours Frequency',
                'value' => 'ClientAcceptedHoursFrequency',
                'id' => 'clientacceptedhoursfrequency',
                'type' => 'text',
                ],            
            ]            
        ],[
            'code' => Report::PCC_UB_CLAIMS_STUCK_IN_TRIALS_CODE,
            'report_type' => 'EMR',
            'columns' => [
                [
                'title' => 'Facility name',
                'value' => 'Facility name',
                'id' => 'facility_name',
                'type' => 'text',
                ],
                [
                'title' => 'Facility ID',
                'value' => 'Facility ID',
                'id' => 'facility_id',
                'type' => 'text',
                ],
                [
                'title' => 'Resident name',
                'value' => 'Resident name',
                'id' => 'resident_name',
                'type' => 'text',
                ],
                [
                'title' => 'Resident ID',
                'value' => 'Resident ID',
                'id' => 'resident_id',
                'type' => 'text',
                ],
                [
                'title' => 'Submitter',
                'value' => 'Submitter',
                'id' => 'submitter',
                'type' => 'text',
                ],
                [
                'title' => 'Payer',
                'value' => 'Payer',
                'id' => 'payer',
                'type' => 'text',
                ],
                [
                'title' => 'TOB',
                'value' => 'TOB',
                'id' => 'tob',
                'type' => 'text',
                ],
                [
                'title' => 'From',
                'value' => 'From',
                'id' => 'from',
                'type' => 'text',
                ],
                [
                'title' => 'Through',
                'value' => 'Through',
                'id' => 'through',
                'type' => 'text',
                ],
                [
                'title' => 'Amount',
                'value' => 'Amount',
                'id' => 'amount',
                'type' => 'text',
                ],
                [
                'title' => 'Type',
                'value' => 'Type',
                'id' => 'type',
                'type' => 'text',
                ],
                [
                'title' => 'Effective through',
                'value' => 'Effective through',
                'id' => 'effective_through',
                'type' => 'text',
                ],
                [
                'title' => 'Extra info',
                'value' => 'Extra info',
                'id' => 'extra_info',
                'type' => 'text',
                ],
                [
                'title' => 'Extra info 2',
                'value' => 'Extra info 2',
                'id' => 'extra_info_2',
                'type' => 'text',
                ],            
            ]            
        ],[
            'code' => Report::PCC_UB_CLAIMS_IN_EDIT_SUBMIT_CODE,
            'report_type' => 'EMR',
            'columns' => [
                [
                'title' => 'Facility name',
                'value' => 'Facility name',
                'id' => 'facility_name',
                'type' => 'text',
                ],
                [
                'title' => 'Facility ID',
                'value' => 'Facility ID',
                'id' => 'facility_id',
                'type' => 'text',
                ],
                [
                'title' => 'Resident name',
                'value' => 'Resident name',
                'id' => 'resident_name',
                'type' => 'text',
                ],
                [
                'title' => 'Resident ID',
                'value' => 'Resident ID',
                'id' => 'resident_id',
                'type' => 'text',
                ],
                [
                'title' => 'Submitter',
                'value' => 'Submitter',
                'id' => 'submitter',
                'type' => 'text',
                ],
                [
                'title' => 'Description',
                'value' => 'Description',
                'id' => 'description',
                'type' => 'text',
                ],
                [
                'title' => 'Payer',
                'value' => 'Payer',
                'id' => 'payer',
                'type' => 'text',
                ],
                [
                'title' => 'Bill type',
                'value' => 'Bill type',
                'id' => 'bill_type',
                'type' => 'text',
                ],
                [
                'title' => 'From',
                'value' => 'From',
                'id' => 'from',
                'type' => 'text',
                ],
                [
                'title' => 'To',
                'value' => 'To',
                'id' => 'to',
                'type' => 'text',
                ],
                [
                'title' => 'Amount',
                'value' => 'Amount',
                'id' => 'amount',
                'type' => 'number',
                ],            
            ]            
        ],[
            'code' => Report::PCC_UB_CLAIMS_NOT_GENERATED_CODE,
            'report_type' => 'EMR',
            'columns' => [
                [
                'title' => 'Facility name',
                'value' => 'Facility name',
                'id' => 'facility_name',
                'type' => 'text',
                ],
                [
                'title' => 'Facility ID',
                'value' => 'Facility ID',
                'id' => 'facility_id',
                'type' => 'text',
                ],
                [
                'title' => 'Resident name',
                'value' => 'Resident name',
                'id' => 'resident_name',
                'type' => 'text',
                ],
                [
                'title' => 'Resident ID',
                'value' => 'Resident ID',
                'id' => 'resident_id',
                'type' => 'text',
                ],
                [
                'title' => 'System notification',
                'value' => 'System notification',
                'id' => 'system_notification',
                'type' => 'text',
                ],
                [
                'title' => 'Payer Type',
                'value' => 'Payer Type',
                'id' => 'payer_type',
                'type' => 'text',
                ],
                [
                'title' => 'Payer',
                'value' => 'Payer',
                'id' => 'payer',
                'type' => 'text',
                ],
                [
                'title' => 'Amount',
                'value' => 'Amount',
                'id' => 'amount',
                'type' => 'number',
                ],
                [
                'title' => 'Last UB From',
                'value' => 'Last UB From',
                'id' => 'last_ub_from',
                'type' => 'text',
                ],
                [
                'title' => 'Last UB To',
                'value' => 'Last UB To',
                'id' => 'last_ub_to',
                'type' => 'text',
                ],
                [
                'title' => 'End date',
                'value' => 'End date',
                'id' => 'end_date',
                'type' => 'date',
                ],            
            ]            
        ],[
            'code' => Report::RESIDENT_LIST_REPORT_CODE,
            'report_type' => 'EMR',
            'columns' => [
                [
                'title' => 'Facility',
                'value' => 'Facility',
                'id' => 'facility',
                'type' => 'text',
                ],
                [
                'title' => 'Facility ID',
                'value' => 'Facility ID',
                'id' => 'facility_id',
                'type' => 'text',
                ],
                [
                'title' => 'Resident First Name',
                'value' => 'Resident First Name',
                'id' => 'resident_first_name',
                'type' => 'text',
                ],
                [
                'title' => 'Resident Last Name',
                'value' => 'Resident Last Name',
                'id' => 'resident_last_name',
                'type' => 'text',
                ],
                [
                'title' => 'Resident ID',
                'value' => 'Resident ID',
                'id' => 'resident_id',
                'type' => 'text',
                ],
                [
                'title' => 'Age',
                'value' => 'Age',
                'id' => 'age',
                'type' => 'number',
                ],
                [
                'title' => 'Location(Fl Un Rm Bd)',
                'value' => 'Location(Fl Un Rm Bd)',
                'id' => 'location(fl_un_rm_bd)',
                'type' => 'text',
                ],
                [
                'title' => 'Status',
                'value' => 'Status',
                'id' => 'status',
                'type' => 'text',
                ],
                [
                'title' => 'Medicaid #',
                'value' => 'Medicaid #',
                'id' => 'medicaid_no',
                'type' => 'text',
                ],
                [
                'title' => 'Medicaid Recertification Date',
                'value' => 'Medicaid Recertification Date',
                'id' => 'medicaid_recertification_date',
                'type' => 'date',
                ],            
            ]            
        ],
        [
            'code' => 0,
            'report_type' => 'Database',
            'columns' => [
                [
                'title' => 'Bucket color (hex value)',
                'value' => 'color',
                'table' => 'bucket_details',
                'id' => 'color',
                'type' => 'text',
                ],
                [
                'title' => 'Bucket label text',
                'value' => 'label',
                'table' => 'color_labels',
                'id' => 'color_labels',
                'type' => 'text',
                ],
                [
                'title' => 'Bucket length of time in the current color label',
                'value' => 'color_duration',
                'table' => '',
                'id' => 'color_duration',
                'type' => 'number',
                ],
                [
                'title' => 'Payer name',
                'value' => 'desc',
                'table' => 'payers',
                'id' => 'payers',
                'type' => 'text',
                ],
                [
                'title' => 'Payer Type',
                'value' => 'name',
                'table' => 'payer_types',
                'id' => 'payer_types',
                'type' => 'text',
                ],
                [
                'title' => 'Bucket note text',
                'value' => 'message',
                'table' => 'notes',
                'id' => 'note',
                'type' => 'text',
                ],
                [
                'title' => 'Bucket note count',
                'value' => 'notes_counts',
                'table' => '',
                'id' => 'notes_counts',
                'type' => 'number',
                ],
                [
                'title' => 'Bucket note created_at date',
                'value' => 'notes_duration',
                'table' => '',
                'id' => 'notes_duration',
                'type' => 'date',
                ],
                [
                'title' => 'Balance Amount',
                'value' => 'total',
                'table' => 'balances',
                'id' => 'bucket_amount',
                'type' => 'number',
                ],
                [
                'title' => 'Bucket Amount',
                'value' => 'Any',
                'table' => 'balances',
                'id' => 'any_bucket_amount',
                'type' => 'number',
                ],
                [
                    'title' => 'Current',
                    'value' => 'Current',
                    'id' => 'current',
                    'table' => 'balances',
                    'type' => 'number'
                ],[
                    'title' => 'Bucket 30',
                    'value' => 'bucket_30',
                    'id' => 'bucket_30',
                    'table' => 'balances',
                    'type' => 'number'
                ],[
                    'title' => 'Bucket 60',
                    'value' => 'bucket_60',
                    'id' => 'bucket_60',
                    'table' => 'balances',
                    'type' => 'number'
                ],[
                    'title' => 'Bucket 90',
                    'value' => 'bucket_90',
                    'id' => 'bucket_90',
                    'table' => 'balances',
                    'type' => 'number'
                ],[
                    'title' => 'Bucket 120',
                    'value' => 'bucket_120',
                    'id' => 'bucket_120',
                    'table' => 'balances',
                    'type' => 'number'
                ],[
                    'title' => 'Bucket 150',
                    'value' => 'bucket_150',
                    'id' => 'bucket_150',
                    'table' => 'balances',
                    'type' => 'number'
                ],[
                    'title' => 'Bucket 180',
                    'value' => 'bucket_180',
                    'id' => 'bucket_180',
                    'table' => 'balances',
                    'type' => 'number'
                ],[
                    'title' => 'Bucket 210',
                    'value' => 'bucket_210',
                    'id' => 'bucket_210',
                    'table' => 'balances',
                    'type' => 'number'
                ],[
                    'title' => 'Bucket 240',
                    'value' => 'bucket_240',
                    'id' => 'bucket_240',
                    'table' => 'balances',
                    'type' => 'number'
                ],[
                    'title' => 'Bucket 270',
                    'value' => 'bucket_270',
                    'id' => 'bucket_230',
                    'table' => 'balances',
                    'type' => 'number'
                ],[
                    'title' => 'Bucket 300',
                    'value' => 'bucket_300',
                    'id' => 'bucket_300',
                    'table' => 'balances',
                    'type' => 'number'
                ],[
                    'title' => 'Bucket 330',
                    'value' => 'bucket_330',
                    'id' => 'bucket_330',
                    'table' => 'balances',
                    'type' => 'number'
                ],[
                    'title' => 'Bucket 360',
                    'value' => 'bucket_360',
                    'id' => 'bucket_360',
                    'table' => 'balances',
                    'type' => 'number'
                ],[
                    'title' => 'Bucket 360',
                    'value' => 'bucket_360',
                    'id' => 'bucket_360',
                    'table' => 'balances',
                    'type' => 'number'
                ],[
                    'title' => 'Bucket 390',
                    'value' => 'bucket_390',
                    'id' => 'bucket_390',
                    'table' => 'balances',
                    'type' => 'number'
                ],[
                    'title' => 'Bucket 420',
                    'value' => 'bucket_420',
                    'id' => 'bucket_420',
                    'table' => 'balances',
                    'type' => 'number'
                ],[
                    'title' => 'Bucket 450',
                    'value' => 'bucket_450',
                    'id' => 'bucket_450',
                    'table' => 'balances',
                    'type' => 'number'
                ],[
                    'title' => 'Bucket 480',
                    'value' => 'bucket_480',
                    'id' => 'bucket_480',
                    'table' => 'balances',
                    'type' => 'number'
                ],[
                    'title' => 'Bucket 510',
                    'value' => 'bucket_510',
                    'id' => 'bucket_510',
                    'table' => 'balances',
                    'type' => 'number'
                ],[
                    'title' => 'Bucket 540',
                    'value' => 'bucket_540',
                    'id' => 'bucket_540',
                    'table' => 'balances',
                    'type' => 'number'
                ],[
                    'title' => 'Bucket 570',
                    'value' => 'bucket_570',
                    'id' => 'bucket_570',
                    'table' => 'balances',
                    'type' => 'number'
                ],[
                    'title' => 'Bucket 600',
                    'value' => 'bucket_600',
                    'id' => 'bucket_600',
                    'table' => 'balances',
                    'type' => 'number'
                ],[
                    'title' => 'Bucket 630',
                    'value' => 'bucket_630',
                    'id' => 'bucket_630',
                    'table' => 'balances',
                    'type' => 'number'
                ],[
                    'title' => 'Bucket 660',
                    'value' => 'bucket_660',
                    'id' => 'bucket_660',
                    'table' => 'balances',
                    'type' => 'number'
                ],[
                    'title' => 'Bucket 690',
                    'value' => 'bucket_690',
                    'id' => 'bucket_690',
                    'table' => 'balances',
                    'type' => 'number'
                ],            
            ]            
        ]
        
    ];
    public function run()
    {
        $this->updateWorkflowReports();
    }
    private function updateWorkflowReports()
    {
        foreach ($this->reports as $reportData) {
            $report = WorkflowReports::firstWhere(['code' => $reportData['code']]);
            $report ? $report->update($reportData) :  WorkflowReports::create($reportData);
        }
    }
}
