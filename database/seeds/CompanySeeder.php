<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Company;
use App\Models\Role;
use App\Models\Report;
use App\Models\TaskStatuses;
use App\Models\CompanyTaskStatuses;
use App\Models\WorkflowTemplate;
use App\Models\WorkflowDevelopmentRule;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\Console\Output\ConsoleOutput;
use Illuminate\Support\Facades\DB;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::transaction(function ($consoleOutput) {
            $consoleOutput = new ConsoleOutput;

            $adminRole = Role::where('name', 'admin')->get()->first();

            $consoleOutput->writeln('Please, enter company external id:');
            $companyExternalId = readline();
            if (Company::firstWhere(['external_id' => $companyExternalId])) {
                $consoleOutput->writeln('The company with external id `' . $companyExternalId . '` was already created');
                return;
            }
            $consoleOutput->writeln('Please, enter company name:');
            $companyName = readline();
            $consoleOutput->writeln('Please, enter company website:');
            $companyWebsite = readline();
            $consoleOutput->writeln('Please, enter "Y" or "YES" if company have 24 buckets:');
            $companyHas24Buckets = readline();
            $consoleOutput->writeln('Please, enter main admin email:');
            $mainAdminEmail = readline();
            $consoleOutput->writeln('Please, enter main admin password:');
            $mainAdminPassword = readline();

            $company = Company::factory()->create([
                'name' => $companyName,
                'external_id' => $companyExternalId,
                'website' => $companyWebsite,
                'is_24_buckets' => strtoupper($companyHas24Buckets) === 'Y' || strtoupper($companyHas24Buckets) === 'YES',
            ]);
            $this->createTaskStatuses($company->id);
            $this->call([
                ReportsSeed::class,
                SettingsSeed::class,
                PositionSeeder::class,
                CompanyRolePositionSeeder::class,
                WorkflowDevelopmentRulesSeed::class
            ]);
            $this->call(ColorLabelSeeder::class, false, ['company' => $company]);

            $existUser = User::where('email', $mainAdminEmail)->first();
            $user = null;
            while ($existUser) {
                $consoleOutput->writeln('This ' . $mainAdminEmail . ' email is already used. Do you want to attach this user to the company?
                    Yes
                    No'
                );
                $createOrUpdate = readline();

                if ($createOrUpdate == 'Yes') {
                    $existUser->update([
                        'company_id' => null,
                        'main_tasks_admin' => true,
                        'workflow_templates_editor' => true,
                        'inbox_bulk_delete' => true,
                    ]);
                    $emailParts = explode("@", $mainAdminEmail);
                    $newEmail = $emailParts[0] . '+' . $companyExternalId . '@' . $emailParts[1];
                    $user = User::create([
                        'email' => $newEmail,
                        'first_name' => $companyName,
                        'last_name' => 'ARP Admin',
                        'password' => Hash::make($mainAdminPassword),
                        'company_id' => $company->id,
                        'main_tasks_admin' => true,
                        'workflow_templates_editor' => true,
                        'inbox_bulk_delete' => true,
                    ]);
                    $existUser->child_users()->attach($user->id);
                    $existUser = null;
                } else {
                    $consoleOutput->writeln('Please, enter main admin email:');
                    $mainAdminEmail = readline();

                    $existUser = User::where('email', $mainAdminEmail)->first();
                }
            }

            if (!$user) {
                $user = User::factory()->create([
                    'company_id' => $company->id,
                    'first_name' => $company->name,
                    'last_name' => 'ARP Admin',
                    'email' => $mainAdminEmail,
                    'password' => Hash::make($mainAdminPassword),
                    'main_tasks_admin' => true,
                    'workflow_templates_editor' => true,
                    'inbox_bulk_delete' => true,
                ]);
            }

            $user->roles()->save($adminRole);

        });

    }

    /**
     * @param $companyId
     */
    private function createTaskStatuses($companyId)
    {
        $taskStatuses = TaskStatuses::all();
        $taskStatuses->each(function ($taskStatus) use ($companyId) {
            $status = [
                'enabled' => 1,
                'list_order' => $taskStatus->code,
                'company_id' => $companyId,
                'task_status_id' => $taskStatus->id,
            ];
            CompanyTaskStatuses::create($status);
        });
    }

    /**
     * @param $creator
     * @param $company
     */
    private function createRequiredWorkflowTemplates($creator, $company)
    {
        $workflowTemplate = [
//            [
//                'report_code' => '1',
//                'attached_to' => WorkflowTemplate::ATTACHED_TO_BALANCE,
//                'name' => 'Waiting for payment',
//                'creator_id' => $creator->id,
//                'color' => '#bd9916b8',
//                'order' => 25,
//                'code' => 25,
//                'deleted' => false,
//                'required' => false,
//                'state' => true,
//                'current_trigger' => '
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
//                'business_rules' => [
//                    'rule' => 'OR',
//                    'conditions' => [
//                        [
//                            'rule' => 'AND',
//                            'conditions' => [
//                                [
//                                    'column' => 'Payer Type',
//                                    'rule' => 'AND',
//                                    'equal' => '!=',
//                                    'values' => ['Private'],
//                                ],
//                                [
//                                    'rule' => 'OR',
//                                    'conditions' => [
//                                        [
//                                            'column' => 'Current',
//                                            'rule' => 'AND',
//                                            'equal' => '>',
//                                            'values' => 0,
//                                        ],
//                                        [
//                                            'column' => '30',
//                                            'rule' => 'AND',
//                                            'equal' => '>',
//                                            'values' => 0,
//                                        ],
//                                    ]
//                                ],
//                                [
//                                    'rule' => 'AND',
//                                    'conditions' => [
//                                        [
//                                            'column' => '60',
//                                            'rule' => 'AND',
//                                            'equal' => '<=',
//                                            'values' => 0,
//                                        ],
//                                        [
//                                            'column' => '90',
//                                            'rule' => 'AND',
//                                            'equal' => '<=',
//                                            'values' => 0,
//                                        ],
//                                        [
//                                            'column' => '120',
//                                            'rule' => 'AND',
//                                            'equal' => '<=',
//                                            'values' => 0,
//                                        ],
//                                        [
//                                            'column' => '150',
//                                            'rule' => 'AND',
//                                            'equal' => '<=',
//                                            'values' => 0,
//                                        ],
//                                        [
//                                            'column' => '180',
//                                            'rule' => 'AND',
//                                            'equal' => '<=',
//                                            'values' => 0,
//                                        ],
//                                        [
//                                            'column' => '210',
//                                            'rule' => 'AND',
//                                            'equal' => '<=',
//                                            'values' => 0,
//                                        ],
//                                        [
//                                            'column' => 'Bucket #9',
//                                            'rule' => 'AND',
//                                            'equal' => '<=',
//                                            'values' => 0,
//                                        ],
//                                        [
//                                            'column' => 'Bucket #10',
//                                            'rule' => 'AND',
//                                            'equal' => '<=',
//                                            'values' => 0,
//                                        ],
//                                        [
//                                            'column' => 'Bucket #11',
//                                            'rule' => 'AND',
//                                            'equal' => '<=',
//                                            'values' => 0,
//                                        ],
//                                        [
//                                            'column' => 'Bucket #12',
//                                            'rule' => 'AND',
//                                            'equal' => '<=',
//                                            'values' => 0,
//                                        ],
//                                        [
//                                            'column' => 'Bucket #13',
//                                            'rule' => 'AND',
//                                            'equal' => '<=',
//                                            'values' => 0,
//                                        ],
//                                    ],
//                                ],
//                            ]
//                        ],
//                        [
//                            'rule' => 'AND',
//                            'conditions' => [
//                                [
//                                    'column' => 'Payer Type',
//                                    'rule' => 'AND',
//                                    'equal' => '!=',
//                                    'values' => ['Private'],
//                                ],
//                                [
//                                    'rule' => 'OR',
//                                    'conditions' => [
//                                        [
//                                            'column' => 'Current',
//                                            'rule' => 'AND',
//                                            'equal' => '>',
//                                            'values' => 0,
//                                        ],
//                                        [
//                                            'column' => '30',
//                                            'rule' => 'AND',
//                                            'equal' => '>',
//                                            'values' => 0,
//                                        ],
//                                    ]
//                                ],
//                                [
//                                    'rule' => 'AND',
//                                    'conditions' => [
//                                        [
//                                            'column' => '60',
//                                            'rule' => 'AND',
//                                            'equal' => '<=',
//                                            'values' => 0,
//                                        ],
//                                        [
//                                            'column' => '90',
//                                            'rule' => 'AND',
//                                            'equal' => '<=',
//                                            'values' => 0,
//                                        ],
//                                        [
//                                            'column' => '120',
//                                            'rule' => 'AND',
//                                            'equal' => '<=',
//                                            'values' => 0,
//                                        ],
//                                        [
//                                            'column' => '150',
//                                            'rule' => 'AND',
//                                            'equal' => '<=',
//                                            'values' => 0,
//                                        ],
//                                        [
//                                            'column' => '180',
//                                            'rule' => 'AND',
//                                            'equal' => '<=',
//                                            'values' => 0,
//                                        ],
//                                        [
//                                            'column' => '210',
//                                            'rule' => 'AND',
//                                            'equal' => '<=',
//                                            'values' => 0,
//                                        ],
//                                        [
//                                            'column' => 'Bucket #9',
//                                            'rule' => 'AND',
//                                            'equal' => '<=',
//                                            'values' => 0,
//                                        ],
//                                        [
//                                            'column' => 'Bucket #10',
//                                            'rule' => 'AND',
//                                            'equal' => '<=',
//                                            'values' => 0,
//                                        ],
//                                        [
//                                            'column' => 'Bucket #11',
//                                            'rule' => 'AND',
//                                            'equal' => '<=',
//                                            'values' => 0,
//                                        ],
//                                        [
//                                            'column' => 'Bucket #12',
//                                            'rule' => 'AND',
//                                            'equal' => '<=',
//                                            'values' => 0,
//                                        ],
//                                        [
//                                            'column' => 'Bucket #13',
//                                            'rule' => 'AND',
//                                            'equal' => '<=',
//                                            'values' => 0,
//                                        ],
//                                    ],
//                                ],
//                            ]
//                        ]
//                    ]
//                ],
//                'development_rule_codes' => [3],
//                'tasks' => []
//            ],
            [
                'report_code' => '1',
                'attached_to' => WorkflowTemplate::ATTACHED_TO_BALANCE,
                'name' => '-- Needs Workflow --',
                'creator_id' => $creator->id,
                'color' => '#bd9916b8',
                'order' => 26,
                'code' => 26,
                'deleted' => false,
                'required' => true,
                'state' => true,
                'current_trigger' => '
                	IF a Balance in the AR Aging does not match any Automatic Trigger rule (i.e. it does not have a Workflow associated with it),<br>
                    THEN trigger this workflow.
                ',
                'business_rules' => [],
                'development_rule_codes' => [5],
                'tasks' => []
            ],
        ];

        foreach ($workflowTemplate as $template) {
            $data = $template;
            $data['company_id'] = $company->id;

            if ($data['report_code']) {
                $report = Report::firstWhere(['code' => $data['report_code']]);
                $data['report_id'] = $report ? $report->id : NULL;
            }
            $data['development_rule_ids'] = [];
            if (count($data['development_rule_codes'])) {
                foreach ($data['development_rule_codes'] as $code) {
                    $rule = WorkflowDevelopmentRule::firstWhere(['code' => $code, 'company_id' => $data['company_id']]);
                    !$rule ?: $data['development_rule_ids'][] = $rule->id;
                }
            }
            unset($data['tasks'], $data['report_code'], $data['deleted'], $data['development_rule_codes']);

            WorkflowTemplate::create($data);
        }
    }
}
