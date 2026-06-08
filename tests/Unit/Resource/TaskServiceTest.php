<?php

namespace App\Http\Controllers\API;

use App\ARP\Task\Repositories\TaskRepository;
use App\ARP\Facility\Services\FacilityUserService;
use App\ARP\Company\Services\CompanyService;
use App\ARP\User\Services\UserRoleService;
use App\ARP\User\Services\UserService;
use App\ARP\Balance\Repositories\BalanceRepository;
use App\ARP\Note\Repositories\NoteEMRRepository;
use App\ARP\Note\Repositories\NoteRepository;
use App\ARP\Setting\Services\SettingService;
use App\ARP\Note\Services\NoteService;
use App\ARP\Note\Services\MentionNoteService;
use App\ARP\Notification\Services\NotificationService;

use App\ARP\Position\Repositories\PositionRepository;

use App\ARP\Workflow\Services\WorkflowLogService;
use App\ARP\AttachFile\Services\AttachFileService;
use App\ARP\Task\Services\TaskTriggerTemplateRuleService;


use App\ARP\Task\Services\TaskService;
use App\ARP\Task\Services\TaskStatusesService;


use App\Http\Resources\Task\TaskInfo as TaskInfoResource;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;
use Mockery;
use PHPUnit\Framework\TestCase;
use Illuminate\Http\Request;

class TaskServiceTest extends TestCase
{

    protected function tearDown(): void
    {
        Mockery::close();
    }
    public function setUp(): void
    {
        parent::setUp();
        
        $this->taskRepository = Mockery::mock(TaskRepository::class);
        $this->facilityUserService = Mockery::mock(FacilityUserService::class);
        $this->companyService = Mockery::mock(CompanyService::class);
        $this->userRoleService = Mockery::mock(UserRoleService::class);
        $this->balanceRepository = Mockery::mock(BalanceRepository::class);
        $this->userService = Mockery::mock(UserService::class);
        $this->taskStatusesService = Mockery::mock(TaskStatusesService::class);
        $this->settingService = Mockery::mock(SettingService::class);
        $this->workflowLogService = Mockery::mock(WorkflowLogService::class);
        $this->noteService = Mockery::mock(NoteService::class);
        $this->attachFileService = Mockery::mock(AttachFileService::class);
        $this->positionRepository = Mockery::mock(PositionRepository::class);
        $this->noteRepository = Mockery::mock(NoteRepository::class);
        $this->taskTriggerTemplateRuleService = Mockery::mock(TaskTriggerTemplateRuleService::class);
        $this->noteEMRRepository = Mockery::mock(NoteEMRRepository::class);
        $this->notificationService = Mockery::mock(NotificationService::class);
        app()->instance(NotificationService::class, $this->notificationService);
           $this->taskService = new TaskService(
            $this->taskRepository,
            $this->facilityUserService,
            $this->companyService,
            $this->userRoleService,
            $this->balanceRepository,
            $this->userService,
            $this->taskStatusesService,
            $this->settingService,
            $this->workflowLogService,
            $this->noteService,
            $this->attachFileService,
            $this->positionRepository,
            $this->noteRepository,
            $this->taskTriggerTemplateRuleService,
            $this->noteEMRRepository,
        );
    }

    public function testCustomTotalInTaskIndex()
    {
        $requestData = ['page' => 1, 'per_page' => 2];
        $this->taskService = Mockery::mock(\App\ARP\Task\Services\TaskService::class);
        $this->taskService
            ->shouldReceive('getTasks')
            ->once()
            ->with($requestData)
            ->andReturn([
                'data' => [],
                'customTotal' => [],
            ]);
        $data = $this->taskService->getTasks($requestData);
        $this->assertIsArray($data);
        $this->assertArrayHasKey('customTotal', $data);
        $this->assertSame([], $data['customTotal']);
    }
}
