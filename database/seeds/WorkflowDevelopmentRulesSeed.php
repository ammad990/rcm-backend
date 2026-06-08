<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\WorkflowDevelopmentRule;

use Illuminate\Database\Seeder;

class WorkflowDevelopmentRulesSeed extends Seeder
{
    private $companies = [
        '1' => [
            [
                'name' => 'The Resident does not have this workflow active already',
                'attached_to' => 'Resident',
                'code' => 1,
                'type' => 'workflow_active'
            ],
            [
                'name' => 'The Resident does not have this workflow active or inactive already',
                'attached_to' => 'Resident',
                'code' => 2,
                'type' => 'workflow_active_inactive'
            ],
            [
                'name' => 'The Resident does not have this workflow active or inactive already for this admit date',
                'attached_to' => 'Resident',
                'code' => 6,
                'type' => 'admit_date'
            ],
            [
                'name' => 'The Balance does not have this workflow active already',
                'attached_to' => 'Balance',
                'code' => 3,
                'type' => 'workflow_active'
            ],
            [
                'name' => 'The Balance does not have this workflow active or inactive already',
                'attached_to' => 'Balance',
                'code' => 4,
                'type' => 'workflow_active_inactive'
            ],
            [
                'name' => 'The Balance does not already have any workflow non-archived',
                'attached_to' => 'Balance',
                'code' => 5,
                'type' => 'workflow_non_archived'

            ],
            [
                'name' => 'The Bucket does not have this workflow active already',
                'attached_to' => 'Bucket',
                'code' => 7,
                'type' => 'workflow_active'
            ],
            [
                'name' => 'The Bucket does not have this workflow active or inactive already',
                'attached_to' => 'Bucket',
                'code' => 8,
                'type' => 'workflow_active_inactive'
            ],
            [
                'name' => 'The Bucket does not already have any workflow non-archived',
                'attached_to' => 'Bucket',
                'code' => 9,
                'type' => 'workflow_non_archived'
            ],
            [
                'name' => 'The Balance does not have this workflow active or inactive for the same workflow detail',
                'attached_to' => 'Balance',
                'code' => 10,
                'type' => 'workflow_detail'
            ],
            [
                'name' => 'The Bucket does not have this workflow active or inactive for the same workflow detail',
                'attached_to' => 'Bucket',
                'code' => 11,
                'type' => 'workflow_detail'
            ],
            [
                'name' => 'The Resident does not have this workflow active or inactive for the same workflow detail',
                'attached_to' => 'Resident',
                'code' => 12,
                'type' => 'workflow_detail'
            ],[
                'name' => 'The Facility does not have this workflow active already',
                'attached_to' => 'Facility',
                'code' => 13,
                'type' => 'workflow_active'
            ],
            [
                'name' => 'The Facility does not have this workflow active or inactive already',
                'attached_to' => 'Facility',
                'code' => 14,
                'type' => 'workflow_active_inactive'
            ],
            [
                'name' => 'The Facility does not have this workflow active or inactive for the same workflow detail',
                'attached_to' => 'Facility',
                'code' => 15,
                'type' => 'workflow_detail'
            ],[
                'name' => 'The Payer does not have this workflow active already',
                'attached_to' => 'Payer',
                'code' => 16,
                'type' => 'workflow_active'
            ],
            [
                'name' => 'The Payer does not have this workflow active or inactive already',
                'attached_to' => 'Payer',
                'code' => 17,
                'type' => 'workflow_active_inactive'
            ],
            [
                'name' => 'The Payer does not have this workflow active or inactive for the same workflow detail',
                'attached_to' => 'Payer',
                'code' => 18,
                'type' => 'workflow_detail'
            ],
            [
                'name' => 'The Payer Type does not have this workflow active already',
                'attached_to' => 'PayerType',
                'code' => 19,
                'type' => 'workflow_active'
            ],
            [
                'name' => 'The Payer Type does not have this workflow active or inactive already',
                'attached_to' => 'PayerType',
                'code' => 20,
                'type' => 'workflow_active_inactive'
            ],
            [
                'name' => 'The Payer Type does not have this workflow active or inactive for the same workflow detail',
                'attached_to' => 'PayerType',
                'code' => 21,
                'type' => 'workflow_detail'
            ],
            [
                'name' => 'The Employee does not have this workflow active already',
                'attached_to' => 'Employee',
                'code' => 22,
                'type' => 'workflow_active'
            ],
            [
                'name' => 'The Employee does not have this workflow active or inactive already',
                'attached_to' => 'Employee',
                'code' => 23,
                'type' => 'workflow_active_inactive'
            ],
            [
                'name' => 'The Employee does not have this workflow active or inactive for the same workflow detail',
                'attached_to' => 'Employee',
                'code' => 24,
                'type' => 'workflow_detail'
            ],
            [
                'name' => 'The Company does not have this workflow active already',
                'attached_to' => 'Company',
                'code' => 25,
                'type' => 'workflow_active'
            ],
            [
                'name' => 'The Company does not have this workflow active or inactive already',
                'attached_to' => 'Company',
                'code' => 26,
                'type' => 'workflow_active_inactive'
            ],
            [
                'name' => 'The Company does not have this workflow active or inactive for the same workflow detail',
                'attached_to' => 'Company',
                'code' => 27,
                'type' => 'workflow_detail'
            ]
        ]
    ];

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
//        $companyId = 45;

        $companies = Company::get();
        foreach($companies as $company) {
            $this->fillWorkflowDevelopmentRules($company->id);
        }
        
    }

    /**
     * @param $companyId
     */
    private function fillWorkflowDevelopmentRules($companyId)
    {
        $workflowDevelopmentRules = $this->getCompanyWorkflowDevelopmentRules();
        foreach ($workflowDevelopmentRules as $workflowDevelopmentRule){
            $rule = WorkflowDevelopmentRule::firstWhere(['code' => $workflowDevelopmentRule['code'], 'company_id' => $companyId]);
            $workflowDevelopmentRule['company_id'] = $companyId;
            if($rule) {
                error_log('updating for company '. $companyId);
                $rule->update($workflowDevelopmentRule);
            }else {
                WorkflowDevelopmentRule::create($workflowDevelopmentRule);
            } 
        }
    }

    /**
     * @param string $companyId
     * @return mixed
     */
    private function getCompanyWorkflowDevelopmentRules($companyId = '1')
    {
        return $this->companies[$companyId];
    }
}
