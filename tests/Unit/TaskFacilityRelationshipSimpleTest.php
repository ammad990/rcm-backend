<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Models\Task;
use App\Http\Resources\Task\TaskInfo as TaskInfoResource;
use Mockery;

class TaskFacilityRelationshipSimpleTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
    }

        /** @test */
    public function task_facility_relationship_is_defined_correctly()
    {
        // Use reflection to check the relationship definition
        $task = new Task();
        $reflection = new \ReflectionClass($task);
        $method = $reflection->getMethod('facility');

        // Get the method body as a string
        $filename = $method->getFileName();
        $startLine = $method->getStartLine();
        $endLine = $method->getEndLine();

        $lines = file($filename);
        $methodBody = implode('', array_slice($lines, $startLine - 1, $endLine - $startLine + 1));

        // Check that the method returns morphTo (as it should be)
        $this->assertStringContainsString('morphTo', $methodBody);
        $this->assertStringNotContainsString('belongsTo', $methodBody);
    }

    /** @test */
    public function task_task_facility_relationship_is_defined_correctly()
    {
        // Use reflection to check the relationship definition
        $task = new Task();
        $reflection = new \ReflectionClass($task);
        $method = $reflection->getMethod('taskFacility');

        // Get the method body as a string
        $filename = $method->getFileName();
        $startLine = $method->getStartLine();
        $endLine = $method->getEndLine();

        $lines = file($filename);
        $methodBody = implode('', array_slice($lines, $startLine - 1, $endLine - $startLine + 1));

        // Check that the method returns belongsTo
        $this->assertStringContainsString('belongsTo', $methodBody);
    }

    /** @test */
    public function task_info_resource_can_be_instantiated()
    {
        // Create a mock task
        $mockTask = Mockery::mock(Task::class);
        $mockTask->shouldReceive('getAttribute')->andReturn(null);
        $mockTask->shouldReceive('offsetGet')->andReturn(null);
        $mockTask->shouldReceive('offsetExists')->andReturn(false);

        // Test that TaskInfoResource can be instantiated without errors
        $resource = new TaskInfoResource($mockTask);

        $this->assertInstanceOf(TaskInfoResource::class, $resource);
    }

    /** @test */
    public function task_model_has_correct_fillable_attributes()
    {
        $task = new Task();

        $fillable = $task->getFillable();

        $this->assertContains('facility_id', $fillable);
        $this->assertContains('resident_id', $fillable);
        $this->assertContains('balance_id', $fillable);
    }

    /** @test */
    public function task_model_has_soft_deletes_trait()
    {
        $task = new Task();

        $traits = class_uses($task);

        $this->assertContains(\Illuminate\Database\Eloquent\SoftDeletes::class, $traits);
    }

    /** @test */
    public function task_model_has_correct_constants()
    {
        $this->assertEquals(0, Task::STATE_ARCHIVE);
        $this->assertEquals(1, Task::STATE_ACTIVE);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }
}
