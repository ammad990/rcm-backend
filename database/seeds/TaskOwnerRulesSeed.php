<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\TaskOwnerRule;
use App\Models\Position;
use App\Models\Company;

use Illuminate\Database\Seeder;
use Symfony\Component\Console\Output\ConsoleOutput;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;

class TaskOwnerRulesSeed extends Seeder
{
    protected $externalCompanyId = '';
    protected $company;
    protected $task_owner_rules_company_1 = [];
    protected $task_owner_rules_company_12345 = [];
    protected $task_owner_rules_company_2 = [];
    protected $task_owner_rules_company_3 = [];
    /** @var array */
    protected $task_owner_rules_company_17 = [];
    /** @var array  */
    protected $task_owner_rules_company_18 = [];
    /** @var array  */
    protected $task_owner_rules_company_19 = [];
    /** @var array  */
    protected $task_owner_rules_company_22 = [];
    /** @var array  */
    protected $task_owner_rules_company_26 = [];
    /** @var array */
    protected $task_owner_rules_company_31 = [];
    /** @var array  */
    protected $task_owner_rules_company_33 = [];
    /** @var array  */
    protected $task_owner_rules_company_36 = [];

    private $companies = [
        '1' => ['emails' =>['jhoanna@edenseniorhc.com',
                            'bom@edenbrookoshkosh.com',
                            'natalie@edenseniorhc.com',
                            'antonette@edenseniorhc.com',
                            'erica@edenseniorhc.com',
                            'christine@edenseniorhc.com',
                            'cindy@edenseniorhc.com',
                            'pamela@edenseniorhc.com',]
        ],
        '12345' => [
            'emails' =>['cora.schaefer@arproactive.com',
                        'maude.wiza@arproactive.com',
                        'juliana.larkin@arproactive.com',
                        'conrad.lueilwitz@arproactive.com',
                        'odell.wisoky@arproactive.com',
                        'alaina.mccullough@arproactive.com',
                        'edythe.collins@arproactive.com',
                        'juliana.collins@arproactive.com',]
        ],
        '2' => [
            'emails' =>[]
        ],
        '3' => [
            'emails' =>[
                    // 'Kblan@drsofpt.com',
                    // 'svanhorn@drsofpt.com',
                    // 'sbufton@drsofpt.com',
                    // 'pwilson@drsofpt.com',
                    // 'bdavis@drsofpt.com',
                    // 'mdorosan@drsofpt.com',
                    // 'keggert@drsofpt.com',
                    // 'kcazarez@drsofpt.com',
                    // 'lsmith@drsofpt.com',
                    // 'Pboyle@drsofpt.com',
                    // 'lalday@drsofpt.com',
                    // 'ashipherd@drsofpt.com',
                    'acalsado@drsofpt.com',
                    'aledesma@drsofpt.com',
                    'racosta@drsofpt.com'
                ]
        ],
        '18' => [
            'emails' => [
               'cgellis@paramountCareCenters(Klein).com', //'cgellis@paramountcarecenters.com' parent user Chani Gellis
            ]
        ],
        '22' => [
            'emails' =>['edunoff@abtaba.com']
        ],
        '26' => [
            'emails'    => [
                'dstern@symphonynetwork.com', //David Stern 0
                'dsiegal@symphonynetwork.com', //Devorah Siegal 1
                'enewman@symphonynetwork.com', //Esti Neuman 2
                'mwolf@symphonypan.com', //Miriam Wolf 3
                'rstoutenburg@symphonynetwork.com', //Ross Stoutenburg 4
            ],
        ],
    ];

    function __construct(ConsoleOutput $consoleOutput)
    {
        $consoleOutput->writeln('Please, enter company external id:
            Eden Senior Care - external id: 1
            Demo Nursing Home - external id: 12345
            Legacy Healthcare - external id: 2
            Doctors of Physical Therapy - external id: 3
            Paramount Care Centers (PCC): 17
            Paramount Care Centers (Klein): 18
            Above and Beyond Therapy: 22
            Symphony Network (Revenue Recovery): 26
            Best Care Services: 31
            Pavilion Healthcare Group: 33
            Legacy Healthcare: 36
        ');
        $this->externalCompanyId = readline();
        $this->getCompany();
        $this->task_owner_rules_company_1 = [
            [
                'name' => 'BOM for this Resident\'s Facility',
                'current_rule' => 'BOM for the Resident\'s facility',
                'rule' => [
                    'if' => [[
                        'rule' => 'AND',
                        'conditions'  => [],
                        'then' => [
                            'positions' => ['BOM']
                        ],
                    ]]
                ],
                'report_code' => '',
                'code' => 1,
            ],
            [
                'name' => 'Biller for this Resident\'s Facility',
                'current_rule' => 'Biller for the Resident\'s facility,<br>
                                   If there\'s no Biller then the BOM for the facility',
                'rule' => [
                    'if' => [[
                        'rule' => 'AND',
                        'conditions'  => [],
                        'then' => [
                            'positions' => ['Biller', 'BOM']
                        ],
                    ]]
                ],
                'report_code' => '',
                'code' => 2,
            ],
            [
                'name' => 'Payer based roles',
                'current_rule' => '
                    IF ( Payer Type = ""Medicaid"" THEN<br>
                    <br>
                    IF ( Payer Desc is NOT in<br>
                    (<br>
                    MSHO Non Skilled<br>
                    Managed Care Co-ins due from Medicaid (510)<br>
                    Lakeland Care Medicaid<br>
                    Managed Medicaid Therapy (330)<br>
                    Care Wisconsin Medicaid<br>
                    Coinsurance due from Managed Medicaid(510)<br>
                    Managed Medicaid 1500 Therapy<br>
                    UHC Community Medicaid Plan<br>
                    Community Care Medicaid<br>
                    Wisconsin Managed Medicaid RUGS<br>
                    WI Managed /HMO Medicaid Standard Per Diem<br>
                    Community Care Medicaid HMO<br>
                    Inclusa Medicaid<br>
                    Hospice Inclusa Managed Medicaid<br>
                    Insurance Outpatient Coins from Medicaid<br>
                    MyChoice MCFC<br>
                    Health Care Package Medicaid<br>
                    Inclusa ALF Medicaid<br>
                    Lakeland Care Medicaid ALF<br>
                    Community Care Assisted Living<br>
                    )<br>
                    )<br>
                    THEN assign to the Biller for Resident\'s Facility, or else to the BOM for the Resident\'s Facility // it\'s true Medicaid<br>
                    ELSE // it\'s not true Medicaid, rather it\'s Managed Medicaid<br>
                    (<br>
                    IF Facility is in (EDINA, PARKVIEW, OMRO) THEN assign to '.$this->companies[1]['emails'][0].'<br>
                    IF Facility is in (OSHKOSH) THEN assign to '.$this->companies[1]['emails'][1].'<br>
                    IF Facility is in (WI RAPIDS) THEN assign to '.$this->companies[1]['emails'][2].'<br>
                    IF Facility is in (LAKESIDE, APPLETON) THEN assign to '.$this->companies[1]['emails'][3].'<br>
                    IF Facility is in (FONDDULAC) THEN assign to '.$this->companies[1]['emails'][2].'<br>
                    IF Facility is in (Maple Manor) THEN assign to '.$this->companies[1]['emails'][6].'<br>
                    IF Facility is in (Talahi) THEN assign to '.$this->companies[1]['emails'][4].'<br>
                    ELSE assign to the Biller for Resident\'s Facility, or else to the BOM for the Resident\'s Facility<br>
                    )<br>
                    )<br>
                    <br>
                    IF Payer type = ""Managed Care"" THEN<br>
                    (<br>
                    IF Facility is in (EDINA, PARKVIEW, OMRO) THEN assign to '.$this->companies[1]['emails'][0].'<br>
                    IF Facility is in (OSHKOSH) THEN assign to '.$this->companies[1]['emails'][1].'<br>
                    IF Facility is in (WI RAPIDS) THEN assign to '.$this->companies[1]['emails'][2].'<br>
                    IF Facility is in (LAKESIDE, APPLETON) THEN assign to '.$this->companies[1]['emails'][3].'<br>
                    IF Facility is in (FONDDULAC) THEN assign to '.$this->companies[1]['emails'][2].'<br>
                    IF Facility is in (Maple Manor) THEN assign to '.$this->companies[1]['emails'][6].'<br>
                    IF Facility is in (Talahi) THEN assign to '.$this->companies[1]['emails'][4].'<br>
                    ELSE assign to the Biller for Resident\'s Facility, or else to the BOM for the Resident\'s Facility<br>
                    )<br>
                    <br>
                    IF Payer type = ""Private"" THEN assign to the BOM for the Resident\'s Facility<br>
                    <br>
                    IF (<br>
                    Payer type in (""Medicare A"", Medicare B"")<br>
                    OR<br>
                    ( Payer Type = ""Outpatient"" AND Payer Desc = ""Outpatient Medicare B"" )<br>
                    )<br>
                    THEN assign to christine@edenseniorhc.com<br>
                    <br>
                    IF ( Payer Type = ""Outpatient"" AND Payer Desc is NOT ""Outpatient Medicare B"" )<br>
                    THEN assign to the Biller for Resident\'s Facility, or else to the BOM for the Resident\'s Facility
                ',
                'rule' => [
                    'if' => [
                        [
                            'rule' => 'AND',
                            'conditions'  => [
                                [
                                    'column' => 'payer_type',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => ['Medicaid'],
                                ],
                            ],
                            'if' => [
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'payer_desc',
                                            'rule' => 'AND',
                                            'equal' => '!=',
                                            'values' => [
                                                'MSHO Non Skilled',
                                                'Managed Care Co-ins due from Medicaid (510)',
                                                'Lakeland Care Medicaid',
                                                'Managed Medicaid Therapy (330)',
                                                'Care Wisconsin Medicaid',
                                                'Coinsurance due from Managed Medicaid(510)',
                                                'Managed Medicaid 1500 Therapy',
                                                'UHC Community Medicaid  Plan',
                                                'Community Care Medicaid',
                                                'Wisconsin Managed Medicaid RUGS',
                                                'WI Managed /HMO Medicaid Standard Per Diem',
                                                'Community Care Medicaid HMO',
                                                'Inclusa Medicaid',
                                                'Hospice Inclusa Managed Medicaid',
                                                'Insurance Outpatient Coins from Medicaid',
                                                'MyChoice MCFC',
                                                'Health Care Package Medicaid',
                                                'Inclusa ALF Medicaid',
                                                'Lakeland Care Medicaid ALF',
                                                'Community Care Assisted Living',
                                            ],
                                        ],
                                    ],
                                    'then' => [
                                        'positions' => ['Biller', 'BOM']
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [11, 25, 26],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[1]['emails'][0]]
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [12],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[1]['emails'][1]]
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [15],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[1]['emails'][2]]
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [22, 27],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[1]['emails'][3]]
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [23],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[1]['emails'][2]]
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [10],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[1]['emails'][6]]
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [5],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[1]['emails'][4]]
                                    ],
                                ]
                            ],
                            'then' => [
                                'positions' => ['Biller', 'BOM']
                            ],

                        ],
                        [
                            'rule' => 'AND',
                            'conditions'  => [
                                [
                                    'column' => 'payer_type',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => ['Managed Care'],
                                ],
                            ],
                            'if' => [
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [11, 25, 26],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[1]['emails'][0]]
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [12],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[1]['emails'][1]]
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [15],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[1]['emails'][2]]
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [22, 27],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[1]['emails'][3]]
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [23],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[1]['emails'][2]]
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [10],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[1]['emails'][6]]
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [5],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[1]['emails'][4]]
                                    ],
                                ]
                            ],
                            'then' => [
                                'positions' => ['Biller', 'BOM']
                            ],
                        ],
                        [
                            'rule' => 'AND',
                            'conditions'  => [
                                [
                                    'column' => 'payer_type',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => ['Private'],
                                ],
                            ],
                            'then' => [
                                'positions' => ['BOM']
                            ],
                        ],
                        [
                            'rule' => 'AND',
                            'conditions'  => [
                                [
                                    'column' => 'payer_type',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => ['Medicare A', 'Medicare B'],
                                ],
                            ],
                            'then' => [
                                'emails' => [$this->companies[1]['emails'][5]]
                            ],
                        ],
                        [
                            'rule' => 'AND',
                            'conditions'  => [
                                [
                                    'column' => 'payer_type',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => ['Outpatient'],
                                ],
                                [
                                    'column' => 'payer_desc',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => ['Outpatient Medicare B'],
                                ],
                            ],
                            'then' => [
                                'emails' => [$this->companies[1]['emails'][5]]
                            ],
                        ],
                        [
                            'rule' => 'AND',
                            'conditions'  => [
                                [
                                    'column' => 'payer_type',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => ['Outpatient'],
                                ],
                                [
                                    'column' => 'payer_desc',
                                    'rule' => 'AND',
                                    'equal' => '!=',
                                    'values' => ['Outpatient Medicare B'],
                                ],
                            ],
                            'then' => [
                                'positions' => ['Biller', 'BOM']
                            ],
                        ]
                    ]
                ],
                'report_code' => '1',
                'code' => 3,
            ],
            [
                'name' => 'Facility based',
                'current_rule' => '
                    IF Facility is in (EDINA, PARKVIEW, OMRO) THEN assign to '.$this->companies[1]['emails'][0].'<br>
                    IF Facility is in (OSHKOSH) THEN assign to '.$this->companies[1]['emails'][1].'<br>
                    IF Facility is in (WI RAPIDS) THEN assign to '.$this->companies[1]['emails'][2].'<br>
                    IF Facility is in (LAKESIDE, APPLETON) THEN assign to '.$this->companies[1]['emails'][3].'<br>
                    IF Facility is in (FONDDULAC) THEN assign to '.$this->companies[1]['emails'][2].'<br>
                    IF Facility is in (Maple Manor) THEN assign to '.$this->companies[1]['emails'][6].'<br>
                    IF Facility is in (Talahi) THEN assign to '.$this->companies[1]['emails'][4].'<br>
                    ELSE assign to the Biller for Resident\'s Facility, or else to the BOM for the Resident\'s Facility<br>
                ',
                'rule' => [
                    'if' => [
                        [
                            'rule' => 'AND',
                            'conditions' => [],
                            'if' => [
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [11, 25, 26],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[1]['emails'][0]]
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [12],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[1]['emails'][1]]
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [15],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[1]['emails'][2]]
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [22, 27],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[1]['emails'][3]]
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [23],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[1]['emails'][2]]
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [10],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[1]['emails'][6]]
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [5],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[1]['emails'][4]]
                                    ],
                                ]
                            ],
                            'then' => [
                                'positions' => ['Biller', 'BOM']
                            ],
                        ]
                    ],
                ],
                'report_code' => '',
                'code' => 4,
            ],
            [
                'name' => 'Medicaid Specialists',
                'current_rule' => '
                    IF ( Payer Type = "Medicaid" THEN<br>
                    <br>
                    IF ( Payer Desc is NOT in<br>
                    (<br>
                    MSHO Non Skilled<br>
                    Managed Care Co-ins due from Medicaid (510)<br>
                    Lakeland Care Medicaid<br>
                    Managed Medicaid Therapy (330)<br>
                    Care Wisconsin Medicaid<br>
                    Coinsurance due from Managed Medicaid(510)<br>
                    Managed Medicaid 1500 Therapy<br>
                    UHC Community Medicaid Plan<br>
                    Community Care Medicaid<br>
                    Wisconsin Managed Medicaid RUGS<br>
                    WI Managed /HMO Medicaid Standard Per Diem<br>
                    Community Care Medicaid HMO<br>
                    Inclusa Medicaid<br>
                    Hospice Inclusa Managed Medicaid<br>
                    Insurance Outpatient Coins from Medicaid<br>
                    MyChoice MCFC<br>
                    Health Care Package Medicaid<br>
                    Inclusa ALF Medicaid<br>
                    Lakeland Care Medicaid ALF<br>
                    Community Care Assisted Living<br>
                    )<br>
                    )<br>
                    THEN assign to the Biller for Resident\'s Facility, or else to the BOM for the Resident\'s Facility // it\'s true Medicaid<br
                    ELSE // it\'s not true Medicaid, rather it\'s Managed Medicaid<br
                    (<br>
                    IF Facility is in (EDINA, PARKVIEW, OMRO) THEN assign to '.$this->companies[1]['emails'][0].'<br>
                    IF Facility is in (OSHKOSH) THEN assign to '.$this->companies[1]['emails'][1].'<br>
                    IF Facility is in (WI RAPIDS) THEN assign to '.$this->companies[1]['emails'][2].'<br>
                    IF Facility is in (LAKESIDE, APPLETON) THEN assign to '.$this->companies[1]['emails'][3].'<br>
                    IF Facility is in (FONDDULAC) THEN assign to '.$this->companies[1]['emails'][2].'<br>
                    IF Facility is in (Maple Manor) THEN assign to '.$this->companies[1]['emails'][6].'<br>
                    IF Facility is in (Talahi) THEN assign to '.$this->companies[1]['emails'][4].'<br>
                    ELSE assign to the Biller for Resident\'s Facility, or else to the BOM for the Resident\'s Facility<br>
                    )<br>
                    )<br>
                    <br>
                    IF Payer type = "Managed Care" THEN<br>
                    (<br>
                    IF Facility is in (EDINA, PARKVIEW, OMRO) THEN assign to '.$this->companies[1]['emails'][0].'<br>
                    IF Facility is in (OSHKOSH) THEN assign to '.$this->companies[1]['emails'][1].'<br>
                    IF Facility is in (WI RAPIDS) THEN assign to '.$this->companies[1]['emails'][2].'<br>
                    IF Facility is in (LAKESIDE, APPLETON) THEN assign to '.$this->companies[1]['emails'][3].'<br>
                    IF Facility is in (FONDDULAC) THEN assign to '.$this->companies[1]['emails'][2].'<br>
                    IF Facility is in (Maple Manor) THEN assign to '.$this->companies[1]['emails'][6].'<br>
                    IF Facility is in (Talahi) THEN assign to '.$this->companies[1]['emails'][4].'<br>
                    ELSE assign to the Biller for Resident\'s Facility, or else to the BOM for the Resident\'s Facility<br>
                    )
                ',
                'rule' => [
                    'if' => [
                        [
                            'rule' => 'AND',
                            'conditions'  => [
                                [
                                    'column' => 'payer_type',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => ['Medicaid'],
                                ],
                            ],
                            'if' => [
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'payer_desc',
                                            'rule' => 'AND',
                                            'equal' => '!=',
                                            'values' => [
                                                'MSHO Non Skilled',
                                                'Managed Care Co-ins due from Medicaid (510)',
                                                'Lakeland Care Medicaid',
                                                'Managed Medicaid Therapy (330)',
                                                'Care Wisconsin Medicaid',
                                                'Coinsurance due from Managed Medicaid(510)',
                                                'Managed Medicaid 1500 Therapy',
                                                'UHC Community Medicaid  Plan',
                                                'Community Care Medicaid',
                                                'Wisconsin Managed Medicaid RUGS',
                                                'WI Managed /HMO Medicaid Standard Per Diem',
                                                'Community Care Medicaid HMO',
                                                'Inclusa Medicaid',
                                                'Hospice Inclusa Managed Medicaid',
                                                'Insurance Outpatient Coins from Medicaid',
                                                'MyChoice MCFC',
                                                'Health Care Package Medicaid',
                                                'Inclusa ALF Medicaid',
                                                'Lakeland Care Medicaid ALF',
                                                'Community Care Assisted Living',
                                            ],
                                        ],
                                    ],
                                    'then' => [
                                        'positions' => ['Biller', 'BOM']
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [11, 25, 26],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[1]['emails'][0]]
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [12],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[1]['emails'][1]]
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [15],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[1]['emails'][2]]
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [22, 27],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[1]['emails'][3]]
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [23],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[1]['emails'][2]]
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [10],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[1]['emails'][6]]
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [5],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[1]['emails'][4]]
                                    ],
                                ]
                            ],
                            'then' => [
                                'positions' => ['Biller', 'BOM']
                            ],

                        ],
                        [
                            'rule' => 'AND',
                            'conditions'  => [
                                [
                                    'column' => 'payer_type',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => ['Managed Care'],
                                ],
                            ],
                            'if' => [
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [11, 25, 26],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[1]['emails'][0]]
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [12],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[1]['emails'][1]]
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [15],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[1]['emails'][2]]
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [22, 27],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[1]['emails'][3]]
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [23],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[1]['emails'][2]]
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [10],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[1]['emails'][6]]
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [5],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[1]['emails'][4]]
                                    ],
                                ]
                            ],
                            'then' => [
                                'positions' => ['Biller', 'BOM']
                            ],
                        ]
                    ]
                ],
                'report_code' => '1',
                'code' => 5,
            ],
            [
                'name' => 'Pamela Rice',
                'current_rule' => $this->companies[1]['emails'][7],
                'rule' => [
                    'if' => [
                        'rule' => 'AND',
                        'conditions'  => [],
                        'then' => [
                            'emails' => [$this->companies[1]['emails'][7]]
                        ],
                    ]
                ],
                'report_code' => '',
                'code' => 6,
            ],
            [
                'name' => 'Christine Solis',
                'current_rule' => $this->companies[1]['emails'][5],
                'rule' => [
                    'if' => [
                        'rule' => 'AND',
                        'conditions'  => [],
                        'then' => [
                            'emails' => [$this->companies[1]['emails'][5]]
                        ],
                    ]
                ],
                'report_code' => '',
                'code' => 7,
            ]
        ];
        $this->task_owner_rules_company_12345 = [
            [
                'name' => 'BOM for this Resident\'s Facility',
                'current_rule' => 'BOM for the Resident\'s facility',
                'rule' => [
                    'if' => [
                        [
                            'rule' => 'AND',
                            'conditions'  => [],
                            'then' => [
                                'positions' => ['BOM']
                            ],
                        ]
                    ]
                ],
                'report_code' => '',
                'code' => 1,
            ],
            [
                'name' => 'Biller for this Resident\'s Facility',
                'current_rule' => 'Biller for the Resident\'s facility,<br>
                                   If there\'s no Biller then the BOM for the facility',
                'rule' => [
                    'if' => [[
                        'rule' => 'AND',
                        'conditions'  => [],
                        'then' => [
                            'positions' => ['Biller', 'BOM']
                        ],
                    ]]
                ],
                'report_code' => '',
                'code' => 2,
            ],
            [
                'name' => 'Payer based roles',
                'current_rule' => '
                    IF ( Payer Type = ""Medicaid"" THEN<br>
                    <br>
                    IF ( Payer Desc is NOT in<br>
                    (<br>
                    MSHO Non Skilled<br>
                    Managed Care Co-ins due from Medicaid (510)<br>
                    Lakeland Care Medicaid<br>
                    Managed Medicaid Therapy (330)<br>
                    Care Wisconsin Medicaid<br>
                    Coinsurance due from Managed Medicaid(510)<br>
                    Managed Medicaid 1500 Therapy<br>
                    UHC Community Medicaid Plan<br>
                    Community Care Medicaid<br>
                    Wisconsin Managed Medicaid RUGS<br>
                    WI Managed /HMO Medicaid Standard Per Diem<br>
                    Community Care Medicaid HMO<br>
                    Inclusa Medicaid<br>
                    Hospice Inclusa Managed Medicaid<br>
                    Insurance Outpatient Coins from Medicaid<br>
                    MyChoice MCFC<br>
                    Health Care Package Medicaid<br>
                    Inclusa ALF Medicaid<br>
                    Lakeland Care Medicaid ALF<br>
                    Community Care Assisted Living<br>
                    )<br>
                    )<br>
                    THEN assign to the Biller for Resident\'s Facility, or else to the BOM for the Resident\'s Facility // it\'s true Medicaid<br>
                    ELSE // it\'s not true Medicaid, rather it\'s Managed Medicaid<br>
                    (<br>
                    IF Facility is in (EDINA, PARKVIEW, OMRO) THEN assign to '.$this->companies[12345]['emails'][0].'<br>
                    IF Facility is in (OSHKOSH) THEN assign to '.$this->companies[12345]['emails'][1].'<br>
                    IF Facility is in (WI RAPIDS) THEN assign to '.$this->companies[12345]['emails'][2].'<br>
                    IF Facility is in (LAKESIDE, APPLETON) THEN assign to '.$this->companies[12345]['emails'][3].'<br>
                    IF Facility is in (FONDDULAC) THEN assign to '.$this->companies[12345]['emails'][2].'<br>
                    IF Facility is in (Maple Manor) THEN assign to '.$this->companies[12345]['emails'][6].'<br>
                    IF Facility is in (Talahi) THEN assign to '.$this->companies[12345]['emails'][4].'<br>
                    ELSE assign to the Biller for Resident\'s Facility, or else to the BOM for the Resident\'s Facility<br>
                    )<br>
                    )<br>
                    <br>
                    IF Payer type = ""Managed Care"" THEN<br>
                    (<br>
                    IF Facility is in (EDINA, PARKVIEW, OMRO) THEN assign to '.$this->companies[12345]['emails'][0].'<br>
                    IF Facility is in (OSHKOSH) THEN assign to '.$this->companies[12345]['emails'][1].'<br>
                    IF Facility is in (WI RAPIDS) THEN assign to '.$this->companies[12345]['emails'][2].'<br>
                    IF Facility is in (LAKESIDE, APPLETON) THEN assign to '.$this->companies[12345]['emails'][3].'<br>
                    IF Facility is in (FONDDULAC) THEN assign to '.$this->companies[12345]['emails'][2].'<br>
                    IF Facility is in (Maple Manor) THEN assign to '.$this->companies[12345]['emails'][6].'<br>
                    IF Facility is in (Talahi) THEN assign to '.$this->companies[12345]['emails'][4].'<br>
                    ELSE assign to the Biller for Resident\'s Facility, or else to the BOM for the Resident\'s Facility<br>
                    )<br>
                    <br>
                    IF Payer type = ""Private"" THEN assign to the BOM for the Resident\'s Facility<br>
                    <br>
                    IF (<br>
                    Payer type in (""Medicare A"", Medicare B"")<br>
                    OR<br>
                    ( Payer Type = ""Outpatient"" AND Payer Desc = ""Outpatient Medicare B"" )<br>
                    )<br>
                    THEN assign to christine@edenseniorhc.com<br>
                    <br>
                    IF ( Payer Type = ""Outpatient"" AND Payer Desc is NOT ""Outpatient Medicare B"" )<br>
                    THEN assign to the Biller for Resident\'s Facility, or else to the BOM for the Resident\'s Facility
                ',
                'rule' => [
                    'if' => [
                        [
                            'rule' => 'AND',
                            'conditions'  => [
                                [
                                    'column' => 'payer_type',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => ['Medicaid'],
                                ],
                            ],
                            'if' => [
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'payer_desc',
                                            'rule' => 'AND',
                                            'equal' => '!=',
                                            'values' => [
                                                'MSHO Non Skilled',
                                                'Managed Care Co-ins due from Medicaid (510)',
                                                'Lakeland Care Medicaid',
                                                'Managed Medicaid Therapy (330)',
                                                'Care Wisconsin Medicaid',
                                                'Coinsurance due from Managed Medicaid(510)',
                                                'Managed Medicaid 1500 Therapy',
                                                'UHC Community Medicaid  Plan',
                                                'Community Care Medicaid',
                                                'Wisconsin Managed Medicaid RUGS',
                                                'WI Managed /HMO Medicaid Standard Per Diem',
                                                'Community Care Medicaid HMO',
                                                'Inclusa Medicaid',
                                                'Hospice Inclusa Managed Medicaid',
                                                'Insurance Outpatient Coins from Medicaid',
                                                'MyChoice MCFC',
                                                'Health Care Package Medicaid',
                                                'Inclusa ALF Medicaid',
                                                'Lakeland Care Medicaid ALF',
                                                'Community Care Assisted Living',
                                            ],
                                        ],
                                    ],
                                    'then' => [
                                        'positions' => ['Biller', 'BOM']
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [11, 25, 26],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[12345]['emails'][0]]
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [12],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[12345]['emails'][1]]
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [15],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[12345]['emails'][2]]
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [22, 27],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[12345]['emails'][3]]
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [23],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[12345]['emails'][2]]
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [10],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[12345]['emails'][6]]
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [5],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[12345]['emails'][4]]
                                    ],
                                ]
                            ],
                            'then' => [
                                'positions' => ['Biller', 'BOM']
                            ],

                        ],
                        [
                            'rule' => 'AND',
                            'conditions'  => [
                                [
                                    'column' => 'payer_type',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => ['Managed Care'],
                                ],
                            ],
                            'if' => [
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [11, 25, 26],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[12345]['emails'][0]]
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [12],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[12345]['emails'][1]]
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [15],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[12345]['emails'][2]]
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [22, 27],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[12345]['emails'][3]]
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [23],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[12345]['emails'][2]]
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [10],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[12345]['emails'][6]]
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [5],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[12345]['emails'][4]]
                                    ],
                                ]
                            ],
                            'then' => [
                                'positions' => ['Biller', 'BOM']
                            ],
                        ],
                        [
                            'rule' => 'AND',
                            'conditions'  => [
                                [
                                    'column' => 'payer_type',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => ['Private'],
                                ],
                            ],
                            'then' => [
                                'positions' => ['BOM']
                            ],
                        ],
                        [
                            'rule' => 'AND',
                            'conditions'  => [
                                [
                                    'column' => 'payer_type',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => ['Medicare A', 'Medicare B'],
                                ],
                            ],
                            'then' => [
                                'emails' => [$this->companies[12345]['emails'][5]]
                            ],
                        ],
                        [
                            'rule' => 'AND',
                            'conditions'  => [
                                [
                                    'column' => 'payer_type',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => ['Outpatient'],
                                ],
                                [
                                    'column' => 'payer_desc',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => ['Outpatient Medicare B'],
                                ],
                            ],
                            'then' => [
                                'emails' => [$this->companies[12345]['emails'][5]]
                            ],
                        ],
                        [
                            'rule' => 'AND',
                            'conditions'  => [
                                [
                                    'column' => 'payer_type',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => ['Outpatient'],
                                ],
                                [
                                    'column' => 'payer_desc',
                                    'rule' => 'AND',
                                    'equal' => '!=',
                                    'values' => ['Outpatient Medicare B'],
                                ],
                            ],
                            'then' => [
                                'positions' => ['Biller', 'BOM']
                            ],
                        ]
                    ]
                ],
                'report_code' => '1',
                'code' => 3,
            ],
            [
                'name' => 'Facility based',
                'current_rule' => '
                    IF Facility is in (EDINA, PARKVIEW, OMRO) THEN assign to '.$this->companies[12345]['emails'][0].'<br>
                    IF Facility is in (OSHKOSH) THEN assign to '.$this->companies[12345]['emails'][1].'<br>
                    IF Facility is in (WI RAPIDS) THEN assign to '.$this->companies[12345]['emails'][2].'<br>
                    IF Facility is in (LAKESIDE, APPLETON) THEN assign to '.$this->companies[12345]['emails'][3].'<br>
                    IF Facility is in (FONDDULAC) THEN assign to '.$this->companies[12345]['emails'][2].'<br>
                    IF Facility is in (Maple Manor) THEN assign to '.$this->companies[12345]['emails'][6].'<br>
                    IF Facility is in (Talahi) THEN assign to '.$this->companies[12345]['emails'][4].'<br>
                    ELSE assign to the Biller for Resident\'s Facility, or else to the BOM for the Resident\'s Facility<br>
                ',
                'rule' => [
                    'if' => [
                        [
                            'rule' => 'AND',
                            'conditions' => [],
                            'if' => [
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [11, 25, 26],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[12345]['emails'][0]]
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [12],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[12345]['emails'][1]]
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [15],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[12345]['emails'][2]]
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [22, 27],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[12345]['emails'][3]]
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [23],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[12345]['emails'][2]]
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [10],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[12345]['emails'][6]]
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [5],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[12345]['emails'][4]]
                                    ],
                                ]
                            ],
                            'then' => [
                                'positions' => ['Biller', 'BOM']
                            ],
                        ]
                    ],
                ],
                'report_code' => '',
                'code' => 4,
            ],
            [
                'name' => 'Medicaid Specialists',
                'current_rule' => '
                    IF ( Payer Type = "Medicaid" THEN<br>
                    <br>
                    IF ( Payer Desc is NOT in<br>
                    (<br>
                    MSHO Non Skilled<br>
                    Managed Care Co-ins due from Medicaid (510)<br>
                    Lakeland Care Medicaid<br>
                    Managed Medicaid Therapy (330)<br>
                    Care Wisconsin Medicaid<br>
                    Coinsurance due from Managed Medicaid(510)<br>
                    Managed Medicaid 1500 Therapy<br>
                    UHC Community Medicaid Plan<br>
                    Community Care Medicaid<br>
                    Wisconsin Managed Medicaid RUGS<br>
                    WI Managed /HMO Medicaid Standard Per Diem<br>
                    Community Care Medicaid HMO<br>
                    Inclusa Medicaid<br>
                    Hospice Inclusa Managed Medicaid<br>
                    Insurance Outpatient Coins from Medicaid<br>
                    MyChoice MCFC<br>
                    Health Care Package Medicaid<br>
                    Inclusa ALF Medicaid<br>
                    Lakeland Care Medicaid ALF<br>
                    Community Care Assisted Living<br>
                    )<br>
                    )<br>
                    THEN assign to the Biller for Resident\'s Facility, or else to the BOM for the Resident\'s Facility // it\'s true Medicaid<br
                    ELSE // it\'s not true Medicaid, rather it\'s Managed Medicaid<br
                    (<br>
                    IF Facility is in (EDINA, PARKVIEW, OMRO) THEN assign to '.$this->companies[12345]['emails'][0].'<br>
                    IF Facility is in (OSHKOSH) THEN assign to '.$this->companies[12345]['emails'][1].'<br>
                    IF Facility is in (WI RAPIDS) THEN assign to '.$this->companies[12345]['emails'][2].'<br>
                    IF Facility is in (LAKESIDE, APPLETON) THEN assign to '.$this->companies[12345]['emails'][3].'<br>
                    IF Facility is in (FONDDULAC) THEN assign to '.$this->companies[12345]['emails'][2].'<br>
                    IF Facility is in (Maple Manor) THEN assign to '.$this->companies[12345]['emails'][6].'<br>
                    IF Facility is in (Talahi) THEN assign to '.$this->companies[12345]['emails'][4].'<br>
                    ELSE assign to the Biller for Resident\'s Facility, or else to the BOM for the Resident\'s Facility<br>
                    )<br>
                    )<br>
                    <br>
                    IF Payer type = "Managed Care" THEN<br>
                    (<br>
                    IF Facility is in (EDINA, PARKVIEW, OMRO) THEN assign to '.$this->companies[12345]['emails'][0].'<br>
                    IF Facility is in (OSHKOSH) THEN assign to '.$this->companies[12345]['emails'][1].'<br>
                    IF Facility is in (WI RAPIDS) THEN assign to '.$this->companies[12345]['emails'][2].'<br>
                    IF Facility is in (LAKESIDE, APPLETON) THEN assign to '.$this->companies[12345]['emails'][3].'<br>
                    IF Facility is in (FONDDULAC) THEN assign to '.$this->companies[12345]['emails'][2].'<br>
                    IF Facility is in (Maple Manor) THEN assign to '.$this->companies[12345]['emails'][6].'<br>
                    IF Facility is in (Talahi) THEN assign to '.$this->companies[12345]['emails'][4].'<br>
                    ELSE assign to the Biller for Resident\'s Facility, or else to the BOM for the Resident\'s Facility<br>
                    )
                ',
                'rule' => [
                    'if' => [
                        [
                            'rule' => 'AND',
                            'conditions'  => [
                                [
                                    'column' => 'payer_type',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => ['Medicaid'],
                                ],
                            ],
                            'if' => [
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'payer_desc',
                                            'rule' => 'AND',
                                            'equal' => '!=',
                                            'values' => [
                                                'MSHO Non Skilled',
                                                'Managed Care Co-ins due from Medicaid (510)',
                                                'Lakeland Care Medicaid',
                                                'Managed Medicaid Therapy (330)',
                                                'Care Wisconsin Medicaid',
                                                'Coinsurance due from Managed Medicaid(510)',
                                                'Managed Medicaid 1500 Therapy',
                                                'UHC Community Medicaid  Plan',
                                                'Community Care Medicaid',
                                                'Wisconsin Managed Medicaid RUGS',
                                                'WI Managed /HMO Medicaid Standard Per Diem',
                                                'Community Care Medicaid HMO',
                                                'Inclusa Medicaid',
                                                'Hospice Inclusa Managed Medicaid',
                                                'Insurance Outpatient Coins from Medicaid',
                                                'MyChoice MCFC',
                                                'Health Care Package Medicaid',
                                                'Inclusa ALF Medicaid',
                                                'Lakeland Care Medicaid ALF',
                                                'Community Care Assisted Living',
                                            ],
                                        ],
                                    ],
                                    'then' => [
                                        'positions' => ['Biller', 'BOM']
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [11, 25, 26],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[12345]['emails'][0]]
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [12],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[12345]['emails'][1]]
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [15],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[12345]['emails'][2]]
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [22, 27],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[12345]['emails'][3]]
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [23],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[12345]['emails'][2]]
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [10],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[12345]['emails'][6]]
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [5],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[12345]['emails'][4]]
                                    ],
                                ]
                            ],
                            'then' => [
                                'positions' => ['Biller', 'BOM']
                            ],

                        ],
                        [
                            'rule' => 'AND',
                            'conditions'  => [
                                [
                                    'column' => 'payer_type',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => ['Managed Care'],
                                ],
                            ],
                            'if' => [
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [11, 25, 26],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[12345]['emails'][0]]
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [12],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[12345]['emails'][1]]
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [15],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[12345]['emails'][2]]
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [22, 27],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[12345]['emails'][3]]
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [23],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[12345]['emails'][2]]
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [10],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[12345]['emails'][6]]
                                    ],
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [5],
                                        ],
                                    ],
                                    'then' => [
                                        'emails' => [$this->companies[12345]['emails'][4]]
                                    ],
                                ]
                            ],
                            'then' => [
                                'positions' => ['Biller', 'BOM']
                            ],
                        ]
                    ]
                ],
                'report_code' => '1',
                'code' => 5,
            ],
            [
                'name' => 'Pamela Rice',
                'current_rule' => $this->companies[12345]['emails'][7],
                'rule' => [
                    'if' => [
                        'rule' => 'AND',
                        'conditions'  => [],
                        'then' => [
                            'emails' => [$this->companies[12345]['emails'][7]]
                        ],
                    ]
                ],
                'report_code' => '',
                'code' => 6,
            ],
            [
                'name' => 'Christine Solis',
                'current_rule' => $this->companies[12345]['emails'][5],
                'rule' => [
                    'if' => [
                        'rule' => 'AND',
                        'conditions'  => [],
                        'then' => [
                            'emails' => [$this->companies[12345]['emails'][5]]
                        ],
                    ]
                ],
                'report_code' => '',
                'code' => 7,
            ]
        ];
        $this->task_owner_rules_company_2 = [
            [
                'code' => 11,
                'rule' => [
                    'if' => [[
                        'rule' => 'AND',
                        'conditions'  => [],
                        'then' => [
                            'positions' => [Position::POSITION_ADMISSIONS]
                        ],
                    ]]
                ],
            ],
            [
                'code' => 12,
                'rule' => [
                    'if' => [[
                        'rule' => 'AND',
                        'conditions'  => [],
                        'then' => [
                            'positions' => [Position::POSITION_BOM]
                        ],
                    ]]
                ],
            ],
            [
                'code' => 13,
                'rule' => [
                    'if' => [
                        [
                            'rule' => 'AND',
                            'conditions' => [],
                            'if' => [
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [37,38,18,495,498,39,61,35,66],
                                        ],
                                    ],
                                    'then' => [
                                        'positions' => [Position::POSITION_ADBOM]
                                    ],
                                ],
                            ],
                            'then' => [
                                'positions' => [Position::POSITION_ADMISSIONS]
                            ],
                        ]
                    ],
                ],
            ],
            [
                'code' => 14,
                'rule' => [
                    'if' => [
                        [
                            'rule' => 'AND',
                            'conditions' => [],
                            'if' => [
                                [
                                    'rule' => 'AND',
                                    'conditions'  => [
                                        [
                                            'column' => 'facility_code',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => [37,38,18,495,498,39,61,35,66],
                                        ],
                                    ],
                                    'then' => [
                                        'positions' => [Position::POSITION_ADBOM]
                                    ],
                                ],
                            ],
                            'then' => [
                                'positions' => [Position::POSITION_BOM]
                            ],
                        ]
                    ],
                ],
            ],
            [
                'code' => 16,
                'rule' => [
                    'if' => [[
                        'rule' => 'AND',
                        'conditions'  => [],
                        'then' => [
                            'positions' => [Position::POSITION_CASE_MANAGER]
                        ],
                    ]]
                ],
            ],
            [
                'code' => 17,
                'rule' => [
                    'if' => [[
                        'rule' => 'AND',
                        'conditions'  => [],
                        'then' => [
                            'positions' => [Position::POSITION_VENT_MANAGER]
                        ],
                    ]]
                ],
            ],
            [
                'code' => 23,
                'rule' => [
                    'if' => [[
                        'rule' => 'AND',
                        'conditions'  => [],
                        'then' => [
                            'positions' => [Position::POSITION_AR_SPECIALIST]
                        ],
                    ]]
                ],
            ],
        ];
        $this->task_owner_rules_company_3 = [
            [//Andi Calsado
                'code' => 71,
                'rule' => [
                    'if' => [
                        'rule' => 'AND',
                        'conditions'  => [],
                        'then' => [
                            'emails' => [$this->companies[3]['emails'][0]]
                        ],
                    ]
                ],
            ],
            [//Angelica Ledesma
                'code' => 72,
                'rule' => [
                    'if' => [
                        'rule' => 'AND',
                        'conditions'  => [],
                        'then' => [
                            'emails' => [$this->companies[3]['emails'][1]]
                        ],
                    ]
                ],
            ],
            [//Rudy Acosta
                'code' => 73,
                'rule' => [
                    'if' => [
                        'rule' => 'AND',
                        'conditions'  => [],
                        'then' => [
                            'emails' => [$this->companies[3]['emails'][2]]
                        ],
                    ]
                ],
            ],
//            [
//                'code' => 21,
//                'rule' => [
//                    'if' => [[
//                        'rule' => 'AND',
//                        'conditions'  => [],
//                        'then' => [
//                            'positions' => [Position::POSITION_AUTHORIZATION_SPECIALIST]
//                        ],
//                    ]]
//                ],
//            ],
//            [
//                'code' => 22,
//                'rule' => [
//                    'if' => [[
//                        'rule' => 'AND',
//                        'conditions'  => [],
//                        'then' => [
//                            'positions' => [Position::POSITION_BENEFITS_SPECIALIST]
//                        ],
//                    ]]
//                ],
//            ],
//            [
//                'code' => 10,
//                'rule' => [
//                    'if' => [[
//                        'rule' => 'AND',
//                        'conditions'  => [],
//                        'then' => [
//                            'positions' => [Position::POSITION_COLLECTOR]
//                        ],
//                    ]]
//                ],
//            ],
//            [
//                'code' => 19,
//                'rule' => [
//                    'if' => [[
//                        'rule' => 'AND',
//                        'conditions'  => [],
//                        'then' => [
//                            'positions' => [Position::POSITION_LITIGATION_CLAIMS_SPECIALIST]
//                        ],
//                    ]]
//                ],
//            ],
//            [
//                'code' => 20,
//                'rule' => [
//                    'if' => [[
//                        'rule' => 'AND',
//                        'conditions'  => [],
//                        'then' => [
//                            'positions' => [Position::POSITION_PATIENT_AR_SPECIALIST]
//                        ],
//                    ]]
//                ],
//            ],
//            [
//                'code' => 18,
//                'rule' => [
//                    'if' => [[
//                        'rule' => 'AND',
//                        'conditions'  => [],
//                        'then' => [
//                            'positions' => [Position::POSITION_WORK_COMP_SPECIALIST]
//                        ],
//                    ]]
//                ],
//            ],
//            [
//                'code' => 24,
//                'name' => 'Krista Blan',
//                'current_rule' => $this->companies[3]['emails'][0],
//                'rule' => [
//                    'if' => [
//                        'rule' => 'AND',
//                        'conditions'  => [],
//                        'then' => [
//                            'emails' => [$this->companies[3]['emails'][0]]
//                        ],
//                    ]
//                ],
//            ],
//            [
//                'code' => 40,
//                'rule' => [
//                    'if' => [
//                        'rule' => 'AND',
//                        'conditions'  => [],
//                        'then' => [
//                            'emails' => [$this->companies[3]['emails'][1]]
//                        ],
//                    ]
//                ],
//            ],
//            [
//                'code' => 41,
//                'current_rule' => $this->companies[3]['emails'][2],
//                'rule' => [
//                    'if' => [
//                        'rule' => 'AND',
//                        'conditions'  => [],
//                        'then' => [
//                            'emails' => [$this->companies[3]['emails'][2]]
//                        ],
//                    ]
//                ],
//            ],
//            [
//                'code' => 42,
//                'rule' => [
//                    'if' => [
//                        'rule' => 'AND',
//                        'conditions'  => [],
//                        'then' => [
//                            'emails' => [$this->companies[3]['emails'][3]]
//                        ],
//                    ]
//                ],
//            ],
//            [
//                'code' => 44,
//                'current_rule' => $this->companies[3]['emails'][4],
//                'rule' => [
//                    'if' => [
//                        'rule' => 'AND',
//                        'conditions'  => [],
//                        'then' => [
//                            'emails' => [$this->companies[3]['emails'][4]]
//                        ],
//                    ]
//                ],
//            ],
//            [
//                'code' => 43,
//                'rule' => [
//                    'if' => [
//                        'rule' => 'AND',
//                        'conditions'  => [],
//                        'then' => [
//                            'emails' => [$this->companies[3]['emails'][5]]
//                        ],
//                    ]
//                ],
//            ],
//            [
//                'code' => 45,
//                'rule' => [
//                    'if' => [
//                        'rule' => 'AND',
//                        'conditions'  => [],
//                        'then' => [
//                            'emails' => [$this->companies[3]['emails'][6]]
//                        ],
//                    ]
//                ],
//            ],
//            [
//                'code' => 46,
//                'rule' => [
//                    'if' => [
//                        'rule' => 'AND',
//                        'conditions'  => [],
//                        'then' => [
//                            'emails' => [$this->companies[3]['emails'][7]]
//                        ],
//                    ]
//                ],
//            ],
//            [
//                'code' => 55,
//                'rule' => [
//                    'if' => [
//                        'rule' => 'AND',
//                        'conditions'  => [],
//                        'then' => [
//                            'emails' => [$this->companies[3]['emails'][8]]
//                        ],
//                    ]
//                ],
//            ],
//            [
//                'code' => 56,
//                'rule' => [
//                    'if' => [
//                        'rule' => 'AND',
//                        'conditions'  => [],
//                        'then' => [
//                            'emails' => [$this->companies[3]['emails'][9]]
//                        ],
//                    ]
//                ],
//            ],
//            [
//                'code' => 57,
//                'rule' => [
//                    'if' => [
//                        'rule' => 'AND',
//                        'conditions'  => [],
//                        'then' => [
//                            'emails' => [$this->companies[3]['emails'][10]]
//                        ],
//                    ]
//                ],
//            ],
//            [
//                'code' => 58,
//                'rule' => [
//                    'if' => [
//                        'rule' => 'AND',
//                        'conditions'  => [],
//                        'then' => [
//                            'emails' => [$this->companies[3]['emails'][11]]
//                        ],
//                    ]
//                ],
//            ],
        ];
        $this->task_owner_rules_company_17 = [
            //previous rule was 'MCD Specialist' and current rule is Medicaid Specialist
            [
                'name' => Position::POSITION_MEDICAID_SPECIALIST,
                'current_rule' => 'The medicaid specialist for the resident\'s facility.',
                'rule' => [
                    'if' => [
                        [
                            'rule' => 'AND',
                            'conditions'  => [],
                            'then' => [
                                'positions' => [Position::POSITION_MEDICAID_SPECIALIST]
                            ],
                        ]
                    ]
                ],
                'code' => 59,
            ],
        ];
        $this->task_owner_rules_company_18 = [
            [
                'name' => 'Medicaid Specialist',
                'current_rule' => 'The medicaid specialist for the resident\'s facility.',
                'rule' => [
                    'if' => [
                        [
                            'rule' => 'AND',
                            'conditions'  => [],
                            'then' => [
                                'positions' => [Position::POSITION_MEDICAID_SPECIALIST]
                            ],
                        ]
                    ]
                ],
                'code' => 81,
            ],
            [
                'code' => 88, //Chani Gellis
                'rule' => [
                    'if' => [
                        'rule' => 'AND',
                        'conditions'  => [],
                        'then' => [
                            'emails' => [$this->companies[18]['emails'][0]]//Chani Gellis
                        ],
                    ]
                ],
            ],
        ];
        $this->task_owner_rules_company_19 = [
            [
                'name' => 'Medicaid Specialist',
                'current_rule' => 'The medicaid specialist for this resident\'s facility.',
                'rule' => [
                    'if' => [
                        [
                            'rule' => 'AND',
                            'conditions'  => [],
                            'then' => [
                                'positions' => [Position::POSITION_MEDICAID_SPECIALIST]
                            ],
                        ]
                    ]
                ],
                'code' => 84,
            ],
        ];
        $this->task_owner_rules_company_22 = [
            [
                'code' => 61,
                'rule' => [
                    'if' => [[
                        'rule' => 'AND',
                        'conditions'  => [],
                        'then' => [
                            'positions' => ['Recruiter']
                        ],
                    ]]
                ],
            ],
            [
                'code' => 62,
                'rule' => [
                    'if' => [[
                        'rule' => 'AND',
                        'conditions'  => [],
                        'then' => [
                            'positions' => ['Dir. of Clinical Staff Development']
                        ],
                    ]]
                ],
            ],
            [
                'code' => 63,
                'rule' => [
                    'if' => [[
                        'rule' => 'AND',
                        'conditions'  => [],
                        'then' => [
                            'positions' => ['Quality Assurance']
                        ],
                    ]]
                ],
            ],
            [
                'code' => 64,
                'rule' => [
                    'if' => [[
                        'rule' => 'AND',
                        'conditions'  => [],
                        'then' => [
                            'positions' => ['Scheduler']
                        ],
                    ]]
                ],
            ],
            [
                'code' => 65,
                'rule' => [
                    'if' => [[
                        'rule' => 'AND',
                        'conditions'  => [],
                        'then' => [
                            'positions' => ['Intake Coordinator']
                        ],
                    ]]
                ],
            ],
            [
                'code' => 66,
                'rule' => [
                    'if' => [[
                        'rule' => 'AND',
                        'conditions'  => [],
                        'then' => [
                            'positions' => ['Clinical Director']
                        ],
                    ]]
                ],
            ],
            [
                'code' => 67,
                'rule' => [
                    'if' => [[
                        'rule' => 'AND',
                        'conditions'  => [],
                        'then' => [
                            'positions' => ['Authorization Department']
                        ],
                    ]]
                ],
            ],
            [//eli dunoff
                'code' => 68,
                'rule' => [
                    'if' => [
                        'rule' => 'AND',
                        'conditions'  => [],
                        'then' => [
                            'emails' => [$this->companies[22]['emails'][0]]
                        ],
                    ]
                ],
            ],
            [//Director of Q.A.
                'code' => 70,
                'rule' => [
                    'if' => [[
                        'rule' => 'AND',
                        'conditions'  => [],
                        'then' => [
                            'positions' => ['Director of Q.A.']
                        ],
                    ]]
                ],
            ],
            [
                'code' => 74,
                'rule' => [
                    'if' => [[
                        'rule' => 'AND',
                        'conditions'  => [],
                        'then' => [
                            'positions' => ['Intake Authorization']
                        ],
                    ]]
                ],
            ],
            [
                'code' => 75,
                'rule' => [
                    'if' => [[
                        'rule' => 'AND',
                        'conditions'  => [],
                        'then' => [
                            'positions' => ['LIMPH']
                        ],
                    ]]
                ],
            ],
            [
                'code' => 85,//Payroll id 92
                'rule' => [
                    'if' => [[
                        'rule' => 'AND',
                        'conditions'  => [],
                        'then' => [
                            'positions' => ['Payroll']
                        ],
                    ]]
                ],
            ],
            [
                'code' => 86,//Assistant Dir. of Clinical Staff Development
                'rule' => [
                    'if' => [[
                        'rule' => 'AND',
                        'conditions'  => [],
                        'then' => [
                            'positions' => ['Assistant Dir. of Clinical Staff Development']
                        ],
                    ]]
                ],
            ],
            [
                'code' => 99,//Credentialing
                'rule' => [
                    'if' => [[
                        'rule' => 'AND',
                        'conditions'  => [],
                        'then' => [
                            'positions' => ['Credentialing']
                        ],
                    ]]
                ],
            ],
            [
                'code' => 100,//State Director
                'rule' => [
                    'if' => [[
                        'rule' => 'AND',
                        'conditions'  => [],
                        'then' => [
                            'positions' => ['State Director']
                        ],
                    ]]
                ],
            ],
        ];
        $this->task_owner_rules_company_26 = [
            [
                'code' => 78, //Devorah Siegal id 85
                'rule' => [
                    'if' => [
                        'rule' => 'AND',
                        'conditions'  => [],
                        'then' => [
                            'emails' => [$this->companies[26]['emails'][1]]//Devorah Siegal
                        ],
                    ]
                ],
            ],
            [
                'code' => 77, //Esti Neuman id 84
                'rule' => [
                    'if' => [
                        'rule' => 'AND',
                        'conditions'  => [],
                        'then' => [
                            'emails' => [$this->companies[26]['emails'][2]]//Esti Neuman
                        ],
                    ]
                ],
            ],
            [
                'code' => 76, //Miriam Wolf id 83
                'rule' => [
                    'if' => [
                        'rule' => 'AND',
                        'conditions'  => [],
                        'then' => [
                            'emails' => [$this->companies[26]['emails'][3]]//Miriam Wolf
                        ],
                    ]
                ],
            ],
            [
                'code' => 79, //Ross Stoutenburg id 86
                'rule' => [
                    'if' => [
                        'rule' => 'AND',
                        'conditions'  => [],
                        'then' => [
                            'emails' => [$this->companies[26]['emails'][4]]//Ross Stoutenburg
                        ],
                    ]
                ],
            ],
        ];
        $this->task_owner_rules_company_31 = [
            [//"Tracker"
                'name' => Position::POSITION_TRACKER,
                'current_rule' => 'The Tracker for the Resident\'s Facility',
                'rule' => [
                    'if' => [
                        [
                            'rule' => 'AND',
                            'conditions'  => [],
                            'then' => [
                                'positions' => [Position::POSITION_TRACKER]
                            ],
                        ]
                    ]
                ],
                'code' => 87,
            ],
        ];

        $this->task_owner_rules_company_33 = [
            [//"Tracker"
                'name' => Position::POSITION_TRACKER,
                'current_rule' => 'The Tracker for the Resident\'s Facility',
                'rule' => [
                    'if' => [
                        [
                            'rule' => 'AND',
                            'conditions'  => [],
                            'then' => [
                                'positions' => [Position::POSITION_TRACKER]
                            ],
                        ]
                    ]
                ],
                'code' => 91,
            ],
        ];

        $this->task_owner_rules_company_36 = [
            [
                'name' => 'Biller Tier 1 for the Facility',
                'current_rule' => 'Assign the Task to the Biller Tier 1 for the Facility',
                'rule' => [
                    'if' => [[
                        'rule' => 'AND',
                        'conditions'  => [],
                        'then' => [
                            'positions' => [Position::POSITION_TIER1_BILLER]
                        ],
                    ]]
                ],
                'code' => 89,
            ],
            [
                'name' => 'Biller Tier 2 for the Facility',
                'current_rule' => 'Assign the Task to the Biller Tier 2 for the Facility',
                'rule' => [
                    'if' => [[
                        'rule' => 'AND',
                        'conditions'  => [],
                        'then' => [
                            'positions' => [Position::POSITION_TIER2_BILLER]
                        ],
                    ]]
                ],
                'code' => 90,
            ],
            [
                'name' => 'Admissions Director',
                'current_rule' => 'Assign the Task to the Admissions Director for the Resident\'s Facility',
                'rule' => [
                    'if' => [[
                        'rule' => 'AND',
                        'conditions'  => [],
                        'then' => [
                            'positions' => [Position::POSITION_ADMISSIONS_DIRECTOR]
                        ],
                    ]]
                ],
                'code' => 92,
            ],
            [
                'name' => 'AR Manager',
                'current_rule' => 'Assign the Task to the AR Manager for the Resident\'s Facility',
                'rule' => [
                    'if' => [[
                        'rule' => 'AND',
                        'conditions'  => [],
                        'then' => [
                            'positions' => [Position::POSITION_AR_MANAGER]
                        ],
                    ]]
                ],
                'code' => 93,
            ],
            [
                'name' => 'AR Specialist Tier 1',
                'current_rule' => 'Assign the Task to the AR Specialist Tier 1 for the Resident\'s Facility',
                'rule' => [
                    'if' => [[
                        'rule' => 'AND',
                        'conditions'  => [],
                        'then' => [
                            'positions' => [Position::POSITION_AR_SPECIALIST_TIER1]
                        ],
                    ]]
                ],
                'code' => 94,
            ],
            [
                'name' => 'AR Specialist Tier 2',
                'current_rule' => 'Assign the Task to the AR Specialist Tier 2 for the Resident\'s Facility',
                'rule' => [
                    'if' => [[
                        'rule' => 'AND',
                        'conditions'  => [],
                        'then' => [
                            'positions' => [Position::POSITION_AR_SPECIALIST_TIER2]
                        ],
                    ]]
                ],
                'code' => 95,
            ],
            [
                'name' => 'BOM',
                'current_rule' => 'Assign the Task to the BOM for the Resident\'s Facility',
                'rule' => [
                    'if' => [[
                        'rule' => 'AND',
                        'conditions'  => [],
                        'then' => [
                            'positions' => [Position::POSITION_BOM]
                        ],
                    ]]
                ],
                'code' => 96,
            ],
            [
                'name' => Position::POSITION_TIER1_BILLER_TEAM_LEAD,
                'current_rule' => 'Assign the Task to the Biller Tier 1 Team Lead for the Resident`s Facility',
                'rule' => [
                    'if' => [[
                        'rule' => 'AND',
                        'conditions'  => [],
                        'then' => [
                            'positions' => [Position::POSITION_TIER1_BILLER_TEAM_LEAD]
                        ],
                    ]]
                ],
                'code' => 97,
            ],
            [
                'name' => 'Medicaid pending',
                'current_rule' => 'The owner of this task should be the same owner as task # 3',
                'rule' => [
                    'if' => [
                        'rule' => 'AND',
                        'conditions'  => [],
                        'then' => [
                            'owner_id' => ['getTaskOwner']
                        ],
                    ]
                ],
                'code' => 253,
            ],
            [
                'name' => 'Medicaid pending 2',
                'current_rule' => 'The owner of this task should be the same owner as task # 2',
                'rule' => [
                    'if' => [
                        'rule' => 'AND',
                        'conditions'  => [],
                        'then' => [
                            'owner_id' => ['getTaskOwner']
                        ],
                    ]
                ],
                'code' => 282,
            ],
            [
                'name' => 'Medicaid pending 3',
                'current_rule' => 'The owner of this task should be the same owner as task # 1',
                'rule' => [
                    'if' => [
                        'rule' => 'AND',
                        'conditions'  => [],
                        'then' => [
                            'owner_id' => ['getTaskOwner']
                        ],
                    ]
                ],
                'code' => 283,
            ],
            [
                'name' => 'Medicaid Pending Warren Barr Buffalo Groove',
                'current_rule' => 'The task should go to Sherry Jones except for these facility :
                - Warren Barr Buffalo Grove (90), which should be assigned to BOM for Medicaid Pending WF.',
                'rule' => [
                    'if' => [
                        'rule' => 'AND',
                        'conditions'  => [],
                        'then' => [
                            'owner_id' => ['getTaskUser']
                        ],
                    ]
                ],
                'code' => 284,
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
        $this->authSystem();
        $this->fillTaskOwnerRules();
    }

    /**
     * @param $companyId
     */
    private function fillTaskOwnerRules()
    {
        foreach ($this->{'task_owner_rules_company_'.$this->externalCompanyId} as $taskOwnerRuleNewData){
            $taskOwnerRule = $taskOwnerRuleNewData['code'] ?
                TaskOwnerRule::firstWhere(['code' => $taskOwnerRuleNewData['code'], 'company_id' => $this->company->id]) : Null;
            if($taskOwnerRule){
                $taskOwnerRuleNewData = $this->prepareNeededTaskOwnerRuleData($taskOwnerRule, $taskOwnerRuleNewData);
                $this->updateTaskOwnerRule($taskOwnerRule, $taskOwnerRuleNewData);
            }

        }
    }

    /**
     * @param $taskOwnerRule
     * @param $taskOwnerRuleNewData
     * @return mixed
     */
    private function prepareNeededTaskOwnerRuleData($taskOwnerRule, $taskOwnerRuleNewData)
    {
         if($taskOwnerRule->awaiting_implementation){
            !Arr::has($taskOwnerRule->awaiting_implementation, 'name') ? :
                $taskOwnerRuleNewData['name'] = $taskOwnerRule->awaiting_implementation['name'];
            !Arr::has($taskOwnerRule->awaiting_implementation, 'new_rule') ? :
                $taskOwnerRuleNewData['current_rule'] = $taskOwnerRule->awaiting_implementation['new_rule'];
            Arr::has($taskOwnerRule->awaiting_implementation, 'report_id') ?
                $taskOwnerRuleNewData['report_id'] = $taskOwnerRule->awaiting_implementation['report_id'] :
                $taskOwnerRuleNewData['report_id'] = Null;
             $taskOwnerRuleNewData['awaiting_implementation'] = Null;
        }
        unset($taskOwnerRuleNewData['code']);
        return $taskOwnerRuleNewData;
    }

    /**
     * @param $taskOwnerRule
     * @param $taskOwnerRuleNewData
     */
    private function updateTaskOwnerRule($taskOwnerRule, $taskOwnerRuleNewData)
    {
        $taskOwnerRuleOldData = $taskOwnerRule->replicate();
        $taskOwnerRule->update($taskOwnerRuleNewData);
        app('App\ARP\ChangeLog\Services\ChangeLogService')->createChangeLog($taskOwnerRule, 'update', $taskOwnerRuleNewData, $taskOwnerRuleOldData);
    }

    private function getCompany()
    {
        $this->company = Company::where('external_id', $this->externalCompanyId)->get()->first();
        if(!$this->company){
            abort(402, 'Company not found!');
        }
    }

    protected function authSystem()
    {
        $systemUser = User::where('first_name', 'System')->where('email', Null)->where('phone', Null)->get()->first();
        Auth::loginUsingId($systemUser->id);
    }
}


//Example rules

//'rule_3' => [
//    'if' => [
//        [
//            'rule' => 'AND',
//            'conditions' => [],
//            'if' => [
//                [
//                    'rule' => 'AND',
//                    'conditions'  => [
//                        [
//                            'column' => 'facility_code',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => [11, 25, 26],
//                        ],
//                    ],
//                    'then' => [
//                        'emails' => ['jhoanna@edenseniorhc.com']
//                    ],
//                ],
//                [
//                    'rule' => 'AND',
//                    'conditions'  => [
//                        [
//                            'column' => 'facility_code',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => [12],
//                        ],
//                    ],
//                    'then' => [
//                        'emails' => ['bom@edenbrookoshkosh.com']
//                    ],
//                ],
//                [
//                    'rule' => 'AND',
//                    'conditions'  => [
//                        [
//                            'column' => 'facility_code',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => [15],
//                        ],
//                    ],
//                    'then' => [
//                        'emails' => ['natalie@edenseniorhc.com']
//                    ],
//                ],
//                [
//                    'rule' => 'AND',
//                    'conditions'  => [
//                        [
//                            'column' => 'facility_code',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => [22, 27],
//                        ],
//                    ],
//                    'then' => [
//                        'emails' => ['rose@edenseniorhc.com']
//                    ],
//                ],
//                [
//                    'rule' => 'AND',
//                    'conditions'  => [
//                        [
//                            'column' => 'facility_code',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => [23],
//                        ],
//                    ],
//                    'then' => [
//                        'emails' => ['natalie@edenseniorhc.com']
//                    ],
//                ],
//                [
//                    'rule' => 'AND',
//                    'conditions'  => [
//                        [
//                            'column' => 'facility_code',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => [5, 10],
//                        ],
//                    ],
//                    'then' => [
//                        'emails' => ['erica@edenseniorhc.com']
//                    ],
//                ]
//            ],
//            'then' => [
//                'positions' => ['Biller', 'BOM']
//            ],
//        ]
//    ],
//],
//'rule_4' => [
//    'if' => [
//        [
//            'rule' => 'AND',
//            'conditions'  => [
//                [
//                    'column' => 'payer_type',
//                    'rule' => 'OR',
//                    'equal' => '=',
//                    'values' => ['Medicaid'],
//                ],
//            ],
//            'if' => [
//                [
//                    'rule' => 'AND',
//                    'conditions'  => [
//                        [
//                            'column' => 'payer_desc',
//                            'rule' => 'AND',
//                            'equal' => '!=',
//                            'values' => [
//                                'MSHO Non Skilled',
//                                'Managed Care Co-ins due from Medicaid (510)',
//                                'Lakeland Care Medicaid',
//                                'Managed Medicaid Therapy (330)',
//                                'Care Wisconsin Medicaid',
//                                'Coinsurance due from Managed Medicaid(510)',
//                                'Managed Medicaid 1500 Therapy',
//                                'UHC Community Medicaid  Plan',
//                                'Community Care Medicaid',
//                                'Wisconsin Managed Medicaid RUGS',
//                                'WI Managed /HMO Medicaid Standard Per Diem',
//                                'Community Care Medicaid HMO',
//                                'Inclusa Medicaid',
//                                'Hospice Inclusa Managed Medicaid',
//                                'Insurance Outpatient Coins from Medicaid',
//                                'MyChoice MCFC',
//                                'Health Care Package Medicaid',
//                                'Inclusa ALF Medicaid',
//                                'Lakeland Care Medicaid ALF',
//                                'Community Care Assisted Living',
//                            ],
//                        ],
//                    ],
//                    'then' => [
//                        'positions' => ['Biller', 'BOM']
//                    ],
//                ],
//                [
//                    'rule' => 'AND',
//                    'conditions'  => [
//                        [
//                            'column' => 'facility_code',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => [11, 25, 26],
//                        ],
//                    ],
//                    'then' => [
//                        'emails' => ['jhoanna@edenseniorhc.com']
//                    ],
//                ],
//                [
//                    'rule' => 'AND',
//                    'conditions'  => [
//                        [
//                            'column' => 'facility_code',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => [12],
//                        ],
//                    ],
//                    'then' => [
//                        'emails' => ['bom@edenbrookoshkosh.com']
//                    ],
//                ],
//                [
//                    'rule' => 'AND',
//                    'conditions'  => [
//                        [
//                            'column' => 'facility_code',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => [15],
//                        ],
//                    ],
//                    'then' => [
//                        'emails' => ['natalie@edenseniorhc.com']
//                    ],
//                ],
//                [
//                    'rule' => 'AND',
//                    'conditions'  => [
//                        [
//                            'column' => 'facility_code',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => [22, 27],
//                        ],
//                    ],
//                    'then' => [
//                        'emails' => ['rose@edenseniorhc.com']
//                    ],
//                ],
//                [
//                    'rule' => 'AND',
//                    'conditions'  => [
//                        [
//                            'column' => 'facility_code',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => [23],
//                        ],
//                    ],
//                    'then' => [
//                        'emails' => ['natalie@edenseniorhc.com']
//                    ],
//                ],
//                [
//                    'rule' => 'AND',
//                    'conditions'  => [
//                        [
//                            'column' => 'facility_code',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => [5, 10],
//                        ],
//                    ],
//                    'then' => [
//                        'emails' => ['erica@edenseniorhc.com']
//                    ],
//                ]
//            ],
//            'then' => [
//                'positions' => ['Biller', 'BOM']
//            ],
//
//        ],
//        [
//            'rule' => 'AND',
//            'conditions'  => [
//                [
//                    'column' => 'payer_type',
//                    'rule' => 'OR',
//                    'equal' => '=',
//                    'values' => ['Managed Care'],
//                ],
//            ],
//            'if' => [
//                [
//                    'rule' => 'AND',
//                    'conditions'  => [
//                        [
//                            'column' => 'facility_code',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => [11, 25, 26],
//                        ],
//                    ],
//                    'then' => [
//                        'emails' => ['jhoanna@edenseniorhc.com']
//                    ],
//                ],
//                [
//                    'rule' => 'AND',
//                    'conditions'  => [
//                        [
//                            'column' => 'facility_code',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => [12],
//                        ],
//                    ],
//                    'then' => [
//                        'emails' => ['bom@edenbrookoshkosh.com']
//                    ],
//                ],
//                [
//                    'rule' => 'AND',
//                    'conditions'  => [
//                        [
//                            'column' => 'facility_code',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => [15],
//                        ],
//                    ],
//                    'then' => [
//                        'emails' => ['natalie@edenseniorhc.com']
//                    ],
//                ],
//                [
//                    'rule' => 'AND',
//                    'conditions'  => [
//                        [
//                            'column' => 'facility_code',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => [22, 27],
//                        ],
//                    ],
//                    'then' => [
//                        'emails' => ['rose@edenseniorhc.com']
//                    ],
//                ],
//                [
//                    'rule' => 'AND',
//                    'conditions'  => [
//                        [
//                            'column' => 'facility_code',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => [23],
//                        ],
//                    ],
//                    'then' => [
//                        'emails' => ['natalie@edenseniorhc.com']
//                    ],
//                ],
//                [
//                    'rule' => 'AND',
//                    'conditions'  => [
//                        [
//                            'column' => 'facility_code',
//                            'rule' => 'OR',
//                            'equal' => '=',
//                            'values' => [5, 10],
//                        ],
//                    ],
//                    'then' => [
//                        'emails' => ['erica@edenseniorhc.com']
//                    ],
//                ]
//            ],
//            'then' => [
//                'positions' => ['Biller', 'BOM']
//            ],
//        ]
//    ]
//],
