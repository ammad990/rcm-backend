<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Report;
use App\Models\WorkflowTemplate;

use Illuminate\Database\Seeder;
use Symfony\Component\Console\Output\ConsoleOutput;
use Illuminate\Support\Arr;

class ReportsSeed extends Seeder
{
    /**
     * @var string
     */
    protected $externalCompanyId = '';

    /**
     * @var array[]
     *
     * code - the unique number for the column 'code' reports table
     * report_name - the name of report file (without company external id and created date)
     * name - the name of report for display in admin panel
     */
    private $reports = [
        [
            'name' => 'AR Aging',
            'report_name' => 'ARAgingReport',
            'report_full_name' => 'A/R Aging *NEW* (13 buckets, Current to 360+)',
            'archive_folder_name' => 'ARAgingReportImport',
            'site' => 'PointClickCare.com',
            'code' => Report::AR_AGING_REPORT_CODE,
            'attached_to' => [
                WorkflowTemplate::ATTACHED_TO_BALANCE,
                WorkflowTemplate::ATTACHED_TO_BUCKET,
                WorkflowTemplate::ATTACHED_TO_RESIDENT,
                WorkflowTemplate::ATTACHED_TO_FACILITY,
                WorkflowTemplate::ATTACHED_TO_COMPANY,
                WorkflowTemplate::ATTACHED_TO_PAYER,
                WorkflowTemplate::ATTACHED_TO_PAYERTYPE,
                ],
            'report_type' => Report::PCC_REPORT_TYPE,
            'detail' =>[
                "The AR Aging is dated by DOS (date of service), with Aging Buckets from Current to 360+.",
                 "Report runs every 3 hours."
             ],
            'columns' => [
                [
                    "Facility Name",
                    "Facility Code",
                    "Contact Last Name",
                    "Contact First Name",
                    "Contact Number",
                    "Client Last Name",
                    "Client First Name",
                    "Client Middle Name",
                    "Client ID",
                    "Date of Birth",
                    "Discharge Date",
                    "Payer Code",
                    "Payer Code2",
                    "Payer Desc",
                    "Payer Type",
                    "Payer Account",
                    "Insurance Co",
                    "Policy Number",
                    "As Of Date",
                    "Total",
                    "Future Cash",
                    "Current",
                    "30", "60", "90", "120", "150", "180", "210",
                    "Bucket #9",
                    "Bucket #10",
                    "Bucket #11",
                    "Bucket #12",
                    "Bucket #13",
                    "Last Collection Activity Date",
                    "Last Collection Activity Created By",
                    "Last Collection Activity Type",
                    "Last Collection Activity Note"
                ],
                [
                    "Facility Name",
                    "Facility Code",
                    "Contact Last Name",
                    "Contact First Name",
                    "Contact Number",
                    "Resident Last Name",
                    "Resident First Name",
                    "Client Middle Name",
                    "Resident ID",
                    "Date of Birth",
                    "Discharge Date",
                    "Payer Code",
                    "Payer Code2",
                    "Payer Desc",
                    "Payer Type",
                    "Payer Account",
                    "Insurance Co",
                    "Policy Number",
                    "As Of Date",
                    "Total",
                    "Future Cash",
                    "Current",
                    "30", "60", "90", "120", "150", "180", "210",
                    "Bucket #9",
                    "Bucket #10",
                    "Bucket #11",
                    "Bucket #12",
                    "Bucket #13",
                    "Last Collection Activity Date",
                    "Last Collection Activity Created By",
                    "Last Collection Activity Type",
                    "Last Collection Activity Note"
                ]
            ]
        ],
        [   'name' => 'AR Aging 24',
            'report_name' => 'ARAging24Report',
            'report_full_name' => 'A/R Aging *NEW* (24 buckets, Current to 690+)',
            'archive_folder_name' => 'ARAging24ReportImport',
            'site' => 'PointClickCare.com',
            'code' => Report::AR_AGING_24_REPORT_CODE,
            'report_type' => Report::PCC_REPORT_TYPE,
            'attached_to' => [
                WorkflowTemplate::ATTACHED_TO_BALANCE,
                WorkflowTemplate::ATTACHED_TO_BUCKET,
                WorkflowTemplate::ATTACHED_TO_RESIDENT,
                WorkflowTemplate::ATTACHED_TO_FACILITY,
                WorkflowTemplate::ATTACHED_TO_COMPANY,
                WorkflowTemplate::ATTACHED_TO_PAYER,
                WorkflowTemplate::ATTACHED_TO_PAYERTYPE,
                ],
                'detail' =>[
                "The AR Aging is dated by DOS (date of service), with Aging Buckets from Current to 660+.",
                 "Report runs every 3 hours."
             ],
            'columns' => [
                [
                    "Facility Name",
                    "Facility Code",
                    "Contact Last Name",
                    "Contact First Name",
                    "Contact Number",
                    "Client Last Name",
                    "Client First Name",
                    "Client Middle Name",
                    "Client ID",
                    "Date of Birth",
                    "Discharge Date",
                    "Payer Code",
                    "Payer Code2",
                    "Payer Desc",
                    "Payer Type",
                    "Payer Account",
                    "Insurance Co",
                    "Policy Number",
                    "As Of Date",
                    "Total",
                    "Current",
                    "30",
                    "60",
                    "90",
                    "120",
                    "150",
                    "180",
                    "210",
                    "Bucket #9",
                    "Bucket #10",
                    "Bucket #11",
                    "Bucket #12",
                    "Bucket #13",
                    "Bucket #14",
                    "Bucket #15",
                    "Bucket #16",
                    "Bucket #17",
                    "Bucket #18",
                    "Bucket #19",
                    "Bucket #20",
                    "Bucket #21",
                    "Bucket #22",
                    "Bucket #23",
                    "Bucket #24",
                    "Last Collection Activity Date",
                    "Last Collection Activity Created By",
                    "Last Collection Activity Type",
                    "Last Collection Activity Note"
                  ],
                  [
                    "Facility Name",
                    "Facility Code",
                    "Contact Last Name",
                    "Contact First Name",
                    "Contact Number",
                    "Resident Last Name",
                    "Resident First Name",
                    "Client Middle Name",
                    "Resident ID",
                    "Date of Birth",
                    "Discharge Date",
                    "Payer Code",
                    "Payer Code2",
                    "Payer Desc",
                    "Payer Type",
                    "Payer Account",
                    "Insurance Co",
                    "Policy Number",
                    "As Of Date",
                    "Total",
                    "Current",
                    "30",
                    "60",
                    "90",
                    "120",
                    "150",
                    "180",
                    "210",
                    "Bucket #9",
                    "Bucket #10",
                    "Bucket #11",
                    "Bucket #12",
                    "Bucket #13",
                    "Bucket #14",
                    "Bucket #15",
                    "Bucket #16",
                    "Bucket #17",
                    "Bucket #18",
                    "Bucket #19",
                    "Bucket #20",
                    "Bucket #21",
                    "Bucket #22",
                    "Bucket #23",
                    "Bucket #24",
                    "Last Collection Activity Date",
                    "Last Collection Activity Created By",
                    "Last Collection Activity Type",
                    "Last Collection Activity Note"
                  ]
            ]
        ],
        [
            'name' => 'Action Summary',
            'report_name' => 'Enterprise_Action_Summary',
            'report_full_name' => 'Action Summary Report (Admin - ADT / Profiles) (EMC level)',
            'archive_folder_name' => 'ActionSummaryReportImport',
            'site' => 'PointClickCare.com',
            'code' => Report::ACTION_SUMMARY_REPORT_CODE,
            'report_type' => Report::PCC_REPORT_TYPE,
            'attached_to' => [
                WorkflowTemplate::ATTACHED_TO_BALANCE,
                WorkflowTemplate::ATTACHED_TO_RESIDENT,
                WorkflowTemplate::ATTACHED_TO_FACILITY,
                WorkflowTemplate::ATTACHED_TO_COMPANY,
                WorkflowTemplate::ATTACHED_TO_PAYER,
                ],
            'detail' =>[
                "Summarizes resident movement including admissions, discharges, deaths, leaves of absence, and transfers. Details populate based on the Action Codes used in the resident census lines.",
                 "Report runs daily."
            ],
            'columns' => [
                [
                    "Facility Code",
                    "Facility Name",
                    "Resident First Name",
                    "Resident Last Name",
                    "Resident Number",
                    "Action Code",
                    "Action Code Description",
                    "Discharge Status",
                    "Prior Location",
                    "Location",
                    "Effective Date",
                    "Effective Time",
                    "Prior Payer",
                    "Payer",
                    "Insurance Company",
                    "Insurance Address Line1",
                    "Insurance Address Line2",
                    "Insurance Address City",
                    "Insurance Address County",
                    "Insurance Address State",
                    "Insurance Address Country",
                    "Insurance Address Zip Code",
                    "Unit",
                    "Created Date",
                    "Created Time"
                ]
            ]
        ],
        [
            'name' => 'Detailed Census',
            'report_name' => 'Detailed_Census',
            'report_full_name' => 'Detailed Census (EMC level)',
            'archive_folder_name' => 'DetailedCensusReportImport',
            'site' => 'PointClickCare.com',
            'code' => Report::DETAILED_CENSUS_REPORT_CODE,
            'report_type' => null,
            'attached_to' => [
                WorkflowTemplate::ATTACHED_TO_RESIDENT,
                WorkflowTemplate::ATTACHED_TO_FACILITY,
                WorkflowTemplate::ATTACHED_TO_COMPANY,
                WorkflowTemplate::ATTACHED_TO_PAYER,
                ],
            'detail' =>[
                "The Detailed Census report is a list of census transactions with Admit Date, Discharge Date, Room rate, # of Days, Care Level, Alt. Care Level. ",
                 "Report runs daily."
            ],
            'columns' => [
                [
                    "Facility Name",
                    "ResidentResidentID Number",
                    "# of Days",
                    "PayerCode",
                    "CareLevel",
                    "AltCareLevel"
                ]
            ]
        ],
        [
            'name' => 'Census Details',
            'report_name' => 'Optima_Therapy',
            'report_full_name' => 'Optima Therapy report',
            'archive_folder_name' => 'OptimaTherapyReportImport',
            'site' => 'OptimaHCS.com',
            'code' => Report::OPTIMA_THERAPY_REPORT_CODE,
            'report_type' => Report::OPTICALTHERAPY_REPORT_TYPE,
             'attached_to' => [
                WorkflowTemplate::ATTACHED_TO_RESIDENT,
                WorkflowTemplate::ATTACHED_TO_FACILITY,
                WorkflowTemplate::ATTACHED_TO_COMPANY,
                WorkflowTemplate::ATTACHED_TO_PAYERTYPE,
                ],
            'columns' => [
//                [
//                    "Patient",
//                    "Payer Type",
//                    "",
//                    "Paying Agency",
//                    "",
//                    "MRN",
//                    "",
//                    "Admit Date",
//                    "SOC",
//                    "EOC",
//                    "SOC",
//                    "",
//                    "EOC",
//                    "",
//                    "SOC",
//                    "",
//                    "EOC",
//                    "",
//                    "SOC",
//                    "",
//                    "EOC",
//                ]
                [
                    0 => "Patient",
                    1 => "Payer Type",
                    2 => '',
                    3 => "Paying Agency",
                    4 => '',
                    5 => "MRN",
                    6 => '',
                    7 => "Admit Date",
                    8 => "SOC",
                    9 => "EOC",
                    10 => "SOC",
                    11 => '',
                    12 => '',
                    13 => "EOC",
                    14 => '',
                    15 => '',
                    16 => "SOC",
                    17 => '',
                    18 => "EOC",
                    19 => '',
                    20 => "SOC",
                    21 => '',
                    22 => "EOC",
                    23 => '',
                ]
            ]
        ],
        [
            'name' => 'Payer Setup Information',
            'report_name' => 'PayerSetupInformationReport',
            'report_full_name' => 'Payer Setup Information Report',
            'archive_folder_name' => 'PayerSetupInformationReportImport',
            'site' => 'PointClickCare.com',
            'code' => Report::PAYER_SETUP_INFORMATION_REPORT_CODE,
            'report_type' => Report::PCC_REPORT_TYPE,
            'attached_to' => [
                WorkflowTemplate::ATTACHED_TO_BALANCE,
                WorkflowTemplate::ATTACHED_TO_RESIDENT,
                WorkflowTemplate::ATTACHED_TO_FACILITY,
                WorkflowTemplate::ATTACHED_TO_COMPANY,
                WorkflowTemplate::ATTACHED_TO_PAYER,
                ],
            'detail' =>[
                "This report contains Payer Level, Payer Effective Date and payer setup details.",
                "This report can be used for a Co-Insurance Census workflow so you know when a resident gets a co-insurance secondary.",
                 "Report runs daily."
            ],
            'columns' => [
                [
                    "Facility Name",
                    "NameAndID",
                    "EffectiveDate",
                    "PayerLevel",
                    "Payer",
                    "Advance",
                    "BillForm",
                    "ContraAdjust",
                    "UseAmount",
                    "G/LAccount",
                    "Amount",
                    "Freq",
                    "Method",
                    "Amt. / %",
                    "Freq",
                    "OnceReached",
                    "GLAcct.",
                    "Amt. / %",
                    "Freq",
                    "Amount",
                    "Freq",
                    "(+)GLAcct.",
                    "(-)GLAcct."
                ]
            ]
        ],
        [
            'name' => 'Resident Insurance Setup',
            'report_name' => 'ResidentInsuranceSetupReport(ManagedCare)',
            'report_full_name' => 'Resident List Report *NEW* (Facility level)',
            'archive_folder_name' => 'ResidentInsuranceSetupReportImport',
            'site' => 'PointClickCare.com',
            'code' => Report::RESIDENT_INSURANCE_SETUP_REPORT_CODE,
            'report_type' => null,
            'attached_to' => [
                WorkflowTemplate::ATTACHED_TO_RESIDENT,
                WorkflowTemplate::ATTACHED_TO_FACILITY,
                WorkflowTemplate::ATTACHED_TO_COMPANY,
                ],
            'columns' => [
                [
                    "Facility Name",
                    "Resident Last Name",
                    "Resident First Name",
                    "Resident ID",
                    "Payer Desc",
                    "Effective Date",
                    "Address Ineffective Date",
                    "Company Name",
                    "Policy Number",
                    "Group Name",
                    "Plan Name",
                    "Number",
                    "Authorization Number",
                    "P Rel"
                ]
            ]
        ],
        [
            'name' => 'Detailed Census New',
            'report_name' => 'DetailedCensusReportNew',
            'report_full_name' => 'Detailed Census (EMC level)',
            'archive_folder_name' => 'DetailedCensusReportNewImport',
            'site' => 'PointClickCare.com',
            'code' => Report::DETAILED_CENSUS_NEW_REPORT_CODE,
            'report_type' => Report::PCC_REPORT_TYPE,
            'attached_to' => [
                WorkflowTemplate::ATTACHED_TO_RESIDENT,
                WorkflowTemplate::ATTACHED_TO_FACILITY,
                WorkflowTemplate::ATTACHED_TO_COMPANY,
                WorkflowTemplate::ATTACHED_TO_PAYER,
                ],
            'detail' =>[
                "The Detailed Census report is a list of census transactions with Admit Date, Discharge Date, Room rate, # of Days, Care Level, Alt. Care Level. ",
                 "Report runs daily."
            ],
            'columns' => [
                [
                    "Facility Name",
                    "Facility Code",
                    "Resident Name",
                    "Resident Number",
                    "Admission Date",
                    "Discharge Date",
                    "Room",
                    "Room Rate",
                    "# of Days",
                    "Payer Code",
                    "Payer Name",
                    "Care Level",
                    "Alt. Care Level"
                ]
            ]
        ],
        [
            'name' => 'AR by Payer and Payer Category',
            'report_name' => 'ARbyPayerCategoryandPayerReport',
            'report_full_name' => 'AR Aging',
            'archive_folder_name' => 'ARbyPayerCategoryandPayerImport',
            'site' => 'Clinicient.com',
            'code' => Report::AR_BY_PAYER_CATEGORY_AND_PAYER_REPORT_CODE,
            'report_type' => Report::CLINICIENT_REPORT_TYPE,
            'attached_to' => [
                WorkflowTemplate::ATTACHED_TO_BALANCE,
                WorkflowTemplate::ATTACHED_TO_BUCKET,
                WorkflowTemplate::ATTACHED_TO_RESIDENT,
                WorkflowTemplate::ATTACHED_TO_FACILITY,
                WorkflowTemplate::ATTACHED_TO_COMPANY,
                WorkflowTemplate::ATTACHED_TO_PAYER,
                WorkflowTemplate::ATTACHED_TO_PAYERTYPE,
                ],
            'columns' => [
                [
                    "Facility Name",
                    "PayerCategory",
                    "PayerCategory_TotalDue",
                    "PayerCategory_NotCurrentlyBilled",
                    "PayerCategory_Current",
                    "PayerCategory_31-60Days",
                    "PayerCategory_61-90Days",
                    "PayerCategory_91-120Days",
                    "PayerCategory_121-150Days",
                    "PayerCategory_151-360Days",
                    "PayerCategory_361+Days",
                    "PayerCategory_UnappliedPayments",
                    "Payer",
                    "Payer_TotalDue",
                    "Payer_NotCurrentlyBilled",
                    "Payer_Current",
                    "Payer_31-60Days",
                    "Payer_61-90Days",
                    "Payer_91-120Days",
                    "Payer_121-150Days",
                    "Payer_151-360Days",
                    "Payer_361+Days",
                    "Payer_UnappliedPayments",
                    "Patient",
                    "Patient_TotalDue",
                    "Patient_NotCurrentlyBilled",
                    "Patient_Current",
                    "Patient_31-60Days",
                    "Patient_61-90Days",
                    "Patient_91-120Days",
                    "Patient_121-150Days",
                    "Patient_151-360_days",
                    "Patient_361+Days",
                    "Patient_UnappliedPayments",
                    "ARBalance_TotalDue",
                    "ARBalance_NotCurrentlyBilled",
                    "ARBalance_Current",
                    "ARBalance_31-60Days",
                    "ARBalance_61-90Days",
                    "ARBalance_91-120Days",
                    "ARBalance_121-150Days",
                    "ARBalance_151-360Days",
                    "ARBalance_361+Days",
                    "ARBalance_UnappliedPayments",
                    "ARBalance_%NotCurrentlyBilled",
                    "ARBalance_%Current",
                    "ARBalance_%31-60Days",
                    "ARBalance_%61-90Days",
                    "ARBalance_%91-120Days",
                    "ARBalance_%121-150Days",
                    "ARBalance_%151-360Days",
                    "ARBalance_%361+Days",
                    "ARBalance_%UnappliedPayments",
                ]
            ]
        ],
        [
            'name' => 'Appointment Analysis',
            'report_name' => 'AppointmentAnalysisReport',
            'report_full_name' => 'Appointment Analysis Report',
            'archive_folder_name' => 'AppointmentAnalysisImport',
            'site' => 'Clinicient.com',
            'code' => Report::APPOINTMENT_ANALYSIS_REPORT_CODE,
            'report_type' => Report::CLINICIENT_REPORT_TYPE,
            'attached_to' => [
                WorkflowTemplate::ATTACHED_TO_RESIDENT,
                WorkflowTemplate::ATTACHED_TO_FACILITY,
                WorkflowTemplate::ATTACHED_TO_COMPANY,
                WorkflowTemplate::ATTACHED_TO_PAYER,
                WorkflowTemplate::ATTACHED_TO_PAYERTYPE,
                WorkflowTemplate::ATTACHED_TO_STAFF,
                ],
            'columns' => [
                [
                     "Clinic Name",
                     "Treating Therapist",
                     "Patient First Name",
                     "ProgramType",
                     "Billing Therapist Name",
                     "Appointment Start Date",
                     "Appointment Start Time",
                     "Appointment ID",
                     "CopayDue",
                     "Arrival Time",
                     "Visit Duration",
                     "Patient ID",
                     "Patient Balance Due",
                     "Case",
                     "Case ID",
                     "External Case ID",
                     "Appointment Note",
                     "Documented Charges",
                     "Total Claim Charges",
                     "Age",
                     "Appointment Length",
                     "Patient Name",
                     "Patient Gender",
                     "Patient Relationship to Guarantor",
                     "Guarantor",
                     "Patient Last Name",
                     "Patient Address",
                     "Patient Address 2",
                     "Patient City",
                     "Patient State",
                     "Patient Zip Code",
                     "Patient Date of Birth",
                     "ApptCategory",
                     "Appointment Status",
                     "Appointment Type",
                     "Patient Phone",
                     "Patient Cell Phone Number",
                     "Patient Email",
                     "Supervising Therapist",
                     "Documented Units",
                     "Posted and Charged Units",
                     "Billing Therapist Signed Date",
                     "Billing Therapist Signed Time",
                     "Treating Therapist Discipline",
                     "Referring MD",
                     "Referral Source",
                     "Referral Name",
                     "Copay Collected",
                     "Employer Name",
                     "Primary Authorization Number",
                     "Primary Insurance Payer",
                     "PrimaryPayerCategory",
                     "Primary Insurance Member ID",
                     "Secondary Authorization Number",
                     "Secondary Insurance Payer",
                     "Secondary Payer Category",
                     "Secondary Insurance Member ID",
                     "Tertiary Insurance Payer",
                     "Tertiary Payer Category",
                     "Tertiary Insurance Member ID",
                     "Resource Name",
                ]
            ]
        ],
        [
            'name' => 'Facility Address',
            'report_name' => 'FacilityAddressImport',
            'report_full_name' => 'Facility Address Report',
            'archive_folder_name' => 'FacilityAddressImport',
            'site' => 'PointClickCare.com',
            'code' => Report::FACILITY_ADDRESS_REPORT_CODE,
            'report_type' => Report::PCC_REPORT_TYPE,
            'attached_to' => [
                WorkflowTemplate::ATTACHED_TO_FACILITY,
                WorkflowTemplate::ATTACHED_TO_COMPANY,
                ],
            'columns' => [
                [
                    "FacilityId",
                    "FacilityName",
                    "Address",
                    "City",
                    "State",
                    "Zip",
                    "Telephone"
                ]
            ]
        ],
        [
            'name' => 'Eligibility Transaction History',
            'report_name' => 'EligibilityTransactionHistoryReport',
            'report_full_name' => 'Eligibility Transaction History (EMC level)',
            'archive_folder_name' => 'EligibilityTransactionHistoryReportImport',
            'site' => 'PointClickCare.com',
            'code' => Report::ELIGIBILITY_TRANSACTION_HISTORY_REPORT_CODE,
            'report_type' => Report::PCC_REPORT_TYPE,
            'attached_to' => [
                WorkflowTemplate::ATTACHED_TO_BALANCE,
                WorkflowTemplate::ATTACHED_TO_RESIDENT,
                WorkflowTemplate::ATTACHED_TO_FACILITY,
                WorkflowTemplate::ATTACHED_TO_COMPANY,
                WorkflowTemplate::ATTACHED_TO_PAYER,
                WorkflowTemplate::ATTACHED_TO_PAYERTYPE,
                ],
            'columns' => [
                [
                    "Facility Name",
                    "Resident",
                    "Payer Type",
                    "Company Name",
                    "Member ID",
                    "From Date",
                    "Thru Date",
                    "Status",
                    "Type",
                    "Response Date",
                    "Requested By",
                    "Method",
                ]
            ]
        ],
        [
            'name' => 'AR Aging Klein',
            'report_name' => 'ARAgingKlein',
            'report_full_name' => 'AR Aging',
            'archive_folder_name' => 'ARAgingKleinImport',
            'site' => 'nationalcaresystems.com',
            'code' => Report::AR_AGING_KLEIN_REPORT_CODE,
            'report_type' => Report::KLEIN_REPORT_TYPE,
            'attached_to' => [
                WorkflowTemplate::ATTACHED_TO_BALANCE,
                WorkflowTemplate::ATTACHED_TO_BUCKET,
                WorkflowTemplate::ATTACHED_TO_RESIDENT,
                WorkflowTemplate::ATTACHED_TO_FACILITY,
                WorkflowTemplate::ATTACHED_TO_COMPANY,
                WorkflowTemplate::ATTACHED_TO_PAYER,
                WorkflowTemplate::ATTACHED_TO_PAYERTYPE,
                ],
            'columns' => [
                [
                    "ARP_Company_ID",
                    "Klein_Company_ID",
                    "Company_Name",
                    "Balance_ID",
                    "Facility_ID",
                    "Facility_Name",
                    "Payor_Code",
                    "Payor_Name",
                    "Payor_Group_ID",
                    "Resident_System_No",
                    "Resident_Last_Name",
                    "Resident_First_Name",
                    "Resident_Middle_Name",
                    "Resident_Birth_Date",
                    "Resident_DC_Date",
                    "Resident_Insurance_Number",
                    "Prev_Balance",
                    "M12",
                    "M11",
                    "M10",
                    "M09",
                    "M08",
                    "M07",
                    "M06",
                    "M05",
                    "M04",
                    "M03",
                    "M02",
                    "M01",
                    "Balance",
                ]
            ]
        ],
        [
            'name' => 'AR Aging Healthpac',
            'report_name' => 'ARAgingHealthpac',
            'report_full_name' => 'AR Aging (Aged Trial Balance ATB report)',
            'archive_folder_name' => 'ARAgingHealthpacImport',
            'site' => 'healthpac.com',
            'code' => Report::AR_AGING_HEALTHPAC_REPORT_CODE,
            'report_type' => Report::HEALTHPAC_REPORT_TYPE,
            'attached_to' => [
                WorkflowTemplate::ATTACHED_TO_BALANCE,
                WorkflowTemplate::ATTACHED_TO_BUCKET,
                WorkflowTemplate::ATTACHED_TO_RESIDENT,
                WorkflowTemplate::ATTACHED_TO_FACILITY,
                WorkflowTemplate::ATTACHED_TO_COMPANY,
                WorkflowTemplate::ATTACHED_TO_PAYER,
                WorkflowTemplate::ATTACHED_TO_PAYERTYPE,
                ],
            'columns' => [
                [
                    "",
                    "CODE",
                    "DESCRIPTION",
                    "SERVICE DT",
                    "BALANCE",
                    "PATIENT DUE",
                    "INSURANCE DUE",
                    "0 TO 30",
                    "31 TO 60",
                    "61 TO 90",
                    "91 TO 120",
                    "121 TO 150",
                    "151 TO 180",
                    "181 TO 210",
                    "211 TO 240",
                    "241 TO 270",
                    "271 TO 300",
                    "301 TO 330",
                    "331 TO 360",
                    "OVER 360",
                    "BALANCE %",
                    "PATIENT BAL %",
                    "INSURANCE BAL %",
                    "TO 30 %",
                    "TO 60 %",
                    "TO 90 %",
                    "TO 120 %",
                    "TO 150 %",
                    "TO 180 %",
                    "TO 210 %",
                    "TO 240 %",
                    "TO 270 %",
                    "TO 300 %",
                    "TO 330 %",
                    "TO 360 %",
                    "OVER 360",
                ]
            ]
        ],
        [
            'name' => 'Receivables with Default Buckets',
            'report_name' => 'CentralReachReceivablesWithDefaultBuckets',
            'report_full_name' => 'AR Aging (Receivables) Report',
            'archive_folder_name' => 'CentralReachReceivablesWithDefaultBucketsImport',
            'site' => 'CentralReach.com',
            'code' => Report::CENTRAL_REACH_RECEIVABLES_WITH_DEFAULT_BUCKETS_REPORT_CODE,
            'report_type' => null,
            'attached_to' => [
                WorkflowTemplate::ATTACHED_TO_BALANCE,
                WorkflowTemplate::ATTACHED_TO_BUCKET,
                WorkflowTemplate::ATTACHED_TO_RESIDENT,
                WorkflowTemplate::ATTACHED_TO_FACILITY,
                WorkflowTemplate::ATTACHED_TO_COMPANY,
                WorkflowTemplate::ATTACHED_TO_PAYER,
                WorkflowTemplate::ATTACHED_TO_PAYERTYPE,
                ],
            'columns' =>  [
                [
                    "Id",
                    "InsuranceType",
                    "PayorId",
                    "PayorName",
                    "PayorNickName",
                    "PlanName",
                    "ClientId",
                    "ClientName",
                    "ClientFirstName",
                    "ClientLastName",
                    "ClientContactLabels",
                    "ProviderId",
                    "ProviderName",
                    "ProviderFirstName",
                    "ProviderLastName",
                    "ProcedureCodeId",
                    "ProcedureCode",
                    "FirstClaimId",
                    "FirstClaimDate",
                    "LastClaimId",
                    "LastClaimDate",
                    "FirstInvoiceId",
                    "FirstInvoiceDate",
                    "LastInvoiceId",
                    "LastInvoiceDate",
                    "BillingEntryLabels",
                    "ServiceDate",
                    "FirstBilled",
                    "InsuranceServiceDate_0_30",
                    "InsuranceServiceDate_30_60",
                    "InsuranceServiceDate_60_90",
                    "InsuranceServiceDate_90_120",
                    "InsuranceServiceDate_120_180",
                    "InsuranceServiceDate_180_365",
                    "InsuranceServiceDate_365",
                    "PatientServiceDate_0_30",
                    "PatientServiceDate_30_60",
                    "PatientServiceDate_60_90",
                    "PatientServiceDate_90_120",
                    "PatientServiceDate_120_180",
                    "PatientServiceDate_180_365",
                    "PatientServiceDate_365",
                    "InsuranceFirstBilled_0_30",
                    "InsuranceFirstBilled_30_60",
                    "InsuranceFirstBilled_60_90",
                    "InsuranceFirstBilled_90_120",
                    "InsuranceFirstBilled_120_180",
                    "InsuranceFirstBilled_180_365",
                    "InsuranceFirstBilled_365",
                    "PatientFirstBilled_0_30",
                    "PatientFirstBilled_30_60",
                    "PatientFirstBilled_60_90",
                    "PatientFirstBilled_90_120",
                    "PatientFirstBilled_120_180",
                    "PatientFirstBilled_180_365",
                    "PatientFirstBilled_365",
                    "ChargesInsurance",
                    "ChagresAgreedInsurance",
                    "ChargesPatient",
                    "PaymentsInsurance",
                    "PaymentsPatient",
                    "SalesAdjustmentsInsurance",
                    "SalesAdjustmentsPatient",
                    "BadDebtInsurance",
                    "BadDebtPatient",
                    "LastBilled",
                    "DaysSinceDateOfService",
                    "DaysSinceFirstBilled",
                    "DaysSinceLastBilled",
                    "ChargeRate",
                    "ChargeRateAgreed",
                    "GroupId",
                    "GroupCount",
                    "CreationDate",
                    "TimeWorkedFrom",
                    "TimeWorkedTo",
                    "DriveTimeCharges",
                    "MileageCharges",
                    "ClientLocationName",
                    "ClientLocationAddressLine1",
                    "ClientLocationAddressLine2",
                    "ClientLocationCity",
                    "ClientLocationStateProvince",
                    "ClientLocationZipPostalCode",
                    "ProviderLocationName",
                    "ProviderLocationAddressLine1",
                    "ProviderLocationAddressLine2",
                    "ProviderLocationCity",
                    "ProviderLocationStateProvince",
                    "ProviderLocationZipPostalCode",
                    "ServiceLocationName",
                    "ServiceLocationAddressLine1",
                    "ServiceLocationAddressLine2",
                    "ServiceLocationCity",
                    "ServiceLocationStateProvince",
                    "ServiceLocationZipPostalCode",
                    "Units"
                ]
            ],
        ],
        [
            'name' => 'CentralReach Contacts',
            'report_name' => 'CentralReachContacts',
            'report_full_name' => 'Contacts Report',
            'archive_folder_name' => 'CentralReachContactsImport',
            'site' => 'CentralReach.com',
            'code' => Report::CENTRAL_REACH_CONTACTS_REPORT_CODE,
            'report_type' => Report::CENTRALREACH_REPORT_TYPE,
            'attached_to' => [
                WorkflowTemplate::ATTACHED_TO_RESIDENT,
                WorkflowTemplate::ATTACHED_TO_FACILITY,
                WorkflowTemplate::ATTACHED_TO_COMPANY,
                WorkflowTemplate::ATTACHED_TO_STAFF,
                ],
            'columns' =>  [
                [
                    "rn",
                    "Id",
                    "ImgProfile",
                    "Credentials",
                    "FirstName",
                    "LastName",
                    "PermissionId",
                    "Email",
                    "LastLoginDate",
                    "GuardianFirstName",
                    "GuardianLastName",
                    "TypeId",
                    "IsActive",
                    "LastDeactivatedOn",
                    "LastDeactivatedBy",
                    "LastReactivatedOn",
                    "LastReactivatedBy",
                    "CreationDate",
                    "CreatedByContactId",
                    "CreatedByName",
                    "Type",
                    "Labels",
                    "AddressLine1",
                    "AddressLine2",
                    "City",
                    "StateProvince",
                    "ZipPostalCode",
                    "Country",
                    "PhoneHome",
                    "PhoneCell",
                    "PhoneWork",
                    "PhoneFax",
                    "HomeAddressLine1",
                    "HomeAddressLine2",
                    "HomeCity",
                    "HomeStateProvince",
                    "HomeZipPostalCode",
                    "HomeCountry",
                    "HomePhoneHome",
                    "HomePhoneCell",
                    "HomePhoneWork",
                    "PrimaryLocationId",
                    "PrimaryLocationName",
                    "BirthDate",
                    "Gender",
                    "Principals",
                    "PrimaryInsuranceVerificationStatusCode",
                    "PrimaryInsuranceLastVerified",
                    "SecondaryInsuranceVerificationStatusCode",
                    "SecondaryInsuranceLastVerified",
                    "TertiaryInsuranceVerificationStatusCode",
                    "TertiaryInsuranceLastVerified",
                    "GuarantorFirstName",
                    "GuarantorLastName",
                    "HireDate",
                    "TerminationDate",
                    "AdditionalEmail",
                    "SSOConnectionStatus",
                ]
            ],
        ],
        [
            'name' => 'Receivables with Buckets by Date of Service',
            'report_name' => 'CentralReachReceivablesWithBucketsByDateOfService',
            'report_full_name' => 'AR Aging (Receivables) Report',
            'archive_folder_name' => 'CentralReachReceivablesWithBucketsByDateOfServiceImport',
            'site' => 'CentralReach.com',
            'code' => Report::CENTRAL_REACH_RECEIVABLES_WITH_BUCKETS_BY_DATE_OF_SERVICES_CODE,
            'report_type' => Report::CENTRALREACH_REPORT_TYPE,
            'attached_to' => [
                WorkflowTemplate::ATTACHED_TO_BALANCE,
                WorkflowTemplate::ATTACHED_TO_BUCKET,
                WorkflowTemplate::ATTACHED_TO_RESIDENT,
                WorkflowTemplate::ATTACHED_TO_FACILITY,
                WorkflowTemplate::ATTACHED_TO_COMPANY,
                WorkflowTemplate::ATTACHED_TO_PAYER,
                WorkflowTemplate::ATTACHED_TO_PAYERTYPE,
                ],
            'columns' =>  [
                [
                    "Id",
                    "InsuranceType",
                    "PayorId",
                    "PayorName",
                    "PayorNickName",
                    "PlanName",
                    "ClientId",
                    "ClientName",
                    "ClientFirstName",
                    "ClientLastName",
                    "ClientContactLabels",
                    "ProviderId",
                    "ProviderName",
                    "ProviderFirstName",
                    "ProviderLastName",
                    "ProcedureCodeId",
                    "ProcedureCode",
                    "FirstClaimId",
                    "FirstClaimDate",
                    "LastClaimId",
                    "LastClaimDate",
                    "FirstInvoiceId",
                    "FirstInvoiceDate",
                    "LastInvoiceId",
                    "LastInvoiceDate",
                    "BillingEntryLabels",
                    "ServiceDate",
                    "FirstBilled",
                    "InsuranceServiceDate_0_30",
                    "InsuranceServiceDate_30_60",
                    "InsuranceServiceDate_60_90",
                    "InsuranceServiceDate_90_120",

                    "InsuranceServiceDate_120_150",
                    "InsuranceServiceDate_150_180",
                    "InsuranceServiceDate_180_210",
                    "InsuranceServiceDate_210_240",
                    "InsuranceServiceDate_240_270",
                    "InsuranceServiceDate_270_300",
                    "InsuranceServiceDate_300_330",
                    "InsuranceServiceDate_330_365",

                    "InsuranceServiceDate_365",
                    "PatientServiceDate_0_30",
                    "PatientServiceDate_30_60",
                    "PatientServiceDate_60_90",
                    "PatientServiceDate_90_120",

                    "PatientServiceDate_120_150",
                    "PatientServiceDate_150_180",
                    "PatientServiceDate_180_210",
                    "PatientServiceDate_210_240",
                    "PatientServiceDate_240_270",
                    "PatientServiceDate_270_300",
                    "PatientServiceDate_300_330",
                    "PatientServiceDate_330_365",

                    "PatientServiceDate_365",
                    "InsuranceFirstBilled_0_30",
                    "InsuranceFirstBilled_30_60",
                    "InsuranceFirstBilled_60_90",
                    "InsuranceFirstBilled_90_120",

                    "InsuranceFirstBilled_120_150",
                    "InsuranceFirstBilled_150_180",
                    "InsuranceFirstBilled_180_210",
                    "InsuranceFirstBilled_210_240",
                    "InsuranceFirstBilled_240_270",
                    "InsuranceFirstBilled_270_300",
                    "InsuranceFirstBilled_300_330",
                    "InsuranceFirstBilled_330_365",

                    "InsuranceFirstBilled_365",
                    "PatientFirstBilled_0_30",
                    "PatientFirstBilled_30_60",
                    "PatientFirstBilled_60_90",
                    "PatientFirstBilled_90_120",

                    "PatientFirstBilled_120_150",
                    "PatientFirstBilled_150_180",
                    "PatientFirstBilled_180_210",
                    "PatientFirstBilled_210_240",
                    "PatientFirstBilled_240_270",
                    "PatientFirstBilled_270_300",
                    "PatientFirstBilled_300_330",
                    "PatientFirstBilled_330_365",

                    "PatientFirstBilled_365",
                    "ChargesInsurance",
                    "ChargesAgreedInsurance",
                    "ChargesPatient",
                    "PaymentsInsurance",
                    "PaymentsPatient",
                    "SalesAdjustmentsInsurance",
                    "SalesAdjustmentsPatient",
                    "BadDebtInsurance",
                    "BadDebtPatient",
                    "LastBilled",
                    "DaysSinceDateOfService",
                    "DaysSinceFirstBilled",
                    "DaysSinceLastBilled",
                    "ChargeRate",
                    "ChargeRateAgreed",
                    "GroupId",
                    "GroupCount",
                    "CreationDate",
                    "TimeWorkedFrom",
                    "TimeWorkedTo",
                    "DriveTimeCharges",
                    "MileageCharges",
                    "ClientLocationName",
                    "ClientLocationAddressLine1",
                    "ClientLocationAddressLine2",
                    "ClientLocationCity",
                    "ClientLocationStateProvince",
                    "ClientLocationZipPostalCode",
                    "ProviderLocationName",
                    "ProviderLocationAddressLine1",
                    "ProviderLocationAddressLine2",
                    "ProviderLocationCity",
                    "ProviderLocationStateProvince",
                    "ProviderLocationZipPostalCode",
                    "ServiceLocationName",
                    "ServiceLocationAddressLine1",
                    "ServiceLocationAddressLine2",
                    "ServiceLocationCity",
                    "ServiceLocationStateProvince",
                    "ServiceLocationZipPostalCode",
                    "Units"
                ]
            ],
        ],
        [
            'name' => 'Census Report Klein',
            'report_name' => 'KleinCensusReport',
            'report_full_name' => 'Census Report',
            'archive_folder_name' => 'KleinCensusReportImport',
            'site' => 'nationalcaresystems.com',
            'code' => Report::KLEIN_CENSUS_REPORT_CODE,
            'report_type' => Report::KLEIN_REPORT_TYPE,
            'attached_to' => [
                WorkflowTemplate::ATTACHED_TO_BALANCE,
                WorkflowTemplate::ATTACHED_TO_RESIDENT,
                WorkflowTemplate::ATTACHED_TO_FACILITY,
                WorkflowTemplate::ATTACHED_TO_COMPANY,
                WorkflowTemplate::ATTACHED_TO_PAYER,
                ],
            'columns' =>  [
                [
                    'internalfacilityid',
                    'facilityname',
                    'cfirst',
                    'cmiddle',
                    'clast',
                    'nsystemno',
                    'cname',
                    'ndays',
                    'dstart',
                    'dstop',
                    'ctype',
                    'cpayor',
                    'ccopayor',
                    'craterugscd',
                    'csched',
                    'nbaserate',
                    'ncopay',
                    'casstype',
                    'nprrate',
                    'ccounty',
                    'dadm',
                    'ddis',
                    'lbtend',
                    'nratepct',
                    'cresdentid',
                    'cresstayid',
                    'crespayid',
                    'lfirst20',
                    'lpending',
                    'cdisunit',
                    'cdisunitid',
                    'cspratetypeid',
                    'cpayorrefnum',
                    'cauthno',
                    'cpayorname',
                    'payertype',
                    'cpayorgrid',
                    'chmotype',
                    'ARP_Company_ID',
                    'Klein_Company_ID',
                    'Company_Name'
                ]
            ],
        ],
        [
            'name' => 'Authorizations Report',
            'report_name' => 'CentralReachAuthorizationsReport',
            'report_full_name' => 'Authorizations Report',
            'archive_folder_name' => 'CentralReachAuthorizationsReportImport',
            'site' => 'CentralReach.com',
            'code' => Report::CENTRAL_REACH_AUTHORIZATION_REPORT_CODE,
            'report_type' => Report::CENTRALREACH_REPORT_TYPE,
            'attached_to' => [
                WorkflowTemplate::ATTACHED_TO_RESIDENT,
                WorkflowTemplate::ATTACHED_TO_FACILITY,
                WorkflowTemplate::ATTACHED_TO_COMPANY,
                WorkflowTemplate::ATTACHED_TO_PAYER,
                ],
            'columns' =>  [
                [
                    "Id",
                    "ResourceId",
                    "ResourceHasAccess",
                    "IsActive",
                    "AllowOverBillHours",
                    "AllowOverBillUnits",
                    "AllowOverBillAmount",
                    "AllowOverBillVisits",
                    "AllowOverBillHoursTotal",
                    "AllowOverBillUnitsTotal",
                    "AllowOverBillAmountTotal",
                    "AllowOverBillVisitsTotal",
                    "EnableValidation",
                    "AuthorizationNumber",
                    "TasksCompleted",
                    "Tasks",
                    "NumTasksOverdue",
                    "NumTasksDayMatch",
                    "NumTasksWeekMatch",
                    "ServiceCodes",
                    "FollowUpServiceCodes",
                    "FollowUpStartDate",
                    "FollowUpEndDate",
                    "FollowUpId",
                    "FollowUpResourceId",
                    "FollowUpResourceHasAccess",
                    "FollowUpAuthorizationNumber",
                    "clientId",
                    "clientName",
                    "ClientFullName",
                    "frequency",
                    "managerId",
                    "managerName",
                    "implementerId",
                    "implementerName",
                    "PayorId",
                    "Payor",
                    "ActualStartDate",
                    "ActualEndDate",
                    "AuthorizedHoursMonth",
                    "AuthorizedAmountMonth",
                    "AuthorizedUnitsMonth",
                    "AuthorizedVisitsMonth",
                    "AuthorizedAmountAll",
                    "AuthorizedHoursAll",
                    "AuthorizedUnitsAll",
                    "AuthorizedVisitsAll",
                    "WorkedVisitsMonth",
                    "WorkedUnitsMonth",
                    "WorkedAmountMonth",
                    "WorkedAmountAgreedMonth",
                    "WorkedHoursMonth",
                    "WorkedVisitsAll",
                    "WorkedUnitsAll",
                    "WorkedAmountAll",
                    "WorkedAmountAgreedAll",
                    "WorkedHoursAll",
                    "WorkedVisitsAuthRange",
                    "WorkedUnitsAuthRange",
                    "WorkedAmountAuthRange",
                    "WorkedAmountAgreedAuthRange",
                    "WorkedHoursAuthRange",
                    "ScheduledVisitsMonth",
                    "ScheduledHoursMonth",
                    "ScheduledUnitsMonth",
                    "ScheduledVisitsMonthPending",
                    "ScheduledHoursMonthPending",
                    "ScheduledUnitsMonthPending",
                    "ScheduledVisitsPendingAll",
                    "ScheduledHoursPendingAll",
                    "ScheduledUnitsPendingAll",
                    "ScheduledVisitsPendingAuthRange",
                    "ScheduledHoursPendingAuthRange",
                    "ScheduledUnitsPendingAuthRange",
                    "ScheduledAmountMonth",
                    "ScheduledAmountAgreedMonth",
                    "ScheduledVisitsAll",
                    "ScheduledHoursAll",
                    "ScheduledUnitsAll",
                    "ScheduledAmountAll",
                    "ScheduledAmountAgreedAll",
                    "ScheduledVisitsAuthRange",
                    "ScheduledHoursAuthRange",
                    "ScheduledUnitsAuthRange",
                    "ScheduledAmountAuthRange",
                    "ScheduledAmountAgreedAuthRange",
                    "ConvertedVisitsMonth",
                    "ConvertedHoursMonth",
                    "ConvertedUnitsMonth",
                    "ConvertedAmountMonth",
                    "ConvertedAmountAgreedMonth",
                    "ConvertedVisitsAll",
                    "ConvertedHoursAll",
                    "ConvertedUnitsAll",
                    "ConvertedAmountAll",
                    "ConvertedAmountAgreedAll",
                    "ConvertedVisitsAuthRange",
                    "ConvertedHoursAuthRange",
                    "ConvertedUnitsAuthRange",
                    "ConvertedAmountAuthRange",
                    "ConvertedAmountAgreedAuthRange",
                    "startDate",
                    "endDate",
                    "PendingAmountAll",
                    "PendingAmountAgreedAll",
                    "PendingVisitsAll",
                    "PendingHoursAll",
                    "PendingUnitsAll",
                    "PendingAmountMonth",
                    "PendingAmountAgreedMonth",
                    "PendingVisitsMonth",
                    "PendingHoursMonth",
                    "PendingUnitsMonth",
                    "PendingAmountAuthRange",
                    "PendingAmountAgreedAuthRange",
                    "PendingVisitsAuthRange",
                    "PendingHoursAuthRange",
                    "PendingUnitsAuthRange",
                    "RemainingAmountAll",
                    "RemainingAmountAgreedAll",
                    "RemainingVisitsAll",
                    "RemainingHoursAll",
                    "RemainingUnitsAll",
                    "RemainingAmountMonth",
                    "RemainingAmountAgreedMonth",
                    "RemainingVisitsMonth",
                    "RemainingHoursMonth",
                    "RemainingUnitsMonth",
                    "RemainingAmountAuthRange",
                    "RemainingAmountAgreedAuthRange",
                    "RemainingVisitsAuthRange",
                    "RemainingHoursAuthRange",
                    "RemainingUnitsAuthRange",
                    "UtilizationAmountAll",
                    "UtilizationAmountAgreedAll",
                    "UtilizationVisitsAll",
                    "UtilizationHoursAll",
                    "UtilizationUnitsAll",
                    "UtilizationAmountMonth",
                    "UtilizationAmountAgreedMonth",
                    "UtilizationVisitsMonth",
                    "UtilizationHoursMonth",
                    "UtilizationUnitsMonth",
                    "UtilizationAmountAuthRange",
                    "UtilizationAmountAgreedAuthRange",
                    "UtilizationVisitsAuthRange",
                    "UtilizationHoursAuthRange",
                    "UtilizationUnitsAuthRange",
                    "ClientLabels",
                    "WorkWeek",
                    "ClientAcceptedHours",
                    "ClientAcceptedHoursFrequency",
                ],
            ],
        ],
        [
            'name' => 'PCC UB Claims Stuck In Trials',
            'report_name' => 'PCC-UB-Claims-Stuck-In-Trials',
            'report_full_name' => 'UB Claims Stuck in Trials',
            'archive_folder_name' => 'PCC_UB_Claims_Stuck_In_Trials_Import',
            'site' => 'PointClickCare.com',
            'code' => Report::PCC_UB_CLAIMS_STUCK_IN_TRIALS_CODE,
            'report_type' => Report::PCC_REPORT_TYPE,
            'attached_to' => [
                WorkflowTemplate::ATTACHED_TO_RESIDENT,
                WorkflowTemplate::ATTACHED_TO_FACILITY,
                WorkflowTemplate::ATTACHED_TO_COMPANY,
                WorkflowTemplate::ATTACHED_TO_PAYER,
                ],
            'detail' =>[
                "A list of all UB Claims that in Trial status. Use this report to find UB Claims are stuck.",
                 "Report runs daily."
            ],
            'columns' =>  [
                [
                    'Facility name',
                    'Facility ID',
                    'Resident name',
                    'Resident ID',
                    'Submitter',
                    'Payer',
                    'TOB',
                    'From',
                    'Through',
                    'Amount',
                    'Type',
                    'Effective through',
                    'Extra info',
                    'Extra info 2'
                ]
            ],
        ],
        [
            'name' => 'PCC UB Claims In Edit Submit',
            'report_name' => 'PCC-UB-Claims-In-Edit-Submit',
            'report_full_name' => 'UB Claims in Edit / Submit',
            'archive_folder_name' => 'PCC_UB_Claims_In_Edit_Submit_Import',
            'site' => 'PointClickCare.com',
            'code' => Report::PCC_UB_CLAIMS_IN_EDIT_SUBMIT_CODE,
            'report_type' => Report::PCC_REPORT_TYPE,
            'attached_to' => [
                WorkflowTemplate::ATTACHED_TO_RESIDENT,
                WorkflowTemplate::ATTACHED_TO_FACILITY,
                WorkflowTemplate::ATTACHED_TO_COMPANY,
                WorkflowTemplate::ATTACHED_TO_PAYER,
                ],
            'detail' =>[
                "A list of all UB Claims that are in Edit/Submit status.  Use this report to find UB Claims are stuck.",
                 "Report runs daily."
            ],
            'columns' =>  [
                [
                    'Facility name',
                    'Facility ID',
                    'Resident name',
                    'Resident ID',
                    'Submitter',
                    'Description',
                    'Payer',
                    'Bill type',
                    'From',
                    'To',
                    'Amount'
                ]
            ],
        ],
        [
            'name' => 'PCC UB Claims Not Generated',
            'report_name' => 'PCC-UB-Claims-Not-Generated',
            'report_full_name' => 'UB Claims Not Generated',
            'archive_folder_name' => 'PCC_UB_Claims_Not_Generated_Import',
            'site' => 'PointClickCare.com',
            'code' => Report::PCC_UB_CLAIMS_NOT_GENERATED_CODE,
            'report_type' => Report::PCC_REPORT_TYPE,
            'attached_to' => [
                WorkflowTemplate::ATTACHED_TO_RESIDENT,
                WorkflowTemplate::ATTACHED_TO_FACILITY,
                WorkflowTemplate::ATTACHED_TO_COMPANY,
                WorkflowTemplate::ATTACHED_TO_PAYER,
                WorkflowTemplate::ATTACHED_TO_PAYERTYPE,
                ],
            'detail' =>[
                "A list of all UB Claims that have not been generated. Use this report to find UB Claims are stuck.",
                 "Report runs daily."
            ],
            'columns' =>  [
                [
                    'Facility name',
                    'Facility ID',
                    'Resident name',
                    'Resident ID',
                    'System notification',
                    'Payer Type',
                    'Payer',
                    'Amount',
                    'Last UB From',
                    'Last UB To',
                    'End date',
                ]
            ],
        ],
        [
            'name' => 'AR Aging 24',
            'report_name' => 'ARAging24Report',
            'report_full_name' => 'A/R Aging *NEW* (24 buckets, Current to 690+)',
            'archive_folder_name' => 'ARAging24ReportImport',
            'site' => 'PointClickCare.com',
            'code' => Report::AR_AGING_24_REPORT_CODE,
            'report_type' => Report::PCC_REPORT_TYPE,
            'attached_to' => [
                WorkflowTemplate::ATTACHED_TO_BALANCE,
                WorkflowTemplate::ATTACHED_TO_BUCKET,
                WorkflowTemplate::ATTACHED_TO_RESIDENT,
                WorkflowTemplate::ATTACHED_TO_FACILITY,
                WorkflowTemplate::ATTACHED_TO_COMPANY,
                WorkflowTemplate::ATTACHED_TO_PAYER,
                WorkflowTemplate::ATTACHED_TO_PAYERTYPE,
                ],
            'detail' =>[
                "The AR Aging is dated by DOS (date of service), with Aging Buckets from Current to 690+.",
                 "Report runs every 3 hours."
            ],
            'columns' => [
                [
                    "Facility Name",
                    "Facility Code",
                    "Contact Last Name",
                    "Contact First Name",
                    "Contact Number",
                    "Client Last Name",
                    "Client First Name",
                    "Client Middle Name",
                    "Client ID",
                    "Date of Birth",
                    "Discharge Date",
                    "Payer Code",
                    "Payer Code2",
                    "Payer Desc",
                    "Payer Type",
                    "Payer Account",
                    "Insurance Co",
                    "Policy Number",
                    "As Of Date",
                    "Total",
                    "Current",
                    "30", "60", "90", "120", "150", "180", "210",
                    "Bucket #9",
                    "Bucket #10",
                    "Bucket #11",
                    "Bucket #12",
                    "Bucket #13",
                    "Bucket #14",
                    "Bucket #15",
                    "Bucket #16",
                    "Bucket #17",
                    "Bucket #18",
                    "Bucket #19",
                    "Bucket #20",
                    "Bucket #21",
                    "Bucket #22",
                    "Bucket #23",
                    "Bucket #24",
                    "Last Collection Activity Date",
                    "Last Collection Activity Created By",
                    "Last Collection Activity Type",
                    "Last Collection Activity Note"
                ],
                [
                    "Facility Name",
                    "Facility Code",
                    "Contact Last Name",
                    "Contact First Name",
                    "Contact Number",
                    "Resident Last Name",
                    "Resident First Name",
                    "Client Middle Name",
                    "Resident ID",
                    "Date of Birth",
                    "Discharge Date",
                    "Payer Code",
                    "Payer Code2",
                    "Payer Desc",
                    "Payer Type",
                    "Payer Account",
                    "Insurance Co",
                    "Policy Number",
                    "As Of Date",
                    "Total",
                    "Current",
                    "30", "60", "90", "120", "150", "180", "210",
                    "Bucket #9",
                    "Bucket #10",
                    "Bucket #11",
                    "Bucket #12",
                    "Bucket #13",
                    "Bucket #14",
                    "Bucket #15",
                    "Bucket #16",
                    "Bucket #17",
                    "Bucket #18",
                    "Bucket #19",
                    "Bucket #20",
                    "Bucket #21",
                    "Bucket #22",
                    "Bucket #23",
                    "Bucket #24",
                    "Last Collection Activity Date",
                    "Last Collection Activity Created By",
                    "Last Collection Activity Type",
                    "Last Collection Activity Note"
                ]
            ]
        ],
        [
            'name' => 'Resident List Report',
            'report_name' => 'PCC-Resident-List-Report',
            'report_full_name' => 'Resident List Report *NEW* (Facility level)',
            'archive_folder_name' => 'PCC_Resident_List_Report_Import',
            'site' => 'PointClickCare.com',
            'code' => Report::RESIDENT_LIST_REPORT_CODE,
            'report_type' => Report::PCC_REPORT_TYPE,
            'attached_to' => [
                WorkflowTemplate::ATTACHED_TO_RESIDENT,
                WorkflowTemplate::ATTACHED_TO_FACILITY,
                WorkflowTemplate::ATTACHED_TO_COMPANY,
                ],
            'detail' =>[
                "Use this report to validate that all Residents have complete and accurate insurance information.  It can be used for a “Get NOMNC Form” workflow.",
                 "Report runs daily."
            ],
            'columns' =>  [
                [
                  "Facility",
                  "Facility ID",
                  "Resident First Name",
                  "Resident Last Name",
                  "Resident ID",
                  "Age",
                  "Location(Fl Un Rm Bd)",
                  "Status",
                  "Medicaid #",
                ]

            ],
        ],[
            'name' => 'Emr Notes Report',
            'report_name' => 'EmrNotes',
            'archive_folder_name' => 'EmrNotesImport',
            'site' => 'PointClickCare.com',
            'code' => Report::EMR_NOTES_REPORT_CODE,
            'report_type' => null,
            'attached_to' => [WorkflowTemplate::ATTACHED_TO_BALANCE],
            'columns' =>  [
                [
                    'FacilityName',
                    'FacilityCode',
                    'Resident',
                    'Firstname',
                    'Lastname',
                    'PayerID',
                    'PayerCode',
                    'PayerCode2',
                    'PayerName',
                    'PayerType',
                    'Balance',
                    'ActivityID',
                    'ActivityDate',
                    'ActivityType',
                    'TemplateName',
                    'ActivityCreatedDate',
                    'ActivityCreatedBy',
                    'CreatedBy',
                    'Notes'
                ]
            ],
        ],
    ];

    /**
     * @var array
     *
     * update_interval_m - the time interval in minutes, after which need update balance data on import
     * update_start_time - start counting the time for update_interval_m,  before this time balance data will not be update
     * watch_date - set up true if it is the main company balance report, his last import date will be show on the dashboard
    */
    private $companiesReports = [

        '1' => [
            [
                'code' => Report::AR_AGING_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
            [
                'code' => Report::ACTION_SUMMARY_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:10',
                'watch_date' => true,
            ],
            [
                'code' => Report::DETAILED_CENSUS_NEW_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:10',
                'watch_date' => true,
            ],
            [
                'code' => Report::OPTIMA_THERAPY_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:10',
                'watch_date' => true,
            ],
            [
                'code' => Report::FACILITY_ADDRESS_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:10',
                'watch_date' => true,
            ],
        ],
        '12345' => [
            [
                'code' => Report::AR_AGING_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
            [
                'code' => Report::ACTION_SUMMARY_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
            [
                'code' => Report::OPTIMA_THERAPY_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
            [
                'code' => Report::DETAILED_CENSUS_NEW_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
            [
                'code' => Report::FACILITY_ADDRESS_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
        ],
        '2' => [
            [
                'code' => Report::AR_AGING_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
            [
                'code' => Report::ACTION_SUMMARY_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:10',
                'watch_date' => true,
            ],
            [
                'code' => Report::OPTIMA_THERAPY_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:10',
                'watch_date' => true,
            ],
            [
                'code' => Report::PAYER_SETUP_INFORMATION_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:10',
                'watch_date' => true,
            ],
            [
                'code' => Report::RESIDENT_INSURANCE_SETUP_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:10',
                'watch_date' => true,
            ],
            [
                'code' => Report::DETAILED_CENSUS_NEW_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:10',
                'watch_date' => true,
            ],
            [
                'code' => Report::FACILITY_ADDRESS_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:10',
                'watch_date' => true,
            ],
            [
                'code' => Report::ELIGIBILITY_TRANSACTION_HISTORY_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:10',
                'watch_date' => true,
            ],
        ],
        '3' => [
            [
                'code' => Report::AR_BY_PAYER_CATEGORY_AND_PAYER_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:10',
                'watch_date' => true,
            ],
            [
                'code' => Report::APPOINTMENT_ANALYSIS_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:10',
                'watch_date' => true,
            ],
        ],
        '4' => [
            [
                'code' => Report::AR_AGING_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
        ],
        '5' => [
            [
                'code' => Report::AR_AGING_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
            [
                'code' => Report::PAYER_SETUP_INFORMATION_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
        ],
        '6' => [
            [
                'code' => Report::AR_AGING_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
            [
                'code' => Report::ACTION_SUMMARY_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:10',
                'watch_date' => true,
            ],
            [
                'code' => Report::OPTIMA_THERAPY_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:10',
                'watch_date' => true,
            ],
            [
                'code' => Report::PAYER_SETUP_INFORMATION_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:10',
                'watch_date' => true,
            ],
            [
                'code' => Report::RESIDENT_INSURANCE_SETUP_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:10',
                'watch_date' => true,
            ],
            [
                'code' => Report::DETAILED_CENSUS_NEW_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:10',
                'watch_date' => true,
            ],
            [
                'code' => Report::FACILITY_ADDRESS_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:10',
                'watch_date' => true,
            ],
            [
                'code' => Report::ELIGIBILITY_TRANSACTION_HISTORY_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:10',
                'watch_date' => true,
            ],
        ],
        '8' => [
            [
                'code' => Report::AR_AGING_KLEIN_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
        ],
        '9' => [
            [
                'code' => Report::AR_AGING_HEALTHPAC_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
        ],
        '10' => [
            [
                'code' => Report::AR_AGING_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
        ],
        '11' => [
            [
                'code' => Report::AR_AGING_KLEIN_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
        ],
        '12' => [
            [
                'code' => Report::AR_AGING_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
        ],
        '13' => [
            [
                'code' => Report::AR_AGING_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
        ],
        '14' => [
            [
                'code' => Report::AR_AGING_KLEIN_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
        ],
        '15' => [
            [
                'code' => Report::AR_AGING_KLEIN_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
        ],
        '16' => [
            [
                'code' => Report::AR_AGING_KLEIN_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
        ],
        '17' => [
            [
                'code' => Report::AR_AGING_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
            [
                'code' => Report::DETAILED_CENSUS_NEW_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:10',
                'watch_date' => true,
            ],
            [
                'code' => Report::FACILITY_ADDRESS_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:10',
                'watch_date' => true,
            ],
        ],
        '18' => [
            [
                'code' => Report::AR_AGING_KLEIN_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
            [
                'code' => Report::KLEIN_CENSUS_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
        ],
        '19' => [
            [
                'code' => Report::AR_AGING_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
            [
                'code' => Report::DETAILED_CENSUS_NEW_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
        ],
        '20' => [
            [
                'code' => Report::AR_AGING_KLEIN_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
        ],
        '21' => [
            [
                'code' => Report::AR_AGING_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
        ],
        '22' => [
            [
                'code' => Report::CENTRAL_REACH_CONTACTS_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
            [
                'code' => Report::CENTRAL_REACH_RECEIVABLES_WITH_BUCKETS_BY_DATE_OF_SERVICES_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
            [
                'code' => Report::CENTRAL_REACH_AUTHORIZATION_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
        ],
        '23' => [
            [
                'code' => Report::AR_AGING_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
            [
                'code' => Report::AR_AGING_KLEIN_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
            [
                'code' => Report::DETAILED_CENSUS_NEW_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
        ],
        '24' => [
            [
                'code' => Report::AR_BY_PAYER_CATEGORY_AND_PAYER_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:10',
                'watch_date' => true,
            ],
            [
                'code' => Report::APPOINTMENT_ANALYSIS_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:10',
                'watch_date' => true,
            ],
        ],
        '25' => [
            [
                'code' => Report::AR_AGING_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
            [
                'code' => Report::DETAILED_CENSUS_NEW_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
        ],
        '26' => [
            [
                'code' => Report::AR_AGING_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
        ],
        '27' => [
            [
                'code' => Report::AR_AGING_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
            [
                'code' => Report::FACILITY_ADDRESS_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
            [
                'code' => Report::DETAILED_CENSUS_NEW_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
        ],
        '28' => [
            [
                'code' => Report::AR_AGING_KLEIN_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
        ],
        '29' => [
            [
                'code' => Report::AR_AGING_KLEIN_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
        ],
        '30' => [
            [
                'code' => Report::AR_AGING_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:10',
                'watch_date' => true,
            ],
            [
                'code' => Report::FACILITY_ADDRESS_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:10',
                'watch_date' => true,
            ],
        ],
        '31' => [
            [
                'code' => Report::AR_AGING_KLEIN_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
            [
                'code'  => Report::KLEIN_CENSUS_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ]
        ],
        '32' => [
            [
                'code' => Report::AR_AGING_KLEIN_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
        ],
        '33' => [
            [
                'code' => Report::AR_AGING_KLEIN_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
            [
                'code'  => Report::KLEIN_CENSUS_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ]
        ],
        '34' => [
            [
                'code' => Report::AR_AGING_KLEIN_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
        ],
        '35' => [
            [
                'code' => Report::AR_AGING_KLEIN_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
        ],
        '36' => [
            [
                'code' => Report::AR_AGING_24_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
            [
                'code' => Report::FACILITY_ADDRESS_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
            [
                'code' => Report::PCC_UB_CLAIMS_STUCK_IN_TRIALS_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
            [
                'code' => Report::PCC_UB_CLAIMS_IN_EDIT_SUBMIT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
            [
                'code' => Report::PCC_UB_CLAIMS_NOT_GENERATED_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
            [
                'code' => Report::ACTION_SUMMARY_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
            [
                'code' => Report::DETAILED_CENSUS_NEW_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
            [
                'code' => Report::RESIDENT_LIST_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
            [
                'code' => Report::EMR_NOTES_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
        ],
        '37' => [
            [
                'code' => Report::AR_AGING_KLEIN_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
        ],
        '38' => [
            [
                'code' => Report::AR_AGING_KLEIN_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
        ],
        '39' => [
            [
                'code' => Report::AR_AGING_KLEIN_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
        ],
        '40' => [
            [
                'code' => Report::AR_AGING_KLEIN_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
        ],
        '41' => [
            [
                'code' => Report::AR_AGING_KLEIN_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
        ],
        '42' => [
            [
                'code' => Report::AR_AGING_KLEIN_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
        ],
        '43' => [
            [
                'code' => Report::AR_AGING_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
            [
                'code' => Report::FACILITY_ADDRESS_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
            [
                'code' => Report::DETAILED_CENSUS_NEW_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
        ],
        '44' => [
            [
                'code' => Report::AR_AGING_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
            [
                'code' => Report::FACILITY_ADDRESS_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
            [
                'code' => Report::DETAILED_CENSUS_NEW_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
        ],
        '45' => [
            [
                'code' => Report::AR_AGING_KLEIN_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
        ],
        '99999' => [
            [
                'code' => Report::AR_AGING_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
            [
                'code' => Report::FACILITY_ADDRESS_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
            [
                'code' => Report::DETAILED_CENSUS_NEW_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
        ],
        '46' => [
            [
                'code' => Report::AR_AGING_24_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
            [
                'code' => Report::FACILITY_ADDRESS_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
            [
                'code' => Report::DETAILED_CENSUS_NEW_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
        ],
        '47' => [
            [
                'code' => Report::CENTRAL_REACH_CONTACTS_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
            [
                'code' => Report::CENTRAL_REACH_RECEIVABLES_WITH_BUCKETS_BY_DATE_OF_SERVICES_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
            [
                'code' => Report::CENTRAL_REACH_AUTHORIZATION_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
        ],
        '48' => [
            [
                'code' => Report::AR_AGING_24_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
            [
                'code' => Report::FACILITY_ADDRESS_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
            [
                'code' => Report::PCC_UB_CLAIMS_NOT_GENERATED_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
            [
                'code' => Report::ACTION_SUMMARY_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
            [
                'code' => Report::PCC_UB_CLAIMS_STUCK_IN_TRIALS_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
            [
                'code' => Report::PCC_UB_CLAIMS_IN_EDIT_SUBMIT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
            [
                'code' => Report::DETAILED_CENSUS_NEW_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
            [
                'code' => Report::RESIDENT_LIST_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
        ],
        '49' => [
            [
                'code' => Report::AR_AGING_KLEIN_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
        ],
        '50' => [
            [
                'code' => Report::AR_AGING_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
            [
                'code' => Report::FACILITY_ADDRESS_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
            [
                'code' => Report::DETAILED_CENSUS_NEW_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
        ],
        '51' => [
            [
                'code' => Report::AR_AGING_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
            [
                'code' => Report::FACILITY_ADDRESS_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
            [
                'code' => Report::DETAILED_CENSUS_NEW_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
        ],
        '52' => [
            [
                'code' => Report::AR_AGING_KLEIN_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
        ],
        '53' => [
            [
                'code' => Report::AR_AGING_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
            [
                'code' => Report::FACILITY_ADDRESS_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
        ],
        '54' => [
            [
                'code' => Report::AR_AGING_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
            [
                'code' => Report::FACILITY_ADDRESS_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
            [
                'code' => Report::DETAILED_CENSUS_NEW_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
        ],
        '55' => [
            [
                'code' => Report::AR_AGING_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
            [
                'code' => Report::FACILITY_ADDRESS_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
            [
                'code' => Report::DETAILED_CENSUS_NEW_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
        ],
        '56' => [
            [
                'code' => Report::AR_AGING_KLEIN_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
        ],
        '57' => [
            [
                'code' => Report::AR_AGING_24_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
            [
                'code' => Report::FACILITY_ADDRESS_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
            [
                'code' => Report::DETAILED_CENSUS_NEW_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
        ],
        '58' => [
            [
                'code' => Report::AR_AGING_24_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
            [
                'code' => Report::FACILITY_ADDRESS_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
            [
                'code' => Report::DETAILED_CENSUS_NEW_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
        ],
        '59' => [
            [
                'code' => Report::AR_AGING_24_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
            [
                'code' => Report::FACILITY_ADDRESS_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
            [
                'code' => Report::ACTION_SUMMARY_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
            [
                'code' => Report::DETAILED_CENSUS_NEW_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
        ],
        '60' => [
            [
                'code' => Report::AR_AGING_24_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
            [
                'code' => Report::FACILITY_ADDRESS_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
            [
                'code' => Report::DETAILED_CENSUS_NEW_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
        ],
        '61' => [
            [
                'code' => Report::AR_AGING_24_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
            [
                'code' => Report::FACILITY_ADDRESS_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
            [
                'code' => Report::DETAILED_CENSUS_NEW_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
            [
                'code' => Report::ACTION_SUMMARY_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
        ],
        '62' => [
            [
                'code' => Report::AR_AGING_24_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
            [
                'code' => Report::FACILITY_ADDRESS_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
            [
                'code' => Report::DETAILED_CENSUS_NEW_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
            [
                'code' => Report::ACTION_SUMMARY_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
        ],
        '63' => [
            [
                'code' => Report::AR_AGING_24_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
            [
                'code' => Report::FACILITY_ADDRESS_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
            [
                'code' => Report::DETAILED_CENSUS_NEW_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
        ],
        '64' => [
            [
                'code' => Report::AR_AGING_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
            [
                'code' => Report::FACILITY_ADDRESS_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
            [
                'code' => Report::DETAILED_CENSUS_NEW_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
        ],
        '65' => [
            [
                'code' => Report::AR_AGING_24_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
            [
                'code' => Report::FACILITY_ADDRESS_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
            [
                'code' => Report::DETAILED_CENSUS_NEW_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
        ],
        '1111' => [
            [
                'code' => Report::AR_AGING_24_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
        ],
        '66' => [
            [
                'code' => Report::AR_AGING_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
            [
                'code' => Report::FACILITY_ADDRESS_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
            [
                'code' => Report::DETAILED_CENSUS_NEW_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
        ],
        '67' => [
            [
                'code' => Report::AR_AGING_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
            [
                'code' => Report::FACILITY_ADDRESS_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
            [
                'code' => Report::DETAILED_CENSUS_NEW_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
        ],
        '68' => [
            [
                'code' => Report::AR_AGING_24_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
            [
                'code' => Report::FACILITY_ADDRESS_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
            [
                'code' => Report::DETAILED_CENSUS_NEW_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
        ],
        '69' => [
            [
                'code' => Report::AR_AGING_24_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
            [
                'code' => Report::FACILITY_ADDRESS_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
            [
                'code' => Report::DETAILED_CENSUS_NEW_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
        ],
        '70' => [
            [
                'code' => Report::AR_AGING_24_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
            [
                'code' => Report::FACILITY_ADDRESS_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ],
            [
                'code' => Report::DETAILED_CENSUS_NEW_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
        ],
        '71' => [
            [
                'code' => Report::CENTRAL_REACH_CONTACTS_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
            [
                'code' => Report::CENTRAL_REACH_RECEIVABLES_WITH_BUCKETS_BY_DATE_OF_SERVICES_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
            [
                'code' => Report::CENTRAL_REACH_AUTHORIZATION_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '00:00:01',
                'watch_date' => true,
            ],
        ],
        '123' => [
            [
                'code' => Report::AR_AGING_24_REPORT_CODE,
                'update_interval_m' => 1,
                'update_start_time' => '01:00:00',
                'watch_date' => true,
            ]
        ],
    ];
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(ConsoleOutput $consoleOutput)
    {

        $this->updateReports();

        $consoleOutput->writeln('Please, enter company external id:
            Eden Senior Care - external id: 1
            Demo Nursing Home - external id: 12345
            Legacy Healthcare OLD ver 1 - external id: 2
            Doctors of Physical Therapy - external id: 3
            Accolade Healthcare - external id: 4
            Provident Healthcare Management: 5
            Legacy Healthcare OLD ver 2 - external id: 6
            Oasis - external id: 8
            LINK Home Therapy - external id: 9
            Pearl Healthcare (PCC) - external id: 10
            Pearl Healthcare (Klein) - external id: 11
            Hudson Wide Healthcare - external id: 12
            CommuniCare (Sandbox) - external id: 13
            Bedrock Healthcare - external id: 14
            The Springs - external id: 15
            Embassy Manor id: 16
            Paramount Care Centers (PCC): 17
            Paramount Care Centers (Klein): 18
            Axis Healthcare: 19
            Premier (Robert Kolman): 20
            Oasis Nursing Homes (PCC): 21
            Above and Beyond Therapy: 22
            Premier (Host Alliance) (PCC): 23
            Midwest Orthopedic Specialty Hospital PT (MOSH): 24
            Premier (Pen7): 25
            Symphony Network: 26
            Symphony Network (Current) 27
            Independence Healthcare Group: 28
            Ambassador Healthcare: 29
            Azure Healthcare Management (PCC): 30
            Best Care Services: 31
            Azure Healthcare Management (Klein): 32
            Pavilion Healthcare Group: 33
            Liberty Healthcare: 34
            Suncoast: 35
            Legacy Healthcare: 36
            Excelsior Care Group: 37
            Orlando 3: 38
            Tampa 3: 39
            Spring Creek Rehabilitation: 40
            EOM Healthcare Group: 41
            Widows Home of Dayton: 42
            Symphony RCM (Legacy, Momentum): 43
            Symphony RCM (Tower Hill): 44
            Palm Beach Health Partners: 45
            Ventura Services: 46
            Testing Company for QA: 99999
            Apex ABA Therapy: 47
            Allure Healthcare Services: 48
            Ventura Phoenix: 49
            Jenmax Group: 50
            Paradigm Healthcare: 51
            CareRite Centers: 52
            Woodlawn Care Center: 53
            Christian Care Nursing Center: 54
            HealthBridge of Arlington Heights: 55
            Reliant HCS: 56
            Aperion Care: 57
            Goldwater Care: 58
            Arcadia Care: 59
            Elevate Care: 60
            Reliant HCS (PCC): 61
            Harmony Care Group: 62
            Aliya Healthcare Consulting: 63
            Evercare Skilled Nursing: 64
            Axiom Healthcare: 65
            Accolade Healthcare: 66
            Serenity Healthcare: 67
            Sandstone Healthcare Group: 68
            Pointe Group Care: 69
            August Healthcare: 70
            CareLinks ABA: 71
            SCA Health SANDBOX: 1111
            Demo Health Provider: 123
          ');
        $this->externalCompanyId = readline();
        if($this->externalCompanyId){
            $company = $this->getCompany($this->externalCompanyId);
            $this->attachReportsToCompany($company);
        } else {
//            foreach ($this->companiesReports as $this->externalCompanyId => $report_codes){
//                $company = $this->getCompany($this->externalCompanyId);
//                $this->attachReportsToCompany($company);
//            }
        }
    }

    /**
     * @param $company
     */
    private function attachReportsToCompany($company)
    {
        $companyReportsData = [];
        foreach ($this->companiesReports[$this->externalCompanyId] as $companyReportData) {
            $report = Report::firstWhere(['code' => $companyReportData['code']]);
            !$report ? : $companyReportsData[$report->id] = $this->prepareData($companyReportData);
        }
        $company->reports()->sync($companyReportsData);
    }

    /**
     * @param $companyReportData
     * @return mixed
     */
    private function prepareData($companyReportData)
    {
        unset($companyReportData['code']);
        Arr::has($companyReportData, 'update_interval_m') ? : $companyReportData['update_interval_m'] = 0;
        Arr::has($companyReportData, 'update_start_time') ? : $companyReportData['update_start_time'] = NULL;
        Arr::has($companyReportData, 'watch_date') ? : $companyReportData['watch_date'] = 0;
        return $companyReportData;
    }

    private function updateReports()
    {
        foreach ($this->reports as $reportData) {
            $report = Report::firstWhere(['code' => $reportData['code']]);
            $report ? $report->update($reportData) :  Report::create($reportData);
        }
    }

    /**
     * @param $externalCompanyId
     * @return mixed
     */
    private function getCompany($externalCompanyId)
    {
        return Company::firstWhere('external_id', $externalCompanyId);
    }
}
