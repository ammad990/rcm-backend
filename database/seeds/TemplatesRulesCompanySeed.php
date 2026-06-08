<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\User;
use App\Models\WorkflowTemplate;
use App\Models\Report;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Symfony\Component\Console\Output\ConsoleOutput;
use Illuminate\Support\Arr;
use App\ARP\Task\Services\TaskService;
use Illuminate\Support\Facades\Auth;

class TemplatesRulesCompanySeed extends Seeder
{
    /**
     * @var TaskService
     */
    private $taskService;

    protected $workflowTemplates_company_1 = [];
    protected $workflowTemplates_company_12345 = [];
    protected $workflowTemplates_company_2 = [];
    protected $workflowTemplates_company_3 = [];
    protected $workflowTemplates_company_5 = [];
    /** @var array */
    protected $workflowTemplates_company_17 = [];
    /** @var array  */
    protected $workflowTemplates_company_18 = [];
    /** @var array  */
    protected $workflowTemplates_company_19 = [];
    /**  @var array */
    protected $workflowTemplates_company_22 = [];
    protected $workflowTemplates_company_26 = [];
    /** @var array  */
    protected $workflowTemplates_company_31 = [];
    /** @var array  */
    protected $workflowTemplates_company_33 = [];
    /** @var array  */
    protected $workflowTemplates_company_36 = [];
    /** @var array  */
    protected $workflowTemplates_company_46 = [];
    /** @var array  */
    protected $workflowTemplates_company_47 = [];
    /** @var array  */
    protected $workflowTemplates_company_48 = [];
    /** @var array  */
    protected $workflowTemplates_company_27 = [];
    /** @var array  */
    protected $workflowTemplates_company_43 = [];
    /** @var array  */
    protected $workflowTemplates_company_44 = [];
    /** @var array  */
    protected $workflowTemplates_company_50 = [];
    protected $workflowTemplates_company_51 = [];
    protected $workflowTemplates_company_52 = [];
    /** @var array  */
    protected $workflowTemplates_company_57 = [];
    protected $workflowTemplates_company_58 = [];
    protected $workflowTemplates_company_59 = [];
    protected $workflowTemplates_company_60 = [];
    protected $workflowTemplates_company_61 = [];
    protected $workflowTemplates_company_62 = [];
    protected $externalCompanyId = '';
    protected $company;

    protected $creator;



    /**
     * TemplatesRulesCompany1Seed constructor.
     * @param ConsoleOutput $consoleOutput
     * @param TaskService $taskService
     */
    function __construct(ConsoleOutput $consoleOutput, TaskService $taskService)
    {
        $this->taskService = $taskService;
        $consoleOutput->writeln('Please, enter company external id:
            Eden Senior Care - external id: 1
            Demo Nursing Home - external id: 12345
            Legacy Healthcare - external id: 2
            Doctors of Physical Therapy - external id: 3
            Provident Healthcare Management - external id: 5
            Paramount Care Centers (PCC): 17
            Paramount Care Centers (Klein): 18
            Above and Beyond Therapy: 22
            Symphony Network: 26
            Best Care Services: 31
            Pavilion Healthcare Group: 33
            Legacy Healthcare: 36
            Ventura Services: 46
            Apex ABA Therapy: 47
            Allure Healthcare Services: 48
            Symphony RCM (Legacy, Momentum): 43
            Symphony RCM (Tower Hill): 44
            Jenmax Group: 50
            Paradigm Healthcare: 51
            CareRite Centers: 52
             Aperion Care: 57
            Goldwater Care: 58
            Arcadia Care: 59
            Elevate Care: 60
            Reliant HCS (PCC): 61
            Harmony Care Group: 62
        ');
        $this->externalCompanyId = readline();

        $this->getCompany();
        $this->workflowTemplates_company_1 = [
//            [
//                'state' => 1,
//                'code' => 1,
//                'report_code' => 2,
//                'business_rules' => [
//                    'rule' => 'AND',
//                    'conditions' => [
//                        [
//                            'column' => 'Action Code',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => ['AA', 'RA', 'TI'],
//                        ],
//                        [
//                            'column' => 'Effective Date',
//                            'rule' => 'AND',
//                            'equal' => '!=',
//                            'value' => 'description',
//                        ],
//                    ]
//                ],
//            ],
//        [
//            'state' => 1,
//            'code' => 8,
//            'report_code' => 4,
//            'business_rules' => [
//                'rule' => 'OR',
//                'conditions' => [
//                    [
//                        'column' => 'PT_SOC',
//                        'rule' => 'AND',
//                        'equal' => '!=',
//                        'value' => 'description',
//                        'description_search' => 'SOC',
//                    ],
//                ],
//            ],
//        ],
//            [
//                'state' => 1,
//                'code' => 11,
//                'report_code' => 2,
//                'business_rules' => [
//                    'rule' => 'AND',
//                    'conditions' => [
//                        [
//                            'column' => 'Action Code',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => ['AA', 'RA'],
//                        ],
//                        [
//                            'column' => 'Payer',
//                            'rule' => 'AND',
//                            'equal' => '!=',
//                            'values' => [
//                                'Medicare Wisconsin (WI)',
//                                'Medicare Minnesota (MN)',
//                                'Wisconsin Medicaid',
//                                'Medicaid Minnesota (300)',
//                                'Private Pay Wisconsin',
//                                'Private Pay Minnesota Rugs',
//                                'Private Pay',
//                                'Private Pay Levels (000)',
//                                'Hospice Private Levels (710)',
//                                'Hospice Private WI',
//                                'Hospice Private MN',
//                                'Hospice Private Levels MM',
//                                'Medicaid Pending-Wisconsin',
//                                'Medicaid Pending-Minnesota (320)',
//                                'Hospice Medicaid Pending-Minnesota (320)',
//                                'Hospice Wisconsin Medicaid Pending',
//                                'Medicaid Co-Insurance Pending',
//                            ],
//                        ],
//                        [
//                            'column' => 'Effective Date',
//                            'rule' => 'AND',
//                            'equal' => '!=',
//                            'value' => 'description',
//                        ],
//                    ],
//                ],
//            ],
            [
                'state' => 1,
                'code' => 12, //Managed Care Aging
                'report_code' => 1,
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'Payer Type',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ['Managed Care', 'Outpatient'],
                        ],
                        [
                            'rule' => 'OR',
                            'conditions' => [
                                [
                                    'column' => '60',
                                    'rule' => 'AND',
                                    'equal' => '>',
                                    'values' => 0,
                                ],
                                [
                                    'column' => '90',
                                    'rule' => 'AND',
                                    'equal' => '>',
                                    'values' => 0,
                                ],
                                [
                                    'column' => '120',
                                    'rule' => 'AND',
                                    'equal' => '>',
                                    'values' => 0,
                                ],
                                [
                                    'column' => '150',
                                    'rule' => 'AND',
                                    'equal' => '>',
                                    'values' => 0,
                                ],
                                [
                                    'column' => '180',
                                    'rule' => 'AND',
                                    'equal' => '>',
                                    'values' => 0,
                                ],
                                [
                                    'column' => '210',
                                    'rule' => 'AND',
                                    'equal' => '>',
                                    'values' => 0,
                                ],
                                [
                                    'column' => 'Bucket #9',
                                    'rule' => 'AND',
                                    'equal' => '>',
                                    'values' => 0,
                                ],
                                [
                                    'column' => 'Bucket #10',
                                    'rule' => 'AND',
                                    'equal' => '>',
                                    'values' => 0,
                                ],
                                [
                                    'column' => 'Bucket #11',
                                    'rule' => 'AND',
                                    'equal' => '>',
                                    'values' => 0,
                                ],
                                [
                                    'column' => 'Bucket #12',
                                    'rule' => 'AND',
                                    'equal' => '>',
                                    'values' => 0,
                                ],
                                [
                                    'column' => 'Bucket #13',
                                    'rule' => 'AND',
                                    'equal' => '<>',
                                    'values' => 0,
                                ],
                            ],
                        ],
                    ]
                ],
            ],
//            [
//                'state' => 1,
//                'code' => 15,
//                'report_code' => 2,
//                'business_rules' => [
//                    'rule' => 'AND',
//                    'conditions' => [
//                        [
//                            'column' => 'Action Code',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => ['PC', 'AA', 'RA'],
//                        ],
//                        [
//                            'column' => 'Payer',
//                            'rule' => 'OR',
//                            'equal' => 'LIKE',
//                            'values' => ['Medicaid'],
//                        ],
//                        [
//                            'column' => 'Effective Date',
//                            'rule' => 'AND',
//                            'equal' => '!=',
//                            'value' => 'description',
//                        ],
//                    ]
//                ],
//            ],
//            [
//                'state' => 1,
//                'code' => 18, //Medicaid Pending Census
//                'report_code' => 7,
//                'business_rules' => [
//                    'rule' => 'AND',
//                    'conditions' => [
//                        [
//                            'column' => 'Payer Code',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => ['MP', 'HMP'],
//                        ],
//                    ]
//                ],
//            ],
//            [
//                'state' => 1,
//                'code' => 21,
//                'report_code' => 2,
//                'business_rules' => [
//                    'rule' => 'AND',
//                    'conditions' => [
//                        [
//                            'column' => 'Action Code',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => ['PC'],
//                        ],
//                        [
//                            'column' => 'Effective Date',
//                            'rule' => 'AND',
//                            'equal' => '!=',
//                            'value' => 'description',
//                        ],
//                    ],
//                ],
//            ],
//            [
//                'state' => 1,
//                'code' => 22,
//                'report_code' => 7,
//                'business_rules' => [
//                    'rule' => 'AND',
//                    'conditions' => [
//                        [
//                            'column' => 'Payer Code',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => ['PP', 'HP'],
//                        ],
//                    ]
//                ],
//            ],
            [
                'state' => 1,
                'code' => 23, //Private Pay Aging
                'report_code' => 1,
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'Payer Type',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ['Private'],
                        ],
                        [
                            'column' => 'Payer Desc',
                            'rule' => 'AND',
                            'equal' => '!=',
                            'values' => ["Patient Liability (310)"],
                        ],
                        [
                            'rule' => 'OR',
                            'conditions' => [
                                [
                                    'column' => '30',
                                    'rule' => 'AND',
                                    'equal' => '>',
                                    'values' => 1000.00,
                                ],
                                [
                                    'column' => '60',
                                    'rule' => 'AND',
                                    'equal' => '>',
                                    'values' => 1000.00,
                                ],
                                [
                                    'column' => '90',
                                    'rule' => 'AND',
                                    'equal' => '>',
                                    'values' => 1000.00,
                                ],
                                [
                                    'column' => '120',
                                    'rule' => 'AND',
                                    'equal' => '>',
                                    'values' => 1000.00,
                                ],
                                [
                                    'column' => '150',
                                    'rule' => 'AND',
                                    'equal' => '>',
                                    'values' => 1000.00,
                                ],
                                [
                                    'column' => '180',
                                    'rule' => 'AND',
                                    'equal' => '>',
                                    'values' => 1000.00,
                                ],
                                [
                                    'column' => '210',
                                    'rule' => 'AND',
                                    'equal' => '>',
                                    'values' => 1000.00,
                                ],
                            ],
                        ],
                    ]
                ],
            ],
        ];
        $this->workflowTemplates_company_12345 = [
            [
                'state' => 1,
                'code' => 18,
                'report_code' => 7,
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'Payer Code',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ['MP', 'HMP'],
                        ],
                    ]
                ],
            ],
            [
                'state' => 1,
                'code' => 22,
                'report_code' => 7,
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'Payer Code',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ['PP', 'HP'],
                        ],
                    ]
                ],
            ],
        ];
        $this->workflowTemplates_company_2 = [
//            [
//                'state' => 1,
//                'code' => 40,//Co-Insurance Census
//                'report_code' => 5,
//                'business_rules' => [
//                    'rule' => 'AND',
//                    'conditions' => [
//                        [
//                            'column' => 'Payer',
//                            'rule' => 'OR',
//                            'equal' => 'LIKE',
//                            'values' => ['coins', 'co-ins'],
//                        ],
//                        [
//                            'column' => 'EffectiveDate',
//                            'rule' => 'AND',
//                            'equal' => '!=',
//                            'value' => 'description',
//                        ],
//                    ]
//                ],
//            ],
//            [
//                'state' => 1,
//                'code' => 44,//Get NOMNC Form
//                'report_code' => 6,
//                'business_rules' => [
//                    'rule' => 'AND',
//                    'conditions' => [
//                        [
//                            'column' => 'Address Ineffective Date',
//                            'rule' => 'AND',
//                            'equal' => '!=',
//                            'value' => 'description',
//                        ],
//                        [
//                            'column' => 'Address Ineffective Date',
//                            'rule' => 'date',
//                            'equal' => '+',
//                            'value' => '3',
//                        ],
//                    ]
//                ],
//            ],
//            [
//                'state' => 1,
//                'code' => 31,//Admissions IL
//                'report_code' => 2,
//                'business_rules' => [
//                    'rule' => 'AND',
//                    'conditions' => [
//                        [
//                            'column' => 'Facility Code',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => ['IL'],
////                            'values' => [4, 16, 17, 18, 20, 21, 23, 25, 27, 33, 35, 37, 38, 39, 40, 61, 62, 66, 100, 162, 480, 484, 492, 493, 495, 496, 497, 498, 1300],
//                            'by_field' => 'state',
//                            'table' => 'facility',
//                        ],
//                        [
//                            'column' => 'Action Code',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => ['AA', 'RA', 'TI'],
//                        ],
//                        [
//                            'column' => 'Effective Date',
//                            'rule' => 'AND',
//                            'equal' => '!=',
//                            'value' => 'description',
//                        ],
//                    ]
//                ],
//            ],
//            [
//                'state' => 1,
//                'code' => 28, //Admissions MT
//                'report_code' => 2,
//                'business_rules' => [
//                    'rule' => 'AND',
//                    'conditions' => [
//                        [
//                            'column' => 'Facility Code',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => ['MT'],
////                            'values' => [499, 500],
//                            'by_field' => 'state',
//                            'table' => 'facility',
//                        ],
//                        [
//                            'column' => 'Action Code',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => ['AA', 'RA', 'TI'],
//                        ],
//                        [
//                            'column' => 'Effective Date',
//                            'rule' => 'AND',
//                            'equal' => '!=',
//                            'value' => 'description',
//                        ],
//                    ]
//                ],
//            ],
//            [
//                'state' => 1,
//                'code' => 32, //Admissions SD
//                'report_code' => 2,
//                'business_rules' => [
//                    'rule' => 'AND',
//                    'conditions' => [
//                        [
//                            'column' => 'Facility Code',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => ['SD'],
////                            'values' => [44, 45, 46, 47, 48, 49, 51, 52, 53, 54, 55, 56, 57, 58, 59, 60, 63, 64],
//                            'by_field' => 'state',
//                            'table' => 'facility',
//                        ],
//                        [
//                            'column' => 'Action Code',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => ['AA', 'RA', 'TI'],
//                        ],
//                        [
//                            'column' => 'Effective Date',
//                            'rule' => 'AND',
//                            'equal' => '!=',
//                            'value' => 'description',
//                        ],
//                    ]
//                ],
//            ],
//            [
//                'state' => 1,
//                'code' => 37,//Medicaid Census IL
//                'report_code' => 2,
//                'business_rules' => [
//                    'rule' => 'AND',
//                    'conditions' => [
//                        [
//                            'column' => 'Facility Code',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => ['IL'],
////                            'values' => [4, 16, 17, 18, 20, 21, 23, 25, 27, 33, 35, 37, 38, 39, 40, 61, 62, 66, 100, 162, 480, 484, 492, 493, 495, 496, 497, 498, 1300],
//                            'by_field' => 'state',
//                            'table' => 'facility',
//                        ],
//                        [
//                            'column' => 'Action Code',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => ['PC', 'AA', 'RA', 'TI'],
//                        ],
//                        [
//                            'column' => 'Payer',
//                            'rule' => 'OR',
//                            'equal' => 'LIKE',
//                            'values' => ['Medicaid', 'ICP', 'LTSS', 'MLTSS'],
//                        ],
//                        [
//                            'column' => 'Effective Date',
//                            'rule' => 'AND',
//                            'equal' => '!=',
//                            'value' => 'description',
//                        ],
//                    ]
//                ],
//            ],
//            [
//                'state' => 1,
//                'code' => 35, //Medicaid Census MT
//                'report_code' => 2,
//                'business_rules' => [
//                    'rule' => 'AND',
//                    'conditions' => [
//                        [
//                            'column' => 'Facility Code',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => ['MT'],
////                            'values' => [499, 500],
//                            'by_field' => 'state',
//                            'table' => 'facility',
//                        ],
//                        [
//                            'column' => 'Action Code',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => ['PC', 'AA', 'RA', 'TI'],
//                        ],
//                        [
//                            'column' => 'Payer',
//                            'rule' => 'OR',
//                            'equal' => 'LIKE',
//                            'values' => ['Medicaid'],
//                        ],
//                        [
//                            'column' => 'Effective Date',
//                            'rule' => 'AND',
//                            'equal' => '!=',
//                            'value' => 'description',
//                        ],
//                    ]
//                ],
//            ],
//            [
//                'state' => 1,
//                'code' => 36,//Medicaid Census SD
//                'report_code' => 2,
//                'business_rules' => [
//                    'rule' => 'AND',
//                    'conditions' => [
//                        [
//                            'column' => 'Facility Code',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => ['SD'],
////                            'values' => [44, 45, 46, 47, 48, 49, 51, 52, 53, 54, 55, 56, 57, 58, 59, 60, 63, 64],
//                            'by_field' => 'state',
//                            'table' => 'facility',
//                        ],
//                        [
//                            'column' => 'Action Code',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => ['PC', 'AA', 'RA', 'TI'],
//                        ],
//                        [
//                            'column' => 'Payer',
//                            'rule' => 'OR',
//                            'equal' => 'LIKE',
//                            'values' => ['Medicaid'],
//                        ],
//                        [
//                            'column' => 'Effective Date',
//                            'rule' => 'AND',
//                            'equal' => '!=',
//                            'value' => 'description',
//                        ],
//                    ]
//                ],
//            ],
//            [
//                'state' => 1,
//                'code' => 38,//Medicare Census
//                'report_code' => 2,
//                'business_rules' => [
//                    'rule' => 'AND',
//                    'conditions' => [
//                        [
//                            'column' => 'Action Code',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => ['PC', 'AA', 'RA', 'TI'],
//                        ],
//                        [
//                            'column' => 'Payer',
//                            'rule' => 'OR',
//                            'equal' => 'BEGINS',
//                            'values' => ['Medicare'],
//                        ],
//                        [
//                            'column' => 'Effective Date',
//                            'rule' => 'AND',
//                            'equal' => '!=',
//                            'value' => 'description',
//                        ],
//                    ]
//                ],
//            ],
//            [
//                'state' => 1,
//                'code' => 39,//Private Pay Census
//                'report_code' => 2,
//                'business_rules' => [
//                    'rule' => 'AND',
//                    'conditions' => [
//                        [
//                            'column' => 'Action Code',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => ['PC', 'AA', 'RA', 'TI'],
//                        ],
//                        [
//                            'column' => 'Payer',
//                            'rule' => 'OR',
//                            'equal' => 'LIKE',
//                            'values' => ['Private'],
//                        ],
//                        [
//                            'column' => 'Effective Date',
//                            'rule' => 'AND',
//                            'equal' => '!=',
//                            'value' => 'description',
//                        ],
//                    ]
//                ],
//                'development_rule_ids' => [],
//            ],
//            [
//                'state' => 1,
//                'code' => 41,//Managed Care Census - Part A
//                'report_code' => 2,
//                'business_rules' => [
//                    'rule' => 'AND',
//                    'conditions' => [
//                        [
//                            'column' => 'Action Code',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => ['PC', 'AA', 'RA', 'TI'],
//                        ],
//                        [
//                            'column' => 'Payer',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => [
//                                'ACS Healthsmart - 4 Levels',
//                                'Advocate',
//                                'Aetna Better Health - MMAI',
//                                'Aetna Managed Care - 4 Levels',
//                                'Aetna Medicare Advantage',
//                                'Allegiance/Cigna',
//                                'Avera Health Plans',
//                                'BCBS - 1 Levels',
//                                'BCBS - 2 Levels',
//                                'BCBS - 3 Levels',
//                                'BCBS - 4 Levels',
//                                'BCBS - Medicare Advantage',
//                                'Blue Cross Blue Shield - FHP',
//                                'Blue Cross Blue Shield of Montana',
//                                'BlueCross BlueShield - MMAI',
//                                'Cigna',
//                                'Community Care Alliance MCR ADV',
//                                'Healthspring - MMAI',
//                                'Healthspring - MMAI - 85%',
//                                'Humana - MMAI',
//                                'Humana Managed Care - 3 Levels',
//                                'Humana Managed Care - 4 Levels',
//                                'Humana Rugs',
//                                'IlliniCare - MLTSS',
//                                'Illinicare Ambetter',
//                                'IlliniCare/Meridian Total-MMAI',
//                                'Insurance Co-Insurance A',
//                                'Insurance Private with Levels',
//                                'Insurance Private with Levels -6Lv6',
//                                'Managed Care with 3 Levels',
//                                'Managed Care with PDPM - 100%',
//                                'Managed Care with Rugs - 100%',
//                                'Meridian - MMAI',
//                                'MNS - Aetna',
//                                'MNS - Wellcare Commercial and Medicare',
//                                'Molina - MMAI',
//                                'Molina Medicare',
//                                'Pacific Source Medicare Advantage',
//                                'Regence BCBS',
//                                'Regence BCBS Mcare Advntg',
//                                'Sanford Health Plan - 3 Levels',
//                                'SelectHealth Benefit Mcare Advntg Rugs',
//                                'Sunrise Medicare Advantage',
//                                'Swedish Covenant Managed Care',
//                                'UFCW Local 1546 Health & Welfare Fund',
//                                'UFCW Local 1546 Health & Welfare Fund-Lvl',
//                                'United Health Group 1 Level',
//                                'United Health Group 2 Levels',
//                                'United Health Group 3 Levels',
//                                'United Health Group 4 Levels',
//                                'United Health Group 5 Levels',
//                                'United Health Group 6 Levels',
//                                'Wellcare- Medicare Advantage',
//                                'Wellmark BCBS - 1 level',
//                                'Workers Compensation',
//                                'Workers Compensation -Levels',
//                                'Zing Health',
//                            ],
//                        ],
//                        [
//                            'column' => 'Effective Date',
//                            'rule' => 'AND',
//                            'equal' => '!=',
//                            'value' => 'description',
//                        ],
//                    ]
//                ],
//            ],
//            [
//                'state' => 1,
//                'code' => 42, //Managed Care Census - UHC levels
//                'report_code' => 2,
//                'business_rules' => [
//                    'rule' => 'AND',
//                    'conditions' => [
//                        [
//                            'column' => 'Action Code',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => ['PC', 'AA', 'RA', 'TI'],
//                        ],
//                        [
//                            'column' => 'Payer',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => [
//                                'United Health Group 1 Level',
//                                'United Health Group 2 Levels',
//                                'United Health Group 3 Levels',
//                                'United Health Group 4 Levels',
//                                'United Health Group 5 Levels',
//                                'United Health Group 6 Levels',
//                            ],
//                        ],
//                        [
//                            'column' => 'Effective Date',
//                            'rule' => 'AND',
//                            'equal' => '!=',
//                            'value' => 'description',
//                        ],
//                    ]
//                ],
//            ],
            [
                'state' => 1,
                'code' => 45, //Vent Admission
                'report_code' => 7,
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'Alt. Care Level',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ['VENT'],
                        ],
                        [
                            'column' => 'Payer Code',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => [
                                'ABH',
                                'ABI',
                                'ABM',
                                'BC',
                                'COM',
                                'CC',
                                'HH',
                                'HEA',
                                'HUM',
                                'HUL',
                                'IC',
                                'MA',
                                'MXA',
                                'MER',
                                'MOL',
                                'NHP',
                                'PP'
                            ],
                        ],
                    ]
                ],
            ],
//            [
//                'state' => 0,
//                'code' => 25, //Waiting for payment
//                'report_code' => 1,
//                'business_rules' => [],
//            ],
            [
                'state' => 1,
                'code' => 46, //Vent Discharge
                'report_code' => 7,
                'development_rule_ids' => [],
                'business_rules' => [
                    'rule' => 'OR',
                    'conditions' => [
                        [
                            'rule' => 'AND',
                            'conditions' => [
                                [
                                    'columns' => 'Day of Month',
                                    'pattern' => '/^([0-9]{4})\-([0-9]{2})\-([0-9]{2})$/',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => ['D'],
                                ],
                                [
                                    'column' => 'Alt. Care Level',
                                    'position' => 'before_row',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => ['VENT'],
                                ],
                                [
                                    'column' => 'Discharge Date',
                                    'rule' => 'AND',
                                    'equal' => '!=',
                                    'value' => 'description',
                                    'description_search' => 'Discharge Date',
                                ],
                            ]
                        ],
                        [
                            'rule' => 'AND',
                            'conditions' => [
                                [
                                    'column' => 'Alt. Care Level',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => ['VENT'],
                                ],
                                [
                                    'column' => 'Alt. Care Level',
                                    'position' => 'next_row',
                                    'rule' => 'AND',
                                    'equal' => '!=',
                                    'values' => ['VENT'],
                                ],
                                [
                                    'column' =>  [12,13,14,15,16,17,18,19,20,21,22,23,24,25,26],
                                    'column_equal' => '!=',
                                    'column_values' => '',
                                    'column_return' => 'name',
                                    'rule' => 'AND',
                                    'equal' => '!=',
                                    'value' => 'description',
                                    'description_search' => 'Alt Care Level Change Date',
                                ],
                            ]
                        ]
                    ]
                ],
            ],
//            [
//                'state' => 1,
//                'code' => 53, //Weekly Eligibility Check
//                'report_code' => 11,//Eligibility Transaction History Report
//                'business_rules' => [
//                    'rule' => 'AND',
//                    'conditions' => [
//                        [
//                            'rule' => 'OR',
//                            'conditions' => [
//                                [
//                                    'column' => 'Status',
//                                    'rule' => 'OR',
//                                    'equal' => '=',
//                                    'values' => ['Denied', 'Failed'],
//                                ],
//                                [
//                                    'column' => 'Type',
//                                    'rule' => 'AND',
//                                    'equal' => '!=',
//                                    'values' => ['N/A', 'Home Health'],
//                                ],
//                            ]
//                        ],
//                        [
//                            'column' => 'Company Name',
//                            'rule' => 'AND',
//                            'equal' => '!=',
//                            'value' => 'description',
//                        ],
//                        [
//                            'column' => 'Response Date',
//                            'rule' => 'AND',
//                            'equal' => '!=',
//                            'value' => 'description',
//                        ],
//                    ],
//                ],
//            ],
        ];
        $this->workflowTemplates_company_3 = [
//            [
//                'state' => 1,
//                'code' => 30, //AR Commercial
//                'report_code' => 8,
//                'business_rules' => [
//                    'rule' => 'AND',
//                    'conditions' => [
//                        [
//                            'rule' => 'OR',
//                            'conditions' => [
//                                [
//                                    'column' => 'Patient_91-120Days',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Patient_121-150Days',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Patient_151-360_days',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Patient_361+Days',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                            ],
//                        ],
//                        [
//                            'rule' => 'OR',
//                            'conditions' => [
//                                [
//                                    'column' => 'PayerCategory',
//                                    'rule' => 'OR',
//                                    'equal' => '=',
//                                    'values' => [
//                                        'Blue Cross Blue Shield',
//                                        'Medicaid Blue Cross MMAI',
//                                        'Commercial Insurance',
//                                        'Commercial Flat Rate',
//                                        'Medicaid',
//                                        'Medicare',
//                                        'Managed Care',
//                                        'Medicare Supplement',
//                                        'Commerical Flat Rate',
//                                        'Adjust Probono',
//                                        'Medicare Replacmnt/Advtge',
//                                    ],
//                                ],
//                            ],
//                        ]
//                    ]
//                ],
//            ],
//            [
//                'state' => 1,
//                'code' => 47, //AR Work Comp
//                'report_code' => 8,
//                'business_rules' => [
//                    'rule' => 'AND',
//                    'conditions' => [
//                        [
//                            'rule' => 'OR',
//                            'conditions' => [
//                                [
//                                    'column' => 'Patient_91-120Days',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Patient_121-150Days',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Patient_151-360_days',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Patient_361+Days',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                            ],
//                        ],
//                        [
//                            'rule' => 'OR',
//                            'conditions' => [
//                                [
//                                    'column' => 'PayerCategory',
//                                    'rule' => 'OR',
//                                    'equal' => '=',
//                                    'values' => [
//                                        'Workers Comp', 'WIMS',
//                                    ],
//                                ],
//                            ],
//                        ]
//                    ]
//                ],
//            ],
//            [
//                'state' => 1,
//                'code' => 48, //AR Litigation/PI
//                'report_code' => 8,
//                'business_rules' => [
//                    'rule' => 'AND',
//                    'conditions' => [
//                        [
//                            'rule' => 'OR',
//                            'conditions' => [
//                                [
//                                    'column' => 'Patient_61-90Days',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Patient_91-120Days',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Patient_121-150Days',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Patient_151-360_days',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Patient_361+Days',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                            ],
//                        ],
//                        [
//                            'rule' => 'OR',
//                            'conditions' => [
//                                [
//                                    'column' => 'PayerCategory',
//                                    'rule' => 'OR',
//                                    'equal' => '=',
//                                    'values' => [
//                                        'Litigation'
//                                    ],
//                                ],
//                            ],
//                        ]
//                    ]
//                ],
//            ],
//            [
//                'state' => 1,
//                'code' => 49, //AR Motor Vehicle
//                'report_code' => 8,
//                'business_rules' => [
//                    'rule' => 'AND',
//                    'conditions' => [
//                        [
//                            'rule' => 'OR',
//                            'conditions' => [
//                                [
//                                    'column' => 'Patient_31-60Days',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Patient_61-90Days',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Patient_91-120Days',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Patient_121-150Days',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Patient_151-360_days',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Patient_361+Days',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                            ],
//                        ],
//                        [
//                            'rule' => 'OR',
//                            'conditions' => [
//                                [
//                                    'column' => 'PayerCategory',
//                                    'rule' => 'OR',
//                                    'equal' => '=',
//                                    'values' => [
//                                        'Motor Vehicle Accident',
//                                        'WIMS AUTO'
//                                    ],
//                                ],
//                            ],
//                        ]
//                    ]
//                ],
//            ],
//            [
//                'state' => 1,
//                'code' => 50, //Patient AR
//                'report_code' => 8,
//                'business_rules' => [
//                    'rule' => 'AND',
//                    'conditions' => [
//                        [
//                            'rule' => 'OR',
//                            'conditions' => [
//                                                                [
//                                    'column' => 'Patient_91-120Days',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Patient_121-150Days',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Patient_151-360_days',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Patient_361+Days',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                            ],
//                        ],
//                        [
//                            'rule' => 'OR',
//                            'conditions' => [
//                                [
//                                    'column' => 'PayerCategory',
//                                    'rule' => 'OR',
//                                    'equal' => '=',
//                                    'values' => [
//                                        'Patient'
//                                    ],
//                                ],
//                            ],
//                        ]
//                    ]
//                ],
//            ],
//            [
//                'state' => 1,
//                'code' => 52, //Benefits
//                'report_code' => 9,
//                'business_rules' => [
//                    'rule' => 'AND',
//                    'conditions' => [
//                        [
//                            'column' => 'Appointment Type',
//                            'rule' => 'OR',
//                            'equal' => 'LIKE',
//                            'values' => [
//                                'Home Initial Evaluation',
//                                'Initial Eval',
//                                'Medicare Initial Eval',
//                                'Ortho-Elmhurst Initial Evaluation',
//                                'Ortho-Elmhurst Re-Eval',
//                                'Orthotics DME Fitting Evaluation',
//                                'OT Splint DME Initial Evaluation',
//                                'Post Op Home Initial Evaluation',
//                                'Pre Op home Initial Evaluation',
//                                'Re-Eval',
//                                'Virtual Health Initial Evaluation',
//                                'Virtual Health Re-eval',
//                                'Work Conditioning Initial Evaluation',
//                            ],
//                        ],
//                        [
//                            'column' => 'Case ID',
//                            'rule' => 'AND',
//                            'equal' => '!=',
//                            'value' => 'description',
//                        ],
//                    ]
//                ],
//            ],
//              [
//                'state' => 1,
//                'code' => 59, //Adjustment Approved
//                'report_code' => 8,
//                'business_rules' => [
//                    'rule' => 'AND',
//                    'conditions' => [
//                        [
//                            'rule' => 'OR',
//                            'conditions' => [
//                                [
//                                    'column' => 'ARBalance_Current',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Patient_31-60Days',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Patient_61-90Days',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Patient_91-120Days',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Patient_121-150Days',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Patient_151-360_days',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Patient_361+Days',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                            ],
//                        ],
//                        [
//                            'rule' => 'OR',
//                            'conditions' => [
//                                [
//                                    'column' => 'PayerCategory',
//                                    'rule' => 'OR',
//                                    'equal' => '=',
//                                    'values' => [
//                                        'Adjust Probono'
//                                    ],
//                                ],
//                            ],
//                        ]
//                    ]
//                ],
//            ],
//            [
//                'state' => 0,
//                'code' => 51, //Authorization
//                'business_rules' => [],
//            ],

            //------>>>>> Note <<<<<<--------
            //The field "ARBalance_31-60Days" in the Workflow Trigger Rule refers to the CSV column "Patient_31-60Days".
            //(The reason is that the CSV column "ARBalance_31-60Days" is not used because it is the sum of the AR for the whole report, not just for the particular balance.)
            //for know How we map the CSV columns contact Rich.
            //for know How we map the CSV columns follow this link.
            //https://docs.google.com/spreadsheets/d/1uzPPYLzfMf-IOmUw2JNECN--JOrbQcM5V_g4jR25w8g/edit#gid=2033856966

            [
                'state' => 1,
                'code' => 25, //Waiting for payment
                'report_code' => 8,
                'business_rules' => [
                    'rule' => 'OR',
                    'conditions' => [
                        [
                            'rule' => 'AND',
                            'conditions' => [
                                [
                                    'column' => 'Patient_Current',
                                    'rule' => 'AND',
                                    'equal' => '>',
                                    'values' => 0,
                                ],
                                [
                                    'column' => 'Patient_31-60Days',
                                    'rule' => 'AND',
                                    'equal' => '<=',
                                    'values' => 0,
                                ],
                                [
                                    'column' => 'Patient_61-90Days',
                                    'rule' => 'AND',
                                    'equal' => '<=',
                                    'values' => 0,
                                ],
                                [
                                    'column' => 'Patient_91-120Days',
                                    'rule' => 'AND',
                                    'equal' => '<=',
                                    'values' => 0,
                                ],
                                [
                                    'column' => 'Patient_121-150Days',
                                    'rule' => 'AND',
                                    'equal' => '<=',
                                    'values' => 0,
                                ],
                                [
                                    'column' => 'Patient_151-360_days',
                                    'rule' => 'AND',
                                    'equal' => '<=',
                                    'values' => 0,
                                ],
                                [
                                    'column' => 'Patient_361+Days',
                                    'rule' => 'AND',
                                    'equal' => '<=',
                                    'values' => 0,
                                ],
                                [
                                    'column' => 'PayerCategory',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => [
                                        'Blue Cross Blue Shield',
                                        'Medicaid Blue Cross MMAI',
                                        'Commercial Insurance',
                                        'Commercial Flat Rate',
                                        'Medicaid',
                                        'Medicare',
                                        'Managed Care',
                                        'Medicare Supplement',
                                        'Medicare Replacmnt/Advtge',
                                        'Motor Vehicle Accident',
                                        'WIMS AUTO'
                                    ],
                                ],
                            ],
                        ],
                        [
                            'rule' => 'AND',
                            'conditions' => [
                                [
                                    'rule' => 'OR',
                                    'conditions' => [
                                        [
                                            'column' => 'Patient_Current',
                                            'rule' => 'AND',
                                            'equal' => '>',
                                            'values' => 0,
                                        ],
                                        [
                                            'column' => 'Patient_31-60Days',
                                            'rule' => 'AND',
                                            'equal' => '>',
                                            'values' => 0,
                                        ],    [
                                            'column' => 'Patient_61-90Days',
                                            'rule' => 'AND',
                                            'equal' => '>',
                                            'values' => 0,
                                        ],

                                    ],
                                ],
                                [
                                    'column' => 'Patient_91-120Days',
                                    'rule' => 'AND',
                                    'equal' => '<=',
                                    'values' => 0,
                                ],
                                [
                                    'column' => 'Patient_121-150Days',
                                    'rule' => 'AND',
                                    'equal' => '<=',
                                    'values' => 0,
                                ],
                                [
                                    'column' => 'Patient_151-360_days',
                                    'rule' => 'AND',
                                    'equal' => '<=',
                                    'values' => 0,
                                ],
                                [
                                    'column' => 'Patient_361+Days',
                                    'rule' => 'AND',
                                    'equal' => '<=',
                                    'values' => 0,
                                ],
                                [
                                    'column' => 'PayerCategory',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => [
                                        'WIMS',
                                        'Workers Comp',
                                        'Patient',
                                    ],
                                ],
                            ],
                        ],
                        [
                            'rule' => 'AND',
                            'conditions' => [
                                [
                                    'rule' => 'OR',
                                    'conditions' => [
                                        [
                                            'column' => 'Patient_Current',
                                            'rule' => 'AND',
                                            'equal' => '>',
                                            'values' => 0,
                                        ],
                                        [
                                            'column' => 'Patient_31-60Days',
                                            'rule' => 'AND',
                                            'equal' => '>',
                                            'values' => 0,
                                        ],
                                    ],
                                ],
                                [
                                    'column' => 'Patient_61-90Days',
                                    'rule' => 'AND',
                                    'equal' => '<=',
                                    'values' => 0,
                                ],
                                [
                                    'column' => 'Patient_91-120Days',
                                    'rule' => 'AND',
                                    'equal' => '<=',
                                    'values' => 0,
                                ],
                                [
                                    'column' => 'Patient_121-150Days',
                                    'rule' => 'AND',
                                    'equal' => '<=',
                                    'values' => 0,
                                ],
                                [
                                    'column' => 'Patient_151-360_days',
                                    'rule' => 'AND',
                                    'equal' => '<=',
                                    'values' => 0,
                                ],
                                [
                                    'column' => 'Patient_361+Days',
                                    'rule' => 'AND',
                                    'equal' => '<=',
                                    'values' => 0,
                                ],
                                [
                                    'column' => 'PayerCategory',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => [
                                        'Litigation'
                                    ],
                                ],
                            ],
                        ],
                    ]
                ],
            ],
            [
                'state' => 1,
                'code' => 105, //Medicare
                'report_code' => 8,
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'rule' => 'OR',
                            'conditions' => [
                                [
                                    'column' => 'Patient_31-60Days',
                                    'rule' => 'AND',
                                    'equal' => '>',
                                    'values' => 0,
                                ],
                                [
                                    'column' => 'Patient_61-90Days',
                                    'rule' => 'AND',
                                    'equal' => '>',
                                    'values' => 0,
                                ],
                            ],
                        ],
                        [
                            'rule' => 'OR',
                            'conditions' => [
                                [
                                    'column' => 'PayerCategory',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => [
                                        'Medicare',
                                        'Medicare Supplement'
                                    ],
                                ],
                            ],
                        ]
                    ]
                ],
            ],
            [
                'state' => 1,
                'code' => 107, //BCBS
                'report_code' => 8,
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'rule' => 'OR',
                            'conditions' => [
                                [
                                    'column' => 'Patient_31-60Days',
                                    'rule' => 'AND',
                                    'equal' => '>',
                                    'values' => 0,
                                ],
                                [
                                    'column' => 'Patient_61-90Days',
                                    'rule' => 'AND',
                                    'equal' => '>',
                                    'values' => 0,
                                ],
                            ],
                        ],
                        [
                            'rule' => 'OR',
                            'conditions' => [
                                [
                                    'column' => 'PayerCategory',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => [
                                        'Blue Cross Blue Shield',
                                        'Medicaid Blue Cross MMAI'
                                    ],
                                ],
                            ],
                        ]
                    ]
                ],
            ],
            [
                'state' => 1,
                'code' => 120, //Commercial Flat Rate
                'report_code' => 8,
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'rule' => 'OR',
                            'conditions' => [
                                [
                                    'column' => 'Patient_31-60Days',
                                    'rule' => 'AND',
                                    'equal' => '>',
                                    'values' => 0,
                                ],
                                [
                                    'column' => 'Patient_61-90Days',
                                    'rule' => 'AND',
                                    'equal' => '>',
                                    'values' => 0,
                                ],
                            ],
                        ],
                        [
                            'rule' => 'OR',
                            'conditions' => [
                                [
                                    'column' => 'PayerCategory',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => [
                                        'Commercial Flat Rate'
                                    ],
                                ],
                            ],
                        ]
                    ]
                ],
            ],
            [
                'state' => 1,
                'code' => 123, //Medicaid
                'report_code' => 8,
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'rule' => 'OR',
                            'conditions' => [
                                [
                                    'column' => 'Patient_31-60Days',
                                    'rule' => 'AND',
                                    'equal' => '>',
                                    'values' => 0,
                                ],
                                [
                                    'column' => 'Patient_61-90Days',
                                    'rule' => 'AND',
                                    'equal' => '>',
                                    'values' => 0,
                                ],
                            ],
                        ],
                        [
                            'rule' => 'OR',
                            'conditions' => [
                                [
                                    'column' => 'PayerCategory',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => [
                                        'Medicaid'
                                    ],
                                ],
                            ],
                        ]
                    ]
                ],
            ],
            [
                'state' => 1,
                'code' => 131, //Commercial
                'report_code' => 8,
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'rule' => 'OR',
                            'conditions' => [
                                [
                                    'column' => 'Patient_31-60Days',
                                    'rule' => 'AND',
                                    'equal' => '>',
                                    'values' => 0,
                                ],
                                [
                                    'column' => 'Patient_61-90Days',
                                    'rule' => 'AND',
                                    'equal' => '>',
                                    'values' => 0,
                                ],
                            ],
                        ],
                        [
                            'rule' => 'OR',
                            'conditions' => [
                                [
                                    'column' => 'PayerCategory',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => [
                                        'Commercial Insurance'
                                    ],
                                ],
                            ],
                        ]
                    ]
                ],
            ],
            [
                'state' => 1,
                'code' => 187, //DPT WC
                'report_code' => 8,
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'rule' => 'OR',
                            'conditions' => [
                                [
                                    'column' => 'Patient_31-60Days',
                                    'rule' => 'AND',
                                    'equal' => '>',
                                    'values' => 0,
                                ],
                                [
                                    'column' => 'Patient_61-90Days',
                                    'rule' => 'AND',
                                    'equal' => '>',
                                    'values' => 0,
                                ],
                            ],
                        ],
                        [
                            'rule' => 'OR',
                            'conditions' => [
                                [
                                    'column' => 'PayerCategory',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => [
                                        'Workers Comp'
                                    ],
                                ],
                            ],
                        ]
                    ]
                ],
            ],
            [
                'state' => 1,
                'code' => 132, //Medicare Replacement
                'report_code' => 8,
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'rule' => 'OR',
                            'conditions' => [
                                [
                                    'column' => 'Patient_31-60Days',
                                    'rule' => 'AND',
                                    'equal' => '>',
                                    'values' => 0,
                                ],
                                [
                                    'column' => 'Patient_61-90Days',
                                    'rule' => 'AND',
                                    'equal' => '>',
                                    'values' => 0,
                                ],
                            ],
                        ],
                        [
                            'rule' => 'OR',
                            'conditions' => [
                                [
                                    'column' => 'PayerCategory',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => [
                                        'Medicare Replacmnt/Advtge'
                                    ],
                                ],
                            ],
                        ]
                    ]
                ],
            ],
            [
                'state' => 1,
                'code' => 163, //Managed Care
                'report_code' => 8,
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'rule' => 'OR',
                            'conditions' => [
                                [
                                    'column' => 'Patient_31-60Days',
                                    'rule' => 'AND',
                                    'equal' => '>',
                                    'values' => 0,
                                ],
                                [
                                    'column' => 'Patient_61-90Days',
                                    'rule' => 'AND',
                                    'equal' => '>',
                                    'values' => 0,
                                ],
                            ],
                        ],
                        [
                            'rule' => 'OR',
                            'conditions' => [
                                [
                                    'column' => 'PayerCategory',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => [
                                        'Managed Care'
                                    ],
                                ],
                            ],
                        ]
                    ]
                ],
            ],
            [
                'state' => 1,
                'code' => 164, //AR 91-120
                'report_code' => 8,
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'rule' => 'OR',
                            'conditions' => [
                                [
                                    'column' => 'Patient_91-120Days',
                                    'rule' => 'AND',
                                    'equal' => '>',
                                    'values' => 0,
                                ],
                            ],
                        ],
                        [
                            'rule' => 'OR',
                            'conditions' => [
                                [
                                    'column' => 'PayerCategory',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => [
                                        'Blue Cross Blue Shield',
                                        'Medicaid Blue Cross MMAI',
                                        'Commercial Insurance',
                                        'Commercial Flat Rate',
                                        'Medicaid',
                                        'Medicare',
                                        'Managed Care',
                                        'Medicare Supplement',
                                        'Medicare Replacmnt/Advtge',
                                        'Workers Comp'
                                    ],
                                ],
                            ],
                        ]
                    ]
                ],
            ],
            [
                'state' => 1,
                'code' => 188, //AR 121-150
                'report_code' => 8,
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'rule' => 'OR',
                            'conditions' => [
                                [
                                    'column' => 'Patient_121-150Days',
                                    'rule' => 'AND',
                                    'equal' => '>',
                                    'values' => 0,
                                ],
                            ],
                        ],
                        [
                            'rule' => 'OR',
                            'conditions' => [
                                [
                                    'column' => 'PayerCategory',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => [
                                        'Blue Cross Blue Shield',
                                        'Medicaid Blue Cross MMAI',
                                        'Commercial Insurance',
                                        'Commercial Flat Rate',
                                        'Medicaid',
                                        'Medicare',
                                        'Managed Care',
                                        'Medicare Supplement',
                                        'Medicare Replacmnt/Advtge',
                                        'Workers Comp'
                                    ],
                                ],
                            ],
                        ]
                    ]
                ],
            ],
            [
                'state' => 1,
                'code' => 189, //AR 151-360
                'report_code' => 8,
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'rule' => 'OR',
                            'conditions' => [
                                [
                                    'column' => 'Patient_151-360_days',
                                    'rule' => 'AND',
                                    'equal' => '>',
                                    'values' => 0,
                                ],
                            ],
                        ],
                        [
                            'rule' => 'OR',
                            'conditions' => [
                                [
                                    'column' => 'PayerCategory',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => [
                                        'Blue Cross Blue Shield',
                                        'Medicaid Blue Cross MMAI',
                                        'Commercial Insurance',
                                        'Commercial Flat Rate',
                                        'Medicaid',
                                        'Medicare',
                                        'Managed Care',
                                        'Medicare Supplement',
                                        'Medicare Replacmnt/Advtge',
                                        'Workers Comp'
                                    ],
                                ],
                            ],
                        ]
                    ]
                ],
            ],
            [
                'state' => 1,
                'code' => 190, //AR 361+
                'report_code' => 8,
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'rule' => 'OR',
                            'conditions' => [
                                [
                                    'column' => 'Patient_361+Days',
                                    'rule' => 'AND',
                                    'equal' => '>',
                                    'values' => 0,
                                ],
                            ],
                        ],
                        [
                            'rule' => 'OR',
                            'conditions' => [
                                [
                                    'column' => 'PayerCategory',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => [
                                        'Blue Cross Blue Shield',
                                        'Medicaid Blue Cross MMAI',
                                        'Commercial Insurance',
                                        'Commercial Flat Rate',
                                        'Medicaid',
                                        'Medicare',
                                        'Managed Care',
                                        'Medicare Supplement',
                                        'Medicare Replacmnt/Advtge',
                                        'Workers Comp'
                                    ],
                                ],
                            ],
                        ]
                    ]
                ],
            ],
            [
                'state' => 1,
                'code' => 186, //WIMS WC
                'report_code' => 8,
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'rule' => 'OR',
                            'conditions' => [
                                [
                                    'column' => 'Patient_31-60Days',
                                    'rule' => 'AND',
                                    'equal' => '>',
                                    'values' => 0,
                                ],
                                [
                                    'column' => 'Patient_61-90Days',
                                    'rule' => 'AND',
                                    'equal' => '>',
                                    'values' => 0,
                                ],
                                [
                                    'column' => 'Patient_91-120Days',
                                    'rule' => 'AND',
                                    'equal' => '>',
                                    'values' => 0,
                                ],
                                [
                                    'column' => 'Patient_121-150Days',
                                    'rule' => 'AND',
                                    'equal' => '>',
                                    'values' => 0,
                                ],
                                [
                                    'column' => 'Patient_151-360_days',
                                    'rule' => 'AND',
                                    'equal' => '>',
                                    'values' => 0,
                                ],
                                [
                                    'column' => 'Patient_361+Days',
                                    'rule' => 'AND',
                                    'equal' => '>',
                                    'values' => 0,
                                ],
                            ],
                        ],
                        [
                            'rule' => 'OR',
                            'conditions' => [
                                [
                                    'column' => 'PayerCategory',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => [
                                        'WIMS'
                                    ],
                                ],
                            ],
                        ]
                    ]
                ],
            ],
//            [
//                'state' => 1,
//                'code' => 26, //-- Needs Workflow --
//                'report_code' => 8,
//                'business_rules' => [],
//            ],
        ];
        $this->workflowTemplates_company_5 = [
//            [
//                'state' => 1,
//                'code' => 125, // Medicaid Co-Insurance B
//                'report_code' => 1,
//                'business_rules' => [
//                    'rule' => 'AND',
//                    'conditions' => [
//                        [
//                            'column' => 'Payer Desc',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => [
//                                'Medicaid Co-Insurance B',
//                            ],
//                        ],
//                        [
//                            'rule' => 'OR',
//                            'conditions' => [
//                                [
//                                    'column' => '90',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => '120',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => '150',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => '180',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => '210',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Bucket #9',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Bucket #10',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Bucket #11',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Bucket #12',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Bucket #13',
//                                    'rule' => 'AND',
//                                    'equal' => '<>',
//                                    'values' => 0,
//                                ],
//                            ],
//                        ],
//                    ]
//                ],
//            ],
//            [
//                'state' => 1,
//                'code' => 66, // Insurance Co-Insurance Aging
//                'report_code' => 1,
//                'business_rules' => [
//                    'rule' => 'AND',
//                    'conditions' => [
//                        [
//                            'column' => 'Payer Desc',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => [
//                                'Insurance Co-Insurance A',
//                                'Insurance Co-Insurance B'
//                            ],
//                        ],
//                        [
//                            'rule' => 'OR',
//                            'conditions' => [
//                                [
//                                    'column' => '90',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => '120',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => '150',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => '180',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => '210',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Bucket #9',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Bucket #10',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Bucket #11',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Bucket #12',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Bucket #13',
//                                    'rule' => 'AND',
//                                    'equal' => '<>',
//                                    'values' => 0,
//                                ],
//                            ],
//                        ],
//                    ]
//                ],
//            ],
//            [
//                'state' => 1,
//                'code' => 124, // Do Nothing
//                'report_code' => 1,
//                'business_rules' => [
//                    'rule' => 'OR',
//                    'conditions' => [
//                        [
//                            'rule' => 'AND',
//                            'conditions' => [
//                                    [
//                                        'column' => 'Payer Type',
//                                        'rule' => 'OR',
//                                        'equal' => '=',
//                                        'values' => [
//                                            'Private',
//                                        ],
//                                    ],
//                                    [
//                                        'column' => 'Current',
//                                        'rule' => 'AND',
//                                        'equal' => '>',
//                                        'values' => 0,
//                                    ],
//                                    [
//                                        'column' => '30',
//                                        'rule' => 'AND',
//                                        'equal' => '<',
//                                        'values' => 1.00,
//                                    ],
//                                    [
//                                        'column' => '60',
//                                        'rule' => 'AND',
//                                        'equal' => '<',
//                                        'values' => 1.00,
//                                    ],
//                                    [
//                                        'column' => '90',
//                                        'rule' => 'AND',
//                                        'equal' => '<',
//                                        'values' => 1.00,
//                                    ],
//                                    [
//                                        'column' => '120',
//                                        'rule' => 'AND',
//                                        'equal' => '<',
//                                        'values' => 1.00,
//                                    ],
//                                    [
//                                        'column' => '150',
//                                        'rule' => 'AND',
//                                        'equal' => '<',
//                                        'values' => 1.00,
//                                    ],
//                                    [
//                                        'column' => '180',
//                                        'rule' => 'AND',
//                                        'equal' => '<',
//                                        'values' => 1.00,
//                                    ],
//                                    [
//                                        'column' => '210',
//                                        'rule' => 'AND',
//                                        'equal' => '<',
//                                        'values' => 1.00,
//                                    ],
//                                    [
//                                        'column' => 'Bucket #9',
//                                        'rule' => 'AND',
//                                        'equal' => '<',
//                                        'values' => 1.00,
//                                    ],
//                                    [
//                                        'column' => 'Bucket #10',
//                                        'rule' => 'AND',
//                                        'equal' => '<',
//                                        'values' => 1.00,
//                                    ],
//                                    [
//                                        'column' => 'Bucket #11',
//                                        'rule' => 'AND',
//                                        'equal' => '<',
//                                        'values' => 1.00,
//                                    ],
//                                    [
//                                        'column' => 'Bucket #12',
//                                        'rule' => 'AND',
//                                        'equal' => '<',
//                                        'values' => 1.00,
//                                    ],
//                                    [
//                                        'column' => 'Bucket #13',
//                                        'rule' => 'AND',
//                                        'equal' => '<>',
//                                        'values' => 1.00,
//                                    ],
//                            ]
//                        ],
//                        [
//                            'rule' => 'AND',
//                            'conditions' => [
//                                [
//                                    'column' => 'Payer Desc',
//                                    'rule' => 'OR',
//                                    'equal' => '=',
//                                    'values' => [
//                                        'Medicaid Co-Insurance A',
//                                        'Managed Care Coinsurance from Medicaid',
//                                    ],
//                                ],
//                            ]
//                        ]
//                    ]
//                ],
//            ],
//            [
//                'state' => 1,
//                'code' => 161, // Do Nothing 2
//                'report_code' => 1,
//                'business_rules' => [
//                    'rule' => 'AND',
//                    'conditions' => [
//                        [
//                            'column' => '30',
//                            'rule' => 'AND',
//                            'equal' => '==',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '60',
//                            'rule' => 'AND',
//                            'equal' => '==',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '90',
//                            'rule' => 'AND',
//                            'equal' => '==',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '120',
//                            'rule' => 'AND',
//                            'equal' => '==',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '150',
//                            'rule' => 'AND',
//                            'equal' => '==',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '180',
//                            'rule' => 'AND',
//                            'equal' => '==',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '210',
//                            'rule' => 'AND',
//                            'equal' => '==',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #9',
//                            'rule' => 'AND',
//                            'equal' => '==',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #10',
//                            'rule' => 'AND',
//                            'equal' => '==',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #11',
//                            'rule' => 'AND',
//                            'equal' => '==',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #12',
//                            'rule' => 'AND',
//                            'equal' => '==',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #13',
//                            'rule' => 'AND',
//                            'equal' => '==',
//                            'values' => 0,
//                        ],
//                    ]
//                ],
//            ],
//            [
//                'state' => 1,
//                'code' => 162, //Waiting for payment 2
//                'report_code' => 1,
//                'business_rules' => [
//                    'rule' => 'AND',
//                    'conditions' => [
//                        [
//                            'column' => 'Payer Desc',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => [
//                                'Medicare A',
//                                'Insurance Co-Insurance A',
//                                'Outpatient Managed Care B',
//                                'Medicare B',
//                                'Insurance Co-Insurance B',
//                                'Medicaid Co-Insurance B',
//                                'Managed Medicare MMAI - Illinois',
//                            ],
//                        ],
//                        [
//                            'column' => '60',
//                            'rule' => 'AND',
//                            'equal' => '==',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '90',
//                            'rule' => 'AND',
//                            'equal' => '==',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '120',
//                            'rule' => 'AND',
//                            'equal' => '==',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '150',
//                            'rule' => 'AND',
//                            'equal' => '==',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '180',
//                            'rule' => 'AND',
//                            'equal' => '==',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '210',
//                            'rule' => 'AND',
//                            'equal' => '==',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #9',
//                            'rule' => 'AND',
//                            'equal' => '==',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #10',
//                            'rule' => 'AND',
//                            'equal' => '==',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #11',
//                            'rule' => 'AND',
//                            'equal' => '==',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #12',
//                            'rule' => 'AND',
//                            'equal' => '==',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #13',
//                            'rule' => 'AND',
//                            'equal' => '==',
//                            'values' => 0,
//                        ],
//                    ],
//                ],
//            ],
//            [
//                'state' => 1,
//                'code' => 75, // Medicaid Pending
//                'report_code' => 1,
//                'business_rules' => [
//                    'rule' => 'AND',
//                    'conditions' => [
//                        [
//                            'column' => 'Payer Desc',
//                            'rule' => 'OR',
//                            'equal' => 'LIKE',
//                            'values' => ['pending'],
//                        ],
//                    ]
//                ],
//            ],
//            [
//                'state' => 1,
//                'code' => 70, // Managed Medicare (Part A) Aging
//                'report_code' => 1,
//                'business_rules' => [
//                    'rule' => 'AND',
//                    'conditions' => [
//                        [
//                            'column' => 'Payer Type',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => ['Managed Care'],
//                        ],
//                        [
//                            'rule' => 'OR',
//                            'conditions' => [
//                                [
//                                    'column' => '30',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => '60',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => '90',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => '120',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => '150',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => '180',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => '210',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Bucket #9',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Bucket #10',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Bucket #11',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Bucket #12',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Bucket #13',
//                                    'rule' => 'AND',
//                                    'equal' => '<>',
//                                    'values' => 0,
//                                ],
//                            ],
//                        ],
//                    ]
//                ],
//            ],
//            [
//                'state' => 1,
//                'code' => 71, // Managed Medicaid Aging
//                'report_code' => 1,
//                'business_rules' => [
//                    'rule' => 'AND',
//                    'conditions' => [
//                        [
//                            'column' => 'Payer Type',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => ['Medicaid'],
//                        ],
//                        [
//                            'column' => 'Payer Code',
//                            'rule' => 'OR',
//                            'equal' => 'LIKE',
//                            'values' => ['MMA'],
//                        ],
//                        [
//                            'rule' => 'OR',
//                            'conditions' => [
//                                [
//                                    'column' => '30',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => '60',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => '90',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => '120',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => '150',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => '180',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => '210',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Bucket #9',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Bucket #10',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Bucket #11',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Bucket #12',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Bucket #13',
//                                    'rule' => 'AND',
//                                    'equal' => '<>',
//                                    'values' => 0,
//                                ],
//                            ],
//                        ],
//                    ]
//                ],
//            ],
//            [
//                'state' => 1,
//                'code' => 72, //MCD Hospice
//                'report_code' => 1,
//                'business_rules' => [
//                    'rule' => 'AND',
//                    'conditions' => [
//                        [
//                            'column' => 'Action Code',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => ['AA', 'PC'],
//                        ],
//                        [
//                            'column' => 'Payer',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'value' => [
//                                'Hospice Medicaid'
//                            ],
//                        ],
//                    ]
//                ],
//            ],
//            [
//                'state' => 1,
//                'code' => 74, //Medicaid Aging
//                'report_code' => 1,
//                'business_rules' => [
//                    'rule' => 'AND',
//                    'conditions' => [
//                        [
//                            'column' => 'Payer Account',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => ['1120-20'],
//                        ],
//                        [
//                            'rule' => 'OR',
//                            'conditions' => [
//                                [
//                                    'column' => '30',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => '60',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => '90',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => '120',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => '150',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => '180',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => '210',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Bucket #9',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Bucket #10',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Bucket #11',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Bucket #12',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Bucket #13',
//                                    'rule' => 'AND',
//                                    'equal' => '<>',
//                                    'values' => 0,
//                                ],
//                            ],
//                        ],
//                    ]
//                ],
//            ],
//            [
//                'state' => 1,
//                'code' => 77, // Medicare (A and B) Aging
//                'report_code' => 1,
//                'business_rules' => [
//                    'rule' => 'AND',
//                    'conditions' => [
//                        [
//                            'column' => 'Payer Account',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => ['1130-30', '1140-40'],
//                        ],
//                        [
//                            'rule' => 'OR',
//                            'conditions' => [
//                                [
//                                    'column' => '60',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => '90',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => '120',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => '150',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => '180',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => '210',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Bucket #9',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Bucket #10',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Bucket #11',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Bucket #12',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Bucket #13',
//                                    'rule' => 'AND',
//                                    'equal' => '<>',
//                                    'values' => 0,
//                                ],
//                            ],
//                        ],
//                    ]
//                ],
//            ],
            [
                'state' => 1,
                'code' => 81, // Private Pay Aging
                'report_code' => 1,
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'rule' => 'OR',
                            'conditions' => [
                                [
                                    'column' => 'Payer Desc',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => [
                                        'Patient Liability',
                                        'Private Pay',
                                        'Private Pay - Deviations',
                                        'Hospice Private',
                                        'Private Co-Insurance B',
                                        'Private Co_Insurance Outpatient B',
                                        'Private Co-Insurance A',
                                        'Managed Care Coinsurance from Private',
                                    ],
                                ],
                                [
                                    'column' => 'Payer Account',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => ['102034'],
                                ],
                            ],
                        ],
                        [
                            'rule' => 'OR',
                            'conditions' => [
                                [
                                    'column' => '30',
                                    'rule' => 'AND',
                                    'equal' => '>',
                                    'values' => 100.00,
                                ],
                                [
                                    'column' => '60',
                                    'rule' => 'AND',
                                    'equal' => '>',
                                    'values' => 100.00,
                                ],
                                [
                                    'column' => '90',
                                    'rule' => 'AND',
                                    'equal' => '>',
                                    'values' => 100.00,
                                ],
                                [
                                    'column' => '120',
                                    'rule' => 'AND',
                                    'equal' => '>',
                                    'values' => 100.00,
                                ],
                                [
                                    'column' => '150',
                                    'rule' => 'AND',
                                    'equal' => '>',
                                    'values' => 100.00,
                                ],
                                [
                                    'column' => '180',
                                    'rule' => 'AND',
                                    'equal' => '>',
                                    'values' => 100.00,
                                ],
                                [
                                    'column' => '210',
                                    'rule' => 'AND',
                                    'equal' => '>',
                                    'values' => 100.00,
                                ],
                            ],
                        ],
                    ]
                ],
            ],
            [
                'state' => 1,
                'code' => 997, //Collections Medicaid
                'counter' => 1,
                'report_code' => 22, //ARAgingReport
                'business_rules' => [
                   'cron_job_set'=> true,
                   'daily' => false,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                           'table' => 'bucket_type',
                           'column' => 'bucket_90',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => [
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
                            ],
                        ],
                        [
                           'table' => 'payer_types',
                           'column' => 'name',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['Medicaid'],
                        ],
                        [
                               'table' => 'balances',
                               'column' => 'Any',
                               'rule' => 'AND',
                               'equal' => '>',
                               'values' => 100.00,
                        ],
                   ]
                ],
            ],
        ];
        $this->workflowTemplates_company_17 = [
//            [
//                'state' => 1,
//                'code' => 178, //NJ Pending
//                'report_code' => 7,
//                'business_rules' => [
//                    'rule' => 'AND',
//                    'conditions' => [
//                        [
//                            'column' => 'Payer Code',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => ['MP', 'HMP'],
//                        ],
//                        [
//                            'column' => 'Facility Code',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => ['NJ'],
//                            'by_field' => 'state',
//                            'table' => 'facility',
//                        ],
//                    ]
//                ],
//            ],
            [
                'state' => 1,
                'code' => 208, //NJ Tracking id 398
                'report_code' => 7, //DetailedCensusReportNew
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column'    => 'Facility Name',
                            'rule'      => 'OR',
                            'equal'     => '=',
                            'values'    => ['Manhattanview Nursing Home- SNF'],
                        ],
                        [
                            'column'    => 'Payer Code',
                            'rule'      => 'OR',
                            'equal'     => '=',
                            'values'    => ['MP'],
                        ],
                    ]
                ],
            ],
            [
                'state' => 1,
                'code' => 209, //FL Tracking id 399
                'report_code' => 7,//DetailedCensusReportNew
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column'    => 'Facility Name',
                            'rule'      => 'OR',
                            'equal'     => '=',
                            'values'    => [
                                'Healthcare Center of Jacksonville',
                                'Ocean View Nursing & Rehab Center',
                                'The Terrace at Hobe Sound',
                                'Hobe Sound Manor- ALF'
                            ],
                        ],
                        [
                            'column'    => 'Payer Code',
                            'rule'      => 'OR',
                            'equal'     => '=',
                            'values'    => ['MP', 'MPF'],
                        ],
                    ]
                ],
            ],
        ];
        $this->workflowTemplates_company_18 = [
            [
                'state' => 1,
                'code' => 249, //Private Pay Collections
                'report_code' => 17, //CensusReportKlein
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'cpayor',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => [
                                'PPRV'
                            ],
                        ]
                    ]
                ],
            ],
//            [
//                'state' => 1,
//                'code' => 200, //PA Tracking id 390
//                'report_code' => 17, //CensusReportKlein
//                'business_rules' => [
//                    'rule' => 'AND',
//                    'conditions' => [
//                        [
//                            'column' => 'cpayor',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => [
//                                'PMPAPN'
//                            ],
//                        ]
//                    ]
//                ],
//            ],
//            [
//                'state' => 1,
//                'code' => 202, //NJ Tracking id 392
//                'report_code' => 17, //CensusReportKlein
//                'business_rules' => [
//                    'rule' => 'AND',
//                    'conditions' => [
//                        [
//                            'column' => 'cpayor',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => [
//                                'PMNJPN'
//                            ],
//                        ],
//                    ],
//                ],
//            ],
//            [
//                'state' => 1,
//                'code' => 206, //NY Tracking id 396
//                'report_code' => 12, //ARAgingKleinImport
//                'business_rules' => [
//                    'rule' => 'AND',
//                    'conditions' => [
//                        [
//                            'column' => 'Payor_Group_ID',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => [
//                                'MDCDNY'
//                            ],
//                        ],
//                        [
//                            'column' => 'Payor_Name',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => [
//                                "NY Medicaid Vent Pending (IP)",
//                                "NY Medicaid Vent (Pend) (IP)",
//                            ],
//                        ],
//                    ],
//                ],
//            ],
//            [
//                'state' => 1,
//                'code' => 26, //-- blank -- id 328
//                'report_code' => 12, //ARAgingKleinImport
//                'business_rules' => [],
//            ],
        ];
        $this->workflowTemplates_company_19 = [
            [
                'state' => 1,
                'code' => 207, // workflow_templates MD Tracking id 397
                'report_code' => 1, //ARAgingReport
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'Payer Type',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ['Medicaid'],
                        ],
                        [
                            'rule' => 'AND',
                            'conditions' => [
                                [
                                    'column' => 'Payer Desc',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => ["Medicaid Pending MA"],
                                ],
                                [
                                    'column' => 'Payer Code',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => ["MP"],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ];
        $this->workflowTemplates_company_22 = [
//            [
//                'state' => 1,
//                'code' => 179, //Non-Registered RBT
//                'report_code' => 15,
//                'business_rules' => [
//                    'rule' => 'AND',
//                    'conditions' => [
//                        [
//                            'column' => 'Type',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => ['employee'],
//                        ],
//                        [
//                            'column' => 'Labels',
//                            'rule' => 'OR',
//                            'equal' => 'LIKE',
//                            'values' => [
//                                "Non-Registered RBT"
//                            ],
//                        ],
//                        [
//                            'column' => 'Labels',
//                            'rule' => 'OR',
//                            'equal' => 'LIKE',
//                            'values' => [
//                                "Lincoln Nebraska",
//                                "Omaha Nebraska",
//                            ],
//                        ],
//                        [
//                            'column' => 'CreationDate',
//                            'rule' => 'date',
//                            'equal' => '>',
//                            'value' => '03/27/2022',
//                        ],
//                    ]
//                ],
//            ],
//            [
//                //it's used only in special cases ex: AW-1399
//                'development_rules' => [
//                    'workflow_template_id' => 351,
//                    'rules' => [
//                        'The Resident does not have this workflow active or inactive already'
//                    ]
//                ],
//                'state' => 1,
//                'code' => 180, // RBT Onboarding
//                'report_code' => 15,
//                'business_rules' => [
//                    'rule' => 'AND',
//                    'conditions' => [
//                        [
//                            'column' => 'Type',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => ['employee'],
//                        ],
//                        [
//                            'column' => 'Labels',
//                            'rule' => 'OR',
//                            'equal' => 'LIKE',
//                            'values' => [
//                                "Technician"
//                            ],
//                        ],
//                        [
//                            'column' => 'Labels',
//                            'rule' => 'OR',
//                            'equal' => 'LIKE',
//                            'values' => [
//                                "Lincoln Nebraska",
//                                "Omaha Nebraska",
//                            ],
//                        ],
//                        [
//                            'column' => 'CreationDate',
//                            'rule' => 'date',
//                            'equal' => '>',
//                            'value' => '03/27/2022',
//                        ],
//                    ]
//                ],
//            ],
//            [
//                'state' => 1,
//                'code' => 181, //Lead Workflow
//                'report_code' => 15,
//                'business_rules' => [
//                    'rule' => 'AND',
//                    'conditions' => [
//                        [
//                            'column' => 'Type',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => ['client'],
//                        ],
//                        [
//                            'column' => 'Labels',
//                            'rule' => 'OR',
//                            'equal' => 'LIKE',
//                            'values' => [
//                                "Potential Client"
//                            ],
//                        ],
//                        [
//                            'column' => 'Labels',
//                            'rule' => 'OR',
//                            'equal' => 'LIKE',
//                            'values' => [
//                                "Lincoln Nebraska",
//                                "Omaha Nebraska",
//                                "Georgia",
//                            ],
//                        ],
//                        [
//                            'column' => 'CreationDate',
//                            'rule' => 'date',
//                            'equal' => '>',
//                            'value' => '03/27/2022',
//                        ],
//                    ]
//                ],
//            ],
//            [
//                'state' => 1,
//                'code' => 182, //Intake Workflow
//                'report_code' => 15,
//                'business_rules' => [
//                    'rule' => 'AND',
//                    'conditions' => [
//                        [
//                            'column' => 'Type',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => ['client'],
//                        ],
//                        [
//                            'column' => 'Labels',
//                            'rule' => 'OR',
//                            'equal' => 'LIKE',
//                            'values' => [
//                                "Potential Client"
//                            ],
//                        ],
//                        [
//                            'column' => 'Labels',
//                            'rule' => 'OR',
//                            'equal' => 'LIKE',
//                            'values' => [
//                                "Lincoln Nebraska",
//                                "Omaha Nebraska",
//                                "Georgia",
//                            ],
//                        ],
//                        [
//                            'column' => 'CreationDate',
//                            'rule' => 'date',
//                            'equal' => '>',
//                            'value' => '03/27/2022',
//                        ],
//                    ]
//                ],
//            ],
//            [
//                'state' => 1,
//                'code' => 184, //Assessment Workflow
//                'report_code' => 15,
//                'business_rules' => [
//                    'rule' => 'AND',
//                    'conditions' => [
//                        [
//                            'column' => 'Type',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => ['client'],
//                        ],
//                        [
//                            'column' => 'Labels',
//                            'rule' => 'OR',
//                            'equal' => 'LIKE',
//                            'values' => [
//                                "Active Client"
//                            ],
//                        ],
//                        [
//                            'column' => 'Labels',
//                            'rule' => 'OR',
//                            'equal' => 'LIKE',
//                            'values' => [
//                                "Lincoln Nebraska",
//                                "Omaha Nebraska",
//                                "Georgia",
//                            ],
//                        ],
//                        [
//                            'column' => 'CreationDate',
//                            'rule' => 'date',
//                            'equal' => '>',
//                            'value' => '03/27/2022',
//                        ],
//                    ]
//                ],
//            ],
//            [
//                'state' => 1,
//                'code' => 210, //Credentialing
//                'report_code' => 15,
//                'business_rules' => [
//                    'rule' => 'AND',
//                    'conditions' => [
//                        [
//                            'column' => 'Type',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => ['employee'],
//                        ],
//                        [
//                            'column' => 'Labels',
//                            'rule' => 'OR',
//                            'equal' => 'LIKE',
//                            'values' => [
//                                "Technician"
//                            ],
//                        ],
//                        [
//                            'column' => 'Labels',
//                            'rule' => 'OR',
//                            'equal' => 'LIKE',
//                            'values' => [
//                                "Lincoln Nebraska",
//                                "Omaha Nebraska",
//                            ],
//                        ],
//                        [
//                            'column' => 'CreationDate',
//                            'rule' => 'date',
//                            'equal' => '>',
//                            'value' => '07/27/2022',
//                        ],
//                    ]
//                ],
//            ],
//            [
//                'state' => 1,
//                'code' => 212, //Intake OK/GA Workflow
//                'report_code' => 15,
//                'business_rules' => [
//                    'rule' => 'AND',
//                    'conditions' => [
//                        [
//                            'column' => 'Type',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => ['client'],
//                        ],
//                        [
//                            'column' => 'Labels',
//                            'rule' => 'OR',
//                            'equal' => 'LIKE',
//                            'values' => [
//                                "Potential Client"
//                            ],
//                        ],
//                        [
//                            'column' => 'Labels',
//                            'rule' => 'OR',
//                            'equal' => 'LIKE',
//                            'values' => [
//                                "Oklahoma City Oklahoma",
//                                "Tulsa Oklahoma",
//                                "Georgia"
//                            ],
//                        ],
//                        [
//                            'column' => 'CreationDate',
//                            'rule' => 'date',
//                            'equal' => '>',
//                            'value' => '08/29/2022',
//                        ],
//                    ]
//                ],
//            ],
            [
                'state' => 1,
                'code' => 213, //RBT GA Onboarding (Formally OK/GA)
                'report_code' => 15,
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'Type',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ['employee'],
                        ],
                        [
                            'column' => 'Labels',
                            'rule' => 'OR',
                            'equal' => 'LIKE',
                            'values' => [
                                "Technician"
                            ],
                        ],
                        [
                            'column' => 'Labels',
                            'rule' => 'OR',
                            'equal' => 'LIKE',
                            'values' => [
                                "Georgia"
                            ],
                        ],
                        [
                            'column' => 'CreationDate',
                            'rule' => 'date',
                            'equal' => '>',
                            'value' => '08/29/2022',
                        ],
                    ]
                ],
            ],
//            [
//                'state' => 1,
//                'code' => 182,
//                'report_code' => 15,
//                'business_rules' => [
//                    'rule' => 'AND',
//                    'conditions' => [
//                        [
//                            'column' => 'Type',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => ['client'],
//                        ],
//                        [
//                            'column' => 'Labels',
//                            'rule' => 'OR',
//                            'equal' => 'LIKE',
//                            'values' => [
//                                "Potential Client"
//                            ],
//                        ],
//                        [
//                            'column' => 'Labels',
//                            'rule' => 'OR',
//                            'equal' => 'LIKE',
//                            'values' => [
//                                "Lincoln Nebraska",
//                                "Omaha Nebraska",
//                            ],
//                        ],
//                        [
//                            'column' => 'CreationDate',
//                            'rule' => 'date',
//                            'equal' => '>',
//                            'value' => '08/28/2022',
//                        ],
//                    ]
//                ],
//            ],
           [
               'state' => 1,
               'code' => 184,//Assessment Workflow
               'report_code' => 15,
               'business_rules' => [
                   'rule' => 'AND',
                   'conditions' => [
                       [
                           'column' => 'Type',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['client'],
                       ],
                       [
                           'column' => 'Labels',
                           'rule' => 'OR',
                           'equal' => 'MATCH',
                           'values' => [
                               "Active Client"
                           ],
                       ],
                       [
                           'column' => 'Labels',
                           'rule' => 'OR',
                           'equal' => 'LIKE',
                           'values' => [
                               "Lincoln Nebraska",
                               "Omaha Nebraska",
                               "Oklahoma City Oklahoma",
                               "Tulsa Oklahoma",
                               "Georgia",
                               "Fort Wayne Indiana",
                               "Indianapolis Indiana",
                               "Greensboro North Carolina",
                               "Charlotte North Carolina",
                               "Raleigh North Carolina",
                               "Winston-Salem North Carolina"
                           ],
                       ],
                       [
                           'column' => 'CreationDate',
                           'rule' => 'date',
                           'equal' => '>',
                           'value' => '03/27/2022',
                       ],
                   ]
               ],
           ],
//            [
//                'state' => 1,
//                'code' => 256, //Non-Registered RBT Onboarding GA
//                'report_code' => 15,
//                'business_rules' => [
//                    'rule' => 'AND',
//                    'conditions' => [
//                        [
//                            'column' => 'Type',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => ['employee'],
//                        ],
//                        [
//                            'column' => 'Labels',
//                            'rule' => 'OR',
//                            'equal' => 'LIKE',
//                            'values' => [
//                                "Non-Registered RBT"
//                            ],
//                        ],
//                        [
//                            'column' => 'Labels',
//                            'rule' => 'OR',
//                            'equal' => 'LIKE',
//                            'values' => [
//                                "Georgia",
//                            ],
//                        ],
//                        [
//                            'column' => 'CreationDate',
//                            'rule' => 'date',
//                            'equal' => '>',
//                            'value' => '12/15/2022',
//                        ],
//                    ]
//                ],
//            ],
            [
                'development_rules' => [
                   'code' => 243,
                   'rule_code'=>'endDate',
                   'override' =>true,
                   'rules' => [
                       'The Resident does not have this workflow active or inactive already for end date'
                   ]
                ],
                'state' => 1,
                'code' => 243, //Re-Auth NE/OK
                'report_code' => 18,//Authorizations Report
                'development_rule_ids' => [107],
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'ClientLabels',
                            'rule'   => 'OR',
                            'equal'  => 'LIKE',
                            'values' => ['Direct Care'],
                        ],
                        [
                            'column' => 'ClientLabels',
                            'rule'   => 'OR',
                            'equal'  => 'LIKE',
                            'values' => [
                                "Lincoln Nebraska",
                                "Omaha Nebraska",
                            ],
                        ],
                        [
                            'column' => 'ServiceCodes',
                            'rule'   => 'OR',
                            'equal'  => 'LIKE',
                            'values' => [
                                "97153",
                            ],
                        ],
                        [
                            'column' => 'endDate',
                            'rule'   => 'date',
                            'equal'  => '>=',
                            'value'  => '0',// now - today
                        ],
                        [
                            'column' => 'endDate',
                            'rule'   => 'date',
                            'equal'  => '<=',
                            'value'  => '+60', // today + 70 days
                        ],
                    ]
                ],
            ],
            [
                'development_rules' => [
                   'code' => 244,
                   'rule_code'=>'endDate',
                   'override' =>true,
                   'rules' => [
                       'The Resident does not have this workflow active or inactive already for end date'
                   ]
                ],
                'state' => 1,
                'code' => 244, //Re-Auth GA
                'report_code' => 18,//Authorizations Report
                'development_rule_ids' => [107],
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'ClientLabels',
                            'rule'   => 'OR',
                            'equal'  => 'LIKE',
                            'values' => ['Direct Care'],
                        ],
                        [
                            'column' => 'ClientLabels',
                            'rule'   => 'OR',
                            'equal'  => 'LIKE',
                            'values' => [
                                "Atlanta Georgia",
                            ],
                        ],
                        [
                            'column' => 'ServiceCodes',
                            'rule'   => 'OR',
                            'equal'  => 'LIKE',
                            'values' => [
                                "97153",
                            ],
                        ],
                        [
                            'column' => 'endDate',
                            'rule'   => 'date',
                            'equal'  => '>=',
                            'value'  => '0',// now - today
                        ],
                        [
                            'column' => 'endDate',
                            'rule'   => 'date',
                            'equal'  => '<=',
                            'value'  => '+70', // today + 70 days
                        ],
                    ]
                ],
            ],
            [
                'state' => 1,
                'code' => 270, //Non-Registered RBT Onboarding OK
                'report_code' => 15,
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'Type',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ['employee'],
                        ],
                        [
                            'column' => 'Labels',
                            'rule' => 'OR',
                            'equal' => 'LIKE',
                            'values' => [
                                "Non-Registered RBT"
                            ],
                        ],
                        [
                            'column' => 'Labels',
                            'rule' => 'OR',
                            'equal' => 'LIKE',
                            'values' => [
                                "Oklahoma City Oklahoma",
                                "Tulsa Oklahoma",
                            ],
                        ],
                        [
                            'column' => 'CreationDate',
                            'rule' => 'date',
                            'equal' => '>',
                            'value' => '02/15/2023',
                        ],
                    ]
                ],
            ],
            [
                'state' => 1,
                'code' => 271, //BCBA NE Credentialing
                'report_code' => 15,
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'Type',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ['employee'],
                        ],
                        [
                            'column' => 'Labels',
                            'rule' => 'OR',
                            'equal' => 'LIKE',
                            'values' => [
                                "BCBA"
                            ],
                        ],
                        [
                            'column' => 'Labels',
                            'rule' => 'OR',
                            'equal' => 'LIKE',
                            'values' => [
                                "Lincoln Nebraska",
                                "Omaha Nebraska",
                            ],
                        ],
                        [
                            'column' => 'CreationDate',
                            'rule' => 'date',
                            'equal' => '>',
                            'value' => '02/21/2023',
                        ],
                    ]
                ],
            ],
            [
                'state' => 1,
                'code' => 279, //BCBA GE Credentialing
                'report_code' => 15,
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'Type',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ['employee'],
                        ],
                        [
                            'column' => 'Labels',
                            'rule' => 'OR',
                            'equal' => 'LIKE',
                            'values' => [
                                "BCBA"
                            ],
                        ],
                        [
                            'column' => 'Labels',
                            'rule' => 'OR',
                            'equal' => 'LIKE',
                            'values' => [
                                "Georgia",
                            ],
                        ],
                        [
                            'column' => 'CreationDate',
                            'rule' => 'date',
                            'equal' => '>',
                            'value' => '04/14/2023',
                        ],
                    ],
                ],
             ],
             [
                'state' => 1,
                'code' => 286, //RBT OK Credentialing
                'report_code' => 15, // Central Reach Contacts Report
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                         [
                            'column' => 'Type',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ['employee'],
                        ],
                        [
                            'column' => 'Labels',
                            'rule' => 'OR',
                            'equal' => 'LIKE',
                            'values' => [
                                 "Technician"
                            ],
                        ],
                        [
                            'column' => 'Labels',
                            'rule' => 'OR',
                            'equal' => 'LIKE',
                            'values' => [
                                "Oklahoma City Oklahoma",
                                "Tulsa Oklahoma"
                            ],
                        ],
                        [
                            'column' => 'CreationDate',
                            'rule' => 'date',
                            'equal' => '>',
                            'value' => '04/14/2023 23:59',
                        ],
                    ],
                ],
             ],
             [
                'state' => 1,
                'code' => 282, //BCBA OK Credentialing
                'report_code' => 15, // CentralReach Contacts Report
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'Type',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ['employee'],
                        ],
                        [
                            'column' => 'Labels',
                            'rule' => 'OR',
                            'equal' => 'LIKE',
                            'values' => [
                                "BCBA"
                            ],
                        ],
                        [
                            'column' => 'Labels',
                            'rule' => 'OR',
                            'equal' => 'LIKE',
                            'values' => [
                                "Oklahoma City Oklahoma",
                                "Tulsa Oklahoma"
                            ],
                        ],
                        [
                            'column' => 'CreationDate',
                            'rule' => 'date',
                            'equal' => '>',
                            'value' => '04/14/2023 23:59',
                        ],
                    ],
                ],
            ],
            [
                //it's used only in special cases ex:AW-1960
                'development_rules' => [
                   'code' => 270,
                   'rules' => [
                       'The Resident does not have this workflow active or inactive already'
                   ]
                ],
                'state' => 1,
                'code' => 287, //RBT OK Onboarding
                'report_code' => 15, // Central Reach Contacts Report
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'Type',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ['employee'],
                        ],
                        [
                            'column' => 'Labels',
                            'rule' => 'OR',
                            'equal' => 'LIKE',
                            'values' => [
                                "Technician"
                            ],
                        ],
                        [
                            'column' => 'Labels',
                            'rule' => 'OR',
                            'equal' => 'LIKE',
                            'values' => [
                                "Oklahoma City Oklahoma",
                                "Tulsa Oklahoma"
                            ],
                        ],
                        [
                            'column' => 'CreationDate',
                            'rule' => 'date',
                            'equal' => '>',
                            'value' => '04/14/2023 23:59',
                        ],
                    ],
                ],
            ],
            [
                'development_rules' => [
                   'code' => 317,
                   'rule_code'=>'endDate',
                   'override' =>true,
                   'rules' => [
                       'The Resident does not have this workflow active or inactive already for end date'
                   ]
                ],
                'state' => 1,
                'code' => 317, //Re-Auth OK
                'report_code' => 18,//Authorizations Report
                'development_rule_ids' => [107],
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'ClientLabels',
                            'rule'   => 'OR',
                            'equal'  => 'LIKE',
                            'values' => ['Direct Care'],
                        ],
                        [
                            'column' => 'ClientLabels',
                            'rule'   => 'OR',
                            'equal'  => 'LIKE',
                            'values' => [
                                "Oklahoma City Oklahoma",
                                "Tulsa Oklahoma",
                            ],
                        ],
                        [
                            'column' => 'ServiceCodes',
                            'rule'   => 'OR',
                            'equal'  => 'LIKE',
                            'values' => [
                                "97151",
                            ],
                        ],
                        [
                            'column' => 'endDate',
                            'rule'   => 'date',
                            'equal'  => '>=',
                            'value'  => '0',// now - today
                        ],
                        [
                            'column' => 'endDate',
                            'rule'   => 'date',
                            'equal'  => '<=',
                            'value'  => '+8', // today + 8 days
                        ],
                    ]
                ],
            ],
            [
                'state' => 0,
                'code' => 323, //H.R Termination
                'report_code' => 15,
                'business_rules' => [],
            ],
            [
                'state' => 0,
                'code' => 322, //H.R Benefits
                'report_code' => 15,
                'business_rules' => [],
            ],
            [
                'state' => 1,
                'code' => 326, //RBT NE Credentialing - Confirmed
                'report_code' => 15,
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'Type',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ['employee'],
                        ],
                        [
                            'column' => 'Labels',
                            'rule' => 'OR',
                            'equal' => 'LIKE',
                            'values' => [
                                "Technician"
                            ],
                        ],
                        [
                            'column' => 'Labels',
                            'rule' => 'OR',
                            'equal' => 'LIKE',
                            'values' => [
                                "Lincoln Nebraska",
                                "Omaha Nebraska"
                            ],
                        ],
                        [
                            'column' => 'CreationDate',
                            'rule' => 'date',
                            'equal' => '>',
                            'value' => '05/24/2023 23:59',
                        ],
                    ]
                ],
            ],
            [
                'state' => 1,
                'code' => 325, //BCBA NE Credentialing - Confirmed
                'report_code' => 15,
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'Type',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ['employee'],
                        ],
                        [
                            'column' => 'Labels',
                            'rule' => 'OR',
                            'equal' => 'LIKE',
                            'values' => [
                                "BCBA"
                            ],
                        ],
                        [
                            'column' => 'Labels',
                            'rule' => 'OR',
                            'equal' => 'LIKE',
                            'values' => [
                                "Lincoln Nebraska",
                                "Omaha Nebraska"
                            ],
                        ],
                        [
                            'column' => 'CreationDate',
                            'rule' => 'date',
                            'equal' => '>',
                            'value' => '05/24/2023 23:59',
                        ],
                    ]
                ],
            ],
            [
                'state' => 1,
                'code' => 376, //RBT IN Onboarding
                'report_code' => 15,
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'Type',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ['employee'],
                        ],
                        [
                            'column' => 'Labels',
                            'rule' => 'OR',
                            'equal' => 'LIKE',
                            'values' => [
                                "Technician"
                            ],
                        ],
                        [
                            'column' => 'Labels',
                            'rule' => 'OR',
                            'equal' => 'LIKE',
                            'values' => [
                                "Fort Wayne Indiana",
                                "Indianapolis Indiana"
                            ],
                        ],
                        [
                            'column' => 'CreationDate',
                            'rule' => 'date',
                            'equal' => '>',
                            'value' => '06/14/2023 23:59',
                        ],
                    ]
                ],
            ],
            [
                'state' => 1,
                'code' => 375, //BCBA IN Credentialing
                'report_code' => 15,
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'Type',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ['employee'],
                        ],
                        [
                            'column' => 'Labels',
                            'rule' => 'OR',
                            'equal' => 'LIKE',
                            'values' => [
                                "BCBA"
                            ],
                        ],
                        [
                            'column' => 'Labels',
                            'rule' => 'OR',
                            'equal' => 'LIKE',
                            'values' => [
                                "Fort Wayne Indiana",
                                "Indianapolis Indiana"
                            ],
                        ],
                        [
                            'column' => 'CreationDate',
                            'rule' => 'date',
                            'equal' => '>',
                            'value' => '06/14/2023 23:59',
                        ],
                    ]
                ],
            ],
            [
                'state' => 1,
                'code' => 373, // Intake IN Workflow
                'report_code' => 15,
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'Type',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ['client'],
                        ],
                        [
                            'column' => 'Labels',
                            'rule' => 'OR',
                            'equal' => 'LIKE',
                            'values' => [
                                "Potential Client"
                            ],
                        ],
                        [
                            'column' => 'Labels',
                            'rule' => 'OR',
                            'equal' => 'LIKE',
                            'values' => [
                                "Fort Wayne Indiana",
                                "Indianapolis Indiana"
                            ],
                        ],
                        [
                            'column' => 'CreationDate',
                            'rule' => 'date',
                            'equal' => '>',
                            'value' => '06/14/2023 23:59',
                        ],
                    ]
                ],
            ],
            [
                'development_rules' => [
                   'code' => 374,
                   'rule_code'=>'endDate',
                   'override' =>true,
                   'rules' => [
                       'The Resident does not have this workflow active or inactive already for end date'
                   ]
                ],
                'state' => 1,
                'code' => 374, //Re-Auth IN
                'report_code' => 18,//Authorizations Report
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'ClientLabels',
                            'rule'   => 'OR',
                            'equal'  => 'LIKE',
                            'values' => ['Direct Care'],
                        ],
                        [
                            'column' => 'ClientLabels',
                            'rule'   => 'OR',
                            'equal'  => 'LIKE',
                            'values' => [
                                "Fort Wayne Indiana",
                                "Indianapolis Indiana",
                            ],
                        ],
                        [
                            'column' => 'ServiceCodes',
                            'rule'   => 'OR',
                            'equal'  => 'LIKE',
                            'values' => [
                                "97153",
                            ],
                        ],
                        [
                            'column' => 'endDate',
                            'rule'   => 'date',
                            'equal'  => '>=',
                            'value'  => '0',// now - today
                        ],
                        [
                            'column' => 'endDate',
                            'rule'   => 'date',
                            'equal'  => '<=',
                            'value'  => '+60', // today + 60 days
                        ],
                    ]
                ],
            ],
            [
                'state' => 1,
                'code' => 397, // Intake NC Workflow
                'report_code' => 15,
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'Type',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ['client'],
                        ],
                        [
                            'column' => 'Labels',
                            'rule' => 'OR',
                            'equal' => 'LIKE',
                            'values' => [
                                "Potential Client"
                            ],
                        ],
                        [
                            'column' => 'Labels',
                            'rule' => 'OR',
                            'equal' => 'LIKE',
                            'values' => [
                                "Greensboro North Carolina",
                                "Charlotte North Carolina",
                                "Raleigh North Carolina",
                                "Winston-Salem North Carolina"
                            ],
                        ],
                        [
                            'column' => 'CreationDate',
                            'rule' => 'date',
                            'equal' => '>',
                            'value' => '06/26/2023 23:59',
                        ],
                    ]
                ],
            ],
            [
                'development_rules' => [
                   'code' => 399,
                   'rule_code'=>'endDate',
                   'override' =>true,
                   'rules' => [
                       'The Resident does not have this workflow active or inactive already for end date'
                   ]
                ],
                'state' => 1,
                'code' => 399, //Re-Auth NC
                'report_code' => 18,//Authorizations Report
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'ClientLabels',
                            'rule'   => 'OR',
                            'equal'  => 'LIKE',
                            'values' => ['Direct Care'],
                        ],
                        [
                            'column' => 'ClientLabels',
                            'rule'   => 'OR',
                            'equal'  => 'LIKE',
                            'values' => [
                                "Greensboro North Carolina",
                                "Charlotte North Carolina",
                                "Raleigh North Carolina",
                                "Winston-Salem North Carolina"
                            ],
                        ],
                        [
                            'column' => 'ServiceCodes',
                            'rule'   => 'OR',
                            'equal'  => 'LIKE',
                            'values' => [
                                "97153",
                            ],
                        ],
                        [
                            'column' => 'endDate',
                            'rule'   => 'date',
                            'equal'  => '>=',
                            'value'  => '0',// now - today
                        ],
                        [
                            'column' => 'endDate',
                            'rule'   => 'date',
                            'equal'  => '<=',
                            'value'  => '+60', // today + 60 days
                        ],
                    ]
                ],
            ],
            [
               'state' => 1,
               'code' => 398,//RBT NC Onboarding
               'report_code' => 15,
               'business_rules' => [
                   'rule' => 'AND',
                   'conditions' => [
                       [
                           'column' => 'Type',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['employee'],
                       ],
                       [
                           'column' => 'Labels',
                           'rule' => 'OR',
                           'equal' => 'LIKE',
                           'values' => [
                               "Technician"
                           ],
                       ],
                       [
                           'column' => 'Labels',
                           'rule' => 'OR',
                           'equal' => 'LIKE',
                           'values' => [
                               "Greensboro North Carolina",
                               "Charlotte North Carolina",
                               "Raleigh North Carolina",
                               "Winston-Salem North Carolina"
                           ],
                       ],
                       [
                           'column' => 'CreationDate',
                           'rule' => 'date',
                           'equal' => '>',
                           'value' => '06/26/2023',
                       ],
                   ]
               ],
           ],[
                'state' => 1,
                'code' => 469, //Assessment NE Workflow
                'report_code' => 15, // Central Reach Contacts Report
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'Type',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ['client'],
                        ],
                        [
                            'column' => 'Labels',
                            'rule' => 'OR',
                            'equal' => 'MATCH',
                            'values' => [
                                "Active Client"
                            ],
                        ],
                        [
                            'column' => 'Labels',
                            'rule' => 'OR',
                            'equal' => 'LIKE',
                            'values' => [
                                "Lincoln Nebraska",
                                "Omaha Nebraska"
                            ],
                        ],
                        [
                            'column' => 'CreationDate',
                            'rule' => 'date',
                            'equal' => '>',
                            'value' => '03/27/2022 23:59',
                        ],
                    ],
                ],
            ],
            [
               'state' => 1,
               'code' => 582,//Assessment NC Workflow
               'counter' => 1,
               'report_code' => 15,
               'business_rules' => [
                   'rule' => 'AND',
                   'conditions' => [
                       [
                           'column' => 'Type',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['client'],
                       ],
                       [
                           'column' => 'Labels',
                           'rule' => 'OR',
                           'equal' => 'MATCH',
                           'values' => [
                               "Active Client"
                           ],
                       ],
                       [
                           'column' => 'Labels',
                           'rule' => 'OR',
                           'equal' => 'LIKE',
                           'values' => [
                               "Greensboro North Carolina",
                               "Charlotte North Carolina",
                               "Raleigh North Carolina",
                               "Winston-Salem North Carolina"
                           ],
                       ],
                       [
                           'column' => 'CreationDate',
                           'rule' => 'date',
                           'equal' => '>',
                           'value' => '03/27/2022',
                       ],
                   ]
               ],
           ]
        ];
        $this->workflowTemplates_company_26 = [
            [
                'state' => 1,
                'code' => 192, // Managed Care Aging
                'report_code' => 1,
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'Payer Desc',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => [
                                'Advocate',
                                'Advocate Part B',
                                'Advocate RUGS',
                                'Aetna',
                                'Aetna AZ',
                                'AHCCCS FFS',
                                'Ambetter (4 Levels)',
                                'Anthem Blue  Cross (4 LOC)',
                                'Az Priority Care Plus - HN',
                                'BadgerCare Plus',
                                'Banner Health Network',
                                'Banner Health Network - ALL',
                                'BCBS 95% of RUGS',
                                'BCBS Full Days',
                                'BCBS Medicare Adv. (formerly Medisun)',
                                'BCBSIL (COMMERCIAL)',
                                'Blue Care Network',
                                'BLUE CROSS 3 Levels',
                                'Blue Cross Blue Shield',
                                'Blue Cross Blue Shield Arizona',
                                'Blue Cross Blue Shield RUGS',
                                'Bridgeway Advantage',
                                'Care 1st',
                                'Cigna - 4 Levels',
                                'Cigna - 5 Levels',
                                'Cigna AZ',
                                'Cigna Health Springs B Therapies',
                                'Cigna Health Springs Med Adv 6 LOC',
                                'CountyCare',
                                'Harmony',
                                'Health Alliance Managed Care',
                                'Health Alliance MMAI',
                                'Health Alliance Plan Advantage',
                                'Health Choice Acute',
                                'Health Choice Generations',
                                'Health Link Commercial',
                                'Health Link PPO',
                                'Healthnet AHCCCS',
                                'Healthnet AHCCCS - RUGS',
                                'HealthSprings',
                                'Humana',
                                'Humana - 4 Levels',
                                'Humana Advantage',
                                'Humana AZ',
                                'Humana-RUGS',
                                'Insurance Other',
                                'Insurance Standard Care',
                                'Longevity Part B',
                                'Managed Care B Therapies',
                                'Managed Care B Therapies - Telehealth',
                                'Managed Care Rugs (66)Rugs IV',
                                'Managed Care with 4 Levels',
                                'Mercy Care Acute',
                                'Mercy Care Advantage',
                                'Mercy Maricopa Integrated Care',
                                'MI Health Link - Medicare',
                                'MMAI Plan - Skilled',
                                'Northwestern Memorial Hospital',
                                'One Care',
                                'Optum',
                                'Optum Part B',
                                'PACE',
                                'Pacificare/Secure Horizons',
                                'Phoenix Health Plan',
                                'Priority Health Medicare',
                                'Tricare RUGS',
                                'UHC Comm/MA 12',
                                'UHC Comm/MA 3',
                                'UHC Comm/MA 8',
                                'UHC Dual Complete',
                                'UHC Nurising Home Plan (AZ IP)',
                                'UMR',
                                'Union Health Services',
                                'United Health Care',
                                'United Health Care AZ',
                                'United Health Care B Therapies',
                                'United Health Care Levels',
                                'University Family Care',
                                'University of Chicago - Levels',
                                'University Physicians Care Advantage',
                                'Workers Compensation',
                                'Insurance',
                                'Managed Care A Coins from Insurance',
                                'Managed Care B Coins from Insurance',
                                'Medicare A Coins from Insurance',
                                'Medicare A Coins from Tertiary',
                                'Medicare B Coins from Insurance',
                                'Outpatient Managed Care B Coins from Insurance',
                                'Outpatient Med B Coins from Insurance',
                                'Private Insurance - ALF',
                                'Outpatient Insurance',
                                'Outpatient Managed Care B',
                                'Outpatient Mgd Care B',
                            ],
                        ],
                        [
                            'column' => 'Total',
                            'rule' => 'AND',
                            'equal' => '>',
                            'values' => 0,
                        ],
                    ]
                ],
            ],
            [
                'state' => 1,
                'code' => 193, // Managed MCD Aging
                'report_code' => 1,
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'Payer Desc',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => [
                                'Bridgeway LTC',
                                'County Care MMCP',
                                'County Care MMCP - Disaster Related',
                                'CountyCare LTC',
                                'CountyCare LTC - Disaster Related',
                                'Family Care',
                                'iCare',
                                'Integrated Care Plan - Disaster Related',
                                'Integrated Care Plan - LTC',
                                'Integrated Care Plan - Skilled',
                                'Managed Care A Coins from MLTSS',
                                'Medicaid ICP Health Alliance',
                                'Medicaid ICP Health Alliance Skilled',
                                'Medicaid ICP Health Alliance-Vent',
                                'Medicaid ICP Molina Healthcare',
                                'Medicaid ICP Molina Healthcare Vent',
                                'Medicare A Coins from MLTSS',
                                'Medicare B Coins from MLTSS',
                                'Mercy Care LTC',
                                'Mercy Care LTC - Therapies',
                                'Mercy Care LTC SA',
                                'MI HealthLink - Medicaid',
                                'MLTSS',
                                'MLTSS - Disaster Related',
                                'MMAI Plan - LTC',
                                'MMAI Plan - LTC Disaster Related',
                                'UHC LTC',
                                'Veterans Administration',
                                'Veterans Administration - 2 Levels',
                            ],
                        ],
                        [
                            'column' => 'Total',
                            'rule' => 'AND',
                            'equal' => '>',
                            'values' => 0,
                        ],
                    ]
                ],
            ],
            [
                'state' => 1,
                'code' => 195, // MCD Hospice
                'report_code' => 1,
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'Payer Desc',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => [
                                'Family Care Hospice',
                                'Hospice Medicaid - MI',
                                '5th Level Hospice',
                                'Hospice GIP',
                                'Hospice Medicaid',
                                'Hospice Medicaid - Disaster Related',
                                'Hospice Medicaid - UB',
                                'Hospice Vent',
                            ],
                        ],
                        [
                            'column' => 'Total',
                            'rule' => 'AND',
                            'equal' => '>',
                            'values' => 0,
                        ],
                    ]
                ],
            ],
            [
                'state' => 1,
                'code' => 196, // MCD Pending Aging
                'report_code' => 1,
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'Payer Desc',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => [
                                'CountyCare Pending',
                                'County Care MMCP Pending',
                                'CountyCare LTC Pending',
                                'Integrated Care Plan- LTC Pending',
                                'Managed Care A co-insurance Medicaid Pending',
                                'Medicaid Pending',
                                'Medicaid Pending - Disaster Related',
                                'Medicaid Vent Pending',
                                'MLTSS- LTC Pending',
                                'MMAI Plan - LTC Pending',
                                'Hospice Medicaid Pending',
                                'Hospice Medicaid Pending - MI',
                                'Medicaid Pending - MI',
                                'Medicare A Coins from Medicaid Pending',
                                'Medicare B Coins from Medicaid Pending',
                            ],
                        ],
                        [
                            'column' => 'Total',
                            'rule' => 'AND',
                            'equal' => '>',
                            'values' => 0,
                        ],
                    ]
                ],
            ],
            [
                'state' => 1,
                'code' => 197, // Medicare Aging
                'report_code' => 1,
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'Payer Desc',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => [
                                'Medicare A',
                                'Medicare A - Disaster Related',
                                'Medicare A +',
                                'Medicare A ACO',
                                'Open MSP',
                                'Medicare B',
                                'Medicare B - Telehealth',
                                'Outpatient Med B',
                                'Outpatient Medicare B',
                            ],
                        ],
                    ]
                ],
            ],
            [
                'state' => 1,
                'code' => 198, // Patient Liability Aging
                'report_code' => 1,
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'Payer Desc',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => [
                                'Patient Liability Medicare A Coins',
                                'Personal Portion',
                            ],
                        ],
                        [
                            'column' => 'Total',
                            'rule' => 'AND',
                            'equal' => '>',
                            'values' => 0,
                        ],
                    ]
                ],
            ],
            [
                'state' => 1,
                'code' => 199, // Private Pay Aging
                'report_code' => 1,
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'Payer Desc',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => [
                                'Hospice Respite',
                                'Hospice Respite UB',
                                'Security Deposits',
                                'Outpatient Private Pay',
                                'Cook County - 6 Levels',
                                'Cook County - Monthly',
                                'Hospice Private',
                                'Hospice Private ALF',
                                'Managed Care A Coins from Private',
                                'Managed Care B Coins from Private',
                                'Medicare A Coins from Private',
                                'Medicare B Coins from Private',
                                'Outpatient Managed Care B Coins from Private',
                                'Outpatient Med B Coins from Private',
                                'Premier Respite',
                                'Private - DO NOT BILL',
                                'Private Collections',
                                'Private- Do Not Bill',
                                'Private Pay',
                                'Private Pay - Assisted Living',
                                'Private Pay - Assisted Living Springdale',
                                'Private Pay - IL',
                                'Private Pay - Palos Park Levels',
                                'Private Pay - Respite',
                                'Private Pay (TIL)',
                                'Private Pay Evanston',
                                'Private Pay Therapy',
                                'UCMC'
                            ],
                        ],
                        [
                            'column' => 'Total',
                            'rule' => 'AND',
                            'equal' => '>',
                            'values' => 0,
                        ],
                    ]
                ],
            ],
            [
                'state' => 1,
                'code' => 214, // MCD Aging
                'report_code' => 1,
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'Payer Desc',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => [
                                'Medicaid MI - HMO',
                                'ILLINOIS MEDICAID',
                                'ILLINOIS MEDICAID - Disaster Related',
                                'Managed Care A Coins from Medicaid',
                                'Managed Care B Coins from Medicaid',
                                'Medicaid IN',
                                'Medicaid IN - Disaster Related',
                                'Medicaid MI',
                                'Medicaid MI - Disaster Related',
                                'Medicaid Therapy',
                                'Medicaid Vent',
                                'Medicare A Coins from Medicaid',
                                'Medicare B Coins from Medicaid',
                                'WI MEDICAID',
                            ],
                        ],
                        [
                            'column' => 'Total',
                            'rule' => 'AND',
                            'equal' => '>',
                            'values' => 0,
                        ],
                    ]
                ],
            ],
        ];
        $this->workflowTemplates_company_31 = [
            [
                'state' => 1,
                'code' => 216, //HMO ST
                'report_code' => 17, //Census Report Klein
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'cpayor',
                            'rule' => 'OR',
                            'equal' => 'LIKE',
                            'values' => [
                                "%PH"
                            ],
                        ],
                        [
                            'column' => 'ddis',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => [
                                "/  /",
                            ],
                        ],
                    ]
                ],
                'development_rule_ids' => [227],
            ],
            [
                'state' => 1,
                'code' => 215, //MEDICARE
                'report_code' => 17, //Census Report Klein
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'cpayor',
                            'rule' => 'OR',
                            'equal' => 'LIKE',
                            'values' => [
                                "PMCA"
                            ],
                        ],
                        [
                            'column' => 'ddis',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => [
                                "/  /",
                            ],
                        ],
                    ]
                ],
                'development_rule_ids' => [227],
            ],
        ];
        $this->workflowTemplates_company_33 = [
            [
                'state' => 1,
                'code' => 269, //HMO ST
                'report_code' => 17, //Census Report Klein
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'cpayor',
                            'rule' => 'OR',
                            'equal' => 'LIKE',
                            'values' => [
                                "%PH"
                            ],
                        ],
                        [
                            'column' => 'ddis',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => [
                               "/  /",
                            ],
                        ],
                    ]
                ],
                'development_rule_ids' => [227],
            ],[
                'state' => 1,
                'code' => 268, //MEDICARE
                'report_code' => 17, //Census Report Klein
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'cpayor',
                            'rule' => 'OR',
                            'equal' => 'LIKE',
                            'values' => [
                                "PMCA"
                            ],
                        ],
                        [
                            'column' => 'ddis',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => [
                                 "/  /",
                            ],
                        ],
                    ]
                ],
                'development_rule_ids' => [227],
            ],
        ];
        $this->workflowTemplates_company_36 = [
            [
                'state' => 1,
                'code' => 262, //Make sure claims were billed
                'report_code' => 1, //ARAgingReport
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'Payer Desc',
                            'rule' => 'AND',
                            'equal' => '!=',
                            'values' => [
                                "Humana Part B",
                                "Managed Care Coinsurance from Insurance",
                                "Managed Care Part B",
                                "Telehealth Services",
                                "United Healthcare B",
                                "WellCare Part B",
                                "Managed Care Coinsurance from Medicaid",
                                "Managed Medicaid Evergreen",
                                "Medicaid - IL - Admit Needed",
                                "Medicaid - Illinois",
                                "Medicaid Co-Insurance A",
                                "Medicaid Co-Insurance A - MLTSS",
                                "Medicaid Co-Insurance A - MMAI",
                                "Medicaid Co-Insurance A QMB",
                                "Medicaid Co-Insurance A QMB - MLTSS",
                                "Medicaid Co-Insurance A QMB - MMAI",
                                "Medicaid Co-Insurance B",
                                "Respite - Insurance",
                                "Medicare A",
                                "Medicare B",
                                "Medicare A Secondary Payer",
                                "Managed Care Coinsurance from Private",
                                "Medicaid Pending - Illinois",
                                "Patient Liability",
                                "Private Co-Insurance A",
                                "Private Co-Insurance B",
                                "Private Pay",
                                "Respite - Private",
                                "Private Pay Glenview",
                                "Aetna Part B",
                                "Veterans Administration",
                                "Insurance Co-Insurance A",
                                "Insurance Co-Insurance B"
                            ],
                        ],
                         [
                            'column' => 'Payer Desc',
                            'rule'   => 'AND',
                            'equal'  => '! LIKE',
                            'values' => ["hospice", "private", "veterans", "VA-Therapy"],
                        ],
                        [
                            'column' => '60',
                            'rule'   => 'AND',
                            'equal'  => '>',
                            'values' => 0.01,
                        ],
                    ]
                ],
            ],
            [
                'state' => 1,
                'code' => 261, //Just Billed
                'report_code' => 1, //ARAgingReport
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'Payer Desc',
                            'rule' => 'AND',
                            'equal' => '!=',
                            'values' => [
                                "Humana Part B",
                                "Managed Care Coinsurance from Insurance",
                                "Managed Care Part B",
                                "Telehealth Services",
                                "United Healthcare B",
                                "WellCare Part B",
                                "Managed Care Coinsurance from Medicaid",
                                "Managed Medicaid Evergreen",
                                "Medicaid - IL - Admit Needed",
                                "Medicaid - Illinois",
                                "Medicaid Co-Insurance A",
                                "Medicaid Co-Insurance A - MLTSS",
                                "Medicaid Co-Insurance A - MMAI",
                                "Medicaid Co-Insurance A QMB",
                                "Medicaid Co-Insurance A QMB - MLTSS",
                                "Medicaid Co-Insurance A QMB - MMAI",
                                "Medicaid Co-Insurance B",
                                "Respite - Insurance",
                                "Medicare A",
                                "Medicare B",
                                "Medicare A Secondary Payer",
                                "Managed Care Coinsurance from Private",
                                "Medicaid Pending - Illinois",
                                "Patient Liability",
                                "Private Co-Insurance A",
                                "Private Co-Insurance B",
                                "Private Pay",
                                "Respite - Private",
                                "Private Pay Glenview",
                                "Aetna Part B",
                                "Veterans Administration",
                                "Insurance Co-Insurance A",
                                "Insurance Co-Insurance B"
                            ],
                        ],
                        [
                            'column' => 'Payer Desc',
                            'rule'   => 'AND',
                            'equal'  => '! LIKE',
                            'values' => ["hospice", "private", "veterans"],
                        ],
                        [
                            'column' => '30',
                            'rule'   => 'AND',
                            'equal'  => '>',
                            'values' => 0.01,
                        ],
                    ]
                ],
            ],
            [
                'state' => 1,
                'code' => 257, //Action Summary Report
                'report_code' => 10, //FacilityAddressImport
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],
            [
                'state' => 1,
                'code' => 258, //UB's Stuck in Trials
                'report_code' => 19, //PCC UB Claims Stuck In Trials
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'TOB',
                            'rule' => 'OR',
                            'equal' => 'LIKE',
                            'values' => [
                                "%065"
                            ],
                        ],
                        [
                            'column' => 'Amount',
                            'rule' => 'AND',
                            'equal' => '>',
                            'values' => 0,
                        ],
                        [
                            'column'     => 'From',
                            'rule'       => 'date',
                            'equal'      => '<=',
                            'value_from_function' => true,
                            'value'      => 'lastDayOfMonth',
                        ],
                        [
                            'column' => 'Submitter',
                            'rule' => 'OR',
                            'equal' => 'LIKE',
                            'values' => [
                                'Illinois Medicaid',
                                'Managed Care Custodial ICP/LTSS/MLTSS',
                            ],
                        ],
                    ]
                ],
            ],
            [
                'state' => 1,
                'code' => 267, //UB's Not Generated
                'report_code' => 21, //PCC-UB-Claims-Not-Generated
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'Payer Type',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ["Medicaid"],
                        ],
                        [
                            'column'   => 'Facility ID',
                            'rule'     => 'AND',
                            'equal'    => '!=',
                            'values'   => ['SD'],
                            'by_field' => 'state',
                            'table'    => 'facility',
                        ],
                        [
                            'column'     => 'End date',
                            'rule'       => 'date',
                            'equal'      => '<=',
                            'value_from_function' => true,
                            'value'      => 'lastDayOfMonth',
                        ],
                    ]
                ],
            ],
            [
                'state' => 1,
                'code' => 266, //UB's in Edit / Submit - All Payers
                'report_code' => 20, //PCC_UB_Claims_In_Edit_Submit_Import
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'Bill type',
                            'rule' => 'OR',
                            'equal' => 'LIKE',
                            'values' => [
                                "%21",
                                "%65",
                                "%021",
                                "%065"
                            ],
                        ],
                        [
                            'column' => 'Amount',
                            'rule' => 'AND',
                            'equal' => '>',
                            'values' => 0,
                        ],
                        [
                            'column' => 'Submitter',
                            'rule' => 'OR',
                            'equal' => 'LIKE',
                            'values' => [
                                'Illinois Medicaid',
                                'Managed Care Skilled',
                                'Managed Care Custodial ICP/LTSS/MLTSS'
                            ],
                        ],
                        [
                            'column'     => 'From',
                            'rule'       => 'date',
                            'equal'      => '<=',
                            'value_from_function' => true,
                            'value'      => 'lastDayOfLastMonth',
                        ],
                    ]
                ],
            ],
            [
                'state' => 1,
                'code' => 263, //Check Ability for Rejected Claims
                'report_code' => 10, //FacilityAddressImport
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],
            [
                'state' => 1,
                'code' => 264, //Check Ability for Rejected Claims2
                'report_code' => 10, //FacilityAddressImport
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],
            [
                'state' => 1,
                'counter' =>1,
                'code' => 497, //Monthly Premium Check Requests
                'report_code' => 10, //FacilityAddressImport
                'development_rule_ids' => [597],
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],
            [
                'state' => 1,
                'counter' =>2,
                'code' => 351, //Monthly Reminder for Aging
                'report_code' => 10, //FacilityAddressImport
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],
            [
                'state' => 1,
                'code' => 329, //Monthly Reminder for Billing
                'report_code' => 10, //FacilityAddressImport
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],
            [
                'state' => 1,
                'code' => 334, //AR:End of Month Tasks
                'report_code' => 10, //FacilityAddressImport
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],
            [
                'state' => 1,
                'code' => 299, //Weekly Reminder for LTC Report
                'report_code' => 10, //FacilityAddressImport
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],
            [
                'state' => 1,
                'code' => 348, //Weekly - Tuesday Reminders
                'report_code' => 10, //FacilityAddressImport
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],
            [
                'state' => 1,
                'code' => 347, //Monthly Patient Roster Report
                'report_code' => 10, //FacilityAddressImport
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],
            [
                'state' => 1,
                'code' => 490, //Generate Statements
                'report_code' => 10, //FacilityAddressImport
                'development_rule_ids' => [597],
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],
            [
                'state' => 1,
                'counter' =>1,
                'code' => 609, //Quarterly Task Reminders
                'report_code' => 10, //FacilityAddressImport
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],
            [
                'state' => 1,
                'code' => 276, //UB's Not Generated Skilled
                'report_code' => 21, //PCC-UB-Claims-Not-Generated
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'Payer Type',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ["Managed Care"],
                        ],
                        [
                            'column'   => 'Payer',
                            'rule'     => 'AND',
                            'equal'    => '! LIKE',
                            'values'   => ['MGB'],
                        ],
                        [
                            'column'     => 'End date',
                            'rule'       => 'date',
                            'equal'      => '<=',
                            'value_from_function' => true,
                            'value'      => 'lastDayOfLastTwoMonth',
                        ],
                    ]
                ],
            ],
            [
                'state' => 1,
                'code' => 277, //UB's Stuck in Trials - Skilled
                'report_code' => 19, //PCC UB Claims Stuck In Trials
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'TOB',
                            'rule' => 'OR',
                            'equal' => 'LIKE',
                            'values' => [
                                "%021"
                            ],
                        ],
                        [
                            'column' => 'Submitter',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => [
                                'Managed Care Skilled',
                            ],
                        ],
                        [
                            'column'     => 'From',
                            'rule'       => 'date',
                            'equal'      => '<=',
                            'value_from_function' => true,
                            'value'      => 'lastDayOfLastTwoMonth',
                        ],
                    ]
                ],
            ],
            [
               'state' => 1,
               'code' => 283, //OBRA/Admit Pack Submission
               'report_code' => 2,
               'counter' => 1,
               'business_rules' => [
                   'rule' => 'AND',
                   'conditions' => [
                       [
                            'column' => 'Facility Code',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ['IL'],
                            'by_field' => 'state',
                            'table' => 'facility',
                       ],
                       [
                           'column' => 'Action Code',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['AA', 'RA'],
                       ],
                   ]
               ],
           ],
           [
                'state' => 1,
                'code' => 611, //2998 & 3654
                'report_code' => 2,
                'counter' => 7,
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'Facility Code',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ['IL'],
                            'by_field' => 'state',
                            'table' => 'facility',
                        ],
                        [
                            'column' => 'Effective Date',
                            'rule' => 'date',
                            'equal' => '>=',
                            'value' => '8/1/2024',
                        ],
                        [
                            'column' => 'Resident Number',
                            'rule' => 'AND',
                            'equal' => '!=',
                            'values' => [''],
                            'by_field' => 'medicaid_id',
                            'table' => 'resident',
                        ],
                        [
                            'column' => 'Resident Number',
                            'rule' => 'AND',
                            'equal' => '!=',
                            'values' => [0],
                            'by_field' => 'medicaid_id',
                            'table' => 'resident',
                        ],
                        [
                       'rule' => 'OR',
                            'conditions' => [
                                [
                                   'column' => 'Action Code',
                                   'rule' => 'OR',
                                   'equal' => '=',
                                   'values' => ['AA', 'RA'],
                               ],
                               [
                               'rule' => 'AND',
                                    'conditions' => [
                                        [
                                           'column' => 'Action Code',
                                           'rule' => 'OR',
                                           'equal' => '=',
                                           'values' => ['PC'],
                                       ],
                                       [
                                           'column' => 'Payer',
                                           'rule' => 'OR',
                                           'equal' => '=',
                                           'values' => [
                                                'Medicaid Pending WB - Change Healthcare',
                                                'Medicaid Pending IL - Change Healthcare',
                                                'Medicaid Pending - Warren Barr',
                                                'Medicaid Pending - Illinois'
                                            ],
                                        ],
                                    ]
                                ]
                            ],
                        ]
                    ],
                ],
            ],
           [
            'state' => 1,
            'code' => 298, //MCO: IXA Workflow
            'report_code' => 1,
           'business_rules' => [
           'rule' => 'AND',
           'conditions' => [
               [
                   'column' => 'Payer Desc',
                   'rule' => 'OR',
                   'equal' => 'NOT_SAME_RESIDENT',
                   'values' => ["Insurance Co-Insurance A"]

               ],
               [
                   'rule' => 'OR',
                   'conditions' => [
                       [
                           'column' => '90',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => '120',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => '150',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => '180',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => '210',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => 'Bucket #9',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => 'Bucket #10',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => 'Bucket #11',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => 'Bucket #12',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => 'Bucket #13',
                           'rule' => 'AND',
                           'equal' => '<>',
                           'values' => 0,
                       ],
                   ]
               ]
           ]
       ],
   ],
   [
                'state' => 1,
                'code' => 333, //MCA: UB's in Edit / Submit
                'report_code' => 20, //PCC UB's in edit
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'Bill type',
                            'rule' => 'OR',
                            'equal' => 'LIKE',
                            'values' => [
                                "%21",
                                "%021"
                            ],
                        ],
                        [
                            'column' => 'Amount',
                            'rule' => 'AND',
                            'equal' => '>',
                            'values' => 0,
                        ],
                        [
                            'column' => 'Submitter',
                            'rule' => 'OR',
                            'equal' => 'LIKE',
                            'values' => [
                                'Davenport - Medicare',
                                 'Medicare',
                                 'Avantara Arrowhead Medicare',
                                 'Medicare - Chicago Ridge',
                                 'Avantara Clark City - Medicare',
                                 'Avantara Groton - Medicare',
                                 'Avantara Lake Norden - Medicare',
                                 'Medicare - Lake Zurich',
                                 'Avantara Milbank - Medicare',
                                 'Avantara Mountain View Medicare',
                                 'Avantara North Medicare',
                                 'Avantara Pierre Medicare',
                                 'Avantara Redfield - Medicare',
                                 'Avantara Saint Cloud Medicare',
                                 'Avantara Watertown - Medicare',
                                 'Medicare - Bloomingdale',
                                 'Medicare - Elmhurst',
                                 'Medicare - La Grange',
                                 'Medicare - Lombard',
                                 'Medicare - Schaumburg',
                                 'Cedar Rapids - Medicare',
                                 'Dubuque - Medicare',
                                 'Harmony - Medicare',
                                 'Harmony Palos Heights - Medicare',
                                 'Utica Ridge - Medicare',
                                 'Waterloo - Medicare',
                                 'Des Moines - Medicare',
                                 'Medicare - Lieberman',
                                 'Medicare - Orland Park'
                            ],
                        ],
                        [
                            'column'     => 'From',
                            'rule'       => 'date',
                            'equal'      => '<=',
                            'value_from_function' => true,
                            'value'      => 'lastDayOfLastMonth',
                        ],
                    ]
                ],
            ],
            [
                'state' => 1,
                'code' => 340, //MCA: UB's Not Generated
                'report_code' => 21, //PCC-UB-Claims-Not-Generated
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'Payer Type',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ["Medicare"],
                        ],
                        [
                            'column'   => 'Payer',
                            'rule'     => 'AND',
                            'equal'    => '! LIKE',
                            'values'   => ['MCB'],
                        ],
                        [
                            'column'     => 'End date',
                            'rule'       => 'date',
                            'equal'      => '<=',
                            'value_from_function' => true,
                            'value'      => 'lastDayOfLastTwoMonth',
                        ],
                    ]
                ],
            ],
            [
                'state' => 1,
                'code' => 352, //MCA: UB's Stuck in Trials
                'report_code' => 19, //PCC UB's Stuck in Trials
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'TOB',
                            'rule' => 'OR',
                            'equal' => 'LIKE',
                            'values' => [
                                "%21",
                                "%021"
                            ],
                        ],
                        [
                            'column' => 'Submitter',
                            'rule' => 'OR',
                            'equal' => 'LIKE',
                            'values' => [
                             'Davenport - Medicare',
                             'Medicare',
                             'Avantara Arrowhead Medicare',
                             'Medicare - Chicago Ridge',
                             'Avantara Clark City - Medicare',
                             'Avantara Groton - Medicare',
                             'Avantara Lake Norden - Medicare',
                             'Medicare - Lake Zurich',
                             'Avantara Milbank - Medicare',
                             'Avantara Mountain View Medicare',
                             'Avantara North Medicare',
                             'Avantara Pierre Medicare',
                             'Avantara Redfield - Medicare',
                             'Avantara Saint Cloud Medicare',
                             'Avantara Watertown - Medicare',
                             'Medicare - Bloomingdale',
                             'Medicare - Elmhurst',
                             'Medicare - La Grange',
                             'Medicare - Lombard',
                             'Medicare - Schaumburg',
                             'Cedar Rapids - Medicare',
                             'Dubuque - Medicare',
                             'Harmony - Medicare',
                             'Harmony Palos Heights - Medicare',
                             'Utica Ridge - Medicare',
                             'Waterloo - Medicare',
                             'Des Moines - Medicare',
                             'Medicare - Lieberman',
                             'Medicare - Orland Park'
                            ],
                        ],
                        [
                            'column'     => 'From',
                            'rule'       => 'date',
                            'equal'      => '<=',
                            'value_from_function' => true,
                            'value'      => 'lastDayOfLastTwoMonth',
                        ],
                    ]
                ],
            ],
            [
                'state' => 1,
                'code' => 393, //Bi-Weekly Reminders
                'report_code' => 10, //FacilityAddressImport
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],
            [
                'state' => 1,
                'code' => 304, //TPL Change Workflow
                'report_code' => 7, //Detailed Census Report
                'development_rule_ids'=>[597],
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                           'column' => 'Payer Name',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => [
                               'Aetna Better Health - LTSS',
                               'Aetna Better Health/IlliniCare - ICP',
                               'Aetna Better Health/IlliniCare - MLTSS',
                               'Amerigroup IA Health Link - ICP',
                               'Amerigroup IA Health Link - LTSS',
                               'Amerigroup IA Health Link - MLTSS',
                               'BlueCross BlueShield - ICP',
                               'BlueCross BlueShield - LTSS',
                               'BlueCross BlueShield - MLTSS',
                               'County Care - ICP',
                               'County Care - MLTSS',
                               'Hospice Medicaid - Ilinois',
                               'Hospice Medicaid - Iowa',
                               'Hospice Medicaid - Montana',
                               'Hospice Medicaid - South Dakota',
                               'Hospice Medicaid - Warren Barr',
                               'Humana - LTSS',
                               'Iowa Total Care IA Health Link - ICP',
                               'Iowa Total Care IA Health Link - MLTSS',
                               'Managed Medicaid WI',
                               'Medicaid Pending - Illinois',
                               'Medicaid - IL - Admit Needed',
                               'Medicaid Pending - Warren Barr',
                               'Medicaid - Illinois',
                               'Medicaid - Montana',
                               'Medicaid - SLF',
                               'Medicaid - SLF -Admit Needed',
                               'Medicaid - South Dakota',
                               'Medicaid - South Dakota - ALF1',
                               'Medicaid - South Dakota - LTC',
                               'Medicaid - Warren Barr',
                               'Medicaid - WB - Admit Needed',
                               'Medicaid - Wisconsin',
                               'Medicaid Pending (IA)',
                               'Meridian - ICP',
                               'Meridian - MLTSS',
                               'Meridian Total/IlliniCare-LTSS',
                               'Molina - ICP',
                               'Molina - LTSS',
                               'Molina - MLTSS',
                               'Molina IA - ICP',
                               'Molina IA - MLTSS',
                               'Respite - Insurance',
                               'Veterans Administration -118% Medicaid RUGs',
                               'Hospice Medicaid - Iowa',
                               'Iowa Total Care IA Health Link - T119',
                           ],
                        ],
                        [
                            'column'     => 'Admission Date',
                            'rule'       => 'date',
                            'equal'      => '<=',
                            'value_from_function' => true,
                            'value'      => 'lastDayOfLastMonth',
                        ],
                        [
                            'column'     => 'Admission Date',
                            'rule'       => 'date',
                            'equal'      => '>=',
                            'value_from_function' => true,
                            'value'      => 'firstDayOfLastMonth',
                        ],
                        [
                            'column'     => [44],
                            'rule'       => 'OR',
                            'equal'      => '=',
                            'values'      => ['IH'],
                        ],
                    ]
                ],
            ],
            [
               'state' => 1,
               'code' => 473, //BOM IA Admission Workflow
               'report_code' => 2,
               'development_rule_ids' => [201],
               'business_rules' => [
                   'rule' => 'AND',
                   'conditions' => [
                       [
                            'column' => 'Facility Code',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ['IA'],
                            'by_field' => 'state',
                            'table' => 'facility',
                       ],
                       [
                           'column' => 'Action Code',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['AA', 'RA', 'TI', 'PC'],
                       ],
                   ]
               ],
           ],
           [
               'state' => 1,
               'code' => 493, //BOM: Discharge in MEDI
               'report_code' => 2,
               'business_rules' => [
                   'rule' => 'AND',
                   'conditions' => [
                       [
                            'column' => 'Facility Code',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ['IL'],
                            'by_field' => 'state',
                            'table' => 'facility',
                       ],
                       [
                           'column' => 'Action Code',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['DD', 'DE'],
                       ],
                   ]
               ],
           ],
           [
                'state' => 1,
                'code' => 476, //Rede Due Workflow
                'report_code' => 23, //ResidentListReport
                'development_rule_ids' => [597],
                'counter' => 4,
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'Medicaid #',
                            'rule' => 'AND',
                            'equal' => '!=',
                            'values' => [""],
                        ],
                        [
                            'column' => 'Status',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ["Active"],
                        ],
                        [
                           'column' => 'Medicaid Recertification Date',
                           'rule' => 'date',
                           'equal' => '<=',
                           'value' => '+89',
                        ],
                        [
                           'column' => 'Medicaid Recertification Date',
                           'rule' => 'date',
                           'equal' => '>=',
                           'value' => '-89',
                        ],
                    ]
                ],
            ],
            [
               'state' => 1,
               'code' => 516, //Illinois Admission Workflow
               'report_code' => 2,
               'counter' => 5,
               'business_rules' => [
                   'rule' => 'AND',
                   'conditions' => [
                       [
                            'column' => 'Facility Code',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ['IL'],
                            'by_field' => 'state',
                            'table' => 'facility',
                       ],
                       [
                           'column' => 'Action Code',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['AA', 'RA'],
                       ],
                       [
                            'column' => 'Effective Date',
                            'rule' => 'date',
                            'equal' => '>=',
                            'value' => '7/1/2024',
                        ]
                   ]
               ],
           ],
           [
               'state' => 1,
               'code' => 517, //Admit Pack Needed
               'report_code' => 2,
               'counter' => 1,
               'business_rules' => [
                   'rule' => 'AND',
                   'conditions' => [
                       [
                            'column' => 'Facility Code',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ['IL'],
                            'by_field' => 'state',
                            'table' => 'facility',
                       ],
                       [
                           'column' => 'Action Code',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['PC'],
                       ],
                   ]
               ],
           ],
           [
                'state' => 1,
                'code' => 778, //Cleanup Medicaid Recertification Date
                'report_code' => 23, //ResidentListReport
                'counter' => 5,
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'Medicaid #',
                            'rule' => 'AND',
                            'equal' => '!=',
                            'values' => [""],
                        ],[
                            'column' => 'Status',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ["Active"],
                        ],
                        [
                           'rule' => 'OR',
                           'conditions' => [
                               [
                                   'column' => 'Medicaid Recertification Date',
                                   'rule' => 'date',
                                   'equal' => '>=',
                                   'value' => '+395', // More than 13 months
                                ],
                                [
                                   'column' => 'Medicaid Recertification Date',
                                   'rule' => 'date',
                                   'equal' => '<=',
                                   'value' => '-91', // More than 90 days in past
                                ],
                           ],
                       ],
                    ]
                ],
            ],
            [
               'state' => 1,
               'code' => 841, //MEDI Discharge Workflow
               'report_code' => 2,
               'counter' => 3,
               'business_rules' => [
                   'rule' => 'AND',
                   'conditions' => [
                       [
                            'column' => 'Facility Code',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ['IL'],
                            'by_field' => 'state',
                            'table' => 'facility',
                       ],
                       [
                           'column' => 'Action Code',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['DAMA', 'DD', 'DRNE', 'DE', 'DH'],
                       ],
                       [
                            'column' => 'Resident Number',
                            'rule' => 'AND',
                            'equal' => '!=',
                            'values' => [''],
                            'by_field' => 'medicaid_id',
                            'table' => 'resident',
                       ],
                       [
                            'column' => 'Effective Date',
                            'rule' => 'date',
                            'equal' => '>=',
                            'value' => '8/1/2024',
                        ]
                   ]
               ],
           ],
           [
                'state' => 1,
                'code' => 623, //MCO: IXA Workflow
                'counter' => 2,
                'report_code' => 22, //Araging 24
                'business_rules' => [
                   'cron_job_set'=> true,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                           'table' => 'bucket_type',
                           'column' => 'bucket_90',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => [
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
                            ],
                        ],[
                           'table' => 'payers',
                           'column' => 'desc',
                           'rule' => 'OR',
                           'equal' => 'like!!',
                           'values' => ['Insurance Co-Insurance A'],
                        ],
                        [
                               'table' => 'balances',
                               'column' => 'Any',
                               'rule' => 'AND',
                               'equal' => '!=',
                               'values' => 0.0,
                        ],
                        [
                           'rule' => 'OR',
                           'conditions' => [
                               [
                                   'table' => 'balances',
                                   'column' => 'bucket_90',
                                   'rule' => 'AND',
                                   'equal' => '>',
                                   'values' => 0,
                               ],
                               [
                                   'table' => 'balances',
                                   'column' => 'bucket_120',
                                   'rule' => 'AND',
                                   'equal' => '>',
                                   'values' => 0,
                               ],
                               [
                                   'table' => 'balances',
                                   'column' => 'bucket_150',
                                   'rule' => 'AND',
                                   'equal' => '>',
                                   'values' => 0,
                               ],
                               [
                                   'table' => 'balances',
                                   'column' => 'bucket_180',
                                   'rule' => 'AND',
                                   'equal' => '>',
                                   'values' => 0,
                               ],
                               [
                                   'table' => 'balances',
                                   'column' => 'bucket_210',
                                   'rule' => 'AND',
                                   'equal' => '>',
                                   'values' => 0,
                               ],
                               [
                                   'table' => 'balances',
                                   'column' => 'bucket_240',
                                   'rule' => 'AND',
                                   'equal' => '>',
                                   'values' => 0,
                               ],
                               [
                                   'table' => 'balances',
                                   'column' => 'bucket_270',
                                   'rule' => 'AND',
                                   'equal' => '>',
                                   'values' => 0,
                               ],
                               [
                                   'table' => 'balances',
                                   'column' => 'bucket_300',
                                   'rule' => 'AND',
                                   'equal' => '>',
                                   'values' => 0,
                               ],
                               [
                                   'table' => 'balances',
                                   'column' => 'bucket_330',
                                   'rule' => 'AND',
                                   'equal' => '>',
                                   'values' => 0,
                               ],
                               [
                                   'table' => 'balances',
                                   'column' => 'bucket_360',
                                   'rule' => 'AND',
                                   'equal' => '<>',
                                   'values' => 0,
                               ],
                           ]
                       ]
                   ]
                ],
            ],
            [
                'state' => 1,
                'code' => 1076, //Bill Secondary Payer
                'report_code' => 22,
                'counter' => 1,
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'Payer Type',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ['Managed Care'],
                        ],
                        [
                            'column'   => 'Payer Code',
                            'rule'     => 'AND',
                            'equal'    => '!=',
                            'values'   => ['MGB'],
                        ],
                        [
                            'column' => 'Resident ID',
                            'rule' => 'AND',
                            'equal' => '!=',
                            'values' => [''],
                            'by_field' => 'medicaid_id',
                            'table' => 'resident',
                        ],
                        [
                            'column' => 'Resident ID',
                            'rule' => 'AND',
                            'equal' => '!=',
                            'values' => [0],
                            'by_field' => 'medicaid_id',
                            'table' => 'resident',
                        ],
                        [
                            'rule' => 'OR',
                            'conditions' => [
                                [
                                    'column' => '120',
                                    'rule' => 'AND',
                                    'equal' => '>',
                                    'values' => 1000.00,
                                ],
                                [
                                    'column' => '150',
                                    'rule' => 'AND',
                                    'equal' => '>',
                                    'values' => 1000.00,
                                ],
                                [
                                    'column' => '180',
                                    'rule' => 'AND',
                                    'equal' => '>',
                                    'values' => 1000.00,
                                ],
                                [
                                    'column' => '210',
                                    'rule' => 'AND',
                                    'equal' => '>',
                                    'values' => 1000.00,
                                ],
                                [
                                   'column' => 'Bucket #9',
                                   'rule' => 'AND',
                                   'equal' => '>',
                                   'values' => 1000.00,
                                ],
                                [
                                   'column' => 'Bucket #10',
                                   'rule' => 'AND',
                                   'equal' => '>',
                                   'values' => 1000.00,
                                ],
                                [
                                   'column' => 'Bucket #11',
                                   'rule' => 'AND',
                                   'equal' => '>',
                                   'values' => 1000.00,
                                ],
                                [
                                   'column' => 'Bucket #12',
                                   'rule' => 'AND',
                                   'equal' => '>',
                                   'values' => 1000.00,
                                ],
                                [
                                   'column' => 'Bucket #13',
                                   'rule' => 'AND',
                                   'equal' => '>',
                                   'values' => 1000.00,
                                ],
                                [
                                   'column' => 'Bucket #14',
                                   'rule' => 'AND',
                                   'equal' => '>',
                                   'values' => 1000.00,
                                ],
                                [
                                   'column' => 'Bucket #15',
                                   'rule' => 'AND',
                                   'equal' => '>',
                                   'values' => 1000.00,
                                ],
                                [
                                   'column' => 'Bucket #16',
                                   'rule' => 'AND',
                                   'equal' => '>',
                                   'values' => 1000.00,
                                ],
                                [
                                   'column' => 'Bucket #17',
                                   'rule' => 'AND',
                                   'equal' => '>',
                                   'values' => 1000.00,
                                ],
                                [
                                   'column' => 'Bucket #18',
                                   'rule' => 'AND',
                                   'equal' => '>',
                                   'values' => 1000.00,
                                ],
                                [
                                   'column' => 'Bucket #19',
                                   'rule' => 'AND',
                                   'equal' => '>',
                                   'values' => 1000.00,
                                ],
                                [
                                   'column' => 'Bucket #20',
                                   'rule' => 'AND',
                                   'equal' => '>',
                                   'values' => 1000.00,
                                ],
                                [
                                   'column' => 'Bucket #21',
                                   'rule' => 'AND',
                                   'equal' => '>',
                                   'values' => 1000.00,
                                ],
                                [
                                   'column' => 'Bucket #22',
                                   'rule' => 'AND',
                                   'equal' => '>',
                                   'values' => 1000.00,
                                ],
                                [
                                   'column' => 'Bucket #23',
                                   'rule' => 'AND',
                                   'equal' => '>',
                                   'values' => 1000.00,
                                ],
                                [
                                   'column' => 'Bucket #24',
                                   'rule' => 'AND',
                                   'equal' => '>',
                                   'values' => 1000.00,
                                ],
                            ],
                        ],
                    ]
                ],
            ],
        ];
        $this->workflowTemplates_company_47 = [
            [
                'state' => 1,
                'code' => 439, // Intake NC Workflow
                'report_code' => 15,
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'Type',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ['client'],
                        ],
                        [
                            'column' => 'Labels',
                            'rule' => 'OR',
                            'equal' => 'LIKE',
                            'values' => [
                                "North Carolina",
                            ],
                        ],
                    ]
                ],
            ],
            [
                'state' => 1,
                'code' => 414, // Assessment Workflow
                'report_code' => 15,
                'development_rule_ids' => [294],
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'Type',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ['client'],
                        ],
                        [
                            'column' => 'Labels',
                            'rule' => 'OR',
                            'equal' => 'LIKE',
                            'values' => [
                                "North Carolina",
                            ],
                        ],
                    ]
                ],

            ],
        ];
        $this->workflowTemplates_company_48 = [
            [
                'state' => 1,
                'code' => 776, //Cash followup - Private
                'counter' => 1,
                'report_code' => 22, //Araging
                'business_rules' => [
                   'cron_job_set'=> true,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                           'table' => 'bucket_type',
                           'column' => 'bucket_90',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => [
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
                            ],
                        ],
                        [
                           'table' => 'payer_types',
                           'column' => 'name',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['Private'],
                        ],
                        [
                           'table' => 'color_labels',
                           'column' => 'label',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['Paid not posted'],
                        ],[
                           'table' => '',
                           'column' => 'color_duration',
                           'rule' => 'HAVING',
                           'equal' => '>',
                           'values' => 29,
                        ]
                   ]
                ],
            ],
           [
                'state' => 1,
                'code' => 450, // New Medicaid Admission
                'report_code' => 22,
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                           'column' => 'Payer Type',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['Medicaid'],
                        ],
                        [
                           'column' => 'Payer Desc',
                           'rule' => 'AND',
                           'equal' => '!=',
                           'values' => [
                               'Medicaid Co-Insurance B',
                               'Medicaid Co-Insurance B',
                               'Medicaid Co-Insurance Outpatient B',
                               'Medicaid DT-BDC',
                               'Medicaid Pending- IA',
                               'Medicaid Pending-OH'
                           ],
                        ],
                        [
                            'rule' => 'AND',
                            'conditions' => [
                                [
                                    'column' => 'Current',
                                    'rule' => 'AND',
                                    'equal' => '>',
                                    'values' => 0,
                                ],
                                [
                                    'column' => '30',
                                    'rule' => 'AND',
                                    'equal' => '==',
                                    'values' => 0,
                                ],
                                [
                                    'column' => '60',
                                    'rule' => 'AND',
                                    'equal' => '==',
                                    'values' => 0,
                                ],
                                [
                                    'column' => '90',
                                    'rule' => 'AND',
                                    'equal' => '==',
                                    'values' => 0,
                                ],
                                [
                                   'column' => '120',
                                   'rule' => 'AND',
                                   'equal' => '==',
                                   'values' => 0,
                                ],
                                [
                                   'column' => '150',
                                   'rule' => 'AND',
                                   'equal' => '==',
                                   'values' => 0,
                                ],
                                [
                                   'column' => '180',
                                   'rule' => 'AND',
                                   'equal' => '==',
                                   'values' => 0,
                                ],
                                [
                                   'column' => '210',
                                   'rule' => 'AND',
                                   'equal' => '==',
                                   'values' => 0,
                                ],
                                [
                                   'column' => 'Bucket #9',
                                   'rule' => 'AND',
                                   'equal' => '==',
                                   'values' => 0,
                                ],
                                [
                                   'column' => 'Bucket #10',
                                   'rule' => 'AND',
                                   'equal' => '==',
                                   'values' => 0,
                                ],
                                [
                                   'column' => 'Bucket #11',
                                   'rule' => 'AND',
                                   'equal' => '==',
                                   'values' => 0,
                                ],
                                [
                                   'column' => 'Bucket #12',
                                   'rule' => 'AND',
                                   'equal' => '==',
                                   'values' => 0,
                                ],
                                [
                                   'column' => 'Bucket #13',
                                   'rule' => 'AND',
                                   'equal' => '==',
                                   'values' => 0,
                                ],
                                [
                                   'column' => 'Bucket #14',
                                   'rule' => 'AND',
                                   'equal' => '==',
                                   'values' => 0,
                                ],
                                [
                                   'column' => 'Bucket #15',
                                   'rule' => 'AND',
                                   'equal' => '==',
                                   'values' => 0,
                                ],
                                [
                                   'column' => 'Bucket #16',
                                   'rule' => 'AND',
                                   'equal' => '==',
                                   'values' => 0,
                                ],
                                [
                                   'column' => 'Bucket #17',
                                   'rule' => 'AND',
                                   'equal' => '==',
                                   'values' => 0,
                                ],
                                [
                                   'column' => 'Bucket #18',
                                   'rule' => 'AND',
                                   'equal' => '==',
                                   'values' => 0,
                                ],
                                [
                                   'column' => 'Bucket #19',
                                   'rule' => 'AND',
                                   'equal' => '==',
                                   'values' => 0,
                                ],
                                [
                                   'column' => 'Bucket #20',
                                   'rule' => 'AND',
                                   'equal' => '==',
                                   'values' => 0,
                                ],
                                [
                                   'column' => 'Bucket #21',
                                   'rule' => 'AND',
                                   'equal' => '==',
                                   'values' => 0,
                                ],
                                [
                                   'column' => 'Bucket #22',
                                   'rule' => 'AND',
                                   'equal' => '==',
                                   'values' => 0,
                                ],
                                [
                                   'column' => 'Bucket #23',
                                   'rule' => 'AND',
                                   'equal' => '==',
                                   'values' => 0,
                                ],
                                [
                                   'column' => 'Bucket #24',
                                   'rule' => 'AND',
                                   'equal' => '==',
                                   'values' => 0,
                                ],
                        ],

                    ]
                ],
            ],
        ], [
                'state' => 1,
                'code' => 453, //Follow up (Medicaid)
                'report_code' => 22, //ARAgingReport
                'business_rules' => [
                   'rule' => 'AND',
                   'conditions' => [
                        [
                           'column' => 'Payer Type',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['Medicaid'],
                        ],
                        [
                           'column' => 'Payer Desc',
                           'rule' => 'AND',

                           'equal' => '! LIKE',
                           'values' => ["Hospice"],
                        ],
                        [
                           'column' => 'Payer Desc',
                           'rule' => 'AND',
                           'equal' => '!=',
                           'values' => [
                               'Managed Care Coinsurance from Medicaid',
                               'Medicaid Co-Insurance A',
                               'Medicaid Co-Insurance A QMB',
                               'Medicaid Co-Insurance B',
                               'Medicaid Co-Insurance Outpatient B',
                               'Medicaid Pending',
                               'Medicaid Pending- IA',
                               'Medicaid Pending-OH',
                               'Medicaid IL- Admit Needed',
                           ],
                       ],
                       [
                           'rule' => 'AND',
                           'conditions' => [
                               [
                                   'column' => '90',
                                   'rule' => 'AND',
                                   'equal' => '>',
                                   'values' => 01.25
                               ],
                           ],
                       ],
                   ]
                ],
        ],
        [
                'state' => 1,
                'code' => 855, //Cash followup - Medicare
                'counter' => 1,
                'report_code' => 22, //Araging
                'business_rules' => [
                   'cron_job_set'=> true,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                           'table' => 'bucket_type',
                           'column' => 'bucket_90',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => [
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
                            ],
                        ],
                        [
                           'table' => 'payer_types',
                           'column' => 'name',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['Medicare A', 'Medicare B'],
                        ],
                        [
                           'table' => 'color_labels',
                           'column' => 'label',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['Paid not posted'],
                        ],[
                           'table' => '',
                           'column' => 'color_duration',
                           'rule' => 'HAVING',
                           'equal' => '>',
                           'values' => 29,
                        ]
                   ]
                ],
            ],
         [
                'state' => 1,
                'code' => 452, //Follow up (Medicare)
                'counter' =>2,
                'report_code' => 22, //ARAgingReport
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                           'column' => 'Payer Type',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['Medicare A', 'Medicare B'],
                        ],
                        [
                           'rule' => 'AND',
                           'conditions' => [
                               [
                                   'column' => '60',
                                   'rule' => 'AND',
                                   'equal' => '>',
                                   'values' => 01.25
                               ],
                           ],
                        ],
                    ]
                ],
            ],[
                'state' => 1,
                'code' => 454, //Follow up (Private)
                'report_code' => 22, //ARAgingReport
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'rule' => 'OR',
                            'conditions' => [
                        [
                            'rule' => 'AND',
                            'conditions' => [
                                [
                                   'column' => 'Payer Type',
                                   'rule' => 'OR',
                                   'equal' => '=',
                                   'values' => ['Private'],
                                ],
                                [
                                   'column' => 'Payer Desc',
                                   'rule' => 'AND',
                                   'equal' => '!=',
                                   'values' => [
                                       "Medicaid Pending",
                                   ],
                                ],
                                ]
                        ],
                        ],
                        ],
                        [
                       'rule' => 'OR',
                       'conditions' => [
                           [
                               'column' => '30',
                               'rule' => 'AND',
                               'equal' => '>',
                               'values' => 0,
                           ],
                       ],
                    ],
                 ]
            ],
        ],[
                'state' => 1,
                'code' => 455, //Follow up (Managed Care)
                'report_code' => 22, //ARAgingReport
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                           'column' => 'Payer Type',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['Managed Care', 'Other'],
                        ],
                        [
                           'rule' => 'AND',
                           'conditions' => [
                               [
                                   'column' => '120',
                                   'rule' => 'AND',
                                   'equal' => '>',
                                   'values' => 01.25
                               ],
                           ],
                        ],
                    ]
                ],
            ],[
                'state' => 1,
                'code' => 459, // Allure Bi-Weekly Reminders
                'report_code' => 10,
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],[
                'state' => 1,
                'code' => 461, // Weekly Medi Files
                'report_code' => 10,
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],[
                'state' => 1,
                'code' => 462, // Monthly Resident Roster
                'report_code' => 10,
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],
            [
                'state' => 1,
                'code' => 463, // Monthly MVP Report
                'report_code' => 10,
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],
            [
                'state' => 1,
                'code' => 856, //Cash followup - Medicaid
                'counter' => 1,
                'report_code' => 22, //Araging
                'business_rules' => [
                   'cron_job_set'=> true,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                           'table' => 'bucket_type',
                           'column' => 'bucket_90',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => [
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
                            ],
                        ],
                        [
                           'table' => 'payer_types',
                           'column' => 'name',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['Medicaid'],
                        ],
                        [
                           'table' => 'color_labels',
                           'column' => 'label',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['Paid not posted'],
                        ],[
                           'table' => '',
                           'column' => 'color_duration',
                           'rule' => 'HAVING',
                           'equal' => '>',
                           'values' => 29,
                        ]
                   ]
                ],
            ],[
            'state' => 1,
            'code' => 464, //Skilled IXA
            'report_code' => 22,
           'business_rules' => [
           'rule' => 'AND',
           'conditions' => [
               [
                   'column' => 'Payer Desc',
                   'rule' => 'OR',
                   'equal' => 'NOT_SAME_RESIDENT',
                   'values' => ["Insurance Co-Insurance A", "Insurance Co-Insurance B"]

               ],
               [
                   'rule' => 'OR',
                   'conditions' => [
                       [
                           'column' => '90',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => '120',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => '150',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => '180',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => '210',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => 'Bucket #9',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => 'Bucket #10',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => 'Bucket #11',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => 'Bucket #12',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => 'Bucket #13',
                           'rule' => 'AND',
                           'equal' => '<>',
                           'values' => 0,
                       ],
                   ]
               ]
           ]
       ],
   ],[
                'state' => 1,
                'code' => 451, //Medicaid Pending
                'report_code' => 22, //ARAgingReport
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                           'column' => 'Payer Desc',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['Medicaid Pending'],
                        ],
                        [
                           'rule' => 'AND',
                           'conditions' => [
                               [
                                   'column' => 'Total',
                                   'rule' => 'AND',
                                   'equal' => '>',
                                   'values' => 0
                               ],
                           ],
                        ],
                    ]
                ],
            ],
            [
                'state' => 1,
                'code' => 460, //Medicare A UBs Not Generated
                'report_code' => 21, //PCC UB Claims Not Generated
                'development_rule_ids' => [299],
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'Payer Type',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ["Medicare"],
                        ],
                        [
                            'column'   => 'Payer',
                            'rule'     => 'AND',
                            'equal'    => '! LIKE',
                            'values'   => ['MCB'],
                        ],
                        [
                            'column'     => 'End date',
                            'rule'       => 'date',
                            'equal'      => '<=',
                            'value_from_function' => true,
                            'value'      => 'lastDayOfLastTwoMonth',
                        ],
                    ]
                ],
            ],
            [
                'state' => 1,
                'code' => 474, //Hospice Follow up
                'report_code' => 22, //ARAgingReport
                'business_rules' => [
                   'rule' => 'AND',
                   'conditions' => [
                        [
                           'column' => 'Payer Type',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['Medicaid'],
                        ],
                        [
                           'column' => 'Payer Desc',
                           'rule' => 'OR',
                           'equal' => 'LIKE',
                           'values' => ["Hospice"],
                        ],
                        [
                           'rule' => 'AND',
                           'conditions' => [
                               [
                                   'column' => '60',
                                   'rule' => 'AND',
                                   'equal' => '>',
                                   'values' => 0.01
                               ],
                           ],
                       ],
                   ]
                ],
            ],[
                'state' => 1,
                'code' => 475, //Private Coinsurance
                'report_code' => 22, //ARAgingReport
                'business_rules' => [
                   'rule' => 'AND',
                   'conditions' => [
                        [
                           'column' => 'Payer Type',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['Private'],
                        ],
                        [
                           'column' => 'Payer Desc',
                           'rule' => 'OR',
                           'equal' => 'LIKE',
                           'values' => ["Coinsurance"],
                        ],
                        [
                           'rule' => 'AND',
                           'conditions' => [
                               [
                                   'column' => '60',
                                   'rule' => 'AND',
                                   'equal' => '>',
                                   'values' => 0.01
                               ],
                           ],
                       ],
                   ]
                ],
            ],
            [
               'state' => 1,
               'code' => 775, //New Medicaid Admission
               'report_code' => 2,
               'counter' => 1,
               'business_rules' => [
                   'rule' => 'AND',
                   'conditions' => [
                       [
                           'column' => 'Action Code',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['AA', 'RA'],
                       ],
                       [
                            'column' => 'Effective Date',
                            'rule' => 'date',
                            'equal' => '>',
                            'value' => '7/1/2024',
                        ]
                   ]
               ],
           ],
           [
               'state' => 1,
               'code' => 1066, //Medicaid Discharge
               'counter' => 2,
               'report_code' => 2,
               'business_rules' => [
                   'rule' => 'AND',
                   'conditions' => [
                       [
                            'column' => 'Facility Code',
                            'rule' => 'AND',
                            'equal' => '!=',
                            'values' => ['CRE01'],
                       ],
                       [
                           'column' => 'Action Code',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['DD', 'DE'],
                       ],
                       [
                            'column' => 'Resident Number',
                            'rule' => 'AND',
                            'equal' => '!=',
                            'values' => ['', 'N'],
                            'by_field' => 'medicaid_id',
                            'table' => 'resident',
                        ],
                        [
                            'column' => 'Resident Number',
                            'rule' => 'AND',
                            'equal' => '!=',
                            'values' => [0],
                            'by_field' => 'medicaid_id',
                            'table' => 'resident',
                        ],
                   ]
               ],
           ],
           [
                'state' => 1,
                'code' => 1071, //Paid Not Posted Overdue
                'counter' => 1,
                'report_code' => 22, //Araging 24
                'business_rules' => [
                   'cron_job_set'=> true,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                           'table' => 'bucket_type',
                           'column' => 'bucket_90',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => [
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
                            ],
                        ],
                        [
                           'table' => 'color_labels',
                           'column' => 'label',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['Paid not posted'],
                        ],[
                           'table' => '',
                           'column' => 'color_duration',
                           'rule' => 'HAVING',
                           'equal' => '>',
                           'values' => 30,
                        ]
                   ]
                ],
            ]

    ];
    $this->workflowTemplates_company_27 = [
        [
                'state' => 1,
                'code' => 506, //360 Bucket Covering a Balance
                'report_code' => 1, //ARAgingReport
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'rule' => 'OR',
                            'conditions' => [
                        [
                            'rule' => 'AND',
                            'conditions' => [
                                [
                                   'column' => 'Bucket #12',
                                   'rule' => 'AND',
                                   'equal' => '<',
                                   'values' => 0.00
                               ],
                                [
                                   'column' => 'Bucket #13',
                                   'rule' => 'AND',
                                   'equal' => '>',
                                   'values' => 0.00
                               ],
                                ]
                        ],
                        [
                            'rule' => 'AND',
                            'conditions' => [
                                [
                                   'column' => 'Bucket #12',
                                   'rule' => 'AND',
                                   'equal' => '>',
                                   'values' => 0.00
                               ],
                                [
                                   'column' => 'Bucket #13',
                                   'rule' => 'AND',
                                   'equal' => '<',
                                   'values' => 0.00
                               ],
                                ]
                        ],
                        ],
                        ],
                        [
                       'rule' => 'AND',
                       'conditions' => [
                           [
                            'column'     => '',
                            'rule'       => 'currentDay',
                            'equal'      => '=',
                            'value'      => 25,
                        ],[
                            'column'     => [32,33],
                            'rule'       => 'sum',
                            'equal'      => '<',
                            'value'      => 0.00,
                        ],
                       ],
                    ],
                 ]
            ],
        ],
        [
                'state' => 1,
                'counter' =>1,
                'code' => 507, // Medicaid Bad Debt
                'report_code' => 1,
                'development_rule_ids' => [158],
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'Payer Desc',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => [
                                'Aetna',
                            ],
                        ],
                        [
                            'column' => '90',
                            'rule' => 'AND',
                            'equal' => '>',
                            'values' => 500,
                        ],
                    ]
                ],
            ],
            [
                'state' => 1,
                'code' => 588, //Non Billed - Medicaid (No color)
                'counter' => 1,
                'report_code' => 22, //ARAgingReport
                'business_rules' => [
                   'cron_job_set'=> true,
                   'daily' => false,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                           'table' => 'bucket_type',
                           'column' => 'bucket_90',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => [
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
                            ],
                        ],
                        [
                           'table' => 'payer_types',
                           'column' => 'name',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['Medicaid'],
                        ],[
                           'table' => 'payers',
                           'column' => 'desc',
                           'rule' => 'OR',
                           'equal' => '!LIKE',
                           'values' => ['Medicare A Coins from Medicaid'],
                        ],
                        [
                           'table' => 'color_labels',
                           'column' => 'label',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['NULL'],
                        ],
                        [
                               'table' => 'balances',
                               'column' => 'Any',
                               'rule' => 'AND',
                               'equal' => '>',
                               'values' => 0.0,
                        ],
                   ]
                ],
            ],
            [
                'state' => 1,
                'counter' =>1,
                'code' => 594, //HMO Prep
                'report_code' => 10, //FacilityAddressImport
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],
            [
                'state' => 1,
                'counter' =>1,
                'code' => 601, //Triple Check
                'report_code' => 10, //FacilityAddressImport
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],
            [
                'state' => 1,
                'counter' =>1,
                'code' => 603, //Bank Activity (Cash)
                'report_code' => 10, //FacilityAddressImport
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],
            [
                'state' => 1,
                'counter' =>1,
                'code' => 590, //Private Pay (Statements)
                'report_code' => 10, //FacilityAddressImport
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],
            [
                'state' => 1,
                'counter' =>1,
                'code' => 595, //Census
                'report_code' => 10, //FacilityAddressImport
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],
            [
                'state' => 1,
                'counter' =>1,
                'code' => 596, //Discharges
                'report_code' => 10, //FacilityAddressImport
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],
            [
                'state' => 1,
                'counter' =>1,
                'code' => 598, //Medicaid Payers Billing
                'report_code' => 10, //FacilityAddressImport
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],
            [
                'state' => 1,
                'counter' =>1,
                'code' => 599, //Hospice Payers
                'report_code' => 10, //FacilityAddressImport
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],
            [
                'state' => 1,
                'counter' =>1,
                'code' => 600, //Ancillary Bills
                'report_code' => 10, //FacilityAddressImport
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],
            [
                'state' => 1,
                'counter' =>1,
                'code' => 602, //Medicare and HMO Billing
                'report_code' => 10, //FacilityAddressImport
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],
            [
                'state' => 1,
                'counter' =>1,
                'code' => 591, // Medicaid Bad Debt
                'report_code' => 1,
                'business_rules' => [
                'rule' => 'AND',
                'conditions' => [
                    [
                           'column' => 'Payer Type',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['Medicaid'],
                    ],
                    [
                           'column' => 'Payer Desc',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => [
                               'Medicare A Coins from Medicaid',
                            ],
                    ],
                    [
                   'rule' => 'OR',
                   'conditions' => [
                       [
                           'column' => '30',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],[
                           'column' => '60',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],[
                           'column' => '90',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => '120',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => '150',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => '180',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => '210',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => 'Bucket #9',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => 'Bucket #10',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => 'Bucket #11',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => 'Bucket #12',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => 'Bucket #13',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                   ]
               ]
           ]
       ],
    ],
    [
                'state' => 1,
                'code' => 589, //Non Billed - MCR A (No color)
                'counter' => 2,
                'report_code' => 1, //ARAgingReport
                'business_rules' => [
                   'cron_job_set'=> true,
                   'daily' => false,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                           'table' => 'bucket_type',
                           'column' => 'bucket_90',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => [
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
                            ],
                        ],
                        [
                           'table' => 'payer_types',
                           'column' => 'name',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['Medicare A'],
                        ],
                        [
                           'table' => 'color_labels',
                           'column' => 'label',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['NULL'],
                        ],
                        [
                               'table' => 'balances',
                               'column' => 'Any',
                               'rule' => 'AND',
                               'equal' => '>',
                               'values' => 0.0,
                        ],
                   ]
                ],
            ],
            [
                'state' => 1,
                'code' => 587, //Denied Claims - Red
                'counter' => 1,
                'report_code' => 22, //Araging
                'business_rules' => [
                   'cron_job_set'=> true,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                           'table' => 'bucket_type',
                           'column' => 'bucket_90',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => [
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
                            ],
                        ],
                        [
                           'table' => 'color_labels',
                           'column' => 'label',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['DENIED'],
                        ],[
                           'table' => '',
                           'column' => 'notes_duration',
                           'rule' => 'HAVING',
                           'equal' => '>',
                           'values' => 2,
                        ]
                   ]
                ],
            ],
            [
                'state' => 1,
                'code' => 586, //Billed Claims - Yellow
                'counter' => 1,
                'report_code' => 22, //Araging
                'business_rules' => [
                   'cron_job_set'=> true,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                           'table' => 'bucket_type',
                           'column' => 'bucket_90',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => [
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
                            ],
                        ],
                        [
                           'table' => 'color_labels',
                           'column' => 'label',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['BILLED'],
                        ],[
                           'table' => '',
                           'column' => 'color_duration',
                           'rule' => 'HAVING',
                           'equal' => '>',
                           'values' => 2,
                        ]
                   ]
                ],
            ],
            [
                'state' => 1,
                'code' => 734, //Non Billed - MCR B (No color)
                'counter' => 1,
                'report_code' => 1, //ARAgingReport
                'business_rules' => [
                   'cron_job_set'=> true,
                   'daily' => false,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                           'table' => 'bucket_type',
                           'column' => 'bucket_90',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => [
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
                            ],
                        ],
                        [
                           'table' => 'payer_types',
                           'column' => 'name',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['Medicare B'],
                        ],
                        [
                           'table' => 'color_labels',
                           'column' => 'label',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['NULL'],
                        ],
                        [
                               'table' => 'balances',
                               'column' => 'Any',
                               'rule' => 'AND',
                               'equal' => '>',
                               'values' => 0.0,
                        ],
                   ]
                ],
            ],
            [
            'state' => 1,
            'code' => 698, //Non Billed - HMO (No color)
            'counter' => 1,
            'report_code' => 1, //ARAgingReport
            'business_rules' => [
               'cron_job_set'=> true,
               'daily' => false,
               'rule' => 'AND',
               'conditions' => [
                    [
                       'table' => 'bucket_type',
                       'column' => 'bucket_90',
                       'rule' => 'OR',
                       'equal' => '=',
                       'values' => [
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
                        ],
                    ],
                    [
                       'table' => 'payer_types',
                       'column' => 'name',
                       'rule' => 'OR',
                       'equal' => '=',
                       'values' => ['Managed Care'],
                    ],
                    [
                       'table' => 'color_labels',
                       'column' => 'label',
                       'rule' => 'OR',
                       'equal' => '=',
                       'values' => ['NULL'],
                    ],
                    [
                           'table' => 'balances',
                           'column' => 'Any',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0.0,
                    ],
               ]
            ],
        ],
    ];
    $this->workflowTemplates_company_46 = [
        [
                'state' => 1,
                'code' => 572, //New Medicaid Balance 90+
                'counter' => 2,
                'report_code' => 22, //ARAgingReport
                'business_rules' => [
                   'cron_job_set'=> true,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                           'table' => 'bucket_type',
                           'column' => 'bucket_90',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['bucket_90'],
                        ],[
                           'table' => 'payer_types',
                           'column' => 'name',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['Medicaid'],
                        ],[
                           'table' => 'payers',
                           'column' => 'desc',
                           'rule' => 'OR',
                           'equal' => '!!LIKE',
                           'values' => ['coins', 'Coins', 'coinsurance', 'Coinsurance', 'pending', 'Pending'],
                        ],[
                           'table' => 'bucket_details',
                           'column' => 'color',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['NULL'],
                        ],[
                           'table' => 'color_labels',
                           'column' => 'label',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['NULL'],
                        ],[
                           'table' => '',
                           'column' => 'notes_counts',
                           'rule' => 'HAVING',
                           'equal' => '=',
                           'values' => 0,
                        ],
                        [
                           'table' => 'balances',
                           'column' => 'bucket_90',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0.0,
                        ],
                   ]
                ],
        ],
        [
                'state' => 1,
                'code' => 573, //S Status 90
                'counter' => 1,
                'report_code' => 22, //ARAgingReport
                'business_rules' => [
                   'cron_job_set'=> true,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                           'table' => 'bucket_type',
                           'column' => 'bucket_90',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['bucket_90'],
                        ],[
                           'table' => 'bucket_details',
                           'column' => 'bucket_name_current',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['bucket_120'],
                        ],
                        [
                           'table' => '',
                           'column' => 'color_duration',
                           'rule' => 'HAVING',
                           'equal' => '>',
                           'values' => 14,
                        ],[
                           'table' => 'color_labels',
                           'column' => 'label',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['S status'],
                        ],
                        [
                           'table' => 'balances',
                           'column' => 'bucket_90',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0.0,
                        ],
                   ]
                ],
        ],
        [
                'state' => 1,
                'code' => 574, //S Status 120
                'counter' => 1,
                'report_code' => 22, //ARAgingReport
                'business_rules' => [
                   'cron_job_set'=> true,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                           'table' => 'bucket_type',
                           'column' => 'bucket_120',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['bucket_120'],
                        ],[
                           'table' => 'bucket_details',
                           'column' => 'bucket_name_current',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['bucket_150'],
                        ],
                        [
                           'table' => '',
                           'column' => 'color_duration',
                           'rule' => 'HAVING',
                           'equal' => '>',
                           'values' => 14,
                        ],[
                           'table' => 'color_labels',
                           'column' => 'label',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['S status'],
                        ],
                        [
                           'table' => 'balances',
                           'column' => 'bucket_120',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0.0,
                        ],
                   ]
                ],
            ],
            [
                'state' => 1,
                'code' => 575, //S Status 150
                'counter' => 1,
                'report_code' => 22, //ARAgingReport
                'business_rules' => [
                   'cron_job_set'=> true,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                           'table' => 'bucket_type',
                           'column' => 'bucket_150',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['bucket_150'],
                        ],[
                           'table' => 'bucket_details',
                           'column' => 'bucket_name_current',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['bucket_180'],
                        ],
                        [
                           'table' => '',
                           'column' => 'color_duration',
                           'rule' => 'HAVING',
                           'equal' => '>',
                           'values' => 14,
                        ],[
                           'table' => 'color_labels',
                           'column' => 'label',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['S status'],
                        ],
                        [
                           'table' => 'balances',
                           'column' => 'bucket_150',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0.0,
                        ],
                   ]
                ],
            ],
            [
                'state' => 1,
                'code' => 576, //S Status 180
                'counter' => 1,
                'report_code' => 22, //ARAgingReport
                'business_rules' => [
                   'cron_job_set'=> true,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                           'table' => 'bucket_type',
                           'column' => 'bucket_180',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['bucket_180'],
                        ],[
                           'table' => 'bucket_details',
                           'column' => 'bucket_name_current',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['bucket_210'],
                        ],
                        [
                           'table' => '',
                           'column' => 'color_duration',
                           'rule' => 'HAVING',
                           'equal' => '>',
                           'values' => 14,
                        ],[
                           'table' => 'color_labels',
                           'column' => 'label',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['S status'],
                        ],
                        [
                           'table' => 'balances',
                           'column' => 'bucket_180',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0.0,
                        ],
                   ]
                ],
            ],
            [
                'state' => 1,
                'code' => 577, //S Status 210
                'counter' => 1,
                'report_code' => 22, //ARAgingReport
                'business_rules' => [
                   'cron_job_set'=> true,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                           'table' => 'bucket_type',
                           'column' => 'bucket_210',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['bucket_210'],
                        ],[
                           'table' => 'bucket_details',
                           'column' => 'bucket_name_current',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['bucket_240'],
                        ],
                        [
                           'table' => '',
                           'column' => 'color_duration',
                           'rule' => 'HAVING',
                           'equal' => '>',
                           'values' => 14,
                        ],[
                           'table' => 'color_labels',
                           'column' => 'label',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['S status'],
                        ],
                        [
                           'table' => 'balances',
                           'column' => 'bucket_210',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0.0,
                        ],
                   ]
                ],
            ],
            [
                'state' => 1,
                'code' => 578, //S Status 240
                'counter' => 1,
                'report_code' => 22, //ARAgingReport
                'business_rules' => [
                   'cron_job_set'=> true,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                           'table' => 'bucket_type',
                           'column' => 'bucket_240',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['bucket_240'],
                        ],[
                           'table' => 'bucket_details',
                           'column' => 'bucket_name_current',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['bucket_270'],
                        ],
                        [
                           'table' => '',
                           'column' => 'color_duration',
                           'rule' => 'HAVING',
                           'equal' => '>',
                           'values' => 14,
                        ],[
                           'table' => 'color_labels',
                           'column' => 'label',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['S status'],
                        ],
                        [
                           'table' => 'balances',
                           'column' => 'bucket_240',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0.0,
                        ],
                   ]
                ],
            ],
            [
                'state' => 1,
                'code' => 579, //S Status 270
                'counter' => 1,
                'report_code' => 22, //ARAgingReport
                'business_rules' => [
                   'cron_job_set'=> true,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                           'table' => 'bucket_type',
                           'column' => 'bucket_270',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['bucket_270'],
                        ],[
                           'table' => 'bucket_details',
                           'column' => 'bucket_name_current',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['bucket_300'],
                        ],
                        [
                           'table' => '',
                           'column' => 'color_duration',
                           'rule' => 'HAVING',
                           'equal' => '>',
                           'values' => 14,
                        ],[
                           'table' => 'color_labels',
                           'column' => 'label',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['S status'],
                        ],
                        [
                           'table' => 'balances',
                           'column' => 'bucket_270',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0.0,
                        ],
                   ]
                ],
            ],
            [
                'state' => 1,
                'code' => 580, //S Status 300
                'counter' => 1,
                'report_code' => 22, //ARAgingReport
                'business_rules' => [
                   'cron_job_set'=> true,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                           'table' => 'bucket_type',
                           'column' => 'bucket_300',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['bucket_300'],
                        ],[
                           'table' => 'bucket_details',
                           'column' => 'bucket_name_current',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['bucket_330'],
                        ],
                        [
                           'table' => '',
                           'column' => 'color_duration',
                           'rule' => 'HAVING',
                           'equal' => '>',
                           'values' => 14,
                        ],[
                           'table' => 'color_labels',
                           'column' => 'label',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['S status'],
                        ],
                        [
                           'table' => 'balances',
                           'column' => 'bucket_300',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0.0,
                        ],
                   ]
                ],
            ],
            [
                'state' => 1,
                'code' => 581, //S Status 330
                'counter' => 1,
                'report_code' => 22, //ARAgingReport
                'business_rules' => [
                   'cron_job_set'=> true,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                           'table' => 'bucket_type',
                           'column' => 'bucket_330',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['bucket_330'],
                        ],[
                           'table' => 'bucket_details',
                           'column' => 'bucket_name_current',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['bucket_360'],
                        ],
                        [
                           'table' => '',
                           'column' => 'color_duration',
                           'rule' => 'HAVING',
                           'equal' => '>',
                           'values' => 14,
                        ],[
                           'table' => 'color_labels',
                           'column' => 'label',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['S status'],
                        ],
                        [
                           'table' => 'balances',
                           'column' => 'bucket_330',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0.0,
                        ],
                   ]
                ],
            ],
            [
                'state' => 1,
                'code' => 605, //Appeal reminder
                'counter' => 1,
                'report_code' => 22, //ARAgingReport
                'business_rules' => [
                    'cron_job_set'=> true,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                           'table' => 'bucket_type',
                           'column' => 'bucket_90',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => [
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
                        ],
                        ],[
                           'table' => 'color_labels',
                           'column' => 'label',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['Appealed - Mail', 'Appealed - Electronic'],
                        ],
                        [
                           'table' => '',
                           'column' => 'color_duration',
                           'rule' => 'HAVING',
                           'equal' => '>',
                           'values' => 29,
                        ],
                        [
                           'rule' => 'ORHAVING',
                           'conditions' => [
                            [
                               'table' => '',
                               'column' => 'notes_duration',
                               'rule' => 'HAVING',
                               'equal' => '>',
                               'values' => 29,
                            ],
                            [
                               'table' => '',
                               'column' => 'notes_counts',
                               'rule' => 'HAVING',
                               'equal' => '=',
                               'values' => 0,
                            ],
                        ],
                       ],
                   ]
                ],
            ],
            [
                'state' => 1,
                'code' => 635, //Auth Denial Units Exceeded
                'counter' => 1,
                'report_code' => 22, //Araging
                'business_rules' => [
                   'cron_job_set'=> true,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                           'table' => 'bucket_type',
                           'column' => 'bucket_90',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => [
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
                            ],
                        ],
                        [
                           'table' => 'color_labels',
                           'column' => 'label',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['Denied Units Exceed Auth'],
                        ]
                   ]
                ],
            ],
            [
                'state' => 1,
                'code' => 1001, // Medicaid Pending
                'counter' => 1,
                'report_code' => 30, //ARAging24Report
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'Payer Desc',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ["Medicaid Pending", "Hospice Medicaid Pending"],
                        ]
                    ],
                ],
            ],
        ];
        $this->workflowTemplates_company_43 = [
            [
                'state' => 1,
                'code' => 680, //360 Bucket Covering a Balance
                'counter' => 1,
                'report_code' => 1, //ARAgingReport
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'rule' => 'OR',
                            'conditions' => [
                        [
                            'rule' => 'AND',
                            'conditions' => [
                                [
                                   'column' => 'Bucket #12',
                                   'rule' => 'AND',
                                   'equal' => '<',
                                   'values' => 0.00
                               ],
                                [
                                   'column' => 'Bucket #13',
                                   'rule' => 'AND',
                                   'equal' => '>',
                                   'values' => 0.00
                               ],
                                ]
                        ],
                        [
                            'rule' => 'AND',
                            'conditions' => [
                                [
                                   'column' => 'Bucket #12',
                                   'rule' => 'AND',
                                   'equal' => '>',
                                   'values' => 0.00
                               ],
                                [
                                   'column' => 'Bucket #13',
                                   'rule' => 'AND',
                                   'equal' => '<',
                                   'values' => 0.00
                               ],
                                ]
                        ],
                        ],
                        ],
                        [
                       'rule' => 'AND',
                       'conditions' => [
                           [
                            'column'     => '',
                            'rule'       => 'currentDay',
                            'equal'      => '=',
                            'value'      => 25,
                        ],[
                            'column'     => [32,33],
                            'rule'       => 'sum',
                            'equal'      => '<',
                            'value'      => 0.00,
                        ],
                       ],
                    ],
                 ]
            ],
        ],[
                'state' => 1,
                'code' => 684, //Non Billed - Medicaid (No color)
                'counter' => 1,
                'report_code' => 1, //ARAgingReport
                'business_rules' => [
                   'cron_job_set'=> true,
                   'daily' => false,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                           'table' => 'bucket_type',
                           'column' => 'bucket_90',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => [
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
                            ],
                        ],
                        [
                           'table' => 'payer_types',
                           'column' => 'name',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['Medicaid'],
                        ],[
                           'table' => 'payers',
                           'column' => 'desc',
                           'rule' => 'OR',
                           'equal' => '!LIKE',
                           'values' => ['Medicare A Coins from Medicaid'],
                        ],
                        [
                           'table' => 'color_labels',
                           'column' => 'label',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['NULL'],
                        ],
                        [
                               'table' => 'balances',
                               'column' => 'Any',
                               'rule' => 'AND',
                               'equal' => '>',
                               'values' => 0.0,
                        ],
                   ]
                ],
            ],
            [
                'state' => 1,
                'code' => 685, //Non Billed - Skilled (No color)
                'counter' => 1,
                'report_code' => 1, //ARAgingReport
                'business_rules' => [
                   'cron_job_set'=> true,
                   'daily' => false,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                           'table' => 'bucket_type',
                           'column' => 'bucket_90',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => [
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
                            ],
                        ],
                        [
                           'table' => 'payer_types',
                           'column' => 'name',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['Medicare A'],
                        ],
                        [
                           'table' => 'color_labels',
                           'column' => 'label',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['NULL'],
                        ],
                        [
                               'table' => 'balances',
                               'column' => 'Any',
                               'rule' => 'AND',
                               'equal' => '>',
                               'values' => 0.0,
                        ],
                   ]
                ],
            ],
            [
                'state' => 1,
                'counter' =>1,
                'code' => 694, //Triple Check
                'report_code' => 10, //FacilityAddressImport
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],
            [
                'state' => 1,
                'counter' =>1,
                'code' => 696, //Bank Activity (Cash)
                'report_code' => 10, //FacilityAddressImport
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],
            [
                'state' => 1,
                'counter' =>1,
                'code' => 688, //Private Pay (Statements)
                'report_code' => 10, //FacilityAddressImport
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],
            [
                'state' => 1,
                'counter' =>1,
                'code' => 689, //Census
                'report_code' => 10, //FacilityAddressImport
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],
            [
                'state' => 1,
                'counter' =>1,
                'code' => 690, //Discharges
                'report_code' => 10, //FacilityAddressImport
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],
            [
                'state' => 1,
                'counter' =>1,
                'code' => 691, //Medicaid Payers Billing
                'report_code' => 10, //FacilityAddressImport
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],
            [
                'state' => 1,
                'counter' =>1,
                'code' => 692, //Hospice Payers
                'report_code' => 10, //FacilityAddressImport
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],
            [
                'state' => 1,
                'code' => 737, //Non Billed - MCR B (No color)
                'counter' => 1,
                'report_code' => 1, //ARAgingReport
                'business_rules' => [
                   'cron_job_set'=> true,
                   'daily' => false,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                           'table' => 'bucket_type',
                           'column' => 'bucket_90',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => [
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
                            ],
                        ],
                        [
                           'table' => 'payer_types',
                           'column' => 'name',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['Medicare B'],
                        ],
                        [
                           'table' => 'color_labels',
                           'column' => 'label',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['NULL'],
                        ],
                        [
                               'table' => 'balances',
                               'column' => 'Any',
                               'rule' => 'AND',
                               'equal' => '>',
                               'values' => 0.0,
                        ],
                   ]
                ],
            ],
            [
                'state' => 1,
                'counter' =>1,
                'code' => 693, //Ancillary Bills
                'report_code' => 10, //FacilityAddressImport
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],
            [
                'state' => 1,
                'counter' =>1,
                'code' => 695, //Medicare and HMO Billing
                'report_code' => 10, //FacilityAddressImport
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],
            [
                'state' => 1,
                'counter' =>1,
                'code' => 681, // Medicaid Bad Debt
                'report_code' => 1,
                'business_rules' => [
                'rule' => 'AND',
                'conditions' => [
                    [
                           'column' => 'Payer Type',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['Medicaid'],
                    ],
                    [
                           'column' => 'Payer Desc',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => [
                               'Medicaid Co-Insurance A',
                            ],
                    ],
                    [
                   'rule' => 'OR',
                   'conditions' => [
                       [
                           'column' => '30',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],[
                           'column' => '60',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],[
                           'column' => '90',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => '120',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => '150',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => '180',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => '210',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => 'Bucket #9',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => 'Bucket #10',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => 'Bucket #11',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => 'Bucket #12',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => 'Bucket #13',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                   ]
               ]
           ]
       ],
    ],
            [
                'state' => 1,
                'code' => 683, //Denied Claims - Red
                'counter' => 1,
                'report_code' => 1, //Araging
                'business_rules' => [
                   'cron_job_set'=> true,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                           'table' => 'bucket_type',
                           'column' => 'bucket_90',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => [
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
                            ],
                        ],
                        [
                           'table' => 'color_labels',
                           'column' => 'label',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['DENIED'],
                        ],[
                           'table' => '',
                           'column' => 'notes_duration',
                           'rule' => 'HAVING',
                           'equal' => '>',
                           'values' => 2,
                        ]
                   ]
                ],
            ],
            [
                'state' => 1,
                'code' => 682, //Billed Claims - Yellow
                'counter' => 1,
                'report_code' => 1, //Araging
                'business_rules' => [
                   'cron_job_set'=> true,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                           'table' => 'bucket_type',
                           'column' => 'bucket_90',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => [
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
                            ],
                        ],
                        [
                           'table' => 'color_labels',
                           'column' => 'label',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['BILLED'],
                        ],[
                           'table' => '',
                           'column' => 'color_duration',
                           'rule' => 'HAVING',
                           'equal' => '>',
                           'values' => 2,
                        ]
                   ]
                ],
            ],
            [
            'state' => 1,
            'code' => 702, //Non Billed - HMO (No color)
            'counter' => 1,
            'report_code' => 1, //ARAgingReport
            'business_rules' => [
               'cron_job_set'=> true,
               'daily' => false,
               'rule' => 'AND',
               'conditions' => [
                    [
                       'table' => 'bucket_type',
                       'column' => 'bucket_90',
                       'rule' => 'OR',
                       'equal' => '=',
                       'values' => [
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
                        ],
                    ],
                    [
                       'table' => 'payer_types',
                       'column' => 'name',
                       'rule' => 'OR',
                       'equal' => '=',
                       'values' => ['Managed Care'],
                    ],
                    [
                       'table' => 'color_labels',
                       'column' => 'label',
                       'rule' => 'OR',
                       'equal' => '=',
                       'values' => ['NULL'],
                    ],
                    [
                           'table' => 'balances',
                           'column' => 'Any',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0.0,
                    ],
               ]
            ],
        ],
        ];
        $this->workflowTemplates_company_44 = [
            [
                'state' => 1,
                'code' => 607, //360 Bucket Covering a Balance
                'counter' => 1,
                'report_code' => 1, //ARAgingReport
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'rule' => 'OR',
                            'conditions' => [
                        [
                            'rule' => 'AND',
                            'conditions' => [
                                [
                                   'column' => 'Bucket #12',
                                   'rule' => 'AND',
                                   'equal' => '<',
                                   'values' => 0.00
                               ],
                                [
                                   'column' => 'Bucket #13',
                                   'rule' => 'AND',
                                   'equal' => '>',
                                   'values' => 0.00
                               ],
                                ]
                        ],
                        [
                            'rule' => 'AND',
                            'conditions' => [
                                [
                                   'column' => 'Bucket #12',
                                   'rule' => 'AND',
                                   'equal' => '>',
                                   'values' => 0.00
                               ],
                                [
                                   'column' => 'Bucket #13',
                                   'rule' => 'AND',
                                   'equal' => '<',
                                   'values' => 0.00
                               ],
                                ]
                        ],
                        ],
                        ],
                        [
                       'rule' => 'AND',
                       'conditions' => [
                           [
                            'column'     => '',
                            'rule'       => 'currentDay',
                            'equal'      => '=',
                            'value'      => 25,
                        ],[
                            'column'     => [32,33],
                            'rule'       => 'sum',
                            'equal'      => '<',
                            'value'      => 0.00,
                        ],
                       ],
                    ],
                 ]
            ],
        ],[
                'state' => 1,
                'code' => 639, //Non Billed - Medicaid (No color)
                'counter' => 1,
                'report_code' => 22, //ARAgingReport
                'business_rules' => [
                   'cron_job_set'=> true,
                   'daily' => false,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                           'table' => 'bucket_type',
                           'column' => 'bucket_90',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => [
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
                            ],
                        ],
                        [
                           'table' => 'payer_types',
                           'column' => 'name',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['Medicaid'],
                        ],[
                           'table' => 'payers',
                           'column' => 'desc',
                           'rule' => 'OR',
                           'equal' => '!LIKE',
                           'values' => ['Medicare A Coins from Medicaid'],
                        ],
                        [
                           'table' => 'color_labels',
                           'column' => 'label',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['NULL'],
                        ],
                        [
                               'table' => 'balances',
                               'column' => 'Any',
                               'rule' => 'AND',
                               'equal' => '>',
                               'values' => 0.0,
                        ],
                   ]
                ],
            ],
            [
                'state' => 1,
                'counter' =>1,
                'code' => 647, //Triple Check
                'report_code' => 10, //FacilityAddressImport
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],
            [
                'state' => 1,
                'counter' =>1,
                'code' => 649, //Bank Activity (Cash)
                'report_code' => 10, //FacilityAddressImport
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],
            [
                'state' => 1,
                'counter' =>1,
                'code' => 641, //Private Pay (Statements)
                'report_code' => 10, //FacilityAddressImport
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],
            [
                'state' => 1,
                'counter' =>1,
                'code' => 642, //Census
                'report_code' => 10, //FacilityAddressImport
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],
            [
                'state' => 1,
                'counter' =>1,
                'code' => 643, //Discharges
                'report_code' => 10, //FacilityAddressImport
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],
            [
                'state' => 1,
                'counter' =>1,
                'code' => 644, //Medicaid Payers Billing
                'report_code' => 10, //FacilityAddressImport
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],
            [
                'state' => 1,
                'counter' =>1,
                'code' => 645, //Hospice Payers
                'report_code' => 10, //FacilityAddressImport
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],
            [
                'state' => 1,
                'counter' =>1,
                'code' => 646, //Ancillary Bills
                'report_code' => 10, //FacilityAddressImport
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],
            [
                'state' => 1,
                'code' => 738, //Non Billed - MCR B (No color)
                'counter' => 1,
                'report_code' => 1, //ARAgingReport
                'business_rules' => [
                   'cron_job_set'=> true,
                   'daily' => false,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                           'table' => 'bucket_type',
                           'column' => 'bucket_90',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => [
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
                            ],
                        ],
                        [
                           'table' => 'payer_types',
                           'column' => 'name',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['Medicare B'],
                        ],
                        [
                           'table' => 'color_labels',
                           'column' => 'label',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['NULL'],
                        ],
                        [
                               'table' => 'balances',
                               'column' => 'Any',
                               'rule' => 'AND',
                               'equal' => '>',
                               'values' => 0.0,
                        ],
                   ]
                ],
            ],
            [
                'state' => 1,
                'counter' =>1,
                'code' => 648, //Medicare and HMO Billing
                'report_code' => 10, //FacilityAddressImport
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],
            [
                'state' => 1,
                'counter' =>1,
                'code' => 636, // Medicaid Bad Debt
                'report_code' => 1,
                'business_rules' => [
                'rule' => 'AND',
                'conditions' => [
                    [
                           'column' => 'Payer Type',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['Medicaid'],
                    ],
                    [
                           'column' => 'Payer Desc',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => [
                               'Medicare A Coins from Medicaid',
                            ],
                    ],
                    [
                   'rule' => 'OR',
                   'conditions' => [
                       [
                           'column' => '30',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],[
                           'column' => '60',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],[
                           'column' => '90',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => '120',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => '150',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => '180',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => '210',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => 'Bucket #9',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => 'Bucket #10',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => 'Bucket #11',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => 'Bucket #12',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => 'Bucket #13',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                   ]
               ]
           ]
       ],
    ],
    [
                'state' => 1,
                'code' => 640, //Non Billed - MCR A (No color)
                'counter' => 2,
                'report_code' => 1, //ARAgingReport
                'business_rules' => [
                   'cron_job_set'=> true,
                   'daily' => false,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                           'table' => 'bucket_type',
                           'column' => 'bucket_90',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => [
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
                            ],
                        ],
                        [
                           'table' => 'payer_types',
                           'column' => 'name',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['Medicare A'],
                        ],
                        [
                           'table' => 'color_labels',
                           'column' => 'label',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['NULL'],
                        ],
                        [
                               'table' => 'balances',
                               'column' => 'Any',
                               'rule' => 'AND',
                               'equal' => '>',
                               'values' => 0.0,
                        ],
                   ]
                ],
            ],
            [
                'state' => 1,
                'code' => 638, //Denied Claims - Red
                'counter' => 1,
                'report_code' => 22, //Araging
                'business_rules' => [
                   'cron_job_set'=> true,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                           'table' => 'bucket_type',
                           'column' => 'bucket_90',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => [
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
                            ],
                        ],
                        [
                           'table' => 'color_labels',
                           'column' => 'label',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['DENIED'],
                        ],[
                           'table' => '',
                           'column' => 'notes_duration',
                           'rule' => 'HAVING',
                           'equal' => '>',
                           'values' => 2,
                        ]
                   ]
                ],
            ],
            [
                'state' => 1,
                'code' => 637, //Billed Claims - Yellow
                'counter' => 1,
                'report_code' => 22, //Araging
                'business_rules' => [
                   'cron_job_set'=> true,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                           'table' => 'bucket_type',
                           'column' => 'bucket_90',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => [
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
                            ],
                        ],
                        [
                           'table' => 'color_labels',
                           'column' => 'label',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['BILLED'],
                        ],[
                           'table' => '',
                           'column' => 'color_duration',
                           'rule' => 'HAVING',
                           'equal' => '>',
                           'values' => 2,
                        ]
                   ]
                ],
            ],
            [
            'state' => 1,
            'code' => 701, //Non Billed - HMO (No color)
            'counter' => 1,
            'report_code' => 1, //ARAgingReport
            'business_rules' => [
               'cron_job_set'=> true,
               'daily' => false,
               'rule' => 'AND',
               'conditions' => [
                    [
                       'table' => 'bucket_type',
                       'column' => 'bucket_90',
                       'rule' => 'OR',
                       'equal' => '=',
                       'values' => [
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
                        ],
                    ],
                    [
                       'table' => 'payer_types',
                       'column' => 'name',
                       'rule' => 'OR',
                       'equal' => '=',
                       'values' => ['Managed Care'],
                    ],
                    [
                       'table' => 'color_labels',
                       'column' => 'label',
                       'rule' => 'OR',
                       'equal' => '=',
                       'values' => ['NULL'],
                    ],
                    [
                           'table' => 'balances',
                           'column' => 'Any',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0.0,
                    ],
               ]
            ],
        ],
        ];


        $this->workflowTemplates_company_51 = [
            [
                'state' => 1,
                'counter' =>1,
                'code' => 604, //Weekly TX Billing
                'report_code' => 10, //FacilityAddressImport
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],
            [
                'state' => 1,
                'code' => 670, //Non Billed - Skilled (No color)
                'counter' => 1,
                'report_code' => 1, //ARAgingReport
                'business_rules' => [
                   'cron_job_set'=> true,
                   'daily' => false,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                           'table' => 'bucket_type',
                           'column' => 'bucket_90',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => [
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
                            ],
                        ],
                        [
                           'table' => 'payer_types',
                           'column' => 'name',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['Medicare A'],
                        ],
                        [
                           'table' => 'color_labels',
                           'column' => 'label',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['NULL'],
                        ],
                        [
                               'table' => 'balances',
                               'column' => 'Any',
                               'rule' => 'AND',
                               'equal' => '>',
                               'values' => 0.0,
                        ],
                   ]
                ],
            ],
            [
                'state' => 1,
                'code' => 665, //360 Bucket Covering a Balance
                'counter' => 1,
                'report_code' => 1, //ARAgingReport
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'rule' => 'OR',
                            'conditions' => [
                        [
                            'rule' => 'AND',
                            'conditions' => [
                                [
                                   'column' => 'Bucket #12',
                                   'rule' => 'AND',
                                   'equal' => '<',
                                   'values' => 0.00
                               ],
                                [
                                   'column' => 'Bucket #13',
                                   'rule' => 'AND',
                                   'equal' => '>',
                                   'values' => 0.00
                               ],
                                ]
                        ],
                        [
                            'rule' => 'AND',
                            'conditions' => [
                                [
                                   'column' => 'Bucket #12',
                                   'rule' => 'AND',
                                   'equal' => '>',
                                   'values' => 0.00
                               ],
                                [
                                   'column' => 'Bucket #13',
                                   'rule' => 'AND',
                                   'equal' => '<',
                                   'values' => 0.00
                               ],
                                ]
                        ],
                        ],
                        ],
                        [
                       'rule' => 'AND',
                       'conditions' => [
                           [
                            'column'     => '',
                            'rule'       => 'currentDay',
                            'equal'      => '=',
                            'value'      => 25,
                        ],[
                            'column'     => [32,33],
                            'rule'       => 'sum',
                            'equal'      => '<',
                            'value'      => 0.00,
                        ],
                       ],
                    ],
                 ]
            ],
        ],[
                'state' => 1,
                'code' => 669, //Non Billed - Medicaid (No color)
                'counter' => 1,
                'report_code' => 1, //ARAgingReport
                'business_rules' => [
                   'cron_job_set'=> true,
                   'daily' => false,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                           'table' => 'bucket_type',
                           'column' => 'bucket_90',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => [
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
                            ],
                        ],
                        [
                           'table' => 'payer_types',
                           'column' => 'name',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['Medicaid'],
                        ],[
                           'table' => 'payers',
                           'column' => 'desc',
                           'rule' => 'OR',
                           'equal' => '!LIKE',
                           'values' => ['Medicare A Coins from Medicaid'],
                        ],
                        [
                           'table' => 'color_labels',
                           'column' => 'label',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['NULL'],
                        ],
                        [
                               'table' => 'balances',
                               'column' => 'Any',
                               'rule' => 'AND',
                               'equal' => '>',
                               'values' => 0.0,
                        ],
                   ]
                ],
            ],
            [
                'state' => 1,
                'counter' =>1,
                'code' => 677, //Triple Check
                'report_code' => 10, //FacilityAddressImport
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],
            [
                'state' => 1,
                'counter' =>1,
                'code' => 679, //Bank Activity (Cash)
                'report_code' => 10, //FacilityAddressImport
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],
            [
                'state' => 1,
                'code' => 736, //Non Billed - MCR B (No color)
                'counter' => 1,
                'report_code' => 1, //ARAgingReport
                'business_rules' => [
                   'cron_job_set'=> true,
                   'daily' => false,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                           'table' => 'bucket_type',
                           'column' => 'bucket_90',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => [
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
                            ],
                        ],
                        [
                           'table' => 'payer_types',
                           'column' => 'name',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['Medicare B'],
                        ],
                        [
                           'table' => 'color_labels',
                           'column' => 'label',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['NULL'],
                        ],
                        [
                               'table' => 'balances',
                               'column' => 'Any',
                               'rule' => 'AND',
                               'equal' => '>',
                               'values' => 0.0,
                        ],
                   ]
                ],
            ],
            [
                'state' => 1,
                'counter' =>1,
                'code' => 672, //Private Pay (Statements)
                'report_code' => 10, //FacilityAddressImport
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],
            [
                'state' => 1,
                'counter' =>1,
                'code' => 673, //Census
                'report_code' => 10, //FacilityAddressImport
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],
            [
                'state' => 1,
                'counter' =>1,
                'code' => 674, //Discharges
                'report_code' => 10, //FacilityAddressImport
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],
            [
                'state' => 1,
                'counter' =>1,
                'code' => 675, //Hospice Payers
                'report_code' => 10, //FacilityAddressImport
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],
            [
                'state' => 1,
                'counter' =>1,
                'code' => 676, //Ancillary Bills
                'report_code' => 10, //FacilityAddressImport
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],
            [
                'state' => 1,
                'counter' =>1,
                'code' => 678, //Medicare and HMO Billing
                'report_code' => 10, //FacilityAddressImport
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],
            [
                'state' => 1,
                'counter' =>1,
                'code' => 666, // Medicaid Bad Debt
                'report_code' => 1,
                'business_rules' => [
                'rule' => 'AND',
                'conditions' => [
                    [
                           'column' => 'Payer Type',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['Medicaid'],
                    ],
                    [
                           'column' => 'Payer Desc',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => [
                               'MCA Coins Medicaid',
                            ],
                    ],
                    [
                   'rule' => 'OR',
                   'conditions' => [
                       [
                           'column' => '30',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],[
                           'column' => '60',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],[
                           'column' => '90',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => '120',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => '150',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => '180',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => '210',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => 'Bucket #9',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => 'Bucket #10',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => 'Bucket #11',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => 'Bucket #12',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => 'Bucket #13',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                   ]
               ]
           ]
       ],
    ],
            [
                'state' => 1,
                'code' => 668, //Denied Claims - Red
                'counter' => 1,
                'report_code' => 1, //Araging
                'business_rules' => [
                   'cron_job_set'=> true,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                           'table' => 'bucket_type',
                           'column' => 'bucket_90',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => [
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
                            ],
                        ],
                        [
                           'table' => 'color_labels',
                           'column' => 'label',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['DENIED'],
                        ],[
                           'table' => '',
                           'column' => 'notes_duration',
                           'rule' => 'HAVING',
                           'equal' => '>',
                           'values' => 2,
                        ]
                   ]
                ],
            ],
            [
                'state' => 1,
                'code' => 667, //Billed Claims - Yellow
                'counter' => 1,
                'report_code' => 1, //Araging
                'business_rules' => [
                   'cron_job_set'=> true,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                           'table' => 'bucket_type',
                           'column' => 'bucket_90',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => [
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
                            ],
                        ],
                        [
                           'table' => 'color_labels',
                           'column' => 'label',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['BILLED'],
                        ],[
                           'table' => '',
                           'column' => 'color_duration',
                           'rule' => 'HAVING',
                           'equal' => '>',
                           'values' => 2,
                        ]
                   ]
                ],
            ],
            [
            'state' => 1,
            'code' => 700, //Non Billed - HMO (No color)
            'counter' => 1,
            'report_code' => 1, //ARAgingReport
            'business_rules' => [
               'cron_job_set'=> true,
               'daily' => false,
               'rule' => 'AND',
               'conditions' => [
                    [
                       'table' => 'bucket_type',
                       'column' => 'bucket_90',
                       'rule' => 'OR',
                       'equal' => '=',
                       'values' => [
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
                        ],
                    ],
                    [
                       'table' => 'payer_types',
                       'column' => 'name',
                       'rule' => 'OR',
                       'equal' => '=',
                       'values' => ['Managed Care'],
                    ],
                    [
                       'table' => 'color_labels',
                       'column' => 'label',
                       'rule' => 'OR',
                       'equal' => '=',
                       'values' => ['NULL'],
                    ],
                    [
                           'table' => 'balances',
                           'column' => 'Any',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0.0,
                    ],
               ]
            ],
        ],
        ];
        $this->workflowTemplates_company_50 = [
        [
                'state' => 1,
                'code' => 650, //360 Bucket Covering a Balance
                'counter' => 1,
                'report_code' => 1, //ARAgingReport
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'rule' => 'OR',
                            'conditions' => [
                        [
                            'rule' => 'AND',
                            'conditions' => [
                                [
                                   'column' => 'Bucket #12',
                                   'rule' => 'AND',
                                   'equal' => '<',
                                   'values' => 0.00
                               ],
                                [
                                   'column' => 'Bucket #13',
                                   'rule' => 'AND',
                                   'equal' => '>',
                                   'values' => 0.00
                               ],
                                ]
                        ],
                        [
                            'rule' => 'AND',
                            'conditions' => [
                                [
                                   'column' => 'Bucket #12',
                                   'rule' => 'AND',
                                   'equal' => '>',
                                   'values' => 0.00
                               ],
                                [
                                   'column' => 'Bucket #13',
                                   'rule' => 'AND',
                                   'equal' => '<',
                                   'values' => 0.00
                               ],
                                ]
                        ],
                        ],
                        ],
                        [
                       'rule' => 'AND',
                       'conditions' => [
                           [
                            'column'     => '',
                            'rule'       => 'currentDay',
                            'equal'      => '=',
                            'value'      => 25,
                        ],[
                            'column'     => [32,33],
                            'rule'       => 'sum',
                            'equal'      => '<',
                            'value'      => 0.00,
                        ],
                       ],
                    ],
                 ]
            ],
        ],[
                'state' => 1,
                'code' => 654, //Non Billed - Medicaid (No color)
                'counter' => 1,
                'report_code' => 22, //ARAgingReport
                'business_rules' => [
                   'cron_job_set'=> true,
                   'daily' => false,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                           'table' => 'bucket_type',
                           'column' => 'bucket_90',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => [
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
                            ],
                        ],
                        [
                           'table' => 'payer_types',
                           'column' => 'name',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['Medicaid'],
                        ],[
                           'table' => 'payers',
                           'column' => 'desc',
                           'rule' => 'OR',
                           'equal' => '!LIKE',
                           'values' => ['Medicare A Coins from Medicaid'],
                        ],
                        [
                           'table' => 'color_labels',
                           'column' => 'label',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['NULL'],
                        ],
                        [
                               'table' => 'balances',
                               'column' => 'Any',
                               'rule' => 'AND',
                               'equal' => '>',
                               'values' => 0.0,
                        ],
                   ]
                ],
            ],
            [
                'state' => 1,
                'counter' =>1,
                'code' => 662, //Triple Check
                'report_code' => 10, //FacilityAddressImport
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],
            [
                'state' => 1,
                'counter' =>1,
                'code' => 664, //Bank Activity (Cash)
                'report_code' => 10, //FacilityAddressImport
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],
            [
                'state' => 1,
                'code' => 735, //Non Billed - MCR B (No color)
                'counter' => 1,
                'report_code' => 1, //ARAgingReport
                'business_rules' => [
                   'cron_job_set'=> true,
                   'daily' => false,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                           'table' => 'bucket_type',
                           'column' => 'bucket_90',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => [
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
                            ],
                        ],
                        [
                           'table' => 'payer_types',
                           'column' => 'name',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['Medicare B'],
                        ],
                        [
                           'table' => 'color_labels',
                           'column' => 'label',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['NULL'],
                        ],
                        [
                               'table' => 'balances',
                               'column' => 'Any',
                               'rule' => 'AND',
                               'equal' => '>',
                               'values' => 0.0,
                        ],
                   ]
                ],
            ],
            [
                'state' => 1,
                'counter' =>1,
                'code' => 656, //Private Pay (Statements)
                'report_code' => 10, //FacilityAddressImport
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],
            [
                'state' => 1,
                'counter' =>1,
                'code' => 657, //Census
                'report_code' => 10, //FacilityAddressImport
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],
            [
                'state' => 1,
                'counter' =>1,
                'code' => 658, //Discharges
                'report_code' => 10, //FacilityAddressImport
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],
            [
                'state' => 1,
                'counter' =>1,
                'code' => 659, //Medicaid Payers Billing
                'report_code' => 10, //FacilityAddressImport
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],
            [
                'state' => 1,
                'counter' =>1,
                'code' => 660, //Hospice Payers
                'report_code' => 10, //FacilityAddressImport
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],
            [
                'state' => 1,
                'counter' =>1,
                'code' => 661, //Ancillary Bills
                'report_code' => 10, //FacilityAddressImport
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],
            [
                'state' => 1,
                'counter' =>1,
                'code' => 663, //Medicare and HMO Billing
                'report_code' => 10, //FacilityAddressImport
                'business_rules' => [
                    'cron_job_set' => true
                ],
            ],
            [
                'state' => 1,
                'counter' =>1,
                'code' => 651, // Medicaid Bad Debt
                'report_code' => 1,
                'business_rules' => [
                'rule' => 'AND',
                'conditions' => [
                    [
                           'column' => 'Payer Type',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['Medicaid'],
                    ],
                    [
                           'column' => 'Payer Desc',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => [
                               'Med A Coins: Medicaid',
                            ],
                    ],
                    [
                   'rule' => 'OR',
                   'conditions' => [
                       [
                           'column' => '30',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],[
                           'column' => '60',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],[
                           'column' => '90',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => '120',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => '150',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => '180',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => '210',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => 'Bucket #9',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => 'Bucket #10',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => 'Bucket #11',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => 'Bucket #12',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                       [
                           'column' => 'Bucket #13',
                           'rule' => 'AND',
                           'equal' => '>',
                           'values' => 0,
                       ],
                   ]
               ]
           ]
       ],
    ],
    [
                'state' => 1,
                'code' => 655, //Non Billed - MCR A (No color)
                'counter' => 2,
                'report_code' => 1, //ARAgingReport
                'business_rules' => [
                   'cron_job_set'=> true,
                   'daily' => false,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                           'table' => 'bucket_type',
                           'column' => 'bucket_90',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => [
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
                            ],
                        ],
                        [
                           'table' => 'payer_types',
                           'column' => 'name',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['Medicare A'],
                        ],
                        [
                           'table' => 'color_labels',
                           'column' => 'label',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['NULL'],
                        ],
                        [
                               'table' => 'balances',
                               'column' => 'Any',
                               'rule' => 'AND',
                               'equal' => '>',
                               'values' => 0.0,
                        ],
                   ]
                ],
            ],
            [
                'state' => 1,
                'code' => 653, //Denied Claims - Red
                'counter' => 1,
                'report_code' => 22, //Araging
                'business_rules' => [
                   'cron_job_set'=> true,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                           'table' => 'bucket_type',
                           'column' => 'bucket_90',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => [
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
                            ],
                        ],
                        [
                           'table' => 'color_labels',
                           'column' => 'label',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['DENIED'],
                        ],[
                           'table' => '',
                           'column' => 'notes_duration',
                           'rule' => 'HAVING',
                           'equal' => '>',
                           'values' => 2,
                        ]
                   ]
                ],
            ],
            [
                'state' => 1,
                'code' => 652, //Billed Claims - Yellow
                'counter' => 1,
                'report_code' => 22, //Araging
                'business_rules' => [
                   'cron_job_set'=> true,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                           'table' => 'bucket_type',
                           'column' => 'bucket_90',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => [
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
                            ],
                        ],
                        [
                           'table' => 'color_labels',
                           'column' => 'label',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['BILLED'],
                        ],[
                           'table' => '',
                           'column' => 'color_duration',
                           'rule' => 'HAVING',
                           'equal' => '>',
                           'values' => 2,
                        ]
                   ]
                ],
            ],
            [
            'state' => 1,
            'code' => 699, //Non Billed - HMO (No color)
            'counter' => 1,
            'report_code' => 1, //ARAgingReport
            'business_rules' => [
               'cron_job_set'=> true,
               'daily' => false,
               'rule' => 'AND',
               'conditions' => [
                        [
                           'table' => 'bucket_type',
                           'column' => 'bucket_90',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => [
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
                            ],
                        ],
                        [
                           'table' => 'payer_types',
                           'column' => 'name',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['Managed Care'],
                        ],
                        [
                           'table' => 'color_labels',
                           'column' => 'label',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['NULL'],
                        ],
                        [
                               'table' => 'balances',
                               'column' => 'Any',
                               'rule' => 'AND',
                               'equal' => '>',
                               'values' => 0.0,
                        ],
                    ]
                ],
            ]
          ];
          $this->workflowTemplates_company_52 = [
            [
                'state' => 1,
                'code' => 871, //Medicare bucket
                'counter' => 1,
                'report_code' => 12, //Araging
                'business_rules' => [
                   'cron_job_set'=> true,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                           'table' => 'bucket_type',
                           'column' => 'bucket_90',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => [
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
                            ],
                        ],
                        [
                           'table' => 'balances',
                           'column' => 'Any',
                           'rule' => 'AND',
                           'equal' => '!=',
                           'values' => 0.0,
                        ],[
                           'table' => 'payers',
                           'column' => 'desc',
                           'rule' => 'OR',
                           'equal' => 'LIKE!!',
                           'values' => ['Medicare'],
                        ],
                        [
                           'table' => '',
                           'column' => 'notes_counts',
                           'rule' => 'HAVING',
                           'equal' => '=',
                           'values' => 0,
                        ],
                   ]
                ],
            ],
            [
                'state' => 1,
                'code' => 804, //Medicare followup
                'counter' => 1,
                'report_code' => 12, //Araging
                'business_rules' => [
                   'cron_job_set'=> true,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                           'table' => 'bucket_type',
                           'column' => 'bucket_90',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => [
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
                            ],
                        ],
                        [
                           'table' => 'workflows',
                           'column' => 'name',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ["Medicare Bucket"],
                        ],[
                           'table' => '',
                           'column' => 'notes_counts',
                           'rule' => 'HAVING',
                           'equal' => '=',
                           'values' => 0,
                        ],
                    [
                           'table' => '',
                           'column' => 'bucket_duration',
                           'rule' => 'HAVING',
                           'equal' => '>',
                           'values' => 7,
                        ],
                   ]
                ],
            ],
            [
                'state' => 1,
                'code' => 805, //Coinsurance
                'counter' => 1,
                'report_code' => 12,
                'business_rules' => [
                    'cron_job_set'=> true,
                    'rule' => 'AND',
                    'conditions' => [
                            [
                               'table' => 'bucket_type',
                               'column' => 'bucket_90',
                               'rule' => 'OR',
                               'equal' => '=',
                               'values' => [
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
                            ]
                            ],
                            [
                               'table' => 'payers',
                               'column' => 'desc',
                               'rule' => 'OR',
                               'equal' => 'LIKE!!',
                               'values' => ["(IC)"],
                            ],
                            [
                               'table' => 'balances',
                               'column' => 'Any',
                               'rule' => 'AND',
                               'equal' => '!=',
                               'values' => 0.0,
                            ],
                        ]
                    ],
                ],
                [
                'state' => 1,
                'code' => 1068, //Coinsurance Part B
                'counter' => 2,
                'report_code' => 12,
                'business_rules' => [
                    'cron_job_set'=> true,
                    'rule' => 'AND',
                    'conditions' => [
                            [
                               'table' => 'bucket_type',
                               'column' => 'bucket_90',
                               'rule' => 'OR',
                               'equal' => '=',
                               'values' => [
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
                                ]
                            ],
                            [
                               'table' => 'payers',
                               'column' => 'desc',
                               'rule' => 'OR',
                               'equal' => 'LIKE!!',
                               'values' => ["(AC)"],
                            ],
                            [
                               'table' => 'balances',
                               'column' => 'Any',
                               'rule' => 'AND',
                               'equal' => '!=',
                               'values' => 0.0,
                            ],
                        ]
                    ],
                ],
            ];
          $this->workflowTemplates_company_58 = [
                [
                    'state' => 1,
                    'counter' => 1,
                    'code' => 838, //Month End Billing
                    'report_code' => 10, //FacilityAddressImport
                    'business_rules' => [
                        'cron_job_set' => true
                    ],
                ]
            ];
            $this->workflowTemplates_company_57 = [
                [
                    'state' => 1,
                    'counter' => 1,
                    'code' => 829, //Month End Billing
                    'report_code' => 10, //FacilityAddressImport
                    'business_rules' => [
                        'cron_job_set' => true
                    ],
                ]
            ];
            $this->workflowTemplates_company_60 = [
                [
                    'state' => 1,
                    'counter' => 1,
                    'code' => 836, //Month End Billing
                    'report_code' => 10, //FacilityAddressImport
                    'business_rules' => [
                        'cron_job_set' => true
                    ],
                ],
                [
                'state' => 1,
                'code' => 964, //Bucket Amount Increase
                'counter' => 1,
                'report_code' => 22, //Araging
                'business_rules' => [
                   'cron_job_set'=> true,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                           'table' => 'bucket_type',
                           'column' => 'bucket_90',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => [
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
                            ],
                        ],
                        [
                           'table' => 'color_labels',
                           'column' => 'label',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['1156 Issue', 'Write Off', 'Auditing Department'],
                        ],[
                           'table' => '',
                           'column' => 'amount_difference',
                           'rule' => 'HAVING',
                           'equal' => '>',
                           'values' => 0.01,
                        ]
                   ]
                ],
            ]
            ];
            $this->workflowTemplates_company_59 = [
                [
                    'state' => 1,
                    'counter' => 1,
                    'code' => 834, //Month End Billing
                    'report_code' => 10, //FacilityAddressImport
                    'business_rules' => [
                        'cron_job_set' => true
                    ],
                ],
                [
                   'state' => 1,
                   'code' => 1049, //Admissions Log
                   'report_code' => 2,
                   'counter' => 1,
                   'business_rules' => [
                       'rule' => 'AND',
                       'conditions' => [
                           [
                               'column' => 'Facility Name',
                               'rule' => 'OR',
                               'equal' => '=',
                               'values' => ['Arc at El Paso', 'Arc at Chillicothe', 'Arcadia Care Morton'],
                           ],
                           [
                               'column' => 'Action Code',
                               'rule' => 'OR',
                               'equal' => '=',
                               'values' => ['AA'],
                           ],
                           [
                                'column' => 'Effective Date',
                                'rule' => 'date',
                                'equal' => '>',
                                'value' => '6/16/2025',
                            ]
                       ]
                   ],
                ]
            ];
            $this->workflowTemplates_company_61 = [
            [
                'state' => 1,
                'code' => 906, //Collections 90 Day
                'counter' => 1,
                'report_code' => 22, //Araging
                'business_rules' => [
                   'cron_job_set'=> true,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                            'table' => 'bucket_type',
                            'column' => 'bucket_90',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ['bucket_90'],
                        ],
                        [
                            'table' => 'payers',
                            'column' => 'desc',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ["Private Pay", "Patient Liability"],
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_90',
                            'rule' => 'AND',
                            'equal' => '>',
                            'values' => 5,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_120',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_150',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_180',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_210',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_240',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_270',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_300',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_330',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_360',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_390',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_420',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_450',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_480',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_510',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_540',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_570',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_600',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_630',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_660',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_690',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                   ]
                ],
            ],
            [
                'state' => 1,
                'code' => 905, //Collections 60 Day
                'counter' => 1,
                'report_code' => 22, //Araging
                'business_rules' => [
                   'cron_job_set'=> true,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                            'table' => 'bucket_type',
                            'column' => 'bucket_60',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ['bucket_60'],
                        ],
                        [
                            'table' => 'payers',
                            'column' => 'desc',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ["Private Pay", "Patient Liability"],
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_60',
                            'rule' => 'AND',
                            'equal' => '>',
                            'values' => 5,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_90',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_120',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_150',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_180',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_210',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_240',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_270',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_300',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_330',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_360',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_390',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_420',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_450',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_480',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_510',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_540',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_570',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_600',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_630',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_660',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_690',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                   ]
                ],
            ],
            [
                'state' => 1,
                'code' => 904, //Collections 30 Day
                'counter' => 1,
                'report_code' => 22, //Araging
                'business_rules' => [
                   'cron_job_set'=> true,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                            'table' => 'bucket_type',
                            'column' => 'bucket_30',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ['bucket_30'],
                        ],
                        [
                            'table' => 'payers',
                            'column' => 'desc',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ["Private Pay", "Patient Liability"],
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_30',
                            'rule' => 'AND',
                            'equal' => '>',
                            'values' => 5,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_60',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_90',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_120',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_150',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_180',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_210',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_240',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_270',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_300',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_330',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_360',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_390',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_420',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_450',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_480',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_510',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_540',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_570',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_600',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_630',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_660',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_690',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                   ]
                ],
            ],[
                'state' => 1,
                'code' => 907, //Collections 120 Day
                'counter' => 1,
                'report_code' => 22, //Araging
                'business_rules' => [
                   'cron_job_set'=> true,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                            'table' => 'bucket_type',
                            'column' => 'bucket_120',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ['bucket_120'],
                        ],
                        [
                            'table' => 'payers',
                            'column' => 'desc',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ["Private Pay", "Patient Liability"],
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_120',
                            'rule' => 'AND',
                            'equal' => '>',
                            'values' => 5,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_150',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_180',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_210',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_240',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_270',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_300',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_330',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_360',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_390',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_420',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_450',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_480',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_510',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_540',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_570',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_600',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_630',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_660',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_690',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                   ]
                ],
            ],[
                'state' => 1,
                'code' => 927, //Collections 150 Day
                'counter' => 1,
                'report_code' => 22, //Araging
                'business_rules' => [
                   'cron_job_set'=> true,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                            'table' => 'bucket_type',
                            'column' => 'bucket_150',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ['bucket_150'],
                        ],
                        [
                            'table' => 'payers',
                            'column' => 'desc',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ["Private Pay", "Patient Liability"],
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_150',
                            'rule' => 'AND',
                            'equal' => '>',
                            'values' => 5,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_180',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_210',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_240',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_270',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_300',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_330',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_360',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_390',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_420',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_450',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_480',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_510',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_540',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_570',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_600',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_630',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_660',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_690',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                   ]
                ],
            ],[
                'state' => 1,
                'code' => 928, //Collections 180 Day
                'counter' => 1,
                'report_code' => 22, //Araging
                'business_rules' => [
                   'cron_job_set'=> true,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                            'table' => 'bucket_type',
                            'column' => 'bucket_180',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ['bucket_180'],
                        ],
                        [
                            'table' => 'payers',
                            'column' => 'desc',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ["Private Pay", "Patient Liability"],
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_180',
                            'rule' => 'AND',
                            'equal' => '>',
                            'values' => 5,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_210',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_240',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_270',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_300',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_330',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_360',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_390',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_420',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_450',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_480',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_510',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_540',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_570',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_600',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_630',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_660',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_690',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                   ]
                ],
            ],[
                'state' => 1,
                'code' => 929, //Collections 210 Day
                'counter' => 1,
                'report_code' => 22, //Araging
                'business_rules' => [
                   'cron_job_set'=> true,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                            'table' => 'bucket_type',
                            'column' => 'bucket_210',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ['bucket_210'],
                        ],
                        [
                            'table' => 'payers',
                            'column' => 'desc',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ["Private Pay", "Patient Liability"],
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_210',
                            'rule' => 'AND',
                            'equal' => '>',
                            'values' => 5,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_240',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_270',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_300',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_330',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_360',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_390',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_420',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_450',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_480',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_510',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_540',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_570',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_600',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_630',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_660',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_690',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                   ]
                ],
            ],[
                'state' => 1,
                'code' => 930, //Collections 240 Day
                'counter' => 1,
                'report_code' => 22, //Araging
                'business_rules' => [
                   'cron_job_set'=> true,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                            'table' => 'bucket_type',
                            'column' => 'bucket_240',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ['bucket_240'],
                        ],
                        [
                            'table' => 'payers',
                            'column' => 'desc',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ["Private Pay", "Patient Liability"],
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_240',
                            'rule' => 'AND',
                            'equal' => '>',
                            'values' => 5,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_270',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_300',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_330',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_360',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_390',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_420',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_450',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_480',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_510',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_540',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_570',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_600',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_630',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_660',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_690',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                   ]
                ],
            ],[
                'state' => 1,
                'code' => 931, //Collections 270 Day
                'counter' => 1,
                'report_code' => 22, //Araging
                'business_rules' => [
                   'cron_job_set'=> true,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                            'table' => 'bucket_type',
                            'column' => 'bucket_270',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ['bucket_270'],
                        ],
                        [
                            'table' => 'payers',
                            'column' => 'desc',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ["Private Pay", "Patient Liability"],
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_270',
                            'rule' => 'AND',
                            'equal' => '>',
                            'values' => 5,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_300',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_330',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_360',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_390',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_420',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_450',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_480',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_510',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_540',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_570',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_600',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_630',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_660',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_690',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                   ]
                ],
            ],[
                'state' => 1,
                'code' => 932, //Collections 300 Day
                'counter' => 1,
                'report_code' => 22, //Araging
                'business_rules' => [
                   'cron_job_set'=> true,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                            'table' => 'bucket_type',
                            'column' => 'bucket_300',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ['bucket_300'],
                        ],
                        [
                            'table' => 'payers',
                            'column' => 'desc',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ["Private Pay", "Patient Liability"],
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_300',
                            'rule' => 'AND',
                            'equal' => '>',
                            'values' => 5,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_330',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_360',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_390',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_420',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_450',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_480',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_510',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_540',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_570',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_600',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_630',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_660',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_690',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                   ]
                ],
            ],[
                'state' => 1,
                'code' => 933, //Collections 330 Day
                'counter' => 1,
                'report_code' => 22, //Araging
                'business_rules' => [
                   'cron_job_set'=> true,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                            'table' => 'bucket_type',
                            'column' => 'bucket_330',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ['bucket_330'],
                        ],
                        [
                            'table' => 'payers',
                            'column' => 'desc',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ["Private Pay", "Patient Liability"],
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_330',
                            'rule' => 'AND',
                            'equal' => '>',
                            'values' => 5,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_360',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_390',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_420',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_450',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_480',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_510',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_540',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_570',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_600',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_630',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_660',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_690',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                   ]
                ],
            ],[
                'state' => 1,
                'code' => 934, //Collections 360 Day
                'counter' => 1,
                'report_code' => 22, //Araging
                'business_rules' => [
                   'cron_job_set'=> true,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                            'table' => 'bucket_type',
                            'column' => 'bucket_360',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ['bucket_360'],
                        ],
                        [
                            'table' => 'payers',
                            'column' => 'desc',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ["Private Pay", "Patient Liability"],
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_360',
                            'rule' => 'AND',
                            'equal' => '>',
                            'values' => 5,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_390',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_420',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_450',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_480',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_510',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_540',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_570',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_600',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_630',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_660',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_690',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                   ]
                ],
            ],[
                'state' => 1,
                'code' => 935, //Collections 390 Day
                'counter' => 1,
                'report_code' => 22, //Araging
                'business_rules' => [
                   'cron_job_set'=> true,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                            'table' => 'bucket_type',
                            'column' => 'bucket_390',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ['bucket_390'],
                        ],
                        [
                            'table' => 'payers',
                            'column' => 'desc',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ["Private Pay", "Patient Liability"],
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_390',
                            'rule' => 'AND',
                            'equal' => '>',
                            'values' => 5,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_420',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_450',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_480',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_510',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_540',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_570',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_600',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_630',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_660',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_690',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                   ]
                ],
            ],[
                'state' => 1,
                'code' => 936, //Collections 420 Day
                'counter' => 1,
                'report_code' => 22, //Araging
                'business_rules' => [
                   'cron_job_set'=> true,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                            'table' => 'bucket_type',
                            'column' => 'bucket_420',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ['bucket_420'],
                        ],
                        [
                            'table' => 'payers',
                            'column' => 'desc',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ["Private Pay", "Patient Liability"],
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_420',
                            'rule' => 'AND',
                            'equal' => '>',
                            'values' => 5,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_450',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_480',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_510',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_540',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_570',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_600',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_630',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_660',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_690',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                   ]
                ],
            ],[
                'state' => 1,
                'code' => 937, //Collections 450 Day
                'counter' => 1,
                'report_code' => 22, //Araging
                'business_rules' => [
                   'cron_job_set'=> true,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                            'table' => 'bucket_type',
                            'column' => 'bucket_450',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ['bucket_450'],
                        ],
                        [
                            'table' => 'payers',
                            'column' => 'desc',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ["Private Pay", "Patient Liability"],
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_450',
                            'rule' => 'AND',
                            'equal' => '>',
                            'values' => 5,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_480',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_510',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_540',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_570',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_600',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_630',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_660',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_690',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                   ]
                ],
            ],[
                'state' => 1,
                'code' => 938, //Collections 480 Day
                'counter' => 1,
                'report_code' => 22, //Araging
                'business_rules' => [
                   'cron_job_set'=> true,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                            'table' => 'bucket_type',
                            'column' => 'bucket_480',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ['bucket_480'],
                        ],
                        [
                            'table' => 'payers',
                            'column' => 'desc',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ["Private Pay", "Patient Liability"],
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_480',
                            'rule' => 'AND',
                            'equal' => '>',
                            'values' => 5,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_510',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_540',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_570',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_600',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_630',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_660',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_690',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                   ]
                ],
            ],[
                'state' => 1,
                'code' => 939, //Collections 510 Day
                'counter' => 1,
                'report_code' => 22, //Araging
                'business_rules' => [
                   'cron_job_set'=> true,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                            'table' => 'bucket_type',
                            'column' => 'bucket_510',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ['bucket_510'],
                        ],
                        [
                            'table' => 'payers',
                            'column' => 'desc',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ["Private Pay", "Patient Liability"],
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_510',
                            'rule' => 'AND',
                            'equal' => '>',
                            'values' => 5,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_540',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_570',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_600',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_630',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_660',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_690',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                   ]
                ],
            ],[
                'state' => 1,
                'code' => 940, //Collections 540 Day
                'counter' => 1,
                'report_code' => 22, //Araging
                'business_rules' => [
                   'cron_job_set'=> true,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                            'table' => 'bucket_type',
                            'column' => 'bucket_540',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ['bucket_540'],
                        ],
                        [
                            'table' => 'payers',
                            'column' => 'desc',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ["Private Pay", "Patient Liability"],
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_540',
                            'rule' => 'AND',
                            'equal' => '>',
                            'values' => 5,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_570',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_600',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_630',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_660',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_690',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                   ]
                ],
            ],[
                'state' => 1,
                'code' => 941, //Collections 570 Day
                'counter' => 1,
                'report_code' => 22, //Araging
                'business_rules' => [
                   'cron_job_set'=> true,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                            'table' => 'bucket_type',
                            'column' => 'bucket_570',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ['bucket_570'],
                        ],
                        [
                            'table' => 'payers',
                            'column' => 'desc',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ["Private Pay", "Patient Liability"],
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_570',
                            'rule' => 'AND',
                            'equal' => '>',
                            'values' => 5,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_600',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_630',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_660',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_690',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                   ]
                ],
            ],[
                'state' => 1,
                'code' => 942, //Collections 600 Day
                'counter' => 1,
                'report_code' => 22, //Araging
                'business_rules' => [
                   'cron_job_set'=> true,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                            'table' => 'bucket_type',
                            'column' => 'bucket_600',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ['bucket_600'],
                        ],
                        [
                            'table' => 'payers',
                            'column' => 'desc',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ["Private Pay", "Patient Liability"],
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_600',
                            'rule' => 'AND',
                            'equal' => '>',
                            'values' => 5,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_630',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_660',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_690',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                   ]
                ],
            ],[
                'state' => 1,
                'code' => 943, //Collections 630 Day
                'counter' => 1,
                'report_code' => 22, //Araging
                'business_rules' => [
                   'cron_job_set'=> true,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                            'table' => 'bucket_type',
                            'column' => 'bucket_630',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ['bucket_630'],
                        ],
                        [
                            'table' => 'payers',
                            'column' => 'desc',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ["Private Pay", "Patient Liability"],
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_630',
                            'rule' => 'AND',
                            'equal' => '>',
                            'values' => 5,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_660',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_690',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                   ]
                ],
            ],[
                'state' => 1,
                'code' => 944, //Collections 660 Day
                'counter' => 1,
                'report_code' => 22, //Araging
                'business_rules' => [
                   'cron_job_set'=> true,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                            'table' => 'bucket_type',
                            'column' => 'bucket_660',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ['bucket_660'],
                        ],
                        [
                            'table' => 'payers',
                            'column' => 'desc',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ["Private Pay", "Patient Liability"],
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_660',
                            'rule' => 'AND',
                            'equal' => '>',
                            'values' => 5,
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_690',
                            'rule' => 'AND',
                            'equal' => '<=',
                            'values' => 0,
                        ],
                   ]
                ],
            ],[
               'state' => 1,
               'code' => 1022, //Status Change from Skilled to MCD Pending FIX
               'report_code' => 2,
               'counter' => 1,
               'business_rules' => [
                   'rule' => 'AND',
                   'conditions' => [
                       [
                           'column' => 'Action Code',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['PC'],
                       ],
                       [
                            'column' => 'Payer',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ['Medicaid Pending SC'],
                        ],
                   ]
               ],
           ],[
                'state' => 1,
                'code' => 945, //Collections 690 Day
                'counter' => 1,
                'report_code' => 22, //Araging
                'business_rules' => [
                   'cron_job_set'=> true,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                            'table' => 'bucket_type',
                            'column' => 'bucket_690',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ['bucket_690'],
                        ],
                        [
                            'table' => 'payers',
                            'column' => 'desc',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ["Private Pay", "Patient Liability"],
                        ],
                        [
                            'table' => 'balances',
                            'column' => 'bucket_690',
                            'rule' => 'AND',
                            'equal' => '>',
                            'values' => 5,
                        ],
                   ]
                ],
            ]
        ];
        $this->workflowTemplates_company_62 = [
                [
                'state' => 1,
                'code' => 956, //Unaddressed Claims
                'counter' => 1,
                'report_code' => 22, //Araging 24
                'business_rules' => [
                   'cron_job_set'=> true,
                   'rule' => 'AND',
                   'conditions' => [
                        [
                           'table' => 'bucket_type',
                           'column' => 'bucket_60',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => [
                            'bucket_60',
                            ],
                        ],
                        [
                           'table' => 'payer_types',
                           'column' => 'name',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['Medicaid'],
                        ],[
                           'table' => 'payers',
                           'column' => 'desc',
                           'rule' => 'OR',
                           'equal' => '!!LIKE',
                           'values' => ['Pending', 'Medicare B coinsurance from Medicaid'],
                        ],
                        [
                           'table' => '',
                           'column' => 'notes_counts',
                           'rule' => 'HAVING',
                           'equal' => '=',
                           'values' => 0,
                        ],
                        [
                               'table' => 'balances',
                               'column' => 'bucket_60',
                               'rule' => 'AND',
                               'equal' => '>',
                               'values' => 10.00,
                        ],
                        [
                           'rule' => 'OR',
                               'conditions' => [
                                   [
                                       'table' => 'color_labels',
                                       'column' => 'label',
                                       'rule' => 'OR',
                                       'equal' => '=',
                                       'values' => ['billed'],
                                    ],
                                    [
                                       'table' => 'color_labels',
                                       'column' => 'label',
                                       'rule' => 'OR',
                                       'equal' => '=',
                                       'values' => ['NULL'],
                                    ],
                               ]
                        ]
                   ]
                ],
            ],
            [
                'state' => 1,
                'code' => 993, //Medicaid Pending
                'counter' => 1,
                'report_code' => 2, //Action Summary
                'business_rules' => [
                   'rule' => 'AND',
                   'conditions' => [
                        [
                           'column' => 'Action Code',
                           'rule' => 'OR',
                           'equal' => '=',
                           'values' => ['AA'],
                        ],
                        [
                            'rule' => 'OR',
                               'conditions' => [
                                   [
                                       'column' => 'Payer',
                                       'rule' => 'AND',
                                       'equal' => '! LIKE',
                                       'values' => ['Medicaid'],
                                    ],
                                    [
                                       'column' => 'Payer',
                                       'rule' => 'OR',
                                       'equal' => '=',
                                       'values' => ['Medicaid Pending', 'Hospice Medicaid Pending'],
                                    ],
                               ]
                        ]
                   ]
                ],
            ],
        ];
    }

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
//        DB::beginTransaction();
//        try {
        $this->authSystem();
        foreach ( $this->{'workflowTemplates_company_'.$this->externalCompanyId} as $workflowTemplateNewData ) {
            $workflowTemplate = $workflowTemplateNewData['code']
            ? WorkflowTemplate::where('code', $workflowTemplateNewData['code'])
            ->where('company_id', $this->company->id)
            ->whereNotNull('awaiting_implementation')->first(): null;
            if($workflowTemplate) {
                $workflowTemplateNewData = $this->prepareNeededTemplateData($workflowTemplate, $workflowTemplateNewData);
                $this->updateWorkflowTemplate($workflowTemplate, $workflowTemplateNewData);
            }
        }
//            DB::commit();
//        } catch (\Throwable $e) {
//            dump($e);
//            DB::rollback();
//        }
    }

    /**
     * @param $template
     * @return mixed
     */
    private function prepareNeededTemplateData($workflowTemplate, $workflowTemplateNewData)
    {
        if($workflowTemplate->awaiting_implementation){
            if(Arr::has($workflowTemplateNewData, 'counter') && $workflowTemplateNewData['counter'] > $workflowTemplate->counter) {
                    $workflowTemplateNewData['current_trigger'] = $workflowTemplate->awaiting_implementation['new_trigger'];
                    $workflowTemplateNewData['awaiting_implementation'] = Null;
                    $workflowTemplateNewData['counter'] = $workflowTemplate->counter +1;
                    $workflowTemplateNewData['workflow_type'] = $workflowTemplateNewData['state'];
                    $workflowTemplateNewData['workflow_selection_type'] = $workflowTemplateNewData['state'];
                }else{
                    $workflowTemplateNewData['business_rules'] = $workflowTemplate->business_rules;
                    $workflowTemplateNewData['state'] = $workflowTemplate->state;
                }
            $workflowTemplateNewData['report_id'] = Arr::has($workflowTemplate->awaiting_implementation,'report_id') ?
                $workflowTemplate->awaiting_implementation['report_id'] : Null;
            $workflowTemplateNewData['development_rule_ids'] = Arr::has($workflowTemplate->awaiting_implementation,'development_rule_ids') ?
                $workflowTemplate->awaiting_implementation['development_rule_ids'] : [];
        }
        if(Arr::has($workflowTemplateNewData, 'report_code')) {
            $report = Report::firstWhere(['code' => $workflowTemplateNewData['report_code']]);
            !$report ? : $workflowTemplateNewData['report_id'] = $report->id;
            unset($workflowTemplateNewData['report_code']);
        }
        unset($workflowTemplateNewData['code']);

        return $workflowTemplateNewData;
    }

    /**
     * @param $template
     * @param $workflowTemplate
     */
    private function updateWorkflowTemplate($workflowTemplate, $workflowTemplateNewData)
    {
        $workflowTemplateOldData = $workflowTemplate->replicate();
        $workflowTemplate->update($workflowTemplateNewData);
        app('App\ARP\ChangeLog\Services\ChangeLogService')->createChangeLog($workflowTemplate, 'update', $workflowTemplateNewData, $workflowTemplateOldData);
    }


    private function getCompany()
    {
        $this->company = Company::where('external_id', $this->externalCompanyId)->get()->first();
        if(!$this->company){
            abort(402, 'Company not found!');
        }
    }

    private function authSystem()
    {
        $systemUser = User::where('first_name', 'System')->where('email', Null)->where('phone', Null)->get()->first();
        Auth::loginUsingId($systemUser->id);
    }
}


//Example business rules
//'business_rules' => [
//    'column' => 'Action Code',
//    'rule' => 'OR',
//    'equal' => '=',
//    'values' => ['AA', 'RA', 'TI'],
//],
//'business_rules' => [
//    'rule' => 'AND',
//    'conditions' => [
//        [
//            'rule' => 'AND',
//            'conditions' => [
//                [
//                    'column' => 'Bucket #13',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//            ],
//        ],
//        [
//            'rule' => 'AND',
//            'conditions' => [
//                [
//                    'column' => 'Current',
//                    'rule' => 'AND',
//                    'equal' => '<=',
//                    'values' => 0,
//                ],
//                [
//                    'column' => '30',
//                    'rule' => 'AND',
//                    'equal' => '<=',
//                    'values' => 0,
//                ],
//                [
//                    'column' => '60',
//                    'rule' => 'AND',
//                    'equal' => '<=',
//                    'values' => 0,
//                ],
//                [
//                    'column' => '90',
//                    'rule' => 'AND',
//                    'equal' => '<=',
//                    'values' => 0,
//                ],
//                [
//                    'column' => '120',
//                    'rule' => 'AND',
//                    'equal' => '<=',
//                    'values' => 0,
//                ],
//                [
//                    'column' => '150',
//                    'rule' => 'AND',
//                    'equal' => '<=',
//                    'values' => 0,
//                ],
//                [
//                    'column' => '180',
//                    'rule' => 'AND',
//                    'equal' => '<=',
//                    'values' => 0,
//                ],
//                [
//                    'column' => '210',
//                    'rule' => 'AND',
//                    'equal' => '<=',
//                    'values' => 0,
//                ],
//                [
//                    'column' => 'Bucket #9',
//                    'rule' => 'AND',
//                    'equal' => '<=',
//                    'values' => 0,
//                ],
//                [
//                    'column' => 'Bucket #10',
//                    'rule' => 'AND',
//                    'equal' => '<=',
//                    'values' => 0,
//                ],
//                [
//                    'column' => 'Bucket #11',
//                    'rule' => 'AND',
//                    'equal' => '<=',
//                    'values' => 0,
//                ],
//                [
//                    'column' => 'Bucket #12',
//                    'rule' => 'AND',
//                    'equal' => '<=',
//                    'values' => 0,
//                ],
//            ]
//        ],
//    ]
//],
//'business_rules' => [
//    'rule' => 'AND',
//    'conditions' => [
//        [
//            'column' => 'Payer Desc',
//            'rule' => 'OR',
//            'equal' => 'LIKE',
//            'values' => [
//                'Therapy',
//                'Managed Care Part B (550)',
//                'MSHO Part B Therapy',
//                'Managed Care Part B 1500 Required',
//            ],
//        ],
//        [
//            'rule' => 'OR',
//            'conditions' => [
//                [
//                    'column' => '60',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => '90',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => '120',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => '150',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => '180',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => '210',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => 'Bucket #9',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => 'Bucket #10',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => 'Bucket #11',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => 'Bucket #12',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => 'Bucket #13',
//                    'rule' => 'AND',
//                    'equal' => '<>',
//                    'values' => 0,
//                ],
//            ],
//        ],
//    ]
//],
//'business_rules' => [],
//'business_rules' => [
//    'rule' => 'AND',
//    'conditions' => [
//        [
//            'rule' => 'OR',
//            'conditions' => [
//                [
//                    'rule' => 'AND',
//                    'conditions' => [
//                        [
//                            'column' => 'Payer Type',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => ['Medicaid'],
//                        ],
//                        [
//                            'column' => 'Payer Desc',
//                            'rule' => 'AND',
//                            'equal' => '!=',
//                            'values' => [
//                                "Wisconsin Medicaid",
//                                "Hospice Wisconsin Medicaid",
//                                "Hospice Minnesota Medicaid (700)",
//                                "Hospice Medicaid Pending-Minnesota (320)",
//                                "Hospice Wisconsin Medicaid Pending",
//                                "Medicaid Minnesota (300)",
//                                "Medicaid Therapy Minnesota (330)",
//                            ],
//                        ],
//                        [
//                            'column' => 'Payer Desc',
//                            'rule' => 'AND',
//                            'equal' => '! LIKE',
//                            'values' => ["coinsurance", "Co-Insurance", "pending"],
//                        ]
//                    ]
//                ],
//                [
//                    'rule' => 'AND',
//                    'conditions' => [
//                        [
//                            'column' => 'Payer Type',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => ['Managed Care'],
//                        ],
//                        [
//                            'column' => 'Payer Desc',
//                            'rule' => 'AND',
//                            'equal' => '!=',
//                            'values' => [
//                                "Wisconsin 30 Day Mandate Ins",
//                            ],
//                        ],
//                    ],
//                ]
//            ],
//        ],
//        [
//            'rule' => 'OR',
//            'conditions' => [
//                [
//                    'column' => 'Current',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => '30',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//            ],
//        ],
//    ]
//],
//'business_rules' => [
//    'rule' => 'OR',
//    'conditions' => [
//        [
//            'column' => 'PT_SOC',
//            'rule' => 'AND',
//            'equal' => '!=',
//            'value' => 'description',
//        ],
//    ],
//],
//'business_rules' => [
//    'rule' => 'AND',
//    'conditions' => [
//        [
//            'column' => 'Action Code',
//            'rule' => 'OR',
//            'equal' => '=',
//            'values' => ['AA', 'RA'],
//        ],
//        [
//            'column' => 'Payer',
//            'rule' => 'AND',
//            'equal' => '!=',
//            'values' => [
//                'Medicare Wisconsin (WI)',
//                'Medicare Minnesota (MN)',
//                'Wisconsin Medicaid',
//                'Medicaid Minnesota (300)',
//                'Private Pay Wisconsin',
//                'Private Pay Minnesota Rugs',
//                'Private Pay',
//                'Private Pay Levels (000)',
//                'Hospice Private Levels (710)',
//                'Hospice Private WI',
//                'Hospice Private MN',
//                'Hospice Private Levels MM',
//                'Medicaid Pending-Wisconsin',
//                'Medicaid Pending-Minnesota (320)',
//                'Hospice Medicaid Pending-Minnesota (320)',
//                'Hospice Wisconsin Medicaid Pending',
//                'Medicaid Co-Insurance Pending',
//            ],
//        ]
//    ],
//],
//'business_rules' => [
//    'rule' => 'AND',
//    'conditions' => [
//        [
//            'column' => 'Payer Type',
//            'rule' => 'OR',
//            'equal' => '=',
//            'values' => ['Managed Care'],
//        ],
//        [
//            'rule' => 'OR',
//            'conditions' => [
//                [
//                    'column' => '60',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => '90',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => '120',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => '150',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => '180',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => '210',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => 'Bucket #9',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => 'Bucket #10',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => 'Bucket #11',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => 'Bucket #12',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => 'Bucket #13',
//                    'rule' => 'AND',
//                    'equal' => '<>',
//                    'values' => 0,
//                ],
//            ],
//        ],
//    ]
//],
//'business_rules' => [
//    'rule' => 'AND',
//    'conditions' => [
//        [
//            'column' => 'Payer Type',
//            'rule' => 'OR',
//            'equal' => '=',
//            'values' => ['Medicaid'],
//        ],
//        [
//            'column' => 'Payer Desc',
//            'rule' => 'OR',
//            'equal' => '=',
//            'values' => [
//                'MSHO Non Skilled',
//                'Managed Care Co-ins due from Medicaid (510)',
//                'Lakeland Care Medicaid',
//                'Managed Medicaid Therapy (330)',
//                'Care Wisconsin Medicaid',
//                'Coinsurance due from Managed Medicaid(510)',
//                'Managed Medicaid 1500 Therapy',
//                'UHC Community Medicaid  Plan',
//                'Community Care Medicaid',
//                'Wisconsin Managed Medicaid RUGS',
//                'WI Managed /HMO Medicaid Standard Per Diem',
//                'Community Care Medicaid HMO',
//                'Inclusa Medicaid',
//                'Hospice Inclusa Managed Medicaid',
//                'Insurance Outpatient Coins from Medicaid',
//                'MyChoice MCFC',
//                'Health Care Package Medicaid',
//                'Inclusa ALF Medicaid',
//                'Lakeland Care Medicaid ALF',
//                'Community Care Assisted Living',
//            ],
//        ],
//        [
//            'rule' => 'OR',
//            'conditions' => [
//                [
//                    'column' => '60',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => '90',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => '120',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => '150',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => '180',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => '210',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => 'Bucket #9',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => 'Bucket #10',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => 'Bucket #11',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => 'Bucket #12',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => 'Bucket #13',
//                    'rule' => 'AND',
//                    'equal' => '<>',
//                    'values' => 0,
//                ],
//            ],
//        ],
//    ]
//],
//'business_rules' => [
//    'rule' => 'AND',
//    'conditions' => [
//        [
//            'column' => 'Action Code',
//            'rule' => 'OR',
//            'equal' => '=',
//            'values' => ['PC', 'AA', 'RA'],
//        ],
//        [
//            'column' => 'Payer',
//            'rule' => 'OR',
//            'equal' => 'LIKE',
//            'values' => ['Medicaid'],
//        ],
//    ]
//],
//'business_rules' => [
//    'rule' => 'AND',
//    'conditions' => [
//        [
//            'column' => 'Payer Type',
//            'rule' => 'OR',
//            'equal' => '=',
//            'values' => ['Medicaid'],
//        ],
//        [
//            'column' => 'Payer Desc',
//            'rule' => 'AND',
//            'equal' => '!=',
//            'values' => [
//                'MSHO Non Skilled',
//                'Managed Care Co-ins due from Medicaid (510)',
//                'Lakeland Care Medicaid',
//                'Managed Medicaid Therapy (330)',
//                'Care Wisconsin Medicaid',
//                'Coinsurance due from Managed Medicaid(510)',
//                'Managed Medicaid 1500 Therapy',
//                'UHC Community Medicaid  Plan',
//                'Community Care Medicaid',
//                'Wisconsin Managed Medicaid RUGS',
//                'WI Managed /HMO Medicaid Standard Per Diem',
//                'Community Care Medicaid HMO',
//                'Inclusa Medicaid',
//                'Hospice Inclusa Managed Medicaid',
//                'Insurance Outpatient Coins from Medicaid',
//                'MyChoice MCFC',
//                'Health Care Package Medicaid',
//                'Inclusa ALF Medicaid',
//                'Lakeland Care Medicaid ALF',
//                'Community Care Assisted Living'
//            ],
//        ],
//        [
//            'column' => 'Payer Desc',
//            'rule' => 'AND',
//            'equal' => '! LIKE',
//            'values' => ['pending'],
//        ],
//        [
//            'rule' => 'OR',
//            'conditions' => [
//                [
//                    'column' => '60',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => '90',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => '120',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => '150',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => '180',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => '210',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => 'Bucket #9',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => 'Bucket #10',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => 'Bucket #11',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => 'Bucket #12',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => 'Bucket #13',
//                    'rule' => 'AND',
//                    'equal' => '<>',
//                    'values' => 0,
//                ],
//            ],
//        ],
//    ]
//],
//'business_rules' => [
//    'rule' => 'AND',
//    'conditions' => [
//        [
//            'column' => 'Payer Desc',
//            'rule' => 'OR',
//            'equal' => 'LIKE',
//            'values' => ['pending'],
//        ]
//    ]
//],
//'business_rules' => [
//    'rule' => 'AND',
//    'conditions' => [
//        [
//            'column' => 'PayerCode',
//            'rule' => 'OR',
//            'equal' => '=',
//            'values' => ['MP', 'HMP'],
//        ],
//    ],
//]
//'business_rules' => [
//    'rule' => 'AND',
//    'conditions' => [
//        [
//            'rule' => 'OR',
//            'conditions' => [
//                [
//                    'column' => 'Payer Type',
//                    'rule' => 'OR',
//                    'equal' => '=',
//                    'values' => ['Medicare A', 'Medicare B'],
//                ],
//                [
//                    'rule' => 'AND',
//                    'conditions' => [
//                        [
//                            'column' => 'Payer Type',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => ['Outpatient'],
//                        ],
//                        [
//                            'column' => 'Payer Desc',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => ['Outpatient Medicare B'],
//                        ]
//                    ]
//                ]
//            ],
//        ],
//        [
//            'rule' => 'OR',
//            'conditions' => [
//                [
//                    'column' => '60',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => '90',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => '120',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => '150',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => '180',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => '210',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => 'Bucket #9',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => 'Bucket #10',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => 'Bucket #11',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => 'Bucket #12',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => 'Bucket #13',
//                    'rule' => 'AND',
//                    'equal' => '<>',
//                    'values' => 0,
//                ],
//            ],
//        ],
//    ]
//],
//'business_rules' => [
//    'rule' => 'AND',
//    'conditions' => [
//        [
//            'column' => 'Payer Type',
//            'rule' => 'OR',
//            'equal' => '=',
//            'values' => ['Private'],
//        ],
//        [
//            'column' => 'Payer Desc',
//            'rule' => 'OR',
//            'equal' => '=',
//            'values' => ['Patient Liability (310)'],
//        ],
//        [
//            'rule' => 'OR',
//            'conditions' => [
//                [
//                    'column' => '30',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => '60',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => '90',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => '120',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => '150',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => '180',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => '210',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => 'Bucket #9',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => 'Bucket #10',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => 'Bucket #11',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => 'Bucket #12',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => 'Bucket #13',
//                    'rule' => 'AND',
//                    'equal' => '<>',
//                    'values' => 0,
//                ],
//            ],
//        ],
//    ]
//],
//'business_rules' => [
//    'column' => 'Action Code',
//    'rule' => 'OR',
//    'equal' => '=',
//    'values' => ['PC'],
//],
//'business_rules' => [
//    'rule' => 'AND',
//    'conditions' => [
//        [
//            'column' => 'PayerCode',
//            'rule' => 'OR',
//            'equal' => '=',
//            'values' => ['PP', 'HP'],
//        ],
//    ]
//],
//'business_rules' => [
//    'rule' => 'AND',
//    'conditions' => [
//        [
//            'column' => 'Payer Type',
//            'rule' => 'OR',
//            'equal' => '=',
//            'values' => ['Private'],
//        ],
//        [
//            'column' => 'Payer Desc',
//            'rule' => 'AND',
//            'equal' => '!=',
//            'values' => ["Patient Liability (310)"],
//        ],
//        [
//            'rule' => 'OR',
//            'conditions' => [
//                [
//                    'column' => '30',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => '60',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => '90',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => '120',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => '150',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => '180',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => '210',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => 'Bucket #9',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => 'Bucket #10',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => 'Bucket #11',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => 'Bucket #12',
//                    'rule' => 'AND',
//                    'equal' => '>',
//                    'values' => 0,
//                ],
//                [
//                    'column' => 'Bucket #13',
//                    'rule' => 'AND',
//                    'equal' => '<>',
//                    'values' => 0,
//                ],
//            ],
//        ],
//    ]
//],
//'business_rules' => [
//    'rule' => 'AND',
//    'conditions' => [
//        [
//            'column' => 'Payer Type',
//            'rule' => 'OR',
//            'equal' => '=',
//            'values' => ['Private'],
//        ],
//        [
//            'rule' => 'OR',
//            'conditions' => [
//                [
//                    'column' => '60',
//                    'rule' => 'AND',
//                    'equal' => '<',
//                    'values' => 0,
//                ],
//                [
//                    'column' => '90',
//                    'rule' => 'AND',
//                    'equal' => '<',
//                    'values' => 0,
//                ],
//                [
//                    'column' => '120',
//                    'rule' => 'AND',
//                    'equal' => '<',
//                    'values' => 0,
//                ],
//                [
//                    'column' => '150',
//                    'rule' => 'AND',
//                    'equal' => '<',
//                    'values' => 0,
//                ],
//                [
//                    'column' => '180',
//                    'rule' => 'AND',
//                    'equal' => '<',
//                    'values' => 0,
//                ],
//                [
//                    'column' => '210',
//                    'rule' => 'AND',
//                    'equal' => '<',
//                    'values' => 0,
//                ],
//                [
//                    'column' => 'Bucket #9',
//                    'rule' => 'AND',
//                    'equal' => '<',
//                    'values' => 0,
//                ],
//                [
//                    'column' => 'Bucket #10',
//                    'rule' => 'AND',
//                    'equal' => '<',
//                    'values' => 0,
//                ],
//                [
//                    'column' => 'Bucket #11',
//                    'rule' => 'AND',
//                    'equal' => '<',
//                    'values' => 0,
//                ],
//                [
//                    'column' => 'Bucket #12',
//                    'rule' => 'AND',
//                    'equal' => '<',
//                    'values' => 0,
//                ],
//                [
//                    'column' => 'Bucket #13',
//                    'rule' => 'AND',
//                    'equal' => '<',
//                    'values' => 0,
//                ],
//            ],
//        ],
//    ]
//],
//'business_rules' => [
//    'rule' => 'OR',
//    'conditions' => [
//        [
//            'rule' => 'AND',
//            'conditions' => [
//                [
//                    'column' => 'Payer Type',
//                    'rule' => 'OR',
//                    'equal' => '=',
//                    'values' => ['Private'],
//                ],
//                [
//                    'rule' => 'AND',
//                    'conditions' => [
//                        [
//                            'column' => 'Current',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '30',
//                            'rule' => 'AND',
//                            'equal' => '<=',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '60',
//                            'rule' => 'AND',
//                            'equal' => '<=',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '90',
//                            'rule' => 'AND',
//                            'equal' => '<=',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '120',
//                            'rule' => 'AND',
//                            'equal' => '<=',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '150',
//                            'rule' => 'AND',
//                            'equal' => '<=',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '180',
//                            'rule' => 'AND',
//                            'equal' => '<=',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '210',
//                            'rule' => 'AND',
//                            'equal' => '<=',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #9',
//                            'rule' => 'AND',
//                            'equal' => '<=',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #10',
//                            'rule' => 'AND',
//                            'equal' => '<=',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #11',
//                            'rule' => 'AND',
//                            'equal' => '<=',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #12',
//                            'rule' => 'AND',
//                            'equal' => '<=',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #13',
//                            'rule' => 'AND',
//                            'equal' => '<=',
//                            'values' => 0,
//                        ],
//                    ],
//                ],
//            ]
//        ],
//        [
//            'rule' => 'AND',
//            'conditions' => [
//                [
//                    'column' => 'Payer Type',
//                    'rule' => 'AND',
//                    'equal' => '!=',
//                    'values' => ['Private'],
//                ],
//                [
//                    'rule' => 'OR',
//                    'conditions' => [
//                        [
//                            'column' => 'Current',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '30',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                    ]
//                ],
//                [
//                    'rule' => 'AND',
//                    'conditions' => [
//                        [
//                            'column' => '60',
//                            'rule' => 'AND',
//                            'equal' => '<=',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '90',
//                            'rule' => 'AND',
//                            'equal' => '<=',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '120',
//                            'rule' => 'AND',
//                            'equal' => '<=',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '150',
//                            'rule' => 'AND',
//                            'equal' => '<=',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '180',
//                            'rule' => 'AND',
//                            'equal' => '<=',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '210',
//                            'rule' => 'AND',
//                            'equal' => '<=',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #9',
//                            'rule' => 'AND',
//                            'equal' => '<=',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #10',
//                            'rule' => 'AND',
//                            'equal' => '<=',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #11',
//                            'rule' => 'AND',
//                            'equal' => '<=',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #12',
//                            'rule' => 'AND',
//                            'equal' => '<=',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #13',
//                            'rule' => 'AND',
//                            'equal' => '<=',
//                            'values' => 0,
//                        ],
//                    ],
//                ],
//            ]
//        ]
//    ]
//],
//$this->workflowTemplate = [
//    [
//        'current_trigger' => '
//                    IF<br>
//                    Resident appears in the "Action Summary" report AND<br>
//                    action code "AA" or "RA" or "TI"<br>
//                    <br>
//                    THEN trigger this Workflow<br>
//                    <br>
//                    Developer note:<br>
//                    - the Action Summary report is imported once per day, with records created the previous day<br>
//                    - no exception handling needed
//                ',
//        'business_rules' => [
//            'column' => 'Action Code',
//            'rule' => 'OR',
//            'equal' => '=',
//            'values' => ['AA', 'RA', 'TI'],
//        ],
//        'development_rule_codes' => [],
//    ],
//    [
//        'current_trigger' => '
//                    IF Resident is in the AR Aging<br>
//                    AND "Bucket #13" > $0.00<br>
//                    AND<br>
//                    ("Current" <= $0.00 AND<br>
//                    "30" <= $0.00 AND<br>
//                    "60" <= $0.00 AND<br>
//                    ...<br>
//                    "Bucket12" <= $0.00)<br>
//                    THEN trigger this Workflow<br>
//                    <br>
//                    Note for developers add exception handling:<br>
//                    AND<br>
//                    the Balance does not already have this workflow active ( i.e. non-archived)
//                ',
//        'business_rules' => [
//            'rule' => 'AND',
//            'conditions' => [
//                [
//                    'rule' => 'AND',
//                    'conditions' => [
//                        [
//                            'column' => 'Bucket #13',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                    ],
//                ],
//                [
//                    'rule' => 'AND',
//                    'conditions' => [
//                        [
//                            'column' => 'Current',
//                            'rule' => 'AND',
//                            'equal' => '<=',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '30',
//                            'rule' => 'AND',
//                            'equal' => '<=',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '60',
//                            'rule' => 'AND',
//                            'equal' => '<=',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '90',
//                            'rule' => 'AND',
//                            'equal' => '<=',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '120',
//                            'rule' => 'AND',
//                            'equal' => '<=',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '150',
//                            'rule' => 'AND',
//                            'equal' => '<=',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '180',
//                            'rule' => 'AND',
//                            'equal' => '<=',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '210',
//                            'rule' => 'AND',
//                            'equal' => '<=',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #9',
//                            'rule' => 'AND',
//                            'equal' => '<=',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #10',
//                            'rule' => 'AND',
//                            'equal' => '<=',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #11',
//                            'rule' => 'AND',
//                            'equal' => '<=',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #12',
//                            'rule' => 'AND',
//                            'equal' => '<=',
//                            'values' => 0,
//                        ],
//                    ]
//                ],
//            ]
//        ],
//        'development_rule_codes' => [3],
//        'tasks' => [
//            [
//                'order' => 1,
//                'name' => 'Consider for writeoff',
//                'description' => '',
//                'due_date' => 30,
//                'code' => 12,
//                'deleted' => false,
//                'task_owner_rule_code' => 6,
//            ],
//        ]
//    ],
//    [
//        'current_trigger' => '
//                    IF Resident is in AR Aging AND<br>
//                    <br>
//                    Payer Desc contains<br>
//                    ("Therapy",<br>
//                    "therapy",<br>
//                    "Managed Care Part B (550)",<br>
//                    "MSHO Part B Therapy",<br>
//                    "Managed Care Part B 1500 Required"<br>
//                    )<br>
//                    <br>
//                    AND<br>
//                    <br>
//                    ( "60" > $0.00 or... or "360+" <> $0.00 )<br>
//                    <br>
//                    THEN trigger this Workflow<br>
//                    <br>
//                    Note for developers add exception handling:<br>
//                    AND<br>
//                    the Balance does not already have this workflow active ( i.e. non-archived)
//                ',
//        'business_rules' => [
//            'rule' => 'AND',
//            'conditions' => [
//                [
//                    'column' => 'Payer Desc',
//                    'rule' => 'OR',
//                    'equal' => 'LIKE',
//                    'values' => [
//                        'Therapy',
//                        'Managed Care Part B (550)',
//                        'MSHO Part B Therapy',
//                        'Managed Care Part B 1500 Required',
//                    ],
//                ],
//                [
//                    'rule' => 'OR',
//                    'conditions' => [
//                        [
//                            'column' => '60',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '90',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '120',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '150',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '180',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '210',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #9',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #10',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #11',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #12',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #13',
//                            'rule' => 'AND',
//                            'equal' => '<>',
//                            'values' => 0,
//                        ],
//                    ],
//                ],
//            ]
//        ],
//        'development_rule_codes' => [3],
//    ],
//    [
//        'current_trigger' => '
//                  IF Resident is in AR Aging AND<br>
//                    <br>
//                    Payer Desc contains (<br>
//                    "ADS" ,<br>
//                    "Bridgeview Company",<br>
//                    "Inclusa ALF Medicaid"<br>
//                    Community Care Assisted Living<br>
//                    Family Care Assisted Living<br>
//                    Lakeland Care Medicaid ALF<br>
//                    Health Care Package Managed<br>
//                    Health Care Package Medicaid<br>
//                    ) AND<br>
//                    (<br>
//                    "60" > $0.00 or<br>
//                    "90" > $0.00 or<br>
//                    "120" > $0.00 or<br>
//                    "150" > $0.00 or<br>
//                    "180" > $0.00 or<br>
//                    "210" > $0.00 or<br>
//                    "240" > $0.00 or<br>
//                    "270" > $0.00 or<br>
//                    "300" > $0.00 or<br>
//                    "330" > $0.00 or<br>
//                    "Bucket #13" <> $0.00<br>
//                    )<br>
//                    <br>
//                    THEN trigger this Workflow<br>
//                    <br>
//                    Note for developers add exception handling:<br>
//                    AND<br>
//                    the Balance does not already have this workflow active ( i.e. non-archived)
//                ',
//        'business_rules' => [
//            'rule' => 'AND',
//            'conditions' => [
//                [
//                    'column' => 'Payer Desc',
//                    'rule' => 'OR',
//                    'equal' => 'LIKE',
//                    'values' => [
//                        'ADS',
//                        'Bridgeview Company',
//                        'Inclusa ALF Medicaid',
//                        'Community Care Assisted Living',
//                        'Family Care Assisted Living',
//                        'Lakeland Care Medicaid ALF',
//                        'Health Care Package Managed',
//                        'Health Care Package Medicaid',
//                    ],
//                ],
//                [
//                    'rule' => 'OR',
//                    'conditions' => [
//                        [
//                            'column' => '60',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '90',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '120',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '150',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '180',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '210',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #9',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #10',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #11',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #12',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #13',
//                            'rule' => 'AND',
//                            'equal' => '<>',
//                            'values' => 0,
//                        ],
//                    ],
//                ]
//            ]
//        ],
//        'development_rule_codes' => [3],
//    ],
//    [
//        'current_trigger' => '
//                    IF Resident is in AR Aging AND<br>
//                    <br>
//                    Payer Desc contains (<br>
//                    "Insurance Co-Insurance A" OR<br>
//                    "Insurance Co-Insurance B" )<br>
//                    <br>
//                    AND<br>
//                    <br>
//                    "30" > $0.00 OR<br>
//                    "60" > $0.00 OR ... OR<br>
//                    "360+" <> $0.00<br>
//                    <br>
//                    THEN trigger this Workflow<br>
//                    <br>
//                    Note for developers add exception handling:<br>
//                    AND<br>
//                    the Balance does not already have this workflow active ( i.e. non-archived)
//                ',
//        'business_rules' => [
//            'rule' => 'AND',
//            'conditions' => [
//                [
//                    'column' => 'Payer Desc',
//                    'rule' => 'OR',
//                    'equal' => 'LIKE',
//                    'values' => [
//                        'Insurance Co-Insurance A',
//                        'Insurance Co-Insurance B',
//                    ],
//                ],
//                [
//                    'rule' => 'OR',
//                    'conditions' => [
//                        [
//                            'column' => '30',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '60',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '90',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '120',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '150',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '180',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '210',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #9',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #10',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #11',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #12',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #13',
//                            'rule' => 'AND',
//                            'equal' => '<>',
//                            'values' => 0,
//                        ],
//                    ]
//                ]
//            ]
//        ],
//        'development_rule_codes' => [3],
//    ],
//    [
//        'current_trigger' => '
//                    IF Patient is in "AR Aging" report AND<br>
//                    <br>
//                    ( Payer Type = "Medicaid"<br>
//                    <br>
//                    AND<br>
//                    <br>
//                    Payer Desc is<br>
//                    NOT ="Wisconsin Medicaid" AND<br>
//                    NOT contains ("coinsurance" OR "Co-Insurance")AND<br>
//                    NOT ="Hospice Wisconsin Medicaid" AND<br>
//                    NOT = "Hospice Minnesota Medicaid (700)" AND<br>
//                    NOT = "Hospice Medicaid Pending-Minnesota (320)" AND<br>
//                    NOT = "Hospice Wisconsin Medicaid Pending" AND<br>
//                    NOT = "Medicaid Minnesota (300)"<br>
//                    NOT = "Medicaid Therapy Minnesota (330)"<br>
//                    NOT contains ("Pending" OR "pending")<br>
//                    <br>
//                    AND<br>
//                    "Current" > 0 OR "30" > 0<br>
//                    <br>
//                    )<br>
//                    <br>
//                    OR<br>
//                    <br>
//                    ( Payer Type = "Managed Care" AND<br>
//                    Payer Desc is NOT = "Wisconsin 30 Day Mandate Ins" AND<br>
//                    "Current "> 0 OR "30" > 0<br>
//                    )<br>
//                    <br>
//                    THEN trigger this Workflow<br>
//                    <br>
//                    Note for developers add exception handling:<br>
//                    AND<br>
//                    the Balance does not already have this workflow (archived OR non-archived)<br>
//                    i.e. if Get Cont Auth was archived (due $0 balance, or another workflow was triggered), do not trigger it again. Let Admin trigger this workflow manually
//                 ',
//        'business_rules' => [
//            'rule' => 'AND',
//            'conditions' => [
//                [
//                    'rule' => 'OR',
//                    'conditions' => [
//                        [
//                            'rule' => 'AND',
//                            'conditions' => [
//                                [
//                                    'column' => 'Payer Type',
//                                    'rule' => 'OR',
//                                    'equal' => '=',
//                                    'values' => ['Medicaid'],
//                                ],
//                                [
//                                    'column' => 'Payer Desc',
//                                    'rule' => 'AND',
//                                    'equal' => '!=',
//                                    'values' => [
//                                        "Wisconsin Medicaid",
//                                        "Hospice Wisconsin Medicaid",
//                                        "Hospice Minnesota Medicaid (700)",
//                                        "Hospice Medicaid Pending-Minnesota (320)",
//                                        "Hospice Wisconsin Medicaid Pending",
//                                        "Medicaid Minnesota (300)",
//                                        "Medicaid Therapy Minnesota (330)",
//                                    ],
//                                ],
//                                [
//                                    'column' => 'Payer Desc',
//                                    'rule' => 'AND',
//                                    'equal' => '! LIKE',
//                                    'values' => ["coinsurance", "Co-Insurance", "pending"],
//                                ]
//                            ]
//                        ],
//                        [
//                            'rule' => 'AND',
//                            'conditions' => [
//                                [
//                                    'column' => 'Payer Type',
//                                    'rule' => 'OR',
//                                    'equal' => '=',
//                                    'values' => ['Managed Care'],
//                                ],
//                                [
//                                    'column' => 'Payer Desc',
//                                    'rule' => 'AND',
//                                    'equal' => '!=',
//                                    'values' => [
//                                        "Wisconsin 30 Day Mandate Ins",
//                                    ],
//                                ],
//                            ],
//                        ]
//                    ],
//                ],
//                [
//                    'rule' => 'OR',
//                    'conditions' => [
//                        [
//                            'column' => 'Current',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '30',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                    ],
//                ],
//            ]
//        ],
//        'development_rule_codes' => [4],
//    ],
//    [
//        'current_trigger' => '
//                  IF the patient is in the Optima Census<br>
//                    AND there\'s a new Start Date (SOC) for this discipline<br>
//                    THEN trigger this Workflow for this SOC<br>
//                    <br>
//                    Note for developers add exception handling:<br>
//                    AND<br>
//                    the Resident does not already have this workflow non-archived<br>
//                    <br>
//                    Per Pamela:<br>
//                    the resident can have this workflow multiple times in their lifetime
//                ',
//        'business_rules' => [
//            'rule' => 'OR',
//            'conditions' => [
//                [
//                    'column' => 'PT_SOC',
//                    'rule' => 'AND',
//                    'equal' => '!=',
//                    'value' => 'description',
//                ],
//            ],
//        ],
//        'development_rule_codes' => [1],
//    ],
//    [
//        'current_trigger' => '
//                  IF the patient is in the Optima Census<br>
//                    AND there\'s a new Start Date (SOC) for this discipline<br>
//                    THEN trigger this Workflow for this SOC<br>
//                    <br>
//                    Note for developers add exception handling:<br>
//                    AND<br>
//                    the Resident does not already have this workflow non-archived<br>
//                    <br>
//                    Per Pamela:<br>
//                    the resident can have this workflow multiple times in their lifetime
//                ',
//        'business_rules' => [
//            'rule' => 'OR',
//            'conditions' => [
//                [
//                    'column' => 'OT_SOC',
//                    'rule' => 'AND',
//                    'equal' => '!=',
//                    'value' => 'description',
//                ],
//            ],
//        ],
//        'development_rule_codes' => [1],
//    ],
//    [
//        'current_trigger' => '
//                  IF the patient is in the Optima Census<br>
//                    AND there\'s a new Start Date (SOC) for this discipline<br>
//                    THEN trigger this Workflow for this SOC<br>
//                    <br>
//                    Note for developers add exception handling:<br>
//                    AND<br>
//                    the Resident does not already have this workflow non-archived<br>
//                    <br>
//                    Per Pamela:<br>
//                    the resident can have this workflow multiple times in their lifetime
//                ',
//        'business_rules' => [
//            'rule' => 'OR',
//            'conditions' => [
//                [
//                    'column' => 'ST_SOC',
//                    'rule' => 'AND',
//                    'equal' => '!=',
//                    'value' => 'description',
//                ],
//            ],
//        ],
//        'development_rule_codes' => [1],
//    ],
//    [
//        'current_trigger' => '
//                  IF Resident appears on the Action Summary report<br>
//                    <br>
//                    AND Action Code is "AA" or "RA"<br>
//                    <br>
//                    AND Payer is NOT (<br>
//                    <br>
//                    Medicare Wisconsin (WI)<br>
//                    Medicare Minnesota (MN)<br>
//                    Wisconsin Medicaid<br>
//                    Medicaid Minnesota (300)<br>
//                    Private Pay Wisconsin<br>
//                    Private Pay Minnesota Rugs<br>
//                    Private Pay<br>
//                    Private Pay Levels (000)<br>
//                    Hospice Private Levels (710)<br>
//                    Hospice Private WI<br>
//                    Hospice Private MN<br>
//                    Hospice Private Levels MM<br>
//                    Medicaid Pending-Wisconsin<br>
//                    Medicaid Pending-Minnesota (320)<br>
//                    Hospice Medicaid Pending-Minnesota (320)<br>
//                    Hospice Wisconsin Medicaid Pending<br>
//                    Medicaid Co-Insurance Pending<br>
//                    <br>
//                    )<br>
//                    <br>
//                    THEN trigger this Workflow<br>
//                    <br>
//                    Developer note:<br>
//                    - the Action Summary report is imported once per day, with records created the previous day<br>
//                    - no exception handling needed
//                ',
//        'business_rules' => [
//            'rule' => 'AND',
//            'conditions' => [
//                [
//                    'column' => 'Action Code',
//                    'rule' => 'OR',
//                    'equal' => '=',
//                    'values' => ['AA', 'RA'],
//                ],
//                [
//                    'column' => 'Payer',
//                    'rule' => 'AND',
//                    'equal' => '!=',
//                    'values' => [
//                        'Medicare Wisconsin (WI)',
//                        'Medicare Minnesota (MN)',
//                        'Wisconsin Medicaid',
//                        'Medicaid Minnesota (300)',
//                        'Private Pay Wisconsin',
//                        'Private Pay Minnesota Rugs',
//                        'Private Pay',
//                        'Private Pay Levels (000)',
//                        'Hospice Private Levels (710)',
//                        'Hospice Private WI',
//                        'Hospice Private MN',
//                        'Hospice Private Levels MM',
//                        'Medicaid Pending-Wisconsin',
//                        'Medicaid Pending-Minnesota (320)',
//                        'Hospice Medicaid Pending-Minnesota (320)',
//                        'Hospice Wisconsin Medicaid Pending',
//                        'Medicaid Co-Insurance Pending',
//                    ],
//                ]
//            ],
//        ],
//        'development_rule_codes' => [],
//    ],
//    [
//        'current_trigger' => '
//                  IF Resident is in AR Aging AND<br>
//                    <br>
//                    Payer Type = "Managed Care" AND<br>
//                    <br>
//                    "60" > $0.00 OR ... OR "360+" <> $0.00<br>
//                    <br>
//                    THEN trigger this Workflow<br>
//                    <br>
//                    Note for developers add exception handling:<br>
//                    AND<br>
//                    the Balance does not already have this workflow active ( i.e. non-archived)
//                ',
//        'business_rules' => [
//            'rule' => 'AND',
//            'conditions' => [
//                [
//                    'column' => 'Payer Type',
//                    'rule' => 'OR',
//                    'equal' => '=',
//                    'values' => ['Managed Care'],
//                ],
//                [
//                    'rule' => 'OR',
//                    'conditions' => [
//                        [
//                            'column' => '60',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '90',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '120',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '150',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '180',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '210',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #9',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #10',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #11',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #12',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #13',
//                            'rule' => 'AND',
//                            'equal' => '<>',
//                            'values' => 0,
//                        ],
//                    ],
//                ],
//            ]
//        ],
//        'development_rule_codes' => [3],
//    ],
//    [
//        'current_trigger' => '
//                    IF Resident is in AR Aging AND<br>
//                    <br>
//                    Payer Type = "Medicaid" AND<br>
//                    <br>
//                    Payer Desc is in<br>
//                    (<br>
//                    MSHO Non Skilled<br>
//                    Managed Care Co-ins due from Medicaid (510)<br>
//                    Lakeland Care Medicaid<br>
//                    Managed Medicaid Therapy (330)<br>
//                    Care Wisconsin Medicaid<br>
//                    Coinsurance due from Managed Medicaid(510)<br>
//                    Managed Medicaid 1500 Therapy<br>
//                    UHC Community Medicaid Plan<br>
//                    Community Care Medicaid<br>
//                    Wisconsin Managed Medicaid RUGS<br>
//                    WI Managed /HMO Medicaid Standard Per Diem<br>
//                    Community Care Medicaid HMO<br>
//                    Inclusa Medicaid<br>
//                    Hospice Inclusa Managed Medicaid<br>
//                    Insurance Outpatient Coins from Medicaid<br>
//                    MyChoice MCFC<br>
//                    Health Care Package Medicaid<br>
//                    Inclusa ALF Medicaid<br>
//                    Lakeland Care Medicaid ALF<br>
//                    Community Care Assisted Living<br>
//                    ) AND<br>
//                    <br>
//                    <br>
//                    ( "60" > $0.00 or... or "360+" <> $0.00 )<br>
//                    <br>
//                    THEN trigger this Workflow<br>
//                    <br>
//                    Note for developers add exception handling:<br>
//                    AND<br>
//                    the Balance does not already have this workflow active ( i.e. non-archived)
//                ',
//        'business_rules' => [
//            'rule' => 'AND',
//            'conditions' => [
//                [
//                    'column' => 'Payer Type',
//                    'rule' => 'OR',
//                    'equal' => '=',
//                    'values' => ['Medicaid'],
//                ],
//                [
//                    'column' => 'Payer Desc',
//                    'rule' => 'OR',
//                    'equal' => '=',
//                    'values' => [
//                        'MSHO Non Skilled',
//                        'Managed Care Co-ins due from Medicaid (510)',
//                        'Lakeland Care Medicaid',
//                        'Managed Medicaid Therapy (330)',
//                        'Care Wisconsin Medicaid',
//                        'Coinsurance due from Managed Medicaid(510)',
//                        'Managed Medicaid 1500 Therapy',
//                        'UHC Community Medicaid  Plan',
//                        'Community Care Medicaid',
//                        'Wisconsin Managed Medicaid RUGS',
//                        'WI Managed /HMO Medicaid Standard Per Diem',
//                        'Community Care Medicaid HMO',
//                        'Inclusa Medicaid',
//                        'Hospice Inclusa Managed Medicaid',
//                        'Insurance Outpatient Coins from Medicaid',
//                        'MyChoice MCFC',
//                        'Health Care Package Medicaid',
//                        'Inclusa ALF Medicaid',
//                        'Lakeland Care Medicaid ALF',
//                        'Community Care Assisted Living',
//                    ],
//                ],
//                [
//                    'rule' => 'OR',
//                    'conditions' => [
//                        [
//                            'column' => '60',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '90',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '120',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '150',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '180',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '210',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #9',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #10',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #11',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #12',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #13',
//                            'rule' => 'AND',
//                            'equal' => '<>',
//                            'values' => 0,
//                        ],
//                    ],
//                ],
//            ]
//        ],
//        'development_rule_codes' => [3],//    ],
//    [
//        'current_trigger' => '
//                    manual trigger<br>
//                    on the <a href="" class="link-ar-detail-page">AR Detail page</a>
//                ',
//        'business_rules' => [],
//        'development_rule_codes' => [],
//    ],
//    [
//        'current_trigger' => '
//                    IF Resident appears in the ""Action Summary"" report<br>
//                    AND Action code "PC" or "AA" or "RA"<br>
//                    AND Payer (col N, i.e.the new payer) contains "Medicaid"<br>
//                    <br>
//                    THEN trigger this Workflow<br>
//                    <br>
//                    Developer note:<br>
//                    - the Action Summary report is imported once per day, with records created the previous day<br>
//                    - no exception handling needed
//                ',
//        'business_rules' => [
//            'rule' => 'AND',
//            'conditions' => [
//                [
//                    'column' => 'Action Code',
//                    'rule' => 'OR',
//                    'equal' => '=',
//                    'values' => ['PC', 'AA', 'RA'],
//                ],
//                [
//                    'column' => 'Payer',
//                    'rule' => 'OR',
//                    'equal' => 'LIKE',
//                    'values' => ['Medicaid'],
//                ],
//            ]
//        ],
//        'development_rule_codes' => [],
//    ],
//    [
//        'current_trigger' => '
//                  IF Resident is in AR Aging AND<br>
//                    <br>
//                    Payer Type = "Medicaid" AND<br>
//                    <br>
//                    Payer Desc is NOT in<br>
//                    (<br>
//                    MSHO Non Skilled<br>
//                    Managed Care Co-ins due from Medicaid (510)<br>
//                    Lakeland Care Medicaid<br>
//                    Managed Medicaid Therapy (330)<br>
//                    Care Wisconsin Medicaid<br>
//                    Coinsurance due from Managed Medicaid(510)<br>
//                    Managed Medicaid 1500 Therapy<br>
//                    UHC Community Medicaid Plan<br>
//                    Community Care Medicaid<br>
//                    Wisconsin Managed Medicaid RUGS<br>
//                    WI Managed /HMO Medicaid Standard Per Diem<br>
//                    Community Care Medicaid HMO<br>
//                    Inclusa Medicaid<br>
//                    Hospice Inclusa Managed Medicaid<br>
//                    Insurance Outpatient Coins from Medicaid<br>
//                    MyChoice MCFC<br>
//                    Health Care Package Medicaid<br>
//                    Inclusa ALF Medicaid<br>
//                    Lakeland Care Medicaid ALF<br>
//                    Community Care Assisted Living<br>
//                    ) AND<br>
//                    <br>
//                    Payer Desc does NOT contain ("pending" or "Pending") AND<br>
//                    <br>
//                    "60" > $0.00 or... or "360+" <> $0.00<br>
//                    <br>
//                    THEN trigger this Workflow<br>
//                    <br>
//                    Note for developers add exception handling:<br>
//                    AND<br>
//                    the Balance does not already have this workflow active ( i.e. non-archived)
//                ',
//        'business_rules' => [
//            'rule' => 'AND',
//            'conditions' => [
//                [
//                    'column' => 'Payer Type',
//                    'rule' => 'OR',
//                    'equal' => '=',
//                    'values' => ['Medicaid'],
//                ],
//                [
//                    'column' => 'Payer Desc',
//                    'rule' => 'AND',
//                    'equal' => '!=',
//                    'values' => [
//                        'MSHO Non Skilled',
//                        'Managed Care Co-ins due from Medicaid (510)',
//                        'Lakeland Care Medicaid',
//                        'Managed Medicaid Therapy (330)',
//                        'Care Wisconsin Medicaid',
//                        'Coinsurance due from Managed Medicaid(510)',
//                        'Managed Medicaid 1500 Therapy',
//                        'UHC Community Medicaid  Plan',
//                        'Community Care Medicaid',
//                        'Wisconsin Managed Medicaid RUGS',
//                        'WI Managed /HMO Medicaid Standard Per Diem',
//                        'Community Care Medicaid HMO',
//                        'Inclusa Medicaid',
//                        'Hospice Inclusa Managed Medicaid',
//                        'Insurance Outpatient Coins from Medicaid',
//                        'MyChoice MCFC',
//                        'Health Care Package Medicaid',
//                        'Inclusa ALF Medicaid',
//                        'Lakeland Care Medicaid ALF',
//                        'Community Care Assisted Living'
//                    ],
//                ],
//                [
//                    'column' => 'Payer Desc',
//                    'rule' => 'AND',
//                    'equal' => '! LIKE',
//                    'values' => ['pending'],
//                ],
//                [
//                    'rule' => 'OR',
//                    'conditions' => [
//                        [
//                            'column' => '60',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '90',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '120',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '150',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '180',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '210',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #9',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #10',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #11',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #12',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #13',
//                            'rule' => 'AND',
//                            'equal' => '<>',
//                            'values' => 0,
//                        ],
//                    ],
//                ],
//            ]
//        ],
//        'development_rule_codes' => [3],
//    ],
//    [
//        'current_trigger' => '
//                    IF Resident is in the "AR Aging" report<br>
//                    AND Payer Desc contains ("pending" OR "Pending")<br>
//                    THEN trigger this Workflow<br>
//                    <br>
//                    Note for developers add exception handling:<br>
//                    AND<br>
//                    the Balance does not already have this workflow non-archived
//                ',
//        'business_rules' => [
//            'rule' => 'AND',
//            'conditions' => [
//                [
//                    'column' => 'Payer Desc',
//                    'rule' => 'OR',
//                    'equal' => 'LIKE',
//                    'values' => ['pending'],
//                ]
//            ]
//        ],
//        'development_rule_codes' => [3],
//    ],
//    [
//        'current_trigger' => '
//                  IF Resident is in the Detailed Census Report<br>
//                    AND payer code is "MP" or "HMP"<br>
//                    THEN trigger this Workflow<br>
//                    <br>
//                    (Note for developers add exception handling:<br>
//                    AND<br>
//                    the Resident does not already have this Workflow that\'s non-archived)
//                ',
//        'business_rules' => [
//            'rule' => 'AND',
//            'conditions' => [
//                [
//                    'column' => 'PayerCode',
//                    'rule' => 'OR',
//                    'equal' => '=',
//                    'values' => ['MP', 'HMP'],
//                ],
//            ],
//        ],
//        'development_rule_codes' => [1],
//    ],
//    [
//        'business_rules' => [
//            'rule' => 'AND',
//            'conditions' => [
//                [
//                    'rule' => 'OR',
//                    'conditions' => [
//                        [
//                            'column' => 'Payer Type',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => ['Medicare A', 'Medicare B'],
//                        ],
//                        [
//                            'rule' => 'AND',
//                            'conditions' => [
//                                [
//                                    'column' => 'Payer Type',
//                                    'rule' => 'OR',
//                                    'equal' => '=',
//                                    'values' => ['Outpatient'],
//                                ],
//                                [
//                                    'column' => 'Payer Desc',
//                                    'rule' => 'OR',
//                                    'equal' => '=',
//                                    'values' => ['Outpatient Medicare B'],
//                                ]
//                            ]
//                        ]
//                    ],
//                ],
//                [
//                    'rule' => 'OR',
//                    'conditions' => [
//                        [
//                            'column' => '60',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '90',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '120',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '150',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '180',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '210',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #9',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #10',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #11',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #12',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #13',
//                            'rule' => 'AND',
//                            'equal' => '<>',
//                            'values' => 0,
//                        ],
//                    ],
//                ],
//            ]
//        ],
//        'current_trigger' => '
//                  IF Resident is in AR Aging AND<br>
//                    (<br>
//                    (<br>
//                    Payer Type = ("Medicare A" OR "Medicare B")<br>
//                    )<br>
//                    OR<br>
//                    (<br>
//                    Payer Type = "Outpatient" AND<br>
//                    Payer Desc = "Outpatient Medicare B"<br>
//                    )<br>
//                    )<br>
//                    <br>
//                    AND<br>
//                    <br>
//                    ( "60" > $0.00 or... or "360+" <> $0.00 )<br>
//                    <br>
//                    THEN trigger this Workflow<br>
//                    <br>
//                    Note for developers add exception handling:<br>
//                    AND<br>
//                    the Balance does not already have this workflow active ( i.e. non-archived)
//                ',
//        'development_rule_codes' => [3],
//    ],
//    [
//        'business_rules' => [
//            'rule' => 'AND',
//            'conditions' => [
//                [
//                    'column' => 'Payer Type',
//                    'rule' => 'OR',
//                    'equal' => '=',
//                    'values' => ['Private'],
//                ],
//                [
//                    'column' => 'Payer Desc',
//                    'rule' => 'OR',
//                    'equal' => '=',
//                    'values' => ['Patient Liability (310)'],
//                ],
//                [
//                    'rule' => 'OR',
//                    'conditions' => [
//                        [
//                            'column' => '30',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '60',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '90',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '120',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '150',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '180',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '210',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #9',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #10',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #11',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #12',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #13',
//                            'rule' => 'AND',
//                            'equal' => '<>',
//                            'values' => 0,
//                        ],
//                    ],
//                ],
//            ]
//        ],
//        'current_trigger' => '
//                    IF Resident is in AR Aging AND<br>
//                    <br>
//                    Payer Type = "Private" AND<br>
//                    <br>
//                    Payer Desc = "Patient Liability (310)" AND<br>
//                    <br>
//                    "30" > $0.00 or... or "360+" <> $0.00<br>
//                    <br>
//                    THEN trigger this Workflow<br>
//                    <br>
//                    Note for developers add exception handling:<br>
//                    AND<br>
//                    the Balance does not already have this workflow active ( i.e. non-archived)
//                ',
//        'development_rule_codes' => [3],
//    ],
//    [
//        'current_trigger' => '
//                    IF Resident is in the Action Summary report<br>
//                    AND has Action Code = "PC"<br>
//                    THEN trigger this Workflow<br>
//                    <br>
//                    Developer note:<br>
//                    - the Action Summary report is imported once per day, with records created the previous day<br>
//                    - no exception handling needed
//                ',
//        'business_rules' => [
//            'column' => 'Action Code',
//            'rule' => 'OR',
//            'equal' => '=',
//            'values' => ['PC'],
//        ],
//        'development_rule_codes' => [],
//    ],
//    [
//        'current_trigger' => '
//                    IF Resident is in the Detailed Census Report<br>
//                    AND Payer Code = "PP" or "HP"<br>
//                    THEN trigger this Workflow<br>
//                    <br>
//                    <br>
//                    (Note for developers add exception handling:<br>
//                    AND<br>
//                    the Resident does not already have this Workflow in a non-archived status)
//                ',
//        'business_rules' => [
//            'rule' => 'AND',
//            'conditions' => [
//                [
//                    'column' => 'PayerCode',
//                    'rule' => 'OR',
//                    'equal' => '=',
//                    'values' => ['PP', 'HP'],
//                ],
//            ]
//        ],
//        'development_rule_codes' => [1],
//    ],
//    [
//        'current_trigger' => '
//                    IF Resident is in AR Aging AND<br>
//                    DC date is blank AND<br>
//                    Payer Type = "Private" AND<br>
//                    <br>
//                    Payer Desc NOT = "Patient Liability (310)" AND<br>
//                    <br>
//                    ( "30" > $1,000.00 OR<br>
//                    "60" > $1,000.00 OR<br>
//                    "90" > $1,000.00 OR<br>
//                    "120" > $1,000.00 OR<br>
//                    "150" > $1,000.00 OR<br>
//                    "180" > $1,000.00 OR<br>
//                    "210" > $1,000.00)<br>
//                    <br>
//                    THEN trigger this Workflow<br>
//                    <br>
//                    Note for developers add exception handling:<br>
//                    AND<br>
//                    the Balance does not already have this workflow active ( i.e. non-archived)
//                ',
//        'business_rules' => [
//            'rule' => 'AND',
//            'conditions' => [
//                [
//                    'column' => 'Discharged Date',
//                    'rule' => 'OR',
//                    'equal' => '=',
//                    'values' => [''],
//                ],
//                [
//                    'column' => 'Payer Type',
//                    'rule' => 'OR',
//                    'equal' => '=',
//                    'values' => ['Private'],
//                ],
//                [
//                    'column' => 'Payer Desc',
//                    'rule' => 'AND',
//                    'equal' => '!=',
//                    'values' => ["Patient Liability (310)"],
//                ],
//                [
//                    'rule' => 'OR',
//                    'conditions' => [
//                        [
//                            'column' => '30',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 1000.00,
//                        ],
//                        [
//                            'column' => '60',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 1000.00,
//                        ],
//                        [
//                            'column' => '90',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 1000.00,
//                        ],
//                        [
//                            'column' => '120',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 1000.00,
//                        ],
//                        [
//                            'column' => '150',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 1000.00,
//                        ],
//                        [
//                            'column' => '180',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 1000.00,
//                        ],
//                        [
//                            'column' => '210',
//                            'rule' => 'AND',
//                            'equal' => '>',
//                            'values' => 1000.00,
//                        ],
//                    ],
//                ],
//            ]
//        ],
//        'development_rule_codes' => [3],
//    ],
//    [
//        'current_trigger' => '
//                  IF Resident is in AR Aging AND<br>
//                    <br>
//                    Payer Type = "Private" AND<br>
//                    <br>
//                    (<br>
//                    "60" < $0.00 or<br>
//                    "90" < $0.00 or<br>
//                    "120" < $0.00 or<br>
//                    "150 < $0 or<br>
//                    180 < $0 or<br>
//                    210 < $0 or<br>
//                    240 < $0 or<br>
//                    270 < $0 or<br>
//                    300 < $0 or<br>
//                    "360+" < $0.00<br>
//                    )<br>
//                    <br>
//                    THEN trigger this Workflow<br>
//                    <br>
//                    Note for developers add exception handling:<br>
//                    AND<br>
//                    the Balance does not already have this workflow active ( i.e. non-archived)
//                ',
//        'business_rules' => [
//            'rule' => 'AND',
//            'conditions' => [
//                [
//                    'column' => 'Payer Type',
//                    'rule' => 'OR',
//                    'equal' => '=',
//                    'values' => ['Private'],
//                ],
//                [
//                    'rule' => 'OR',
//                    'conditions' => [
//                        [
//                            'column' => '60',
//                            'rule' => 'AND',
//                            'equal' => '<',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '90',
//                            'rule' => 'AND',
//                            'equal' => '<',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '120',
//                            'rule' => 'AND',
//                            'equal' => '<',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '150',
//                            'rule' => 'AND',
//                            'equal' => '<',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '180',
//                            'rule' => 'AND',
//                            'equal' => '<',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => '210',
//                            'rule' => 'AND',
//                            'equal' => '<',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #9',
//                            'rule' => 'AND',
//                            'equal' => '<',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #10',
//                            'rule' => 'AND',
//                            'equal' => '<',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #11',
//                            'rule' => 'AND',
//                            'equal' => '<',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #12',
//                            'rule' => 'AND',
//                            'equal' => '<',
//                            'values' => 0,
//                        ],
//                        [
//                            'column' => 'Bucket #13',
//                            'rule' => 'AND',
//                            'equal' => '<',
//                            'values' => 0,
//                        ],
//                    ],
//                ],
//            ]
//        ],
//        'development_rule_codes' => [3],
//    ],
//    [
//        'current_trigger' => '
//                    IF (<br>
//                    Resident is in AR Aging AND<br>
//                    Payer Type NOT "Private" AND // i.e. Medicaid, Medicare, Managed Care etc.<br>
//                    ( "Current" > $0 OR "30" > $0 ) AND<br>
//                    "60" <= $0 AND<br>
//                    "90" <= $0 AND<br>
//                    "120" <= $0 AND<br>
//                    "150 <= $0 AND<br>
//                    "180" <= $0 AND<br>
//                    "210" <= $0 AND<br>
//                    "240" <= $0 AND<br>
//                    "270" <= $0 AND<br>
//                    "300" <= $0 AND<br>
//                    "360+" <= $0<br>
//                    )<br>
//                    THEN trigger this Workflow<br>
//                ',
//        'business_rules' => [
//            'rule' => 'OR',
//            'conditions' => [
//                [
//                    'rule' => 'AND',
//                    'conditions' => [
//                        [
//                            'column' => 'Payer Type',
//                            'rule' => 'AND',
//                            'equal' => '!=',
//                            'values' => ['Private'],
//                        ],
//                        [
//                            'rule' => 'OR',
//                            'conditions' => [
//                                [
//                                    'column' => 'Current',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => '30',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                            ]
//                        ],
//                        [
//                            'rule' => 'AND',
//                            'conditions' => [
//                                [
//                                    'column' => '60',
//                                    'rule' => 'AND',
//                                    'equal' => '<=',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => '90',
//                                    'rule' => 'AND',
//                                    'equal' => '<=',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => '120',
//                                    'rule' => 'AND',
//                                    'equal' => '<=',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => '150',
//                                    'rule' => 'AND',
//                                    'equal' => '<=',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => '180',
//                                    'rule' => 'AND',
//                                    'equal' => '<=',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => '210',
//                                    'rule' => 'AND',
//                                    'equal' => '<=',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Bucket #9',
//                                    'rule' => 'AND',
//                                    'equal' => '<=',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Bucket #10',
//                                    'rule' => 'AND',
//                                    'equal' => '<=',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Bucket #11',
//                                    'rule' => 'AND',
//                                    'equal' => '<=',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Bucket #12',
//                                    'rule' => 'AND',
//                                    'equal' => '<=',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Bucket #13',
//                                    'rule' => 'AND',
//                                    'equal' => '<=',
//                                    'values' => 0,
//                                ],
//                            ],
//                        ],
//                    ]
//                ],
//                [
//                    'rule' => 'AND',
//                    'conditions' => [
//                        [
//                            'column' => 'Payer Type',
//                            'rule' => 'AND',
//                            'equal' => '!=',
//                            'values' => ['Private'],
//                        ],
//                        [
//                            'rule' => 'OR',
//                            'conditions' => [
//                                [
//                                    'column' => 'Current',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => '30',
//                                    'rule' => 'AND',
//                                    'equal' => '>',
//                                    'values' => 0,
//                                ],
//                            ]
//                        ],
//                        [
//                            'rule' => 'AND',
//                            'conditions' => [
//                                [
//                                    'column' => '60',
//                                    'rule' => 'AND',
//                                    'equal' => '<=',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => '90',
//                                    'rule' => 'AND',
//                                    'equal' => '<=',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => '120',
//                                    'rule' => 'AND',
//                                    'equal' => '<=',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => '150',
//                                    'rule' => 'AND',
//                                    'equal' => '<=',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => '180',
//                                    'rule' => 'AND',
//                                    'equal' => '<=',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => '210',
//                                    'rule' => 'AND',
//                                    'equal' => '<=',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Bucket #9',
//                                    'rule' => 'AND',
//                                    'equal' => '<=',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Bucket #10',
//                                    'rule' => 'AND',
//                                    'equal' => '<=',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Bucket #11',
//                                    'rule' => 'AND',
//                                    'equal' => '<=',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Bucket #12',
//                                    'rule' => 'AND',
//                                    'equal' => '<=',
//                                    'values' => 0,
//                                ],
//                                [
//                                    'column' => 'Bucket #13',
//                                    'rule' => 'AND',
//                                    'equal' => '<=',
//                                    'values' => 0,
//                                ],
//                            ],
//                        ],
//                    ]
//                ]
//            ]
//        ],
//        'development_rule_codes' => [3],
//    ],
//    [
//        'current_trigger' => '
//                  IF a Balance in the AR Aging does not match any Automatic Trigger rule (i.e. it does not have a Workflow associated with it),<br>
//                    THEN trigger this workflow.
//                ',
//        'business_rules' => [],
//        'development_rule_codes' => [5],
//        'tasks' => []
//    ],
//];