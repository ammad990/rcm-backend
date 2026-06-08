<?php

namespace App\Console\Commands;


use App\Models\Company;
use Illuminate\Console\Command;
use Illuminate\Support\Str;
use App\ARP\Import\Services\Imports\AbstractImport;
use App\Models\WorkflowDevelopmentRule;

use App\Traits\TableFilters;
use App\Traits\DateTrait;

class UpdateDevelopmentRules extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:UpdateDevelopmentRules';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'It will add Bucket related development in the system';

    private $companies = [
        '1' => [
            [
                'name' => 'The Resident does not have this workflow active already',
                'attached_to' => 'Resident',
                'code' => 1
            ],
            [
                'name' => 'The Resident does not have this workflow active or inactive already',
                'attached_to' => 'Resident',
                'code' => 2
            ],
            [
                'name' => 'The Resident does not have this workflow active or inactive already for this admit date',
                'attached_to' => 'Resident',
                'code' => 6
            ],
            [
                'name' => 'The Balance does not have this workflow active already',
                'attached_to' => 'Balance',
                'code' => 3
            ],
            [
                'name' => 'The Balance does not have this workflow active or inactive already',
                'attached_to' => 'Balance',
                'code' => 4
            ],
            [
                'name' => 'The Balance does not already have any workflow non-archived',
                'attached_to' => 'Balance',
                'code' => 5
            ],
            [
                'name' => 'The Bucket does not have this workflow active already',
                'attached_to' => 'Bucket',
                'code' => 7
            ],
            [
                'name' => 'The Bucket does not have this workflow active or inactive already',
                'attached_to' => 'Bucket',
                'code' => 8
            ],
            [
                'name' => 'The Bucket does not already have any workflow non-archived',
                'attached_to' => 'Bucket',
                'code' => 9
            ],
            [
                'name' => 'The Balance does not have this workflow active or inactive for the same workflow detail',
                'attached_to' => 'Balance',
                'code' => 10
            ],
            [
                'name' => 'The Bucket does not have this workflow active or inactive for the same workflow detail',
                'attached_to' => 'Bucket',
                'code' => 11
            ],
            [
                'name' => 'The Resident does not have this workflow active or inactive for the same workflow detail',
                'attached_to' => 'Resident',
                'code' => 12
            ],[
                'name' => 'The Resident does not have this workflow active for the same workflow detail',
                'attached_to' => 'Resident',
                'type' =>'workflow_detail_active',
                'code' => 28
            ],[
                'name' => 'The Facility does not have this workflow active already',
                'attached_to' => 'Facility',
                'code' => 13
            ],
            [
                'name' => 'The Facility does not have this workflow active or inactive already',
                'attached_to' => 'Facility',
                'code' => 14
            ],
            [
                'name' => 'The Facility does not have this workflow active or inactive for the same workflow detail',
                'attached_to' => 'Facility',
                'code' => 15
            ],[
                'name' => 'The Facility does not have this workflow active for the same workflow detail',
                'attached_to' => 'Facility',
                'type' =>'workflow_detail_active',
                'code' => 29
            ],[
                'name' => 'The Payer does not have this workflow active already',
                'attached_to' => 'Payer',
                'code' => 16
            ],
            [
                'name' => 'The Payer does not have this workflow active or inactive already',
                'attached_to' => 'Payer',
                'code' => 17
            ],
            [
                'name' => 'The Payer does not have this workflow active or inactive for the same workflow detail',
                'attached_to' => 'Payer',
                'code' => 18
            ],[
                'name' => 'The Payer does not have this workflow active for the same workflow detail',
                'attached_to' => 'Payer',
                'type' =>'workflow_detail_active',
                'code' => 30
            ],
            [
                'name' => 'The Payer Type does not have this workflow active already',
                'attached_to' => 'PayerType',
                'code' => 19
            ],
            [
                'name' => 'The Payer Type does not have this workflow active or inactive already',
                'attached_to' => 'PayerType',
                'code' => 20
            ],
            [
                'name' => 'The Payer Type does not have this workflow active or inactive for the same workflow detail',
                'attached_to' => 'PayerType',
                'code' => 21
            ],
            [
                'name' => 'The Payer Type does not have this workflow active for the same workflow detail',
                'attached_to' => 'PayerType',
                'type' =>'workflow_detail_active',
                'code' => 31
            ],
            [
                'name' => 'The Staff does not have this workflow active already',
                'attached_to' => 'Staff',
                'code' => 22
            ],
            [
                'name' => 'The Staff does not have this workflow active or inactive already',
                'attached_to' => 'Staff',
                'code' => 23
            ],
            [
                'name' => 'The Staff does not have this workflow active or inactive for the same workflow detail',
                'attached_to' => 'Staff',                
                'code' => 24
            ],[
                'name' => 'The Staff does not have this workflow active for the same workflow detail',
                'attached_to' => 'Staff',
                'type' =>'workflow_detail_active',
                'code' => 32
            ],
            [
                'name' => 'The Company does not have this workflow active already',
                'attached_to' => 'Company',
                'code' => 25
            ],
            [
                'name' => 'The Company does not have this workflow active or inactive already',
                'attached_to' => 'Company',
                'code' => 26
            ],
            [
                'name' => 'The Company does not have this workflow active or inactive for the same workflow detail',
                'attached_to' => 'Company',
                'code' => 27
            ],
            [
                'name' => 'The Company does not have this workflow active for the same workflow detail',
                'attached_to' => 'Company',
                'type' =>'workflow_detail_active',
                'code' => 33
            ],
        ]
    ];

    public function __construct(
    )
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return void
     */
    public function handle()
    {
        AbstractImport::authSystem();
        $companies = Company::get();
        foreach($companies as $company){
            $companyId = $company->id;
            error_log('Adding Company id '.$companyId);
        $this->fillWorkflowDevelopmentRules($companyId);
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
            $rule ? $rule->update($workflowDevelopmentRule) :  WorkflowDevelopmentRule::create($workflowDevelopmentRule);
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