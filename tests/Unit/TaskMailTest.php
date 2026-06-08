<?php

namespace Tests\Unit;

use App\Mail\TaskAssignedMail;
use App\Mail\TaskDueDateMail;
use App\Models\EmailTemplate;
use App\Models\Task;
use App\Models\Resident;
use App\Models\Workflow;
use App\Models\Balance;
use App\Models\Payer;
use App\Models\Company;
use Illuminate\Support\Collection;
use PHPUnit\Framework\TestCase;
use Mockery;

class TaskMailTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
    }

    public function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    /**
     * Test TaskAssignedMail creation
     */
    public function testTaskAssignedMailCreation()
    {
        // Create mock objects for TaskAssignedMail constructor parameters
        $emailTemplate = Mockery::mock(EmailTemplate::class);
        $task = Mockery::mock(Task::class);
        $task->shouldReceive('offsetExists')->with('association_label')->andReturn(true);
        $task->shouldReceive('getAttribute')->with('association_label')->andReturn('Resident');
        $owner = Mockery::mock('alias:App\Models\User');
        $creator = Mockery::mock('alias:App\Models\User');
        $resident = Mockery::mock(Resident::class);
        $workflow = Mockery::mock(Workflow::class);
        $balance = Mockery::mock(Balance::class);
        $payer = Mockery::mock(Payer::class);

        // Test that TaskAssignedMail can be instantiated with the required parameters
        $mail = new TaskAssignedMail($emailTemplate, $task, $owner, $creator, $resident, $workflow, $balance, $payer);

        // Assert that the mail object is created successfully
        $this->assertInstanceOf(TaskAssignedMail::class, $mail);
    }

    /**
     * Test TaskDueDateMail creation
     */
    public function testTaskDueDateMailCreation()
    {
        // Create mock objects for TaskDueDateMail constructor parameters
        $emailTemplate = Mockery::mock(EmailTemplate::class);
        $tasks = Mockery::mock(Collection::class);
        $owner = Mockery::mock('alias:App\Models\User');
        $textCountDays = '3 days';
        $company = Mockery::mock(Company::class);

        // Test that TaskDueDateMail can be instantiated with the required parameters
        $mail = new TaskDueDateMail($emailTemplate, $tasks, $owner, $textCountDays, $company);

        // Assert that the mail object is created successfully
        $this->assertInstanceOf(TaskDueDateMail::class, $mail);
    }
}
