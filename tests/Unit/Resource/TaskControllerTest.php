<?php

namespace App\Http\Controllers\API;

use App\ARP\Task\Services\TaskService;
use App\ARP\Task\Repositories\TaskRepository;
use App\ARP\Task\Services\TaskStatusesService;
use App\ARP\Task\Services\TasksBulkEventService;
use App\Http\Requests\Task\TaskInfoRequest;
use App\Http\Resources\Task\TaskInfo as TaskInfoResource;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;
use Mockery;
use Illuminate\Http\Request;
use PHPUnit\Framework\TestCase;

class TaskControllerTest extends TestCase
{
    public function setUp(): void
    {
        parent::setUp();

        $this->taskService = Mockery::mock(TaskService::class);
        $this->taskRepository = Mockery::mock(TaskRepository::class);
        $this->taskStatusesService = Mockery::mock(TaskStatusesService::class);
        $this->tasksBulkEventService = Mockery::mock(TasksBulkEventService::class);

        $this->taskController = new TaskController(
            $this->taskService,
            $this->taskRepository,
            $this->taskStatusesService,
            $this->tasksBulkEventService,

        );
    }

    protected function tearDown(): void
    {
        Mockery::close();
    }

    public function testShowSingleTask()
    {
        $taskId = 3914204;
        $requestData = ['categories' => ['Task Notes', 'Task Logs']];
        $mockOwner = (object)['id' => 123];
        $mockCreator = (object)['id' => 456];
        $mockWorkflow = (object)['id' => 202];

        // Mock the Task model with flexible attribute handling
        $mockTask = Mockery::mock(Task::class);

        // Create a single User mock that handles all static calls
        $userMock = Mockery::mock('alias:App\\Models\\User');
        $userMock->shouldReceive('withTrashed')
            ->andReturnSelf();
        $userMock->shouldReceive('find')
            ->with(123)
            ->andReturn($mockOwner);
        $userMock->shouldReceive('find')
            ->with(456)
            ->andReturn($mockCreator);

        // Mock getAttribute to return sensible defaults for any attribute
        $mockTask->shouldReceive('getAttribute')->andReturnUsing(function($key) use ($taskId) {
            $defaults = [
                'id' => $taskId,
                'name' => 'Test Task',
                'description' => 'Test Description',
                'status' => 'Working',
                'due_date' => '12/25/24',
                'owner_id' => 123,
                'user_id' => 456,
                'resident_id' => 789,
                'balance_id' => 101,
                'workflow_id' => 202,
                'state' => 1,
                'order' => 1,
                'association' => 'resident',
                'association_label' => 'Resident',
                'facility_id' => 303,
                'payer_id' => 404,
                'payer_type_id' => 505,
                'bucket_name_current' => 'bucket_30',
                'staff_id' => 606,
                'company_id' => 707,
                'logs_list' => collect(),
            ];

            return $defaults[$key] ?? null;
        });

        // Mock setAttribute method
        $mockTask->shouldReceive('setAttribute')->andReturnSelf();

        // Mock array access methods
        $mockTask->shouldReceive('offsetExists')->andReturn(true);
        $mockTask->shouldReceive('offsetGet')->andReturn(null);
        $mockTask->shouldReceive('offsetSet')->andReturnSelf();
        $mockTask->shouldReceive('offsetUnset')->andReturnSelf();

        // Mock query builders for notes and logs
        $mockNotesQuery = Mockery::mock();
        $mockNotesQuery->shouldReceive('orderBy')->with('created_at', 'desc')->andReturnSelf();
        $mockNotesQuery->shouldReceive('get')->andReturn(collect());

        $mockLogsQuery = Mockery::mock();
        $mockLogsQuery->shouldReceive('orderBy')->with('created_at', 'desc')->andReturnSelf();
        $mockLogsQuery->shouldReceive('get')->andReturn(collect());

        // Mock relationships
        $mockTask->shouldReceive('load')->with(['resident.facility'])->andReturnSelf();
        $mockTask->shouldReceive('notes')->andReturn($mockNotesQuery);
        $mockTask->shouldReceive('logs')->andReturn($mockLogsQuery);
        $mockTask->shouldReceive('resident')->andReturn(null);
        $mockTask->shouldReceive('balance')->andReturn(null);
        $mockTask->shouldReceive('facility')->andReturn(null);
        $mockTask->shouldReceive('payer')->andReturn(null);
        $mockTask->shouldReceive('payerType')->andReturn(null);
        $mockTask->shouldReceive('employee')->andReturn(null);
        $mockTask->shouldReceive('workflow')->andReturn($mockWorkflow);
        $mockTask->shouldReceive('owner')->andReturn($mockOwner);
        $mockTask->shouldReceive('creator')->andReturn($mockCreator);

        // Mock the TaskService
        $mockTaskService = Mockery::mock(TaskService::class);
        $mockTaskService->shouldReceive('getTaskInfo')
            ->once()
            ->with($mockTask, $requestData)
            ->andReturn($mockTask);

        // Mock other dependencies
        $mockTaskRepository = Mockery::mock(TaskRepository::class);
        $mockTaskStatusesService = Mockery::mock(TaskStatusesService::class);
        $mockTasksBulkEventService = Mockery::mock(TasksBulkEventService::class);

        // Mock the Gate authorization
        $mockResponse = Mockery::mock();
        $mockResponse->shouldReceive('allowed')->once()->andReturn(true);

        Gate::shouldReceive('inspect')
            ->once()
            ->with('view', $mockTask)
            ->andReturn($mockResponse);

        // Mock the TaskInfoRequest
        $mockRequest = Mockery::mock(TaskInfoRequest::class);
        $mockRequest->shouldReceive('all')->once()->andReturn($requestData);

        // Create controller instance with mocked dependencies
        $controller = new TaskController($mockTaskService, $mockTaskRepository, $mockTaskStatusesService, $mockTasksBulkEventService);

        // Call the show method
        $response = $controller->show($mockTask, $mockRequest);

        // Assert the response type
        $this->assertInstanceOf(TaskInfoResource::class, $response);

        // Create a mock request for the toArray method
        $mockHttpRequest = Mockery::mock(\Illuminate\Http\Request::class);

        // Get the response data
        $responseData = $response->toArray($mockHttpRequest);

        // Assert key data in the response
        $this->assertEquals($taskId, $responseData['id']);
        $this->assertEquals('Test Task', $responseData['name']);
        $this->assertEquals('Test Description', $responseData['description']);
        $this->assertEquals('Working', $responseData['status']);
        $this->assertEquals('12/25/24', $responseData['due_date']);
        $this->assertEquals(789, $responseData['resident_id']);
        $this->assertEquals(101, $responseData['balance_id']);
        $this->assertEquals(1, $responseData['state']);
        $this->assertEquals(1, $responseData['order']);
        $this->assertEquals('resident', $responseData['association']);
        $this->assertEquals('Resident', $responseData['association_label']);
        $this->assertEquals(303, $responseData['facility_id']);
        $this->assertEquals('bucket_30', $responseData['currentBucket']);

        // Assert that required arrays exist
        $this->assertArrayHasKey('notes', $responseData);
        $this->assertArrayHasKey('logs', $responseData);
        $this->assertArrayHasKey('logs_list', $responseData);
        $this->assertArrayHasKey('owner', $responseData);
        $this->assertArrayHasKey('creator', $responseData);
        $this->assertArrayHasKey('workflow', $responseData);
    }

    public function testShowUnauthorized()
    {
        $taskId = 123;
        $requestData = ['categories' => ['Task Notes']];

        // Mock the Task model
        $mockTask = Mockery::mock(Task::class);
        $mockTask->shouldReceive('getAttribute')->with('id')->andReturn($taskId);

        // Mock the TaskService (should not be called when unauthorized)
        $mockTaskService = Mockery::mock(TaskService::class);

        // Mock other dependencies
        $mockTaskRepository = Mockery::mock(TaskRepository::class);
        $mockTaskStatusesService = Mockery::mock(TaskStatusesService::class);
        $mockTasksBulkEventService = Mockery::mock(TasksBulkEventService::class);

        // Mock the Gate authorization to deny access
        $mockResponse = Mockery::mock();
        $mockResponse->shouldReceive('allowed')->once()->andReturn(false);
        $mockResponse->shouldReceive('message')->once()->andReturn('Unauthorized');
        $mockResponse->shouldReceive('code')->once()->andReturn(403);

        Gate::shouldReceive('inspect')
            ->once()
            ->with('view', $mockTask)
            ->andReturn($mockResponse);

        // Mock the TaskInfoRequest
        $mockRequest = Mockery::mock(TaskInfoRequest::class);

        // Create controller instance with mocked dependencies
        $controller = new TaskController($mockTaskService, $mockTaskRepository, $mockTaskStatusesService, $mockTasksBulkEventService);

        // Call the show method
        $response = $controller->show($mockTask, $mockRequest);

        // Assert the response
        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(403, $response->getStatusCode());
        $this->assertEquals(['message' => 'Unauthorized'], $response->getData(true));
    }

    public function testShowWithValidCategories()
    {
        $taskId = 123;
        $requestData = ['categories' => ['Task Notes', 'Task Logs', 'Balance Notes']];

        // Mock the Task model
        $mockTask = Mockery::mock(Task::class);
        $mockTask->shouldReceive('getAttribute')->with('id')->andReturn($taskId);

        // Mock the TaskService
        $mockTaskService = Mockery::mock(TaskService::class);
        $mockTaskService->shouldReceive('getTaskInfo')
            ->once()
            ->with($mockTask, $requestData)
            ->andReturn($mockTask);

        // Mock other dependencies
        $mockTaskRepository = Mockery::mock(TaskRepository::class);
        $mockTaskStatusesService = Mockery::mock(TaskStatusesService::class);
        $mockTasksBulkEventService = Mockery::mock(TasksBulkEventService::class);

        // Mock the Gate authorization
        $mockResponse = Mockery::mock();
        $mockResponse->shouldReceive('allowed')->once()->andReturn(true);

        Gate::shouldReceive('inspect')
            ->once()
            ->with('view', $mockTask)
            ->andReturn($mockResponse);

        // Mock the TaskInfoRequest
        $mockRequest = Mockery::mock(TaskInfoRequest::class);
        $mockRequest->shouldReceive('all')->once()->andReturn($requestData);

        // Create controller instance with mocked dependencies
        $controller = new TaskController($mockTaskService, $mockTaskRepository, $mockTaskStatusesService, $mockTasksBulkEventService);

        // Call the show method
        $response = $controller->show($mockTask, $mockRequest);

        // Assert the response
        $this->assertInstanceOf(TaskInfoResource::class, $response);
    }

    public function testShowWithSearchParameter()
    {
        $taskId = 123;
        $requestData = [
            'categories' => ['Task Notes'],
            'search' => 'test search term'
        ];

        // Mock the Task model
        $mockTask = Mockery::mock(Task::class);
        $mockTask->shouldReceive('getAttribute')->with('id')->andReturn($taskId);

        // Mock the TaskService
        $mockTaskService = Mockery::mock(TaskService::class);
        $mockTaskService->shouldReceive('getTaskInfo')
            ->once()
            ->with($mockTask, $requestData)
            ->andReturn($mockTask);

        // Mock other dependencies
        $mockTaskRepository = Mockery::mock(TaskRepository::class);
        $mockTaskStatusesService = Mockery::mock(TaskStatusesService::class);
        $mockTasksBulkEventService = Mockery::mock(TasksBulkEventService::class);

        // Mock the Gate authorization
        $mockResponse = Mockery::mock();
        $mockResponse->shouldReceive('allowed')->once()->andReturn(true);

        Gate::shouldReceive('inspect')
            ->once()
            ->with('view', $mockTask)
            ->andReturn($mockResponse);

        // Mock the TaskInfoRequest
        $mockRequest = Mockery::mock(TaskInfoRequest::class);
        $mockRequest->shouldReceive('all')->once()->andReturn($requestData);

        // Create controller instance with mocked dependencies
        $controller = new TaskController($mockTaskService, $mockTaskRepository, $mockTaskStatusesService, $mockTasksBulkEventService);

        // Call the show method
        $response = $controller->show($mockTask, $mockRequest);

        // Assert the response
        $this->assertInstanceOf(TaskInfoResource::class, $response);
    }

    /**
     * Test that demonstrates the validation rules from TaskInfoRequest
     * This test documents what the valid categories should be
     *
     * NOTE: This test uses mocked requests, so it doesn't actually test validation.
     * The validation happens in the TaskInfoRequest class, but since we're mocking
     * the request, we bypass the actual validation. In a real application, invalid
     * categories would be rejected by the TaskInfoRequest validation rules.
     */
    public function testTaskInfoRequestValidationRules()
    {
        // These are the valid categories according to TaskInfoRequest validation rules
        $validCategories = [
            'Balance Notes',
            'Bucket Notes',
            'Resident Notes',
            'EMR Notes',
            'Task Notes',
            'Task Logs',
            'Workflow logs',
            'Bucket logs',
            'Bucket attachments',
            'Balance attachments',
            'Task Attachments',
            'WorkflowTaskNotes',
            'WorkflowTaskAttachments'
        ];

        // Test that we can use any of these valid categories
        foreach ($validCategories as $category) {
            $requestData = ['categories' => [$category]];

            // Mock the Task model
            $mockTask = Mockery::mock(Task::class);
            $mockTask->shouldReceive('getAttribute')->with('id')->andReturn(123);

            // Mock the TaskService
            $mockTaskService = Mockery::mock(TaskService::class);
            $mockTaskService->shouldReceive('getTaskInfo')
                ->once()
                ->with($mockTask, $requestData)
                ->andReturn($mockTask);

            // Mock other dependencies
            $mockTaskRepository = Mockery::mock(TaskRepository::class);
            $mockTaskStatusesService = Mockery::mock(TaskStatusesService::class);
            $mockTasksBulkEventService = Mockery::mock(TasksBulkEventService::class);

            // Mock the Gate authorization
            $mockResponse = Mockery::mock();
            $mockResponse->shouldReceive('allowed')->once()->andReturn(true);

            Gate::shouldReceive('inspect')
                ->once()
                ->with('view', $mockTask)
                ->andReturn($mockResponse);

            // Mock the TaskInfoRequest
            $mockRequest = Mockery::mock(TaskInfoRequest::class);
            $mockRequest->shouldReceive('all')->once()->andReturn($requestData);

            // Create controller instance with mocked dependencies
            $controller = new TaskController($mockTaskService, $mockTaskRepository, $mockTaskStatusesService, $mockTasksBulkEventService);

            // Call the show method - this should work with valid categories
            $response = $controller->show($mockTask, $mockRequest);

            // Assert the response
            $this->assertInstanceOf(TaskInfoResource::class, $response);
        }
    }

    public function test_change_task_status_with_no_alert()
    {
        $expected = ['alert' => false, 'data' => []];
        $params = [
            'id'     => 123,
            'status' => 1,
            'snooze' => 1,
        ];
        $this->taskService
            ->shouldReceive('getDependentTasks')
            ->once()
            ->with($params)
            ->andReturn($expected);
        $request = Request::create('/tasks/status', 'POST', $params);
        $response = $this->taskController->changeTaskStatus($request);
        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame($expected, $response->getData(true));
    }
    public function test_change_task_status_with_alert_and_data()
    {
        $expected = [
            'alert' => true,
            'data'  => [
                ['id' => 1, 'name' => 'Some Dependent Task'],
                ['id' => 2, 'name' => 'Another Task'],
            ],
        ];

        $params = [
            'id'     => 123,
            'status' => 1,
            'snooze' => 1,
        ];

        $this->taskService
            ->shouldReceive('getDependentTasks')
            ->once()
            ->with($params)
            ->andReturn($expected);

        $request = Request::create('/tasks/status', 'POST', $params);
        $response = $this->taskController->changeTaskStatus($request);
        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame($expected, $response->getData(true));
    }
}
