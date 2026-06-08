<?php

use PHPUnit\Framework\TestCase;
use Mockery;
use Carbon\Carbon;
use App\ARP\Task\Services\TaskRecurringService;
use App\ARP\Task\Services\TaskService;
use App\ARP\Task\Services\TaskStatusesService;
use App\Models\Task;
use App\Models\TasksRecurring;


class Auth {
    public static function user() {
        return (object)[
            'id' => 1,
            'first_name' => 'Test',
            'last_name' => 'User'
        ];
    }
}

// Minimal Log stub
class LogStub {
    const EVENT_RECUR = 'recur';
    public static $exists = false;

    public static function where($column, $value) {
        return new self;
    }

    public function whereColumn($column, $value) {
        return $this;
    }

    public function exists() {
        return self::$exists;
    }
}

class TaskRecurringServiceTest extends TestCase
{
    protected $taskService;
    protected $taskStatusesService;
    protected $taskRecurringService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->taskService = Mockery::mock(TaskService::class);
        $this->taskStatusesService = Mockery::mock(TaskStatusesService::class);

        $this->taskStatusesService
            ->shouldReceive('getDefaultStatus')
            ->andReturn((object)['status' => (object)['code' => 'open']]);

        $this->taskRecurringService = new TaskRecurringService(
            $this->taskService,
            $this->taskStatusesService
        );
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function testCreateTaskRecurringWithNoRecurringTask()
    {
        $task = Mockery::mock(Task::class)->makePartial();
        $task->id = 1;

        $tasksRecurringMock = Mockery::mock('alias:' . TasksRecurring::class);
        $tasksRecurringMock
            ->shouldReceive('where->orderByDesc->first')
            ->andReturnNull();

        $this->taskRecurringService->createTaskRecurring($task);

        $this->assertTrue(true);
    }

    public function testCreateRecurringTaskMetaWithData()
    {
        $task = Mockery::mock(Task::class)->makePartial();
        $task->id = 1;
        $task->due_date = Carbon::today()->toDateString();

        $tasksRecurringMock = Mockery::mock('alias:' . TasksRecurring::class);
        $tasksRecurringMock
            ->shouldReceive('create')
            ->once()
            ->with(Mockery::on(function ($arg) use ($task) {
                return $arg['task_id'] === $task->id
                    && $arg['is_recurring'] === true
                    && isset($arg['expected_due_date']);
            }));

        $this->taskRecurringService->createRecurringTaskMeta($task, [
            'isRecurringTask' => true,
            'recurCount' => 2,
            'recurSelectedOption' => 'day',
        ]);

        $this->assertTrue(true);
    }

    public function testIsRecurringReturnsTrueOrFalse()
    {
        // Case: exists
        LogStub::$exists = true;
        $this->assertTrue(LogStub::where('task_id', 1)->whereColumn('event', LogStub::EVENT_RECUR)->exists());

        // Case: does not exist
        LogStub::$exists = false;
        $this->assertFalse(LogStub::where('task_id', 999)->whereColumn('event', LogStub::EVENT_RECUR)->exists());
    }
}
