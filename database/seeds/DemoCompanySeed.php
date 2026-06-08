<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Role;
use App\Models\User;
use App\Models\Facility;
use App\Models\FacilityUser;
use App\Models\Workflow;
use App\Models\Resident;
use App\Models\Contact;
use App\Models\Task;
use App\Models\CompanyTaskStatuses;
use App\Models\Note;
use App\Models\Log;
use App\Models\NotePCC;
use App\Models\Payer;
use App\Models\Import;
use App\Models\PayerType;
use App\Models\Balance;
use App\Models\WorkflowTemplate;
use App\Models\TaskTemplate;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\Console\Output\ConsoleOutput;
use App\ARP\Task\Services\TaskService;
use Faker\Generator as Faker;
use Illuminate\Support\Facades\DB;

class DemoCompanySeed extends Seeder
{
    private $users = [
        'pamela@edenseniorhc.test' => [
            'first_name' => 'Nicole',
            'last_name' => 'Ziemann',
            'email' => 'nicole.ziemann@arproactive.com',
        ],
        'christine@edenseniorhc.test' => [
            'first_name' => 'Alaina',
            'last_name' => 'McCullough',
            'email' => 'alaina.mccullough@arproactive.com',
        ],
        'cynthia@edenseniorhc.test' => [
            'first_name' => 'Amos',
            'last_name' => 'Kirlin',
            'email' => 'amos.kirlin@arproactive.com',
        ],
        'erica@edenseniorhc.test' => [
            'first_name' => 'Odell',
            'last_name' => 'Wisoky',
            'email' => 'odell.wisoky@arproactive.com',
        ],
        'gleb@edenseniorhc.test' => [
            'first_name' => 'Edythe',
            'last_name' => 'Collins',
            'email' => 'edythe.collins@arproactive.com',
        ],
        'jhoanna@edenseniorhc.test' => [
            'first_name' => 'Cora',
            'last_name' => 'Schaefer',
            'email' => 'cora.schaefer@arproactive.com',
        ],
        'max@pritokcapital.test' => [
            'first_name' => 'Caleigh',
            'last_name' => 'Cruickshank',
            'email' => 'caleigh.cruickshank@arproactive.com',
        ],
        'michael@edenseniorhc.test' => [
            'first_name' => 'Orpha',
            'last_name' => 'Kiehn',
            'email' => 'orpha.kiehn@arproactive.com',
        ],
        'natalie@edenseniorhc.test' => [
            'first_name' => 'Juliana',
            'last_name' => 'Larkin',
            'email' => 'juliana.larkin@arproactive.com',
        ],
        'natali@edenseniorhc.test' => [
            'first_name' => 'Emery',
            'last_name' => 'Vandervort',
            'email' => 'emery.vandervort@arproactive.com',
        ],
        'rose@edenseniorhc.test' => [
            'first_name' => 'Conrad',
            'last_name' => 'Lueilwitz',
            'email' => 'conrad.lueilwitz@arproactive.com',
        ],
        'terri@edenseniorhc.test' => [
            'first_name' => 'Travis',
            'last_name' => 'Morissette',
            'email' => 'travis.morissette@arproactive.com',
        ],
        'bom@edenbrookfonddulac.test' => [
            'first_name' => 'Kaelyn',
            'last_name' => 'Grant',
            'email' => 'kaelyn.grant@arproactive.com',
        ],
        'acabrera@edenbrooklakeside.test' => [
            'first_name' => 'Alisha',
            'last_name' => 'Swaniawski',
            'email' => 'alisha.swaniawski@arproactive.com',
        ],
        'bom@edenbrookwisrapids.test' => [
            'first_name' => 'Kylee',
            'last_name' => 'Rowe',
            'email' => 'kylee.rowe@arproactive.com',
        ],
        'bom@edenbrookgreenbay.test' => [
            'first_name' => 'Freeman',
            'last_name' => 'Larson',
            'email' => 'freeman.larson@arproactive.com',
        ],
        'bom@edenbrookoshkosh.test' => [
            'first_name' => 'Maude',
            'last_name' => 'Wiza',
            'email' => 'maude.wiza@arproactive.com',
        ],
        'bom@edenbrookrochester.test' => [
            'first_name' => 'Layla',
            'last_name' => 'Barton',
            'email' => 'layla.barton@arproactive.com',
        ],
        'bom@fairoakslodge.test' => [
            'first_name' => 'Green',
            'last_name' => 'Zulauf',
            'email' => 'green.zulauf@arproactive.com',
        ],
        'bom@edenbrookappleton.test' => [
            'first_name' => 'Josefa',
            'last_name' => 'Ernser',
            'email' => 'josefa.ernser@arproactive.com',
        ],
        'bom@evansvillemanor.test' => [
            'first_name' => 'Jaleel',
            'last_name' => 'Dietrich',
            'email' => 'jaleel.dietrich@arproactive.com',
        ],
        'lsorensen@wpnar.test' => [
            'first_name' => 'Buford',
            'last_name' => 'Satterfield',
            'email' => 'buford.satterfield@arproactive.com',
        ],
        'bom@friendlyvillagerehab.test' => [
            'first_name' => 'Dejah',
            'last_name' => 'Ziemann',
            'email' => 'dejah.ziemann@arproactive.com',
        ],
        'bom@omronursing.test' => [
            'first_name' => 'Roma',
            'last_name' => 'Gaylord',
            'email' => 'roma.gaylord@arproactive.com',
        ],
        'bom@talahinursing.test' => [
            'first_name' => 'Alexa',
            'last_name' => 'Kon',
            'email' => 'alexa.kon@arproactive.com',
        ],
        'bom@edenbrookplatteville.test' => [
            'first_name' => 'Fernando',
            'last_name' => 'Larson',
            'email' => 'fernando.larson@arproactive.com',
        ],
        'workflows@arproactive.test' => [
            'first_name' => 'Callie',
            'last_name' => 'Cassin',
            'email' => 'callie.cassin@arproactive.com',
        ],
        'mordy@edenseniorhc.test' => [
            'first_name' => 'Berneice',
            'last_name' => 'Schuppe',
            'email' => 'berneice.schuppe@arproactive.com',
        ],

    ];
    private $facilities = [
        'Edenbrook of Appleton' => 'Alpha Home',
        'Edenbrook of Edina' => 'Beta Home',
        'Edenbrook of Fond du Lac' => 'Concord Home',
        'Edenbrook of Oshkosh' => 'Delta Home',
        'Edenbrook of Platteville' => 'Epsilon Home',
        'Edenbrook of Wisconsin Rapids' => 'Frank Home',
        'Evansville Manor Nursing and Rehab, LLC' => 'Grant Home',
        'Fair Oaks Lodge' => 'Highland Home',
        'Friendly Village Nursing' => 'Igloo Home',
        'Lake Terrace Health and Rehab' => 'Jackson Home',
        'Maple Manor Nursing and Rehab LLC' => 'Karl Home',
        'Natures Point Assisted Living' => 'Light Home',
        'Omro Nursing & Rehab' => 'Manor Home',
        'Parkview Nursing and Rehab' => 'North Home',
        'Talahi Nursing & Rehab Center, LLC' => 'Oppus Home',
        'The Heights Evansville' => 'Park Home',
        'Wolverton Glen Assisted Living' => 'Quest Home',
        'Whispering Pines Nursing and Rehabilitation' => 'Regent Home'
    ];

    /**
     * @var TaskService
     */
    private $taskService;

    protected $tasksRules = [
        'rule_0' => [
            'if' => [[
                'rule' => 'AND',
                'conditions'  => [],
                'then' => [
                    'positions' => ['BOM']
                ],
            ]]
        ],
        'rule_1' => [
            'if' => [[
                'rule' => 'AND',
                'conditions'  => [],
                'then' => [
                    'positions' => ['Biller', 'BOM']
                ],
            ]]
        ],
        'rule_2' => [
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
                                    'values' => [1102, 2502, 2602],
                                ],
                            ],
                            'then' => [
                                'emails' => ['caleigh.cruickshank@arproactive.com']
                            ],
                        ],
                        [
                            'rule' => 'AND',
                            'conditions'  => [
                                [
                                    'column' => 'facility_code',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => [1202],
                                ],
                            ],
                            'then' => [
                                'emails' => ['cora.schaefer@arproactive.com']
                            ],
                        ],
                        [
                            'rule' => 'AND',
                            'conditions'  => [
                                [
                                    'column' => 'facility_code',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => [1502],
                                ],
                            ],
                            'then' => [
                                'emails' => ['edythe.collins@arproactive.com']
                            ],
                        ],
                        [
                            'rule' => 'AND',
                            'conditions'  => [
                                [
                                    'column' => 'facility_code',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => [2202, 2702],
                                ],
                            ],
                            'then' => [
                                'emails' => ['odell.wisoky@arproactive.com']
                            ],
                        ],
                        [
                            'rule' => 'AND',
                            'conditions'  => [
                                [
                                    'column' => 'facility_code',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => [2302],
                                ],
                            ],
                            'then' => [
                                'emails' => ['edythe.collins@arproactive.com']
                            ],
                        ],
                        [
                            'rule' => 'AND',
                            'conditions'  => [
                                [
                                    'column' => 'facility_code',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => [502, 1002],
                                ],
                            ],
                            'then' => [
                                'emails' => ['alaina.mccullough@arproactive.com']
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
                                    'values' => [1102, 2502, 2602],
                                ],
                            ],
                            'then' => [
                                'emails' => ['caleigh.cruickshank@arproactive.com']
                            ],
                        ],
                        [
                            'rule' => 'AND',
                            'conditions'  => [
                                [
                                    'column' => 'facility_code',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => [1202],
                                ],
                            ],
                            'then' => [
                                'emails' => ['cora.schaefer@arproactive.com']
                            ],
                        ],
                        [
                            'rule' => 'AND',
                            'conditions'  => [
                                [
                                    'column' => 'facility_code',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => [1502],
                                ],
                            ],
                            'then' => [
                                'emails' => ['edythe.collins@arproactive.com']
                            ],
                        ],
                        [
                            'rule' => 'AND',
                            'conditions'  => [
                                [
                                    'column' => 'facility_code',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => [2202, 2702],
                                ],
                            ],
                            'then' => [
                                'emails' => ['odell.wisoky@arproactive.com']
                            ],
                        ],
                        [
                            'rule' => 'AND',
                            'conditions'  => [
                                [
                                    'column' => 'facility_code',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => [2302],
                                ],
                            ],
                            'then' => [
                                'emails' => ['edythe.collins@arproactive.com']
                            ],
                        ],
                        [
                            'rule' => 'AND',
                            'conditions'  => [
                                [
                                    'column' => 'facility_code',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => [502, 1002],
                                ],
                            ],
                            'then' => [
                                'emails' => ['alaina.mccullough@arproactive.com']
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
                        'emails' => ['christine@edenseniorhc.2test']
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
                        'emails' => ['christine@edenseniorhc.2test']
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
        'rule_3' => [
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
                                    'values' => [1102, 2502, 2602],
                                ],
                            ],
                            'then' => [
                                'emails' => ['caleigh.cruickshank@arproactive.com']
                            ],
                        ],
                        [
                            'rule' => 'AND',
                            'conditions'  => [
                                [
                                    'column' => 'facility_code',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => [1202],
                                ],
                            ],
                            'then' => [
                                'emails' => ['cora.schaefer@arproactive.com']
                            ],
                        ],
                        [
                            'rule' => 'AND',
                            'conditions'  => [
                                [
                                    'column' => 'facility_code',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => [1502],
                                ],
                            ],
                            'then' => [
                                'emails' => ['edythe.collins@arproactive.com']
                            ],
                        ],
                        [
                            'rule' => 'AND',
                            'conditions'  => [
                                [
                                    'column' => 'facility_code',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => [2202, 2702],
                                ],
                            ],
                            'then' => [
                                'emails' => ['odell.wisoky@arproactive.com']
                            ],
                        ],
                        [
                            'rule' => 'AND',
                            'conditions'  => [
                                [
                                    'column' => 'facility_code',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => [2302],
                                ],
                            ],
                            'then' => [
                                'emails' => ['edythe.collins@arproactive.com']
                            ],
                        ],
                        [
                            'rule' => 'AND',
                            'conditions'  => [
                                [
                                    'column' => 'facility_code',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => [502, 1002],
                                ],
                            ],
                            'then' => [
                                'emails' => ['alaina.mccullough@arproactive.com']
                            ],
                        ]
                    ],
                    'then' => [
                        'positions' => ['Biller', 'BOM']
                    ],
                ]
            ],
        ],
        'rule_4' => [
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
                                    'values' => [1102, 2502, 2602],
                                ],
                            ],
                            'then' => [
                                'emails' => ['caleigh.cruickshank@arproactive.com']
                            ],
                        ],
                        [
                            'rule' => 'AND',
                            'conditions'  => [
                                [
                                    'column' => 'facility_code',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => [1202],
                                ],
                            ],
                            'then' => [
                                'emails' => ['cora.schaefer@arproactive.com']
                            ],
                        ],
                        [
                            'rule' => 'AND',
                            'conditions'  => [
                                [
                                    'column' => 'facility_code',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => [1502],
                                ],
                            ],
                            'then' => [
                                'emails' => ['edythe.collins@arproactive.com']
                            ],
                        ],
                        [
                            'rule' => 'AND',
                            'conditions'  => [
                                [
                                    'column' => 'facility_code',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => [2202, 2702],
                                ],
                            ],
                            'then' => [
                                'emails' => ['odell.wisoky@arproactive.com']
                            ],
                        ],
                        [
                            'rule' => 'AND',
                            'conditions'  => [
                                [
                                    'column' => 'facility_code',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => [2302],
                                ],
                            ],
                            'then' => [
                                'emails' => ['edythe.collins@arproactive.com']
                            ],
                        ],
                        [
                            'rule' => 'AND',
                            'conditions'  => [
                                [
                                    'column' => 'facility_code',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => [502, 1002],
                                ],
                            ],
                            'then' => [
                                'emails' => ['alaina.mccullough@arproactive.com']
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
                                    'values' => [1102, 2502, 2602],
                                ],
                            ],
                            'then' => [
                                'emails' => ['caleigh.cruickshank@arproactive.com']
                            ],
                        ],
                        [
                            'rule' => 'AND',
                            'conditions'  => [
                                [
                                    'column' => 'facility_code',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => [1202],
                                ],
                            ],
                            'then' => [
                                'emails' => ['cora.schaefer@arproactive.com']
                            ],
                        ],
                        [
                            'rule' => 'AND',
                            'conditions'  => [
                                [
                                    'column' => 'facility_code',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => [1502],
                                ],
                            ],
                            'then' => [
                                'emails' => ['edythe.collins@arproactive.com']
                            ],
                        ],
                        [
                            'rule' => 'AND',
                            'conditions'  => [
                                [
                                    'column' => 'facility_code',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => [2202, 2702],
                                ],
                            ],
                            'then' => [
                                'emails' => ['odell.wisoky@arproactive.com']
                            ],
                        ],
                        [
                            'rule' => 'AND',
                            'conditions'  => [
                                [
                                    'column' => 'facility_code',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => [2302],
                                ],
                            ],
                            'then' => [
                                'emails' => ['edythe.collins@arproactive.com']
                            ],
                        ],
                        [
                            'rule' => 'AND',
                            'conditions'  => [
                                [
                                    'column' => 'facility_code',
                                    'rule' => 'OR',
                                    'equal' => '=',
                                    'values' => [502, 1002],
                                ],
                            ],
                            'then' => [
                                'emails' => ['alaina.mccullough@arproactive.com']
                            ],
                        ]
                    ],
                    'then' => [
                        'positions' => ['Biller', 'BOM']
                    ],
                ]
            ]
        ],
    ];

    protected $copyCompany;
    protected $newCompany;

    protected $creator;

    protected $companiesTasksCreators = [
            'first_name' => 'Nicole',
            'last_name' => 'Ziemann',
    ];

    private $faker;
    /**
     * TemplatesRulesCompany1Seed constructor.
     * @param ConsoleOutput $consoleOutput
     * @param TaskService $taskService
     */
    function __construct(ConsoleOutput $consoleOutput, TaskService $taskService, Faker $faker)
    {
        $this->taskService = $taskService;
        $this->faker = $faker;

        $consoleOutput->writeln('Please, enter company id for copy:');
        $companyId = readline();
        $this->deleteDemoCompany();
        $this->getCompany($companyId);
        $this->createCompany($companyId);
        $this->getCreator();


        $this->workflowTemplate = [
            [
                'type' => 'ActionSummary',
                'attached' => 'Resident',
                'name' => 'Admissions',
                'creator_id'=> 1,
                'color' => '#993388',
                'order' => 1,
                'code' => 28,
                'deleted' => false,
                'required' => false,
                'business_rules' => [
                    'column' => 'Action Code',
                    'rule' => 'OR',
                    'equal' => '=',
                    'values' => ['AA', 'RA', 'TI'],
                ],
                'development_rules' => [],
                'tasks' => [
                    [
                        'order' => 1,
                        'name' => 'Signed Admission Agreement/Contract uploaded into PCC. Completed Admission Checklist signed off on and in PCC',
                        'description' => '',
                        'due_date' => 3,
                        'code' => 189,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 2,
                        'name' => 'Completed Admisison Checklist signed off on and in PCC',
                        'description' => '',
                        'due_date' => 3,
                        'code' => 190,
                        'deleted' => true,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 2,
                        'name' => 'POA papwerowrk  for anyone not their own person',
                        'description' => '',
                        'due_date' => 3,
                        'code' => 191,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 3,
                        'name' => 'Copies of insurance card, medicare, and drivers license or State ID obtained',
                        'description' => '',
                        'due_date' => 3,
                        'code' => 192,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 4,
                        'name' => 'Authorization request uploaded into PCC',
                        'description' => '',
                        'due_date' => 3,
                        'code' => 193,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 5,
                        'name' => 'Hospital Face Sheet labeled and uploaded into PCC',
                        'description' => '',
                        'due_date' => 3,
                        'code' => 194,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 6,
                        'name' => 'All prior admit eligiblity checks uploaded into PCC',
                        'description' => '',
                        'due_date' => 3,
                        'code' => 195,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 7,
                        'name' => 'Hospital History and Physcial labeled and uploaded into PCC',
                        'description' => '',
                        'due_date' => 3,
                        'code' => 196,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 8,
                        'name' => 'Welcome Letter completed by BOM',
                        'description' => '',
                        'due_date' => 3,
                        'code' => 197,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 9,
                        'name' => 'Patient Financial Form completed within 72 hrs',
                        'description' => '',
                        'due_date' => 3,
                        'code' => 198,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 10,
                        'name' => 'Resident added to Managed Care or Pending tracker if applicable',
                        'description' => '',
                        'due_date' => 3,
                        'code' => 199,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                ]
            ],
            [
                'type' => 'ARAging',
                'attached' => 'Balance',
                'name' => 'Writeoff Consideration',
                'creator_id'=> 1,
                'color' => '#bd9916b8',
                'order' => 2,
                'code' => 29,
                'deleted' => false,
                'required' => false,
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'rule' => 'AND',
                            'conditions' => [
                                [
                                    'column' => 'Bucket #13',
                                    'rule' => 'AND',
                                    'equal' => '>',
                                    'values' => 0,
                                ],
                            ],
                        ],
                        [
                            'rule' => 'AND',
                            'conditions' => [
                                [
                                    'column' => 'Current',
                                    'rule' => 'AND',
                                    'equal' => '<=',
                                    'values' => 0,
                                ],
                                [
                                    'column' => '30',
                                    'rule' => 'AND',
                                    'equal' => '<=',
                                    'values' => 0,
                                ],
                                [
                                    'column' => '60',
                                    'rule' => 'AND',
                                    'equal' => '<=',
                                    'values' => 0,
                                ],
                                [
                                    'column' => '90',
                                    'rule' => 'AND',
                                    'equal' => '<=',
                                    'values' => 0,
                                ],
                                [
                                    'column' => '120',
                                    'rule' => 'AND',
                                    'equal' => '<=',
                                    'values' => 0,
                                ],
                                [
                                    'column' => '150',
                                    'rule' => 'AND',
                                    'equal' => '<=',
                                    'values' => 0,
                                ],
                                [
                                    'column' => '180',
                                    'rule' => 'AND',
                                    'equal' => '<=',
                                    'values' => 0,
                                ],
                                [
                                    'column' => '210',
                                    'rule' => 'AND',
                                    'equal' => '<=',
                                    'values' => 0,
                                ],
                                [
                                    'column' => 'Bucket #9',
                                    'rule' => 'AND',
                                    'equal' => '<=',
                                    'values' => 0,
                                ],
                                [
                                    'column' => 'Bucket #10',
                                    'rule' => 'AND',
                                    'equal' => '<=',
                                    'values' => 0,
                                ],
                                [
                                    'column' => 'Bucket #11',
                                    'rule' => 'AND',
                                    'equal' => '<=',
                                    'values' => 0,
                                ],
                                [
                                    'column' => 'Bucket #12',
                                    'rule' => 'AND',
                                    'equal' => '<=',
                                    'values' => 0,
                                ],
                            ]
                        ],
                    ]
                ],
                'development_rules' => [
                    'The Balance does not already have this workflow non-archived',
                ],
                'tasks' => [
                    [
                        'order' => 1,
                        'name' => 'Consider for writeoff',
                        'description' => '',
                        'due_date' => 30,
                        'code' => 200,
                        'deleted' => false,
                        'rules' => [
                            'if' => [
                                'rule' => 'AND',
                                'conditions'  => [],
                                'then' => [
                                    'emails' => ['nicole.ziemann@arproactive.com']
                                ],
                            ]
                        ],
                    ],
                ]
            ],
            [
                'type' => 'ARAging',
                'attached' => 'Balance',
                'name' => 'Therapy Aging',
                'creator_id'=> 1,
                'color' => '#2b8657b8',
                'order' => 3,
                'code' => 30,
                'deleted' => false,
                'required' => false,
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'Payer Desc',
                            'rule' => 'OR',
                            'equal' => 'LIKE',
                            'values' => [
                                'Therapy',
                                'Managed Care Part B (550)',
                                'MSHO Part B Therapy',
                                'Managed Care Part B 1500 Required',
                            ],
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
                'development_rules' => [
                    'The Balance does not already have this workflow non-archived',
                ],
                'tasks' => [
                    [
                        'order' => 1,
                        'name' => 'Review BOM\'s therapy verification and the eligibility ran for the therapy DOS',
                        'description' => 'Review Therapy verification form',
                        'due_date' => 5,
                        'code' => 206,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 2,
                        'name' => 'Review eligibility ran  for therapy dos',
                        'description' => 'Confirm new eligibilty was run and if not run it to confirm payer source. Check payer tree set up.',
                        'due_date' => 5,
                        'code' => 207,
                        'deleted' => true,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 3,
                        'name' => 'Work with therapist to submit authorization request',
                        'description' => '',
                        'due_date' => 5,
                        'code' => 208,
                        'deleted' => true,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 2,
                        'name' => 'Obtain an authorization was obtained and entered into PCC for those DOS',
                        'description' => '',
                        'due_date' => 5,
                        'code' => 209,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 3,
                        'name' => 'Review Auth info entered into PCC for the number of units for Pt/Ot/SP, include number of units authorized and dates',
                        'description' => 'Review how auths are entered in PCC',
                        'due_date' => 5,
                        'code' => 210,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 6,
                        'name' => 'Include Auth begin and end date',
                        'description' => '',
                        'due_date' => 5,
                        'code' => 211,
                        'deleted' => true,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 7,
                        'name' => 'Bill claim',
                        'description' => 'Review how you billed the claim and that auths were on claim.',
                        'due_date' => 7,
                        'code' => 212,
                        'deleted' => true,
                        'rules' => $this->tasksRules['rule_2'],
                    ],
                    [
                        'order' => 4,
                        'name' => 'Confirm claim received by Payer in Ability and if over 45 days call insurance to follow up, note in collection action taken.',
                        'description' => 'Confirm you billed either a 1500 or UB04 as needed per payer. Most Managed Medicaid claims go on a 1500.',
                        'due_date' => 7,
                        'code' => 213,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_2'],
                    ],
                    [
                        'order' => 5,
                        'name' => 'If therapy claim paid, review EOB and determine action for balance.  Do not leave balance on the books.',
                        'description' => '',
                        'due_date' => 7,
                        'code' => 214,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_2'],
                    ],
                ]
            ],
            [
                'type' => 'ARAging',
                'attached' => 'Balance',
                'name' => 'Assisted Living Aging (Managed)',
                'creator_id'=> 1,
                'color' => '#333b99',
                'order' => 4,
                'code' => 31,
                'deleted' => false,
                'required' => false,
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'Payer Desc',
                            'rule' => 'OR',
                            'equal' => 'LIKE',
                            'values' => [
                                'ADS',
                                'Bridgeview Company',
                                'Inclusa ALF Medicaid',
                                'Community Care Assisted Living',
                                'Family Care Assisted Living',
                                'Lakeland Care Medicaid ALF',
                                'Health Care Package Managed',
                                'Health Care Package Medicaid',
                            ],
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
                        ]
                    ]
                ],
                'development_rules' => [
                    'The Balance does not already have this workflow non-archived',
                ],
                'tasks' => [
                    [
                        'order' => 1,
                        'name' => 'Confirm Resident\'s waiver for their current stay is active',
                        'description' => '',
                        'due_date' => 5,
                        'code' => 215,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 2,
                        'name' => 'If no active waiver on file, then work with Housing Manager to immediately obtain',
                        'description' => '',
                        'due_date' => 5,
                        'code' => 216,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 3,
                        'name' => 'Confirm claim was billed',
                        'description' => '',
                        'due_date' => 5,
                        'code' => 217,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 4,
                        'name' => 'Determine why claim was not paid',
                        'description' => 'Based on denial code, take appropriate steps. It not applicable mark this Task as Done.',
                        'due_date' => 5,
                        'code' => 218,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 5,
                        'name' => 'If denied for Claim Submission Error, then fix error, resubmit and track to ensure it pays',
                        'description' => '',
                        'due_date' => 5,
                        'code' => 219,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 6,
                        'name' => 'If a payment was made, determine why a balance remains',
                        'description' => '',
                        'due_date' => 5,
                        'code' => 220,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 7,
                        'name' => 'Take an action step to clear the reminaing balance. Either: Review the care services paid for, review the rate for units authorized, confirm no Patient Responsibility exists',
                        'description' => '',
                        'due_date' => 5,
                        'code' => 221,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                ]
            ],
            [
                'type' => 'manual',
                'attached' => 'Balance',
                'name' => 'Clean up balances',
                'creator_id'=> 1,
                'color' => '#337899',
                'order' => 5,
                'code' => 32,
                'deleted' => false,
                'required' => false,
                'business_rules' => [],
                'development_rules' => [],
                'tasks' => [
                    [
                        'order' => 1,
                        'name' => 'Run AR Aging',
                        'description' => 'When you run the Aging set "Balances less than: $1,000" so that the report is filtered and focussed. ',
                        'due_date' => 7,
                        'code' => 222,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_2'],
                    ],
                    [
                        'order' => 2,
                        'name' => 'Review balances under $1,000 ',
                        'description' => '',
                        'due_date' => 7,
                        'code' => 223,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_2'],
                    ],
                    [
                        'order' => 3,
                        'name' => 'Run Resident Transaction History',
                        'description' => '1. Login to PCC > go to Admin > Reports > search for ""Transaction History"" report <br>
                                      2. Enter resident number and Dates of Service <br>
                                      3. Run report',
                        'due_date' => 7,
                        'code' => 224,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_2'],
                    ],
                    [
                        'order' => 4,
                        'name' => 'Confirm prior payment made',
                        'description' => '',
                        'due_date' => 7,
                        'code' => 225,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_2'],
                    ],
                    [
                        'order' => 5,
                        'name' => 'Locate EOB. Determine why there is a balance.',
                        'description' => '',
                        'due_date' => 7,
                        'code' => 226,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_2'],
                    ],
                    [
                        'order' => 6,
                        'name' => 'Determine why there is a balance',
                        'description' => '',
                        'due_date' => 7,
                        'code' => 227,
                        'deleted' => true,
                        'rules' => $this->tasksRules['rule_2'],
                    ],
                    [
                        'order' => 6,
                        'name' => 'Move appropriate Co-insurance if noted',
                        'description' => '',
                        'due_date' => 7,
                        'code' => 228,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_2'],
                    ],
                    [
                        'order' => 7,
                        'name' => 'Correct level or RUG if needed',
                        'description' => '',
                        'due_date' => 7,
                        'code' => 229,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_2'],
                    ],
                    [
                        'order' => 8,
                        'name' => 'Adjust balance as needed and approved',
                        'description' => '',
                        'due_date' => 7,
                        'code' => 230,
                        'deleted' => false,
                        'rules' =>$this->tasksRules['rule_2'],
                    ],
                ]
            ],
            [
                'type' => 'ARAging',
                'attached' => 'Balance',
                'name' => 'Co-Insurance Aging',
                'creator_id'=> 1,
                'color' => '#9249bd',
                'order' => 6,
                'code' => 33,
                'deleted' => false,
                'required' => false,
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'Payer Desc',
                            'rule' => 'OR',
                            'equal' => 'LIKE',
                            'values' => [
                                'Insurance Co-Insurance A',
                                'Insurance Co-Insurance B',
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
                            ]
                        ]
                    ]
                ],
                'development_rules' => [
                    'The Balance does not already have this workflow non-archived',
                ],
                'tasks' => [
                    [
                        'order' => 1,
                        'name' => 'Verify Medicare Paid Primary Charges',
                        'description' => '',
                        'due_date' => 7,
                        'code' => 231,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_3'],
                    ],
                    [
                        'order' => 2,
                        'name' => 'Locate Medicare Remit under the resident in Ability by using Claims and search the resident. Determine if Claim crossed over to coinsurance payer by seeing if there is a 19 on the remit',
                        'description' => '',
                        'due_date' => 7,
                        'code' => 232,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_3'],
                    ],
                    [
                        'order' => 3,
                        'name' => 'Call Insurance Company and inquire as to status',
                        'description' => '',
                        'due_date' => 7,
                        'code' => 233,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_3'],
                    ],
                    [
                        'order' => 4,
                        'name' => 'Mail or resend claim with Medicare Remit as needed.',
                        'description' => '',
                        'due_date' => 7,
                        'code' => 234,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_3'],
                    ],
                ],
            ],
            [
                'type' => 'ARAging',
                'attached' => 'Balance',
                'name' => 'Get Continuing Auth',
                'creator_id'=> 1,
                'color' => '#1b6f6b',
                'order' => 7,
                'code' => 34,
                'deleted' => false,
                'required' => false,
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
                                            'values' => ['Medicaid'],
                                        ],
                                        [
                                            'column' => 'Payer Desc',
                                            'rule' => 'AND',
                                            'equal' => '!=',
                                            'values' => [
                                                "Wisconsin Medicaid",
                                                "Hospice Wisconsin Medicaid",
                                                "Hospice Minnesota Medicaid (700)",
                                                "Hospice Medicaid Pending-Minnesota (320)",
                                                "Hospice Wisconsin Medicaid Pending",
                                                "Medicaid Minnesota (300)",
                                                "Medicaid Therapy Minnesota (330)",
                                            ],
                                        ],
                                        [
                                            'column' => 'Payer Desc',
                                            'rule' => 'AND',
                                            'equal' => '! LIKE',
                                            'values' => ["coinsurance", "Co-Insurance", "pending"],
                                        ]
                                    ]
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions' => [
                                        [
                                            'column' => 'Payer Type',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => ['Managed Care'],
                                        ],
                                        [
                                            'column' => 'Payer Desc',
                                            'rule' => 'AND',
                                            'equal' => '!=',
                                            'values' => [
                                                "Wisconsin 30 Day Mandate Ins",
                                            ],
                                        ],
                                    ],
                                ]
                            ],
                        ],
                        [
                            'rule' => 'OR',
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
                                    'equal' => '>',
                                    'values' => 0,
                                ],
                            ],
                        ],
                    ]
                ],
                'development_rules' => [
                    'The Balance does not already have this workflow non-archived or archived',
                ],
                'tasks' => [
                    [
                        'order' => 1,
                        'name' => 'Review initial auth and locate Case Manager from Insurance. Confirm case manager assigned with insurance contact info',
                        'description' => 'Review PCC for all auth information.',
                        'due_date' => 5,
                        'code' => 235,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 2,
                        'name' => 'Confirm case manager assigned with insurance contact info',
                        'description' => '',
                        'due_date' => 5,
                        'code' => 236,
                        'deleted' => true,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 2,
                        'name' => 'Work with MDS and therapy to submit request for continuing auth',
                        'description' => '',
                        'due_date' => 5,
                        'code' => 237,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 3,
                        'name' => 'Obtain a copy fo the actual authoziation and enter all data into pcc and on tracker and save auth in pcc',
                        'description' => '',
                        'due_date' => 5,
                        'code' => 238,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 4,
                        'name' => 'Check if there are balances in other aging buckets for this Payer Source and confirm auth matches what is sitting in aging and proceed with collection efforts',
                        'description' => '1. Review auth information with what is on the claim you billed. <br>
                                      2. If all is correct review revenue codes billed on claim. <br>
                                      3. Did you bill a 0192 instead of a 0120? <br>
                                      4. Did the claim have correct RUG/PDPM on it?',
                        'due_date' => 5,
                        'code' => 239,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_4'],
                    ],
                ]
            ],
            [
                'type' => 'OptimaCensus',
                'attached' => 'Resident',
                'name' => 'Managed Care (PT Part B)',
                'creator_id'=> 1,
                'color' => '#136d3f',
                'order' => 8,
                'code' => 35,
                'deleted' => false,
                'required' => false,
                'business_rules' => [
                    'rule' => 'OR',
                    'conditions' => [
                        [
                            'column' => 'PT_SOC',
                            'rule' => 'AND',
                            'equal' => '!=',
                            'value' => 'description',
                        ],
                    ],
                ],
                'development_rules' => [
                    'The Resident does not already have this workflow non-archived',
                ],
                'tasks' => [
                    [
                        'order' => 1,
                        'name' => 'Run eligibility to verify payer and save in PCC.  Complete therapy verification form prior to therapy starting and save in PCC',
                        'description' => '1. All residents starting therapy must have an eligibility ran for both Medicare and believed payer and saved in PCC dated as April Medicare eligibility, etc.<br>
                                          2. The form is to be completed by BOM and signed off on by both therapist and BOM and uploaded to PCC.',
                        'due_date' => 2,
                        'code' => 240,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 2,
                        'name' => 'Run eligibility to verify payer and save in PCC',
                        'description' => 'All residents starting therapy must have an eligibility ran for both Medicare and beleived payer and saved in PCC dated as April Medicare eligibilty, etc.',
                        'due_date' => 2,
                        'code' => 241,
                        'deleted' => true,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 2,
                        'name' => 'Work with therapist to submit authorization request',
                        'description' => 'Therapist will give BOM info to Fax. BOM must confirm received by managed care or Medicaid.',
                        'due_date' => 2,
                        'code' => 242,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 3,
                        'name' => 'Confirm insurance case manager contact info for auth follow up',
                        'description' => '',
                        'due_date' => 2,
                        'code' => 243,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 4,
                        'name' => 'Obtain a copy of the authorization request. Obtain a copy of the actual authorization and upload to PCC',
                        'description' => 'Do not put your request away until you have received an auth or notice back.<br>
                            Once received label and save into PCC.',
                        'due_date' => 2,
                        'code' => 244,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 6,
                        'name' => 'Obtain a copy fo the actual authoziation and upload to pcc',
                        'description' => 'Once received label and save into PCC.',
                        'due_date' => 7,
                        'code' => 245,
                        'deleted' => true,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 5,
                        'name' => 'Enter Auth info on both Auth tracker and PCC separating auths as needed for PT, include number of units authorized and dates.   Include Auth begin and end date',
                        'description' => '1. Auth tracker needs a line for each type of therapy. <br>
                                            2. Auth in PCC needs to be for each discipline pick one under auth type in PCC AR insurance.',
                        'due_date' => 8,
                        'code' => 246,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 8,
                        'name' => 'Include Auth begin and end date',
                        'description' => '',
                        'due_date' => 8,
                        'code' => 247,
                        'deleted' => true,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 6,
                        'name' => 'Bill claim.  Confirm claim received by Payer in Ability',
                        'description' => '1. Review therapy charges with therapy auth and make sure auth for each discipline is on Claim.<br>
                                            2. Review Value Codes for each discipline.<br>
                                            3. In Ability copy claim as needed for Managed Medicaid Claims. <br>
                                            4. Copy claim and change just the auth by simply putting physical therapy auth on one claim and billing, speech on another and ot on another.  You do not have to delete the other charges, just change the auth.',
                        'due_date' => 45,
                        'code' => 248,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_3'],
                    ],
                    [
                        'order' => 10,
                        'name' => 'Confirm claim received by Payer in Ability',
                        'description' => '1. In Ability copy claim as needed for Managed Medicaid Claims. <br>
                                      2. Copy claim and change just the auth by simply putting physical therapy auth on one claim and billing, speech on another and ot on another.  You do not have to delete the other charges, just change the auth.',
                        'due_date' => 45,
                        'code' => 249,
                        'deleted' => true,
                        'rules' => $this->tasksRules['rule_3'],
                    ],
                    [
                        'order' => 7,
                        'name' => 'If not paid within 45 days, call to follow up',
                        'description' => '1. Check portal immediately and all EOB\'s to see why denied. <br>
                                      2. Begin actively calling provider and confirming errors that need to be fixed.',
                        'due_date' => 45,
                        'code' => 250,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_3'],
                    ],
                ]
            ],
            [
                'type' => 'OptimaCensus',
                'attached' => 'Resident',
                'name' => 'Managed Care (OT Part B)',
                'creator_id'=> 1,
                'color' => '#2e7317',
                'order' => 9,
                'code' => 36,
                'deleted' => false,
                'required' => false,
                'business_rules' => [
                    'rule' => 'OR',
                    'conditions' => [
                        [
                            'column' => 'OT_SOC',
                            'rule' => 'AND',
                            'equal' => '!=',
                            'value' => 'description',
                        ],
                    ],
                ],
                'development_rules' => [
                    'The Resident does not already have this workflow non-archived',
                ],
                'tasks' => [
                    [
                        'order' => 1,
                        'name' => 'Run eligibility to verify payer and save in PCC.  Complete therapy verification form prior to therapy starting and save in PCC',
                        'description' => '1. All residents starting therapy must have an eligibility ran for both Medicare and believed payer and saved in PCC dated as April Medicare eligibility, etc.<br>
                                            2. The form is to be completed by BOM and signed off on by both therapist and BOM and uploaded to PCC.',
                        'due_date' => 2,
                        'code' => 251,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 2,
                        'name' => 'Run eligibility to verify payer and save in PCC',
                        'description' => 'All residents starting therapy must have an eligibility ran for both Medicare and beleived payer and saved in PCC dated as April Medicare eligibilty, etc.',
                        'due_date' => 2,
                        'code' => 252,
                        'deleted' => true,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 2,
                        'name' => 'Work with therapist to submit authorization request',
                        'description' => 'Therapist will give BOM info to Fax. BOM must confirm received by managed care or Medicaid.',
                        'due_date' => 2,
                        'code' => 253,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 3,
                        'name' => 'Confirm insurance case manager contact info for auth follow up',
                        'description' => '',
                        'due_date' => 2,
                        'code' => 254,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 4,
                        'name' => 'Obtain a copy of the authorization request.  Obtain a copy of the actual authorization and upload to PCC',
                        'description' => 'Do not put your request away until you have received an auth or notice back.<br>
                                            Once received label and save into PCC.',
                        'due_date' => 2,
                        'code' => 255,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 6,
                        'name' => 'Obtain a copy fo the actual authoziation and upload to pcc',
                        'description' => 'Once received label and save into PCC.',
                        'due_date' => 7,
                        'code' => 256,
                        'deleted' => true,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 5,
                        'name' => 'Enter Auth info on both Auth tracker and PCC separating auths as needed for PT, include number of units authorized and dates.   Include Auth begin and end date',
                        'description' => '1. Auth tracker needs a line for each type of therapy. <br>
                                            2. Auth in PCC needs to be for each discipline pick one under auth type in PCC AR insurance.',
                        'due_date' => 8,
                        'code' => 257,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 8,
                        'name' => 'Include Auth begin and end date',
                        'description' => '',
                        'due_date' => 8,
                        'code' => 258,
                        'deleted' => true,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 6,
                        'name' => 'Bill claim.  Confirm claim received by Payer in Ability',
                        'description' => '1. Review therapy charges with therapy auth and make sure auth for each discipline is on Claim. <br>
                                            2. Review Value Codes for each discipline. <br>
                                            3. In Ability copy claim as needed for Managed Medicaid Claims. <br>
                                            4. Copy claim and change just the auth by simply putting physical therapy auth on one claim and billing, speech on another and ot on another.  You do not have to delete the other charges, just change the auth.',
                        'due_date' => 45,
                        'code' => 259,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_3'],
                    ],
                    [
                        'order' => 10,
                        'name' => 'Confirm claim received by Payer in Ability',
                        'description' => '1. In Ability copy claim as needed for Managed Medicaid Claims. <br>
                                      2. Copy claim and change just the auth by simply putting physical therapy auth on one claim and billing, speech on another and ot on another.  You do not have to delete the other charges, just change the auth.',
                        'due_date' => 45,
                        'code' => 260,
                        'deleted' => true,
                        'rules' => $this->tasksRules['rule_3'],
                    ],
                    [
                        'order' => 7,
                        'name' => 'If not paid within 45 days, call to follow up',
                        'description' => '1. Check portal immediately and all EOB\'s to see why denied. <br>
                                      2. Begin actively calling provider and confirming errors that need to be fixed.',
                        'due_date' => 45,
                        'code' => 261,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_3'],
                    ],
                ]
            ],
            [
                'type' => 'OptimaCensus',
                'attached' => 'Resident',
                'name' => 'Managed Care (ST Part B)',
                'creator_id'=> 1,
                'color' => '#6e6f0b',
                'order' => 10,
                'code' => 37,
                'deleted' => false,
                'required' => false,
                'business_rules' => [
                    'rule' => 'OR',
                    'conditions' => [
                        [
                            'column' => 'ST_SOC',
                            'rule' => 'AND',
                            'equal' => '!=',
                            'value' => 'description',
                        ],
                    ],
                ],
                'development_rules' => [
                    'The Resident does not already have this workflow non-archived',
                ],
                'tasks' => [
                    [
                        'order' => 1,
                        'name' => 'Run eligibility to verify payer and save in PCC.  Complete therapy verification form prior to therapy starting and save in PCC',
                        'description' => '1. All residents starting therapy must have an eligibility ran for both Medicare and believed payer and saved in PCC dated as April Medicare eligibility, etc.<br>
                                            2. The form is to be completed by BOM and signed off on by both therapist and BOM and uploaded to PCC.',
                        'due_date' => 2,
                        'code' => 262,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 2,
                        'name' => 'Run eligibility to verify payer and save in PCC',
                        'description' => 'All residents starting therapy must have an eligibility ran for both Medicare and beleived payer and saved in PCC dated as April Medicare eligibilty, etc.',
                        'due_date' => 2,
                        'code' => 263,
                        'deleted' => true,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 2,
                        'name' => 'Work with therapist to submit authorization request',
                        'description' => 'Therapist will give BOM info to Fax. BOM must confirm received by managed care or Medicaid.',
                        'due_date' => 2,
                        'code' => 264,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 3,
                        'name' => 'Confirm insurance case manager contact info for auth follow up',
                        'description' => '',
                        'due_date' => 2,
                        'code' => 265,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 4,
                        'name' => 'Obtain a copy of the authorization request.  Obtain a copy of the actual authorization and upload to PCC',
                        'description' => 'Do not put your request away until you have received an auth or notice back. <br>
                                            Once received label and save into PCC.',
                        'due_date' => 2,
                        'code' => 266,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 6,
                        'name' => 'Obtain a copy fo the actual authoziation and upload to PCC',
                        'description' => 'Once received label and save into PCC.',
                        'due_date' => 7,
                        'code' => 267,
                        'deleted' => true,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 5,
                        'name' => 'Enter Auth info on both Auth tracker and PCC separating auths as needed for PT, include number of units authorized and dates.   Include Auth begin and end date',
                        'description' => '1. Auth tracker needs a line for each type of therapy. <br>
                                            2. Auth in PCC needs to be for each discipline pick one under auth type in PCC AR insurance.',
                        'due_date' => 8,
                        'code' => 268,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 8,
                        'name' => 'Include Auth begin and end date',
                        'description' => '',
                        'due_date' => 8,
                        'code' => 269,
                        'deleted' => true,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 6,
                        'name' => 'Bill claim.  Confirm claim received by Payer in Ability',
                        'description' => '1. Review therapy charges with therapy auth and make sure auth for each discipline is on Claim. <br>
                                            2. Review Value Codes for each discipline. <br>
                                            3. In Ability copy claim as needed for Managed Medicaid Claims. <br>
                                            4. Copy claim and change just the auth by simply putting physical therapy auth on one claim and billing, speech on another and ot on another.  You do not have to delete the other charges, just change the auth.',
                        'due_date' => 45,
                        'code' => 270,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_3'],
                    ],
                    [
                        'order' => 10,
                        'name' => 'Confirm claim received by Payer in Ability',
                        'description' => '1. In Ability copy claim as needed for Managed Medicaid Claims. <br>
                                      2. Copy claim and change just the auth by simply putting physical therapy auth on one claim and billing, speech on another and ot on another.  You do not have to delete the other charges, just change the auth.',
                        'due_date' => 45,
                        'code' => 271,
                        'deleted' => true,
                        'rules' => $this->tasksRules['rule_3'],
                    ],
                    [
                        'order' => 7,
                        'name' => 'If not paid within 45 days, call to follow up',
                        'description' => 'Check portal immediately and all EOB\'s to see why denied. Begin actively calling provider and confirming errors that need to be fixed.',
                        'due_date' => 45,
                        'code' => 272,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_3'],
                    ],
                ]
            ],
            [
                'type' => 'ActionSummary',
                'attached' => 'Resident',
                'name' => 'Managed Care (room and board) Initial upon Admission',
                'creator_id'=> 1,
                'color' => '#0014ff',
                'order' => 11,
                'code' => 38,
                'deleted' => false,
                'required' => false,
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
                            'column' => 'Payer',
                            'rule' => 'AND',
                            'equal' => '!=',
                            'values' => [
                                'Medicare Wisconsin (WI)',
                                'Medicare Minnesota (MN)',
                                'Wisconsin Medicaid',
                                'Medicaid Minnesota (300)',
                                'Private Pay Wisconsin',
                                'Private Pay Minnesota Rugs',
                                'Private Pay',
                                'Private Pay Levels (000)',
                                'Hospice Private Levels (710)',
                                'Hospice Private WI',
                                'Hospice Private MN',
                                'Hospice Private Levels MM',
                                'Medicaid Pending-Wisconsin',
                                'Medicaid Pending-Minnesota (320)',
                                'Hospice Medicaid Pending-Minnesota (320)',
                                'Hospice Wisconsin Medicaid Pending',
                                'Medicaid Co-Insurance Pending',
                            ],
                        ]
                    ],
                ],
                'development_rules' => [],
                'tasks' => [
                    [
                        'order' => 1,
                        'name' => 'Confirm admission team and  Eden case manager  submitted clinical information and are getting managed care auth;  Obtain a copy of the authorization request and upload to PCC',
                        'description' => 'Review all Hospital referral information saved into PCC',
                        'due_date' => 2,
                        'code' => 273,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 2,
                        'name' => 'Confirm Insurance case manager assigned',
                        'description' => 'Review Insurance Verification done by Admissions is saved into PCC',
                        'due_date' => 7,
                        'code' => 274,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 3,
                        'name' => 'Obtain a copy of the actual authorization upload to PCC.   Enter Auth info on both Auth tracker and PCC.  Include Auth begin and end date',
                        'description' => '1. Go into AR Insurance in PCC. <br>
                                            2. Click Add auth under the payer you are adding. <br>
                                            3. Enter Auth Type, Auth Status, Auth Number and Dates of coverage for the auth.  <br>
                                            4. Pick an end date even if it is for review in 7 days so that it appears on your dashboard.  <br>
                                            5. Add resident to your managed care tracker for compliance. <br>
                                            6. Put an end date to remind you a review is due.',
                        'due_date' => 7,
                        'code' => 275,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 4,
                        'name' => 'Obtain a copy fo the actual authoziation upload to PCC',
                        'description' => '',
                        'due_date' => 7,
                        'code' => 276,
                        'deleted' => true,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 5,
                        'name' => 'Enter Auth info on both Auth tracker and PCC',
                        'description' => '1. Go into AR Insurance in PCC. <br>
                                      2. Click Add auth under the payer you are adding.<br>
                                      3. Enter Auth Type, Auth Status, Auth Number and Dates of coverage for the auth. <br>
                                      4. Pick an end date even if it is for review in 7 days so that it appears on your dashboard. <br>
                                      5. Add resident to your managed care tracker for compliance.',
                        'due_date' => 7,
                        'code' => 277,
                        'deleted' => true,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 6,
                        'name' => 'Include Auth begin and end date',
                        'description' => 'Put an end date to remind you a review is due.',
                        'due_date' => 7,
                        'code' => 278,
                        'deleted' => true,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 4,
                        'name' => 'Follow up with update on auth throughout month',
                        'description' => 'Work with MDS and therapy team 48 hours in advance of when next review is due to insurance.',
                        'due_date' => 7,
                        'code' => 279,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 5,
                        'name' => 'Bill claim.  Confirm claim received by Payer in Ability',
                        'description' => '1. Confirm Auth is correct. <br>
                                            2. Confirm PDPM is correct and or Level during Triple Check. <br>
                                            3. Bill Claim to Ability.  <br>
                                            4. Watch for any denial or rejection. <br>
                                            5. Fix errors  <br>
                                            6. Check in 48 hours to make sure claim didn\'t reject in Ability.  <br>
                                            7.  Check portals in 5 days to see if Claim is pending.',
                        'due_date' => 45,
                        'code' => 280,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_3'],
                    ],
                    [
                        'order' => 9,
                        'name' => 'Confirm claim received by Payer in Ability',
                        'description' => '1. Bill Claim. <br>
                                          2. Fix errors. <br>
                                          3. Check in 48 hours to make sure claim didn\'t reject in Ability. <br>
                                          4.  Check portals in 5 days to see if Claim is pending.',
                        'due_date' => 45,
                        'code' => 281,
                        'deleted' => true,
                        'rules' => $this->tasksRules['rule_3'],
                    ],
                    [
                        'order' => 6,
                        'name' => 'If not paid within 45 days, call to follow up',
                        'description' => '1. Review status in Insurance Portal. <br>
                                          2. Call and find status with insurance. <br>
                                          3. Put reference number from call into PCC collection notes for that payer.',
                        'due_date' => 45,
                        'code' => 282,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_3'],
                    ]
                ]
            ],
            [
                'type' => 'ARAging',
                'attached' => 'Balance',
                'name' => 'Managed Care Aging',
                'creator_id'=> 1,
                'color' => '#f142d2',
                'order' => 12,
                'code' => 39,
                'deleted' => false,
                'required' => false,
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
                'development_rules' => [
                    'The Balance does not already have this workflow non-archived',
                ],
                'tasks' => [
                    [
                        'order' => 1,
                        'name' => 'Confirm claim was billed and accepted in Ability',
                        'description' => '',
                        'due_date' => 7,
                        'code' => 283,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_3'],
                    ],
                    [
                        'order' => 2,
                        'name' => 'If status is not Paid, then immediately place a call to Insurance Company.  Following the call, enter your call notes into PCC.',
                        'description' => '',
                        'due_date' => 7,
                        'code' => 284,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_3'],
                    ],
                    [
                        'order' => 3,
                        'name' => 'Create a Task in ARP Workflows',
                        'description' => '',
                        'due_date' => 7,
                        'code' => 285,
                        'deleted' => true,
                        'rules' => $this->tasksRules['rule_3'],
                    ],
                    [
                        'order' => 4,
                        'name' => 'Following the call, enter your call notes into PCC, including the Task you created to get this claim paid',
                        'description' => '',
                        'due_date' => 7,
                        'code' => 286,
                        'deleted' => true,
                        'rules' => $this->tasksRules['rule_3'],
                    ],
                    [
                        'order' => 5,
                        'name' => 'If the balance is UNDER $3,000, do the following:',
                        'description' => '',
                        'due_date' => 7,
                        'code' => 287,
                        'deleted' => true,
                        'rules' => $this->tasksRules['rule_3'],
                    ],
                    [
                        'order' => 3,
                        'name' => 'Run the Resident Transaction History for the month showing the balance.  If the report shows a payment was posted, review EOB and determine the cause of the remaining balance ',
                        'description' => '1. Login to PCC > go to Admin > Reports > search for "Transaction History" report <br>
                                            2. Enter resident number and Dates of Service <br>
                                            3. Run report',
                        'due_date' => 7,
                        'code' => 288,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_3'],
                    ],
                    [
                        'order' => 7,
                        'name' => 'If the report shows a payment was posted, review EOB and determine the cause of the remaining balance ',
                        'description' => '',
                        'due_date' => 7,
                        'code' => 289,
                        'deleted' => true,
                        'rules' => $this->tasksRules['rule_3'],
                    ],
                    [
                        'order' => 4,
                        'name' => 'Based on cause either: move to coinsurance, get additional auth, or prepare an adjustment batch',
                        'description' => '',
                        'due_date' => 7,
                        'code' => 290,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_3'],
                    ],
                ]
            ],
            [
                'type' => 'ARAging',
                'attached' => 'Balance',
                'name' => 'Managed Medicaid Aging',
                'creator_id'=> 1,
                'color' => '#5a9e5c',
                'order' => 13,
                'code' => 40,
                'deleted' => false,
                'required' => false,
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
                'development_rules' => [
                    'The Balance does not already have this workflow non-archived',
                ],
                'tasks' => [
                    [
                        'order' => 1,
                        'name' => 'Confirm Resident\'s eligibility for Managed Medicaid for open balance',
                        'description' => '',
                        'due_date' => 7,
                        'code' => 291,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_3'],
                    ],
                    [
                        'order' => 2,
                        'name' => 'Confirm claim was billed and received by the Payer',
                        'description' => '',
                        'due_date' => 7,
                        'code' => 292,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_3'],
                    ],
                    [
                        'order' => 3,
                        'name' => 'Determine why claim was not paid.  Or if payment was made why there is a balance.  Or why it error\'ed out.',
                        'description' => 'Based on denial code, take appropriate steps.  It not applicable mark this Task as Done.',
                        'due_date' => 7,
                        'code' => 293,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_3'],
                    ],
                    [
                        'order' => 4,
                        'name' => 'If denied for No Eligibility, then immediately work with County to determine cause',
                        'description' => 'Based on denial code, take appropriate steps.  It not applicable mark this Task as Done.',
                        'due_date' => 7,
                        'code' => 294,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_3'],
                    ],
                    [
                        'order' => 5,
                        'name' => 'Determine if payment was made, or error\'ed out',
                        'description' => 'Based on denial code, take appropriate steps.  It not applicable mark this Task as Done.',
                        'due_date' => 7,
                        'code' => 295,
                        'deleted' => true,
                        'rules' => $this->tasksRules['rule_3'],
                    ],
                    [
                        'order' => 5,
                        'name' => 'If denied for No Authorization, then immediately work with Facility to determine if there is an Auth.  If no Auth, obtain an auth.',
                        'description' => '',
                        'due_date' => 7,
                        'code' => 296,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_3'],
                    ],
                    [
                        'order' => 7,
                        'name' => 'If a payment was made, determine why a balance remains',
                        'description' => '',
                        'due_date' => 7,
                        'code' => 297,
                        'deleted' => true,
                        'rules' => $this->tasksRules['rule_3'],
                    ],
                    [
                        'order' => 6,
                        'name' => 'Take an action step to clear the reminaing balance. Either: Review the RUG the claim was paid at, review the auth for units authorized, confirm no Patient Liability exists',
                        'description' => '',
                        'due_date' => 7,
                        'code' => 298,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_3'],
                    ],
                ]
            ],
            [
                'type' => 'manual',
                'attached' => 'Balance',
                'name' => 'MCD Hospice',
                'creator_id'=> 1,
                'color' => '#8f8ada',
                'order' => 14,
                'code' => 41,
                'deleted' => false,
                'required' => false,
                'business_rules' => [],
                'development_rules' => [],
                'tasks' => [
                    [
                        'order' => 1,
                        'name' => 'Run eligiblity in the portal (MN-ITS) to determine eligibility for LTC',
                        'description' => '',
                        'due_date' => 1,
                        'code' => 299,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 2,
                        'name' => 'Confirm Hospice electrion form uploaded to PCC',
                        'description' => '',
                        'due_date' => 1,
                        'code' => 300,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 3,
                        'name' => 'Reach out to the Hospice company to determine where payment is',
                        'description' => '',
                        'due_date' => 45,
                        'code' => 301,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                ]
            ],
            [
                'type' => 'ActionSummary',
                'attached' => 'Resident',
                'name' => 'Medicaid Census',
                'creator_id'=> 1,
                'color' => '#bd2996',
                'order' => 15,
                'code' => 42,
                'deleted' => false,
                'required' => false,
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'Action Code',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ['PC', 'AA', 'RA'],
                        ],
                        [
                            'column' => 'Payer',
                            'rule' => 'OR',
                            'equal' => 'LIKE',
                            'values' => ['Medicaid'],
                        ],
                    ]
                ],
                'development_rules' => [],
                'tasks' => [
                    [
                        'order' => 1,
                        'name' => 'Run eligibility in the MEDICAID portalto determine eligibility for LTC upon admission and monthly',
                        'description' => 'Run forward health from date of service out a year and save eligibility in PCC.',
                        'due_date' => 1,
                        'code' => 302,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 2,
                        'name' => 'If under Managed Medicaid payer, confirm communication forms are completed and uploaded to PCC.  Completed required forms for LTC as needed.',
                        'description' => '',
                        'due_date' => 7,
                        'code' => 303,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 3,
                        'name' => 'Upload completed forms to PCC',
                        'description' => 'Run forward health from date of service out a year and save eligibility in PCC.',
                        'due_date' => 7,
                        'code' => 304,
                        'deleted' => true,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 3,
                        'name' => 'Contact county case worker and enter county caseworker info in PCC demographics and collection notes.  Also confirm Patient Liability due.',
                        'description' => '',
                        'due_date' => 7,
                        'code' => 305,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 5,
                        'name' => 'Confirm if under Managed Medicaid payer first or primary that all managed medicaid communication forms are completed',
                        'description' => '',
                        'due_date' => 7,
                        'code' => 306,
                        'deleted' => true,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 6,
                        'name' => 'Bill Medicaid coinsurance when Medicare/skilled payer source pays and track for payment or for Medicare Bad Debt',
                        'description' => 'Go into Forward Health and enter prior insurance information to get coinsurance paid.',
                        'due_date' => 20,
                        'code' => 307,
                        'deleted' => true,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 7,
                        'name' => 'Bill all therapy through Ability or portal for Medicaid',
                        'description' => 'For Wisconsin you need to use 1500 Professional Claim.',
                        'due_date' => 20,
                        'code' => 308,
                        'deleted' => true,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 8,
                        'name' => 'Determine if there are claim errors and fix',
                        'description' => 'For Wisconsin you need to use 1500 Professional Claim.',
                        'due_date' => 20,
                        'code' => 309,
                        'deleted' => true,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                ]
            ],
            [
                'type' => 'ARAging',
                'attached' => 'Balance',
                'name' => 'Medicaid Aging',
                'creator_id'=> 1,
                'color' => '#66af65',
                'order' => 16,
                'code' => 43,
                'deleted' => false,
                'required' => false,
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
                                'Community Care Assisted Living'
                            ],
                        ],
                        [
                            'column' => 'Payer Desc',
                            'rule' => 'AND',
                            'equal' => '! LIKE',
                            'values' => ['pending'],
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
                'development_rules' => [
                    'The Balance does not already have this workflow non-archived',
                ],
                'tasks' => [
                    [
                        'order' => 1,
                        'name' => 'Confirm Resident\'s eligibility for Medicaid for open balance.  And confirm claim was billed',
                        'description' => '',
                        'due_date' => 7,
                        'code' => 310,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 2,
                        'name' => 'Confirm claim was billed',
                        'description' => '',
                        'due_date' => 7,
                        'code' => 311,
                        'deleted' => true,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 2,
                        'name' => 'Determine why claim was not paid',
                        'description' => '',
                        'due_date' => 7,
                        'code' => 312,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 3,
                        'name' => 'If denied for No Eligibility, then immediately work with County to determine cause',
                        'description' => 'Based on denial code, take appropriate steps.  It not applicable mark this Task as Done.',
                        'due_date' => 7,
                        'code' => 313,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 4,
                        'name' => 'If denied for LOC, then work with MDS and State to correct',
                        'description' => 'Based on denial code, take appropriate steps.  It not applicable mark this Task as Done.',
                        'due_date' => 7,
                        'code' => 314,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 5,
                        'name' => 'If denied for Claim Submission Error, then fix error, resubmit and track to ensure it pays',
                        'description' => 'Based on denial code, take appropriate steps.  It not applicable mark this Task as Done.',
                        'due_date' => 7,
                        'code' => 315,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                ]
            ],
            [
                'type' => 'ARAging',
                'attached' => 'Balance',
                'name' => 'Medicaid Pending Aging',
                'creator_id'=> 1,
                'color' => '#959cec',
                'order' => 17,
                'code' => 44,
                'deleted' => false,
                'required' => false,
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'Payer Desc',
                            'rule' => 'OR',
                            'equal' => 'LIKE',
                            'values' => ['pending'],
                        ]
                    ]
                ],
                'development_rules' => [
                    'The Balance does not already have this workflow non-archived',
                ],
                'tasks' => [
                    [
                        'order' => 1,
                        'name' => 'MN or WI Request for LTC completed and in PCC',
                        'description' => '',
                        'due_date' => 5,
                        'code' => 316,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 2,
                        'name' => 'Applicable NF communication forms completed for Mgd Medicaid ',
                        'description' => '',
                        'due_date' => 5,
                        'code' => 317,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 3,
                        'name' => 'State specific authorization for facility rep to speak with county on residents behalf completed',
                        'description' => '',
                        'due_date' => 5,
                        'code' => 318,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 4,
                        'name' => 'Medicaid pending tracker is completely filled out with dates for each step of process for each new resident with or without a medicaid number where Medicaid is payer source.  BOM updates notes in PCC Collection and Tracker Weekly ',
                        'description' => '',
                        'due_date' => 5,
                        'code' => 319,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 5,
                        'name' => 'BOM updates notes in PCC Collection and Tracker Weekly ',
                        'description' => '',
                        'due_date' => 5,
                        'code' => 320,
                        'deleted' => true,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 5,
                        'name' => 'Supporting income verifications sent to county.  BOM completed Rep Payee form to secure liability funds on all pending and long term medicaid residents.',
                        'description' => '',
                        'due_date' => 5,
                        'code' => 321,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 7,
                        'name' => 'BOM completed Rep Payee form to secure liablity funds on all pending and long term medicaid residents.',
                        'description' => '',
                        'due_date' => 5,
                        'code' => 322,
                        'deleted' => true,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 6,
                        'name' => 'After reviewing bank records (saved into PCC) BOM enters estimated liabiity or without information an min generic amount of $500 is entered into PCC',
                        'description' => '',
                        'due_date' => 5,
                        'code' => 323,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 7,
                        'name' => 'Communication from county regarding case is saved into PCC which includes emails, 1503\'s, etc.',
                        'description' => '',
                        'due_date' => 5,
                        'code' => 324,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 8,
                        'name' => 'County emails or mails back proof of Medicaid eligibility',
                        'description' => '',
                        'due_date' => 5,
                        'code' => 325,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 9,
                        'name' => 'County approval received and MDS notified to submit MDS',
                        'description' => '',
                        'due_date' => 5,
                        'code' => 326,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 10,
                        'name' => 'Medicaid Billed',
                        'description' => '',
                        'due_date' => 30,
                        'code' => 327,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                ]
            ],
            [
                'type' => 'DetailedCensus',
                'attached' => 'Resident',
                'name' => 'Medicaid Pending Census',
                'creator_id'=> 1,
                'color' => '#7f155f',
                'order' => 18,
                'code' => 45,
                'deleted' => false,
                'required' => false,
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'PayerCode',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ['MP', 'HMP'],
                        ],
                    ],
                ],
                'development_rules' => [
                    'The Resident does not already have this workflow non-archived',
                ],
                'tasks' => [
                    [
                        'order' => 1,
                        'name' => 'MN or WI Request for LTC completed and in PCC',
                        'description' => '',
                        'due_date' => 3,
                        'code' => 328,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 2,
                        'name' => 'Applicable NF communication forms completed for Mgd Medicaid ',
                        'description' => '',
                        'due_date' => 3,
                        'code' => 329,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 3,
                        'name' => 'State specific authorization for facility rep to speak with county on residents behalf completed',
                        'description' => '',
                        'due_date' => 3,
                        'code' => 330,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 4,
                        'name' => 'Medicaid pending tracker is completely filled out with dates for each step of process for each new resident with or without a medicaid number where Medicaid is payer source.  BOM updates notes in PCC Collection and Tracker Weekly ',
                        'description' => '',
                        'due_date' => 3,
                        'code' => 331,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 5,
                        'name' => 'BOM updates notes in PCC Collection and Tracker Weekly ',
                        'description' => '',
                        'due_date' => 7,
                        'code' => 332,
                        'deleted' => true,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 5,
                        'name' => 'Supporting income verficiations sent to county',
                        'description' => '',
                        'due_date' => 30,
                        'code' => 333,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 6,
                        'name' => 'BOM completed Rep Payee form to secure liablity funds on all pending and long term medicaid residents.',
                        'description' => '',
                        'due_date' => 30,
                        'code' => 334,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 7,
                        'name' => 'After reviewing bank records (saved into PCC) BOM enters estimated liabiity or without information an min generic amount of $500 is entered into PCC',
                        'description' => '',
                        'due_date' => 30,
                        'code' => 335,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 8,
                        'name' => 'Communication from county regarding case is saved into PCC which includes emails, 1503\'s, etc.',
                        'description' => '',
                        'due_date' => 30,
                        'code' => 336,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 9,
                        'name' => 'County emails or mails back proof of Medicaid eligibility',
                        'description' => '',
                        'due_date' => 30,
                        'code' => 337,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 10,
                        'name' => 'County approval received and MDS notified to submit MDS',
                        'description' => '',
                        'due_date' => 30,
                        'code' => 338,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 11,
                        'name' => 'Pending status change to Medicaid',
                        'description' => '',
                        'due_date' => 30,
                        'code' => 339,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                ]
            ],
            [
                'type' => 'ARAging',
                'attached' => 'Balance',
                'name' => 'Medicare (A and B) Aging',
                'creator_id'=> 1,
                'color' => '#43a565',
                'order' => 19,
                'code' => 46,
                'deleted' => false,
                'required' => false,
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'rule' => 'OR',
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
                                            'column' => 'Payer Type',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => ['Outpatient'],
                                        ],
                                        [
                                            'column' => 'Payer Desc',
                                            'rule' => 'OR',
                                            'equal' => '=',
                                            'values' => ['Outpatient Medicare B'],
                                        ]
                                    ]
                                ]
                            ],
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
                'development_rules' => [
                    'The Balance does not already have this workflow non-archived',
                ],
                'tasks' => [
                    [
                        'order' => 1,
                        'name' => 'Confirm claim was accepted by Medicare.  Determine if payment was made, OR error\'ed out',
                        'description' => '',
                        'due_date' => 7,
                        'code' => 340,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_1'],
                    ],
                    [
                        'order' => 2,
                        'name' => 'Determine if payment was made, OR error\'ed out',
                        'description' => '',
                        'due_date' => 7,
                        'code' => 341,
                        'deleted' => true,
                        'rules' => $this->tasksRules['rule_1'],
                    ],
                    [
                        'order' => 2,
                        'name' => 'If claim error\'ed out, attempt to fix yourself.  If you\'re unable, re-assign this Task to Medicare Specialist (Christine) to fix the error, and track corrections until the claim is paid.',
                        'description' => '',
                        'due_date' => 7,
                        'code' => 342,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_1'],
                    ],
                    [
                        'order' => 3,
                        'name' => 'Medicare followup',
                        'description' => '1. Confirm claim was accepted by Medicare <bt>
                                      2. Determine if payment was made, OR error\'ed out',
                        'due_date' => 2,
                        'code' => 343,
                        'deleted' => false,
                        'rules' => [
                            'if' => [
                                'rule' => 'AND',
                                'conditions'  => [],
                                'then' => [
                                    'emails' => ['christine@edenseniorhc.2test']
                                ],
                            ]
                        ],
                    ],
                ]
            ],
            [
                'type' => 'ARAging',
                'attached' => 'Balance',
                'name' => 'Patient liability',
                'creator_id'=> 1,
                'color' => '#e69a0f',
                'order' => 20,
                'code' => 47,
                'deleted' => false,
                'required' => false,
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
                            'equal' => '=',
                            'values' => ['Patient Liability (310)'],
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
                'development_rules' => [
                    'The Balance does not already have this workflow non-archived',
                ],
                'tasks' => [
                    [
                        'order' => 1,
                        'name' => 'Meet with resident (or resident\'s guardian)',
                        'description' => '1. Meet with resident or guardian and complete financial worksheet upon admission. <br>
                                      2. Continue to work county to confirm and determine liability due. <br>
                                      3. When new admit you must put in a min of $500.',
                        'due_date' => 7,
                        'code' => 344,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 2,
                        'name' => 'Determine if resident is their own person',
                        'description' => '',
                        'due_date' => 7,
                        'code' => 345,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 3,
                        'name' => 'Determine if resident has a guardian, or if one is needed.',
                        'description' => '',
                        'due_date' => 7,
                        'code' => 346,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 4,
                        'name' => 'Sign up for rep payee',
                        'description' => '1. If resident is on medicaid or pending and is expected to be there longer than 90 days complete Rep Payee form. <br>
                                      2. Have physician sign it so that it is approved. <br>
                                      3. Track your Rep Payee requests. <br>
                                      4. Confirm they go through and save in PCC.',
                        'due_date' => 7,
                        'code' => 347,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 5,
                        'name' => 'Apply for guardianship as necessary',
                        'description' => '1. If resident is not own person or family does not turn over funds first month schedule meeting with Administrator and Social Services. <br>
                                      2. Apply for Guardianship as it takes a long time. <br>
                                      3. If 60 days passes and no payment begin IVD process. ',
                        'due_date' => 7,
                        'code' => 348,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 6,
                        'name' => 'Report to Adult Protection Services as needed',
                        'description' => '',
                        'due_date' => 7,
                        'code' => 349,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 7,
                        'name' => 'Start IVD as necessary',
                        'description' => '',
                        'due_date' => 30,
                        'code' => 350,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                ]
            ],
            [
                'type' => 'ActionSummary',
                'attached' => 'Resident',
                'name' => 'Payer change',
                'creator_id'=> 1,
                'color' => '#af3663',
                'order' => 21,
                'code' => 48,
                'deleted' => false,
                'required' => false,
                'business_rules' => [
                    'column' => 'Action Code',
                    'rule' => 'OR',
                    'equal' => '=',
                    'values' => ['PC'],
                ],
                'development_rules' => [],
                'tasks' => [
                    [
                        'order' => 1,
                        'name' => 'Action Summary ran daily for payer change',
                        'description' => '',
                        'due_date' => 2,
                        'code' => 351,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 2,
                        'name' => 'On compliance tracker comment on new payer type.  And follow task Description (How to) for this Task for all payers.',
                        'description' => '1. Run Action Summary Daily using Default setting in reports. <br>
                                            2. For anyone having a payer change add to Compliance Log  <br>
                                            3. If Private pay note whether or not you collected deposit or work to secure one for months room and board  <br>
                                            4. if Medicaid run and save Medicaid eligibility verification  <br>
                                            5. If Managed Care confirm your tracker is updated with auth information as is PCC and new auth is saved in PCC misc.  <br>
                                            6. Confirm payer tree includes Primary Room and Board payer,therapy source and therapy co source.
                                            ',
                        'due_date' => 2,
                        'code' => 352,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 3,
                        'name' => 'If Resident is Private Pay now Bom to have collected deposit',
                        'description' => '1. Run Action Summary Daily using Default setting in reports. <br>
                                      2. For anyone having a payer change add to Compliance Log <br>
                                      3. If Private pay note whether or not you collected deposit or work to secure one for months room and board <br>
                                      4. if Medicaid run and save Medicaid eligibility verification <br>
                                      5. If Managed Care confirm your tracker is updated with auth information as is PCC and new auth is saved in PCC misc. <br>
                                      6. Confirm payer tree includes Primary Room and Board payer,therapy source and therapy co source.',
                        'due_date' => 2,
                        'code' => 353,
                        'deleted' => true,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 4,
                        'name' => 'BOM confirms residnet has funds for LTC private pay',
                        'description' => '',
                        'due_date' => 2,
                        'code' => 354,
                        'deleted' => true,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 3,
                        'name' => 'If there are no Private  Pay funds available, BOM immediately initiates Medicaid application.',
                        'description' => '',
                        'due_date' => 2,
                        'code' => 355,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 6,
                        'name' => 'If payer is now hospice start process above for hospice',
                        'description' => '',
                        'due_date' => 2,
                        'code' => 356,
                        'deleted' => true,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 7,
                        'name' => 'If payer is now managed care start above process',
                        'description' => '',
                        'due_date' => 2,
                        'code' => 357,
                        'deleted' => true,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                ]
            ],
            [
                'type' => 'DetailedCensus',
                'attached' => 'Resident',
                'name' => 'Private Pay Admission',
                'creator_id'=> 1,
                'color' => '#a9ab27',
                'order' => 22,
                'code' => 49,
                'deleted' => false,
                'required' => false,
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'PayerCode',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => ['PP', 'HP'],
                        ],
                    ]
                ],
                'development_rules' => [
                    'The Resident does not already have this workflow non-archived',
                ],
                'tasks' => [
                    [
                        'order' => 1,
                        'name' => 'Secure current month room and board payment if not received prior to admission.  If no payment is received within 72 hours of admission reach out to Resident or Guardian.',
                        'description' => '',
                        'due_date' => 3,
                        'code' => 358,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 2,
                        'name' => 'If no payment is received within 72 hours of admission reach out to Resident or Guardian.',
                        'description' => '',
                        'due_date' => 3,
                        'code' => 359,
                        'deleted' => true,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 2,
                        'name' => 'Complete financial worksheet with resident/family.  Obtain bank records and/or confirm how many months this resident can pay privately.  If less than 6 months immediately work to begin the Medicaid pending process.',
                        'description' => '',
                        'due_date' => 3,
                        'code' => 360,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 4,
                        'name' => 'Obtain bank records and/or confirm how many months this resident can pay privately.',
                        'description' => '',
                        'due_date' => 3,
                        'code' => 361,
                        'deleted' => true,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 5,
                        'name' => 'If less than 6 months immediately work to begin the Medicaid pending process.',
                        'description' => '',
                        'due_date' => 3,
                        'code' => 362,
                        'deleted' => true,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 3,
                        'name' => 'Put all collection notes into PCC as you work to secure private funds.',
                        'description' => '',
                        'due_date' => 3,
                        'code' => 363,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                ]
            ],
            [
                'type' => 'ARAging',
                'attached' => 'Balance',
                'name' => 'Private Pay Aging Current',
                'creator_id'=> 1,
                'color' => '#acaf11',
                'order' => 23,
                'code' => 50,
                'deleted' => false,
                'required' => false,
                'business_rules' => [
                    'rule' => 'AND',
                    'conditions' => [
                        [
                            'column' => 'Discharged Date',
                            'rule' => 'OR',
                            'equal' => '=',
                            'values' => [''],
                        ],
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
                'development_rules' => [
                    'The Balance does not already have this workflow non-archived',
                ],
                'tasks' => [
                    [
                        'order' => 1,
                        'name' => 'Prioritize In-House Private Pay balances, and then work Discharged Private Pay balances.  Reach out to Resident or Responsible Party',
                        'description' => '1. Open the ARP Workflows page and filter by "Private Pay Aging" workflow. <br>
                                          2. Work In-House residents first. You can identify an In-House resident by clicking the Resident\'s name.  If they have no DC date, then they are In-House. <br>
                                          3. Afterwards, work the Discharged residents.',
                        'due_date' => 2,
                        'code' => 364,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 2,
                        'name' => 'Reach out to Resident or Responsible Party',
                        'description' => '',
                        'due_date' => 2,
                        'code' => 365,
                        'deleted' => true,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 2,
                        'name' => 'Find out when and how they plan to pay (i.e. by check, CC)',
                        'description' => '',
                        'due_date' => 2,
                        'code' => 366,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 4,
                        'name' => 'Notify Facility Administrator and ask Admin to speak with Resident/RP, if no confirmed date for future payment exists.',
                        'description' => '',
                        'due_date' => 3,
                        'code' => 367,
                        'deleted' => true,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 3,
                        'name' => 'Confirm we have a signed Admission Agreement for RP',
                        'description' => '',
                        'due_date' => 3,
                        'code' => 368,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 4,
                        'name' => 'Immediately turn account over to collections',
                        'description' => '',
                        'due_date' => 3,
                        'code' => 369,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 5,
                        'name' => 'Immediately complete Rep Payee paper work for Resident\'s liability payment',
                        'description' => '',
                        'due_date' => 3,
                        'code' => 370,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 6,
                        'name' => 'Notify Facility Administrator and Social Services of payment concern.  Determine next steps, e.g. apply for guardianship, or begin IVD process.',
                        'description' => '',
                        'due_date' => 5,
                        'code' => 371,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                ]
            ],
            [
                'type' => 'ARAging',
                'attached' => 'Balance',
                'name' => 'Private Pay Refund',
                'creator_id'=> 1,
                'color' => '#bd9916b8',
                'order' => 24,
                'code' => 51,
                'deleted' => false,
                'required' => false,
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
                            'rule' => 'OR',
                            'conditions' => [
                                [
                                    'column' => '60',
                                    'rule' => 'AND',
                                    'equal' => '<',
                                    'values' => 0,
                                ],
                                [
                                    'column' => '90',
                                    'rule' => 'AND',
                                    'equal' => '<',
                                    'values' => 0,
                                ],
                                [
                                    'column' => '120',
                                    'rule' => 'AND',
                                    'equal' => '<',
                                    'values' => 0,
                                ],
                                [
                                    'column' => '150',
                                    'rule' => 'AND',
                                    'equal' => '<',
                                    'values' => 0,
                                ],
                                [
                                    'column' => '180',
                                    'rule' => 'AND',
                                    'equal' => '<',
                                    'values' => 0,
                                ],
                                [
                                    'column' => '210',
                                    'rule' => 'AND',
                                    'equal' => '<',
                                    'values' => 0,
                                ],
                                [
                                    'column' => 'Bucket #9',
                                    'rule' => 'AND',
                                    'equal' => '<',
                                    'values' => 0,
                                ],
                                [
                                    'column' => 'Bucket #10',
                                    'rule' => 'AND',
                                    'equal' => '<',
                                    'values' => 0,
                                ],
                                [
                                    'column' => 'Bucket #11',
                                    'rule' => 'AND',
                                    'equal' => '<',
                                    'values' => 0,
                                ],
                                [
                                    'column' => 'Bucket #12',
                                    'rule' => 'AND',
                                    'equal' => '<',
                                    'values' => 0,
                                ],
                                [
                                    'column' => 'Bucket #13',
                                    'rule' => 'AND',
                                    'equal' => '<',
                                    'values' => 0,
                                ],
                            ],
                        ],
                    ]
                ],
                'development_rules' => [
                    'The Balance does not already have this workflow non-archived',
                ],
                'tasks' => [
                    [
                        'order' => 1,
                        'name' => 'Run complete PCC transaction report for this Resident',
                        'description' => '',
                        'due_date' => 5,
                        'code' => 372,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 2,
                        'name' => 'Determine if all other balances for this resident are paid',
                        'description' => '',
                        'due_date' => 5,
                        'code' => 373,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 3,
                        'name' => 'If all other balances are paid, then verify that no refund was previously issued.',
                        'description' => '',
                        'due_date' => 5,
                        'code' => 374,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                    [
                        'order' => 4,
                        'name' => 'Follow resident refund policy steps',
                        'description' => 'The Policy is located in the Eden Sharepoint Business Office folder',
                        'due_date' => 5,
                        'code' => 375,
                        'deleted' => false,
                        'rules' => $this->tasksRules['rule_0'],
                    ],
                ]
            ],
            [
                'type' => 'ARAging',
                'attached' => 'Balance',
                'name' => 'Waiting for payment',
                'creator_id'=> 1,
                'color' => '#bd9916b8',
                'order' => 25,
                'code' => 52,
                'deleted' => false,
                'required' => 1,
                'business_rules' => [
                    'rule' => 'OR',
                    'conditions' => [
                        [
                            'rule' => 'AND',
                            'conditions' => [
                                [
                                    'column' => 'Payer Type',
                                    'rule' => 'AND',
                                    'equal' => '!=',
                                    'values' => ['Private'],
                                ],
                                [
                                    'rule' => 'OR',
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
                                            'equal' => '>',
                                            'values' => 0,
                                        ],
                                    ]
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions' => [
                                        [
                                            'column' => '60',
                                            'rule' => 'AND',
                                            'equal' => '<=',
                                            'values' => 0,
                                        ],
                                        [
                                            'column' => '90',
                                            'rule' => 'AND',
                                            'equal' => '<=',
                                            'values' => 0,
                                        ],
                                        [
                                            'column' => '120',
                                            'rule' => 'AND',
                                            'equal' => '<=',
                                            'values' => 0,
                                        ],
                                        [
                                            'column' => '150',
                                            'rule' => 'AND',
                                            'equal' => '<=',
                                            'values' => 0,
                                        ],
                                        [
                                            'column' => '180',
                                            'rule' => 'AND',
                                            'equal' => '<=',
                                            'values' => 0,
                                        ],
                                        [
                                            'column' => '210',
                                            'rule' => 'AND',
                                            'equal' => '<=',
                                            'values' => 0,
                                        ],
                                        [
                                            'column' => 'Bucket #9',
                                            'rule' => 'AND',
                                            'equal' => '<=',
                                            'values' => 0,
                                        ],
                                        [
                                            'column' => 'Bucket #10',
                                            'rule' => 'AND',
                                            'equal' => '<=',
                                            'values' => 0,
                                        ],
                                        [
                                            'column' => 'Bucket #11',
                                            'rule' => 'AND',
                                            'equal' => '<=',
                                            'values' => 0,
                                        ],
                                        [
                                            'column' => 'Bucket #12',
                                            'rule' => 'AND',
                                            'equal' => '<=',
                                            'values' => 0,
                                        ],
                                        [
                                            'column' => 'Bucket #13',
                                            'rule' => 'AND',
                                            'equal' => '<=',
                                            'values' => 0,
                                        ],
                                    ],
                                ],
                            ]
                        ],
                        [
                            'rule' => 'AND',
                            'conditions' => [
                                [
                                    'column' => 'Payer Type',
                                    'rule' => 'AND',
                                    'equal' => '!=',
                                    'values' => ['Private'],
                                ],
                                [
                                    'rule' => 'OR',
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
                                            'equal' => '>',
                                            'values' => 0,
                                        ],
                                    ]
                                ],
                                [
                                    'rule' => 'AND',
                                    'conditions' => [
                                        [
                                            'column' => '60',
                                            'rule' => 'AND',
                                            'equal' => '<=',
                                            'values' => 0,
                                        ],
                                        [
                                            'column' => '90',
                                            'rule' => 'AND',
                                            'equal' => '<=',
                                            'values' => 0,
                                        ],
                                        [
                                            'column' => '120',
                                            'rule' => 'AND',
                                            'equal' => '<=',
                                            'values' => 0,
                                        ],
                                        [
                                            'column' => '150',
                                            'rule' => 'AND',
                                            'equal' => '<=',
                                            'values' => 0,
                                        ],
                                        [
                                            'column' => '180',
                                            'rule' => 'AND',
                                            'equal' => '<=',
                                            'values' => 0,
                                        ],
                                        [
                                            'column' => '210',
                                            'rule' => 'AND',
                                            'equal' => '<=',
                                            'values' => 0,
                                        ],
                                        [
                                            'column' => 'Bucket #9',
                                            'rule' => 'AND',
                                            'equal' => '<=',
                                            'values' => 0,
                                        ],
                                        [
                                            'column' => 'Bucket #10',
                                            'rule' => 'AND',
                                            'equal' => '<=',
                                            'values' => 0,
                                        ],
                                        [
                                            'column' => 'Bucket #11',
                                            'rule' => 'AND',
                                            'equal' => '<=',
                                            'values' => 0,
                                        ],
                                        [
                                            'column' => 'Bucket #12',
                                            'rule' => 'AND',
                                            'equal' => '<=',
                                            'values' => 0,
                                        ],
                                        [
                                            'column' => 'Bucket #13',
                                            'rule' => 'AND',
                                            'equal' => '<=',
                                            'values' => 0,
                                        ],
                                    ],
                                ],
                            ]
                        ]
                    ]
                ],
                'development_rules' => [],
                'tasks' => []
            ],
            [
                'type' => 'ARAging',
                'attached' => 'Balance',
                'name' => '-- Needs Workflow --',
                'creator_id'=> 1,
                'color' => '#bd9916b8',
                'order' => 26,
                'code' => 53,
                'deleted' => false,
                'required' => 2,
                'business_rules' => [],
                'development_rules' => [
                    'The Balance does not already have any workflow non-archived'
                ],
                'tasks' => []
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
        foreach ( $this->workflowTemplate as $template ) {
            $workflowTemplate = $this->getWorkflowTemplate($this->newCompany->id, $template['code']);

            if(!$workflowTemplate){
                $this->createWorkflowTemplate($template);
            } else {
                $this->updateWorkflowTemplate($template, $workflowTemplate);
            }
        }
        $this->copyWorkingData();
    }

    private function getCompany($companyId)
    {
        $this->copyCompany = Company::where('id', $companyId)->get()->first();
        if(!$this->copyCompany){
            abort(404, 'Error: The company don\'t exist', []);
        }
    }

    public function createCompany()
    {
        $this->newCompany = Company::firstWhere(['name' => 'Demo Nursing Home']);
        if(!$this->newCompany) {
            $this->newCompany = Company::create([
                'name' => 'Demo Nursing Home',
                'external_id' => '12345',
            ]);
        }

        $this->copyTaskStatuses();
        $this->copyFacilities();
        $this->copyUsers();
    }

    private function getCreator()
    {
        $adminRole = Role::where('name', 'admin')->get()->first();

        $creators = User::where(['email'=> $this->users['pamela@edenseniorhc.test']['email'], 'company_id' => $this->newCompany->id])->get();

        if($creators->isEmpty()){
            $this->creator = factory(User::class,1)->create([
                'company_id' => $this->newCompany->id,
                'first_name' => $this->users['pamela@edenseniorhc.test']['first_name'],
                'last_name' =>  $this->users['pamela@edenseniorhc.test']['last_name'],
                'email' =>  $this->users['pamela@edenseniorhc.test']['email'],
            ])->each(function ($user) use ($adminRole) {
                $user->roles()->save($adminRole);
            });
        } else {
            $this->creator = $creators->first();
        }
        User::find($this->creator->id)->update(['main_tasks_admin' => 1]);
    }

    /**
     * @param $companyId
     * @param $code
     * @return WorkflowTemplate|\Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Eloquent\Model|\Illuminate\Database\Query\Builder
     */
    private function getWorkflowTemplate($companyId, $code)
    {
        $workflowTemplate = WorkflowTemplate::withTrashed()->firstWhere([
            'code' => $code,
            'company_id' => $companyId]);

        return $workflowTemplate;
    }

    /**
     * @param $template
     */
    private function createWorkflowTemplate($template)
    {
        $workflowTemplate = WorkflowTemplate::create([
            'name' => $template['name'],
            'type_of_creation' => $template['type'],
            'attached_to' => $template['attached'],
//                    'color' => '#'.str_pad(dechex(mt_rand(0, 0xFFFFFF)),6,'0',STR_PAD_LEFT),
            'color' => $template['color'],
            'creator_id' => $this->creator->id,
            'order' => $template['order'],
            'code' => $template['code'],
            'business_rules' => $template['business_rules'],
            'development_rules' => $template['development_rules'],
            'company_id' => $this->newCompany->id,
            'required' => $template['required'],
        ]);

        $this->createTaskTemplates($template, $workflowTemplate);
    }

    /**
     * @param $template
     * @param $workflowTemplate
     */
    private function updateWorkflowTemplate($template, $workflowTemplate)
    {
        $workflowTemplate->update([
            'name' => $template['name'],
            'type_of_creation' => $template['type'],
            'attached_to' => $template['attached'],
            'color' => $template['color'],
            'creator_id' => $this->creator->id,
            'order' => $template['order'],
            'code' => $template['code'],
            'business_rules' => $template['business_rules'],
            'development_rules' => $template['development_rules'],
            'company_id' => $this->newCompany->id,
            'required' => $template['required'],
        ]);

        $taskTemplates = TaskTemplate::withTrashed()->where('workflow_template_id', $workflowTemplate->id)->get();

        if($taskTemplates->count()){
            $taskTemplates->each(function ($taskTemplate, $key) use ($template, $taskTemplates, $workflowTemplate){
                if(!$taskTemplate->code){
                    $key = array_search($taskTemplate->name, array_column($template['tasks'], 'name'));
                    $taskTemplate->update(['code' => $template['tasks'][$key]['code']]);
                }
            });
        }

    }


    /**
     * @param $template
     * @param $workflowTemplate
     */
    private function createTaskTemplates($template, $workflowTemplate)
    {
        foreach ( $template['tasks'] as $taskTemplate) {
            $taskTemplate['workflow_template_id'] = $workflowTemplate->id;
            unset($taskTemplate['deleted']);
            TaskTemplate::create($taskTemplate);
        }
    }

    private function copyTaskStatuses()
    {
        $taskStatuses = CompanyTaskStatuses::where(['company_id' => $this->copyCompany->id])->get();
        $taskStatuses->each(function ($copyTaskSttaus){
            $newImport = $copyTaskSttaus->replicate()->fill(['company_id' => $this->newCompany->id]);
            $newImport->save();
        });
    }

    private function copyFacilities()
    {
        $facilities = Facility::where(['company_id' => $this->copyCompany->id])->get();
        $facilities->each(function ($copyFacility){
            $newFacility = Facility::firstWhere(['name' => $this->facilities[$copyFacility->name], 'company_id' => $this->newCompany->id]);
            if(!$newFacility){
                Facility::create([
                    'name' => $this->facilities[$copyFacility->name],
                    'code' => $copyFacility->code,
                    'comments_allowed' => 1,
                    'company_id' => $this->newCompany->id
                ]);
            }
        });

    }
    private function copyUsers()
    {
        $users = User::withTrashed()->where(['company_id' => $this->copyCompany->id])->get();
        $users->each(function ($copyUser){
            if(!array_key_exists ( $copyUser->email ,  $this->users )){
                $firstName = $this->faker->firstName;
                $lastName = $this->faker->lastName;
                $this->users[$copyUser->email] = [
                    'first_name' => $firstName,
                    'last_name' => $lastName,
                    'email' => strtolower ($firstName).'.'.($lastName).'@arproactive.com',
                ];
            }

            $newUser = User::firstWhere(['email' => $this->users[$copyUser->email]['email'], 'company_id' => $this->newCompany->id]);
            if(!$newUser){
                $newUser = User::create([
                    'first_name' => $this->users[$copyUser->email]['first_name'],
                    'last_name' => $this->users[$copyUser->email]['last_name'],
                    'email' => $this->users[$copyUser->email]['email'],
                    'phone' => $this->faker->e164PhoneNumber,
                    'password' =>Hash::make('password'),
                    'company_id' => $this->newCompany->id,
                    'deleted_at' => $copyUser->deleted_at,
                ]);
            }
            $newUser->roles()->sync($copyUser->roles()->get()->pluck('id'));
            $positions = $copyUser->positions()->withPivot('facility_id')->get();

            $positions->each(function ($position) use ($newUser){
                $copyFacility = Facility::find($position->pivot->facility_id);
                $facilityUser = FacilityUser::firstWhere([
                    'facility_id' => Facility::firstWhere(['name' => $this->facilities[$copyFacility->name], 'company_id' => $this->newCompany->id ])->id,
                    'user_id' => $newUser->id,
                    'position_id' => $position->id,
                ]);
                if(!$facilityUser){
                    FacilityUser::create([
                        'facility_id' => Facility::firstWhere(['name' => $this->facilities[$copyFacility->name], 'company_id' => $this->newCompany->id ])->id,
                        'user_id' => $newUser->id,
                        'position_id' => $position->id,
                    ]);
                }
            });
        });
        file_put_contents('demo_users.txt', json_encode($this->users));
//        foreach ($this->users as $key => $user) {
//            $copyUser = User::firstWhere(['email' => $key, 'company_id' => $this->copyCompany->id]);
//            if($copyUser){
//                $newUser = User::firstWhere(['email' => $user['email'], 'company_id' => $this->newCompany->id]);
//                if(!$newUser){
//                    $newUser = User::create([
//                        'first_name' => $user['first_name'],
//                        'last_name' => $user['last_name'],
//                        'email' => $user['email'],
//                        'phone' => $this->faker->e164PhoneNumber,
//                        'password' =>Hash::make('password'),
//                        'company_id' =>$this->newCompany->id,
//                    ]);
//                }
//                $newUser->roles()->sync($copyUser->roles()->get()->pluck('id'));
//                $positions = $copyUser->positions()->withPivot('facility_id')->get();
//
//                $positions->each(function ($position) use ($newUser){
//                    $copyFacility = Facility::find($position->pivot->facility_id);
//                    $facilityUser = FacilityUser::firstWhere([
//                        'facility_id' => Facility::firstWhere(['name' => $this->facilities[$copyFacility->name], 'company_id' => $this->newCompany->id ])->id,
//                        'user_id' => $newUser->id,
//                        'position_id' => $position->id,
//                    ]);
//                    if(!$facilityUser){
//                        FacilityUser::create([
//                            'facility_id' => Facility::firstWhere(['name' => $this->facilities[$copyFacility->name], 'company_id' => $this->newCompany->id ])->id,
//                            'user_id' => $newUser->id,
//                            'position_id' => $position->id,
//                        ]);
//                    }
//                });
//            } else {
//                abort(404, 'Error: The user '.$key.' don\'t exist', []);
//            }
//        }
    }

    private function copyWorkingData()
    {
        $this->copyLastImport();
        $this->copyPayerTypes();
        $this->copyPayers();
        $this->copyContacts();
        $this->copyResidents();
    }

    private function copyLastImport()
    {
        $newImport =  Import::where(['name' => env('AR_AGING_REPORT'), 'company_id' => $this->newCompany->id])->get();
        if(!$newImport->count()){
            $copyImport = Import::where(['name' => env('AR_AGING_REPORT'), 'company_id' => $this->copyCompany->id])->get()->last();
            $newImport = $copyImport->replicate()->fill(['company_id' => $this->newCompany->id]);
            $newImport->save();
        }
    }
    private function copyResidents()
    {
        $copyResidents = Resident::where('company_id', $this->copyCompany->id)->get();
        $copyResidents->each(function ($copyResident){
            $oldFacility = Facility::find($copyResident->facility_id);
            $newFacility = Facility::firstWhere(['name' => $this->facilities[$oldFacility->name], 'company_id' => $this->newCompany->id]);
//            $birth_date = DB::table('residents')->select('birth_date')->where('id', $copyResident->id)->get()->first()->birth_date;
            $newResident = Resident::firstWhere([
//                'resident_id' => $copyResident->resident_id,
//                'facility_id' => $newFacility->id,
                'facility_code_resident_id' => $newFacility->code.'_'.$copyResident->resident_id,
                'company_id' => $this->newCompany->id,
//                'birth_date' => $birth_date,
//                'discharged_state' => $copyResident->discharged_state,
//                'admit' =>  $copyResident->admit,
            ]);
            if(!$newResident){
                $copyContact =  Contact::firstWhere(['id' => $copyResident->contact_id]);
                $newContact =  $copyContact ? Contact::firstWhere(['number' => $copyContact->number, 'company_id' => $this->newCompany->id]) : Null;

                $newResident = $copyResident->replicate()->fill([
                    'facility_id' => $newFacility->id,
                    'facility_code_resident_id' => $newFacility->code.'_'.$copyResident->resident_id,
                    'company_id' =>  $this->newCompany->id,
                    'contact_id' =>  $newContact ? $newContact->id : NULL,
                    'first_name' =>  $this->faker->firstName,
                    'last_name' =>  $this->faker->lastName,
                    ]);
                $newResident->save();

//                $newResident = Resident::create([
//                    'resident_id' =>  $copyResident->resident_id,
//                    'facility_id' => $newFacility->id,
//                    'facility_code_resident_id' => $newFacility->code.'_'.$copyResident->resident_id,
//                    'company_id' =>  $this->newCompany->id,
//                    'contact_id' =>  $newContact ? $newContact->id : NULL,
//                    'first_name' =>  $this->faker->firstName,
//                    'last_name' =>  $this->faker->lastName,
//                    'middle_name' => $copyResident->middle_name,
//                    'birth_date' => $birth_date,
//                    'discharged_date' => $copyResident->discharged_date,
//                    'discharged_state' => $copyResident->discharged_state,
//                    'admit' =>  $copyResident->admit,
//                ]);
            }
            $this->copyBalances($copyResident, $newResident);
            $this->copyWorkflowsByResident($copyResident, $newResident);
            $this->copyIndividualTasks($copyResident, $newResident);
            $this->copyNotesByResident($copyResident, $newResident);
        });
    }

    private function copyContacts()
    {
        $copyContacts = Contact::where('company_id', $this->copyCompany->id)->get();
        $copyContacts->each(function ($copyContact){
            $newContact = Contact::firstWhere(['number' => $copyContact->number, 'company_id' => $this->newCompany->id]);
            if(!$newContact){
                Contact::create([
                    'number' => $copyContact->number,
                    'first_name' =>  $this->faker->firstName,
                    'last_name' =>  $this->faker->lastName,
                    'company_id' => $this->newCompany->id
                ]);
            }
        });
    }

    private function copyBalances($copyResident, $newResident)
    {
        $copyBalances = $copyResident->balances()->withTrashed()->get();
        $copyBalances->each(function ($copyBalance) use ($copyResident, $newResident){
            $copyPayer = $copyBalance->payer()->get()->first();
            $copyPayerType = $copyPayer->type()->get()->first();
            $newPayerType = PayerType::firstWhere(['name' => $copyPayerType->name, 'company_id' => $this->newCompany->id ]);
            $newPayer = Payer::firstWhere([
                'code' => $copyPayer->code,
                'code2' => $copyPayer->code2,
                'desc' => $copyPayer->desc,
                'type_id' => $newPayerType->id,
                'account' => $copyPayer->account,
                'company_id' => $this->newCompany->id
            ]);
            $newBalance = Balance::withTrashed()->firstWhere([
                'resident_id' => $newResident->id,
                'company_id' => $this->newCompany->id,
                'facility_id' => $newResident->facility_id,
                'payer_id' => $newPayer->id,
            ]);
            if(!$newBalance) {
                $newBalance = $copyBalance->replicate()->fill([
                    'resident_id' => $newResident->id,
                    'company_id' => $this->newCompany->id,
                    'facility_id' => $newResident->facility_id,
                    'payer_id' => $newPayer->id,]);
                $newBalance->save();
            }
            $this->copyWorkflowsByBalance($newResident, $copyBalance, $newBalance);
            $this->copyNotesByBalance($newResident, $copyBalance, $newBalance);
            $this->copyIndividualTasks($copyResident, $newResident, $copyBalance->id, $newBalance->id);
        });
    }

    private function copyPayerTypes()
    {
        $copyPayerTypes = PayerType::where('company_id', $this->copyCompany->id)->get();
        $copyPayerTypes->each(function ($copyPayerType){
            $newPayerType = PayerType::firstWhere(['name' => $copyPayerType->name, 'company_id' => $this->newCompany->id ]);
            if(!$newPayerType){
                PayerType::create(['name' => $copyPayerType->name, 'company_id' => $this->newCompany->id ]);
            }
        });
    }

    private function copyPayers()
    {
        $copyPayers = Payer::where('company_id', $this->copyCompany->id);
        $copyPayers->each(function ($copyPayer){
            $copyPayerType = PayerType::firstWhere(['id' => $copyPayer->type_id]);
            $newPayerType =  PayerType::firstWhere(['name' => $copyPayerType->name, 'company_id' => $this->newCompany->id]);
            $newPayer = Payer::firstWhere([
                'code' => $copyPayer->code,
                'code2' => $copyPayer->code2,
                'desc' => $copyPayer->desc,
                'type_id' => $newPayerType->id,
                'account' => $copyPayer->account,
                'company_id' => $this->newCompany->id
            ]);
            if(!$newPayer){
                $newPayer = $copyPayer->replicate()->fill([
                    'type_id' => $newPayerType->id,
                    'company_id' => $this->newCompany->id
                    ]);
                $newPayer->save();
//                Payer::create([
//                    'code' => $copyPayer->code,
//                    'code2' => $copyPayer->code2,
//                    'desc' => $copyPayer->desc,
//                    'type_id' => $newPayerType->id,
//                    'account' => $copyPayer->account,
//                    'company_id' => $this->newCompany->id
//                ]);
            }
        });
    }

    private function copyWorkflowsByResident($copyResident, $newResident)
    {
        $copyWorkflows = Workflow::withTrashed()->where(['resident_id' => $copyResident->id, 'balance_id' => NULL])->get();
        $copyWorkflows->each(function ($copyWorkflow) use($newResident){
//            $newWorkflowTemplate = WorkflowTemplate::withTrashed()->firstWhere(['name' => $copyWorkflow->name, 'company_id' => $this->newCompany->id]);
            $oldWorkflowTemplate = WorkflowTemplate::withTrashed()->firstWhere(['id' => $copyWorkflow->workflow_template_id, 'company_id' => $this->copyCompany->id]);
            $newWorkflowTemplate = WorkflowTemplate::withTrashed()->firstWhere(['order' => $oldWorkflowTemplate->order, 'company_id' => $this->newCompany->id]);
            $createdAt = DB::table('workflows')->select('created_at')->where('id', $copyWorkflow->id)->get()->first()->created_at;
            $newWorkflow = Workflow::withTrashed()->firstWhere([
                'name' => $copyWorkflow->name,
                'description' => $copyWorkflow->description,
//                'color' => $copyWorkflow->color,
//                'email_sent' => $copyWorkflow->email_sent,
                'workflow_template_id' => $newWorkflowTemplate->id,
                'company_id' => $this->newCompany->id,
                'resident_id' => $newResident->id,
                'created_at' => $createdAt,
            ]);
            if(!$newWorkflow){
//                $newWorkflow = Workflow::create([
//                    'name' => $copyWorkflow->name,
//                    'description' => $copyWorkflow->description,
//                    'color' => $copyWorkflow->color,
//                    'email_sent' => $copyWorkflow->email_sent,
//                    'workflow_template_id' => $newWorkflowTemplate->id,
//                    'company_id' => $this->newCompany->id,
//                    'resident_id' => $newResident->id,
//                ]);

                $newWorkflow = $copyWorkflow->replicate()->fill([
                    'workflow_template_id' => $newWorkflowTemplate->id,
                    'company_id' => $this->newCompany->id,
                    'resident_id' => $newResident->id,
                    'created_at' => $createdAt,
                ]);
                $newWorkflow->save();

            }
            $this->copyTasks($copyWorkflow, $newWorkflow, $newResident);
            $this->copyLogs($copyWorkflow, $newWorkflow, $newResident);
        });

    }
    private function copyWorkflowsByBalance($newResident, $copyBalance, $newBalance)
    {
        $copyWorkflows = Workflow::withTrashed()->where(['balance_id' => $copyBalance->id])->get();
        $copyWorkflows->each(function ($copyWorkflow) use($newResident, $newBalance){
            $oldWorkflowTemplate = WorkflowTemplate::withTrashed()->firstWhere(['id' => $copyWorkflow->workflow_template_id, 'company_id' => $this->copyCompany->id]);
            $newWorkflowTemplate = WorkflowTemplate::withTrashed()->firstWhere(['order' => $oldWorkflowTemplate->order, 'company_id' => $this->newCompany->id]);
            $createdAt = DB::table('workflows')->select('created_at')->where('id', $copyWorkflow->id)->get()->first()->created_at;

            $newWorkflow = Workflow::withTrashed()->firstWhere([
                'name' => $copyWorkflow->name,
                'description' => $copyWorkflow->description,
//                'color' => $copyWorkflow->color,
//                'email_sent' => $copyWorkflow->email_sent,
                'workflow_template_id' => $newWorkflowTemplate->id,
                'company_id' => $this->newCompany->id,
                'resident_id' => $newResident->id,
                'balance_id' => $newBalance->id,
                'created_at' => $createdAt,
            ]);
            if(!$newWorkflow){
//                $newWorkflow = Workflow::create([
//                    'name' => $copyWorkflow->name,
//                    'description' => $copyWorkflow->description,
//                    'color' => $copyWorkflow->color,
//                    'email_sent' => $copyWorkflow->email_sent,
//                    'workflow_template_id' => $newWorkflowTemplate->id,
//                    'company_id' => $this->newCompany->id,
//                    'resident_id' => $newResident->id,
//                    'balance_id' => $newBalance->id,
//                ]);

                $newWorkflow = $copyWorkflow->replicate()->fill([
                    'workflow_template_id' => $newWorkflowTemplate->id,
                    'company_id' => $this->newCompany->id,
                    'resident_id' => $newResident->id,
                    'balance_id' => $newBalance->id,
                    'created_at' => $createdAt,
                ]);
                $newWorkflow->save();
            }
            $this->copyTasks($copyWorkflow, $newWorkflow, $newResident);
        });

    }

    private function copyTasks($copyWorkflow, $newWorkflow, $newResident){
        $copyTasks = $copyWorkflow->tasks()->get();
        $copyTasks->each(function ($copyTask) use ($newResident, $newWorkflow){

            $copyOwner = User::withTrashed()->find($copyTask->owner_id);
            $newOwner = User::withTrashed()->firstWhere(['email' => $this->users[$copyOwner->email]['email'] ,'company_id' => $this->newCompany->id]);
            $taskTemplate = TaskTemplate::firstWhere(['workflow_template_id' => $newWorkflow->workflow_template_id, 'order' => $copyTask->order]);
            $due_date = DB::table('tasks')->select('due_date')->where('id', $copyTask->id)->get()->first()->due_date;
            $createdAt = DB::table('tasks')->select('created_at')->where('id', $copyTask->id)->get()->first()->created_at;

            $newTask = Task::firstWhere([
                'name' => $copyTask->name,
                'status' => $copyTask->status,
                'due_date' => $due_date,
                'state' => $copyTask->state,
                'order' => $copyTask->order,
                'user_id' => $this->creator->id,
                'owner_id' => $newOwner->id,
                'resident_id' => $newResident->id,
                'balance_id' => $newWorkflow->balance_id,
                'workflow_id' => $newWorkflow->id,
                'task_template_id' => $taskTemplate ? $taskTemplate->id : NULL,
                'created_at' => $createdAt,
            ]);
            if(!$newTask){
                $newTask = $copyTask->replicate()->fill([
                    'user_id' => $this->creator->id,
                    'owner_id' => $newOwner->id,
                    'resident_id' => $newResident->id,
                    'balance_id' => $newWorkflow->balance_id,
                    'workflow_id' => $newWorkflow->id,
                    'task_template_id' => $taskTemplate ? $taskTemplate->id : NULL,
                    'created_at' => $createdAt,
                ]);
                $newTask->save();
            }
            $this->copyComments($copyTask, $newTask);
            $this->copyLogs($copyTask, $newTask);
        });
    }

    private function copyIndividualTasks($copyResident, $newResident, $copyBalanceId = NULL, $newBalanceId = NULL)
    {
        $copyTasks = Task::where(['workflow_id' => NULL, 'resident_id' => $copyResident->id, 'balance_id' => $copyBalanceId])->get();
        $copyTasks->each(function ($copyTask) use($newResident, $newBalanceId){
            $due_date = DB::table('tasks')->select('due_date')->where('id', $copyTask->id)->get()->first()->due_date;
            $copyOwner = User::withTrashed()->find($copyTask->owner_id);
            $newOwner = User::withTrashed()->firstWhere(['email' => $this->users[$copyOwner->email]['email'] ,'company_id' => $this->newCompany->id]);
            $newTask = Task::firstWhere([
                'name' => $copyTask->name,
                'status' => $copyTask->status,
                'due_date' => $due_date,
                'state' => $copyTask->state,
                'order' => $copyTask->order,
                'user_id' => $this->creator->id,
                'owner_id' => $newOwner->id,
                'resident_id' => $newResident->id,
                'balance_id' => $newBalanceId,
                'created_at' => $copyTask->created_at,
                'updated_at' => $copyTask->updated_at,
            ]);
            if(!$newTask) {
                $newTask = $copyTask->replicate()->fill(['user_id' => $this->creator->id, 'owner_id' => $newOwner->id,
                    'resident_id' => $newResident->id, 'balance_id' => $newBalanceId]);
                $newTask->save();
            }

            $this->copyComments($copyTask, $newTask);
        });

    }

    private function copyComments($copyTask, $newTask)
    {
        $copyComments = Note::where(['task_id' => $copyTask->id])->get();
        $copyComments->each(function ($copyComment) use ($newTask){
            $copyUser = User::withTrashed()->find($copyComment->user_id);
            $newUser = User::withTrashed()->firstWhere(['email' => $this->users[$copyUser->email]['email'] ,'company_id' => $this->newCompany->id]);
            $createdAt = DB::table('comments')->select('created_at')->where('id', $copyComment->id)->get()->first()->created_at;
            $newComment= Note::firstWhere([
                'user_id' => $newUser->id,
                'task_id' => $newTask->id,
                'created_at' => $createdAt,
            ]);
            if(!$newComment){
                $newComment = $copyComment->replicate()->fill(['user_id' => $newUser->id, 'task_id' => $newTask->id, 'created_at' => $createdAt]);
                $newComment->save();
            }
        });
    }

    private function copyLogs($copyTask, $newTask)
    {
        $copyLogs = Log::where(['task_id' => $copyTask->id])->get();
        $copyLogs->each(function ($copyLog) use ($newTask){
            $copyUser = User::withTrashed()->find($copyLog->user_id);
            $newUser = $copyUser->first_name == "System" ? $copyUser : User::withTrashed()->firstWhere(['email' => $this->users[$copyUser->email]['email'] ,'company_id' => $this->newCompany->id]);
            $createdAt = DB::table('logs')->select('created_at')->where('id', $copyLog->id)->get()->first()->created_at;
            $newLog = Log::firstWhere([
                'event' => $copyLog->event,
                'user_id' => $newUser->id,
                'task_id' => $newTask->id,
                'created_at' => $createdAt,
            ]);

            if(!$newLog){
                $newLog = $copyLog->replicate()->fill(['user_id' => $newUser->id, 'task_id' => $newTask->id, 'created_at'=>$createdAt]);
                $newLog->save();
            }
        });
    }

    private function copyNotesByResident($copyResident, $newResident)
    {
        $copyNotes = NotePCC::where(['resident_id' => $copyResident->id, 'balance_id' => NULL])->get();
        $copyNotes->each(function ($copyNote)use($newResident){
            $newNote = NotePCC::firstWhere([
                'date' => $copyNote->date,
                'created_by' => $copyNote->created_by,
                'type' => $copyNote->type,
                'note' => $copyNote->note,
                'resident_id' => $newResident->id,
                'balance_id' => NULL,
                'created_at' => $copyNote->created_at,
                'updated_at' => $copyNote->updated_at,
            ]);
            if(!$newNote) {
                $newNote = $copyNote->replicate()->fill(['resident_id' => $newResident->id]);
                $newNote->save();
            }
        });
    }
    private function copyNotesByBalance($newResident, $copyBalance, $newBalance)
    {
        $copyNotes = NotePCC::where(['balance_id' => $copyBalance->id])->get();
        $copyNotes->each(function ($copyNote)use($newResident, $newBalance){
            $newNote = NotePCC::firstWhere([
                'date' => $copyNote->date,
                'created_by' => $copyNote->created_by,
                'type' => $copyNote->type,
                'note' => $copyNote->note,
                'resident_id' => $newResident->id,
                'balance_id' => $newBalance->id,
                'created_at' => $copyNote->created_at,
                'updated_at' => $copyNote->updated_at,
            ]);
            if(!$newNote){
                $newNote = $copyNote->replicate()->fill(['resident_id' => $newResident->id, 'balance_id' => $newBalance->id]);
                $newNote->save();
            }
        });
    }

    private function deleteDemoCompany()
    {
        $demoCompany = Company::firstWhere(['name' => 'Demo Nursing Home']);
        if($demoCompany){
            $residents = Resident::where('company_id', $demoCompany->id)->get();
            NotePCC::whereIn('resident_id', $residents->pluck('id'))->delete();
            Task::whereIn('resident_id', $residents->pluck('id'))->delete();
            Workflow::whereIn('resident_id', $residents->pluck('id'))->forceDelete();
            Balance::whereIn('resident_id', $residents->pluck('id'))->forceDelete();
            Resident::where('company_id', $demoCompany->id)->delete();
            $workflowTemplate = WorkflowTemplate::withTrashed()->where('company_id', $demoCompany->id)->get();
            TaskTemplate::withTrashed()->whereIn('workflow_template_id', $workflowTemplate->pluck('id'))->forceDelete();
            WorkflowTemplate::where('company_id', $demoCompany->id)->forceDelete();
            User::withTrashed()->where('company_id', $demoCompany->id)->delete();
            Facility::where('company_id', $demoCompany->id)->delete();
            Import::where(['company_id' => $demoCompany->id])->delete();
            Company::where(['name' => 'Demo Nursing Home'])->delete();
        }
    }
}
