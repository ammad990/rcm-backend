<?php

namespace App\ARP\User\Services;
namespace App\Imports;
use App\ARP\User\Repositories\UserRepository;
use App\ARP\Company\Repositories\CompanyRepository;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use PHPUnit\Framework\TestCase;
use Mockery;
use Faker\Factory as Faker;
use Illuminate\Http\Request;
use App\ARP\Balance\Repositories\BalanceRepository;
use App\ARP\Workflow\Repositories\WorkflowRepository;
use App\ARP\Workflow\Repositories\WorkflowBucketRepository;
use App\ARP\Workflow\Repositories\WorkflowTemplateRepository;
use App\ARP\Task\Repositories\TaskRepository;
use App\ARP\Task\Services\TaskService;
use App\ARP\Task\Services\TaskStatusesService;
use App\ARP\Workflow\Services\WorkflowBuilderService;
use App\ARP\Workflow\Services\WorkflowService;
use App\ARP\Workflow\Services\WorkflowLogService;
use App\ARP\Resident\Repositories\DbResidentRepository;


class WorkflowTriggersTest extends TestCase
{
    public function setUp(): void
    {
        parent::setUp();
        $this->balanceRepository = Mockery::mock(BalanceRepository::class);
        $this->workflowRepository = Mockery::mock(WorkflowRepository::class);
        $this->workflowTemplateRepository = Mockery::mock(WorkflowTemplateRepository::class);
        $this->taskService = Mockery::mock(TaskService::class);
        $this->taskRepository = Mockery::mock(TaskRepository::class);
        $this->workflowBucketRepository = Mockery::mock(WorkflowBucketRepository::class);
        $this->workflowLogService = Mockery::mock(WorkflowLogService::class);
        $this->workflowBuilderService = Mockery::mock(WorkflowBuilderService::class);
        $this->taskStatusesService = Mockery::mock(TaskStatusesService::class);
        $this->dbResidentRepository = Mockery::mock(DbResidentRepository::class);

        $this->workflowService = new WorkflowService(
            $this->balanceRepository,
            $this->workflowRepository,
            $this->workflowTemplateRepository,
            $this->taskService,
            $this->taskRepository,
            $this->workflowBucketRepository,
            $this->workflowLogService,
            $this->workflowBuilderService,
            $this->taskStatusesService,
            $this->dbResidentRepository
        );

    }
    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }
    protected function getActionSummaryColumn() {
        return [
            "Facility Code", "Facility Name", "Resident First Name", "Resident Last Name", "Resident Number",
            "Action Code", "Action Code Description", "Discharge Status", "Prior Location", "Location",
            "Effective Date", "Effective Time", "Prior Payer", "Payer", "Insurance Company",
            "Insurance Address Line1", "Insurance Address Line2", "Insurance Address City",
            "Insurance Address County", "Insurance Address State", "Insurance Address Country",
            "Insurance Address Zip Code", "Unit", "Created Date", "Created Time"
        ];
    }
    protected function matchBusinessRules($columns, $mockValues, $rules) {
   
        $finalRow = [];
        foreach ($columns as $col) {
            $finalRow[] = $mockValues[$col] ?? null;
        }
        $template = new \stdClass();
        $template->business_rules = $rules;
        $result = $this->workflowService->testTrigger($finalRow, $columns, $template);
        return $result;
    }
    protected function getRulesByID($templateId) {
        $rules[1066] = [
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
                ],
                [
                    'column' => 'Resident Number',
                    'rule' => 'AND',
                    'equal' => '!=',
                    'values' => [0],
                ],
            ]
        ];
        return $rules[$templateId];
    }

    public function testRuleShouldMatch_1066()
    {
        $rules = $this->getRulesByID(1066);
        $mockValues = [
            'Facility Code' => 'ABC01',  // Not 'CRE01' => should pass
            'Action Code' => 'DD',       // In allowed values => should pass
            'Resident Number' => '123456' // Not in ['', 'N', 0] => should pass
        ];
        $columns = $this->getActionSummaryColumn();
        $result = $this->matchBusinessRules($columns, $mockValues, $rules);
        $this->assertTrue($result['matched']); // all conditions satisfied
    }
    public function testRuleShouldNotMatch_1066()
    {
        $rules = $this->getRulesByID(1066);
        $mockValues = [
            'Facility Code' => 'CRE01',  //  'CRE01' => should not pass
            'Action Code' => 'DB',       // In allowed values => should not pass
            'Resident Number' => 'N' //  in ['', 'N', 0] => should not pass
        ];
        $columns = $this->getActionSummaryColumn();
        $result = $this->matchBusinessRules($columns, $mockValues, $rules);
        $this->assertNotTrue($result['matched']); // all conditions satisfied
    }
}
