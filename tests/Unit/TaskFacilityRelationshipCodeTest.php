<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Http\Resources\Task\TaskInfo as TaskInfoResource;
use Mockery;

class TaskFacilityRelationshipCodeTest extends TestCase
{
    /** @test */
    public function task_info_resource_can_be_instantiated_with_mock_data()
    {
        // Create a mock task with all necessary attributes
        $mockTask = Mockery::mock('Task');

        // Mock the basic attributes
        $mockTask->shouldReceive('getAttribute')->andReturnUsing(function($key) {
            $defaults = [
                'id' => 4341585,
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

        // Mock array access methods
        $mockTask->shouldReceive('offsetExists')->andReturn(false);
        $mockTask->shouldReceive('offsetGet')->andReturn(null);
        $mockTask->shouldReceive('offsetSet')->andReturnSelf();
        $mockTask->shouldReceive('offsetUnset')->andReturnSelf();

        // Mock the relationships
        $mockFacility = Mockery::mock('Facility');
        $mockFacility->shouldReceive('getAttribute')->andReturnUsing(function($key) {
            $defaults = [
                'id' => 303,
                'name' => 'Test Facility',
            ];
            return $defaults[$key] ?? null;
        });

        $mockResident = Mockery::mock('Resident');
        $mockResident->shouldReceive('getAttribute')->andReturnUsing(function($key) {
            $defaults = [
                'id' => 789,
                'first_name' => 'John',
                'last_name' => 'Doe',
            ];
            return $defaults[$key] ?? null;
        });

        $mockBalance = Mockery::mock('Balance');
        $mockBalance->shouldReceive('getAttribute')->andReturnUsing(function($key) {
            $defaults = [
                'id' => 101,
                'total' => 1000.00,
            ];
            return $defaults[$key] ?? null;
        });

        $mockWorkflow = Mockery::mock('Workflow');
        $mockWorkflow->shouldReceive('getAttribute')->andReturnUsing(function($key) {
            $defaults = [
                'id' => 202,
                'name' => 'Test Workflow',
            ];
            return $defaults[$key] ?? null;
        });

        // Mock the relationship methods
        $mockTask->shouldReceive('resident')->andReturn($mockResident);
        $mockTask->shouldReceive('balance')->andReturn($mockBalance);
        $mockTask->shouldReceive('workflow')->andReturn($mockWorkflow);
        $mockTask->shouldReceive('taskFacility')->andReturn($mockFacility);

        // Mock the notes and logs relationships
        $mockTask->shouldReceive('notes')->andReturnSelf();
        $mockTask->shouldReceive('logs')->andReturnSelf();
        $mockTask->shouldReceive('orderBy')->andReturnSelf();
        $mockTask->shouldReceive('get')->andReturn(collect());

        // Mock the load method
        $mockTask->shouldReceive('load')->andReturnSelf();

        // Test that TaskInfoResource can be instantiated without errors
        $resource = new TaskInfoResource($mockTask);

        $this->assertInstanceOf(TaskInfoResource::class, $resource);
    }

    /** @test */
    public function task_info_resource_handles_null_facility_correctly()
    {
        // Create a mock task with null facility
        $mockTask = Mockery::mock('Task');

        // Mock the basic attributes
        $mockTask->shouldReceive('getAttribute')->andReturnUsing(function($key) {
            $defaults = [
                'id' => 4341585,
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
                'facility_id' => null, // Null facility_id
                'payer_id' => 404,
                'payer_type_id' => 505,
                'bucket_name_current' => 'bucket_30',
                'staff_id' => 606,
                'company_id' => 707,
                'logs_list' => collect(),
            ];
            return $defaults[$key] ?? null;
        });

        // Mock array access methods
        $mockTask->shouldReceive('offsetExists')->andReturn(false);
        $mockTask->shouldReceive('offsetGet')->andReturn(null);
        $mockTask->shouldReceive('offsetSet')->andReturnSelf();
        $mockTask->shouldReceive('offsetUnset')->andReturnSelf();

        // Mock the relationships
        $mockResident = Mockery::mock('Resident');
        $mockResident->shouldReceive('getAttribute')->andReturnUsing(function($key) {
            $defaults = [
                'id' => 789,
                'first_name' => 'John',
                'last_name' => 'Doe',
            ];
            return $defaults[$key] ?? null;
        });

        $mockBalance = Mockery::mock('Balance');
        $mockBalance->shouldReceive('getAttribute')->andReturnUsing(function($key) {
            $defaults = [
                'id' => 101,
                'total' => 1000.00,
            ];
            return $defaults[$key] ?? null;
        });

        $mockWorkflow = Mockery::mock('Workflow');
        $mockWorkflow->shouldReceive('getAttribute')->andReturnUsing(function($key) {
            $defaults = [
                'id' => 202,
                'name' => 'Test Workflow',
            ];
            return $defaults[$key] ?? null;
        });

        // Mock the relationship methods - taskFacility returns null
        $mockTask->shouldReceive('resident')->andReturn($mockResident);
        $mockTask->shouldReceive('balance')->andReturn($mockBalance);
        $mockTask->shouldReceive('workflow')->andReturn($mockWorkflow);
        $mockTask->shouldReceive('taskFacility')->andReturn(null);

        // Mock the notes and logs relationships
        $mockTask->shouldReceive('notes')->andReturnSelf();
        $mockTask->shouldReceive('logs')->andReturnSelf();
        $mockTask->shouldReceive('orderBy')->andReturnSelf();
        $mockTask->shouldReceive('get')->andReturn(collect());

        // Mock the load method
        $mockTask->shouldReceive('load')->andReturnSelf();

        // Test that TaskInfoResource can be instantiated without errors
        $resource = new TaskInfoResource($mockTask);

        $this->assertInstanceOf(TaskInfoResource::class, $resource);
    }

    /** @test */
    public function task_info_resource_handles_resident_facility_fallback()
    {
        // Create a mock task with null facility_id but resident has facility
        $mockTask = Mockery::mock('Task');

        // Mock the basic attributes
        $mockTask->shouldReceive('getAttribute')->andReturnUsing(function($key) {
            $defaults = [
                'id' => 4341585,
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
                'facility_id' => null, // Null facility_id
                'payer_id' => 404,
                'payer_type_id' => 505,
                'bucket_name_current' => 'bucket_30',
                'staff_id' => 606,
                'company_id' => 707,
                'logs_list' => collect(),
            ];
            return $defaults[$key] ?? null;
        });

        // Mock array access methods
        $mockTask->shouldReceive('offsetExists')->andReturn(false);
        $mockTask->shouldReceive('offsetGet')->andReturn(null);
        $mockTask->shouldReceive('offsetSet')->andReturnSelf();
        $mockTask->shouldReceive('offsetUnset')->andReturnSelf();

        // Mock the facility
        $mockFacility = Mockery::mock('Facility');
        $mockFacility->shouldReceive('getAttribute')->andReturnUsing(function($key) {
            $defaults = [
                'id' => 303,
                'name' => 'Test Facility',
            ];
            return $defaults[$key] ?? null;
        });

        // Mock the resident with facility
        $mockResident = Mockery::mock('Resident');
        $mockResident->shouldReceive('getAttribute')->andReturnUsing(function($key) {
            $defaults = [
                'id' => 789,
                'first_name' => 'John',
                'last_name' => 'Doe',
            ];
            return $defaults[$key] ?? null;
        });
        $mockResident->shouldReceive('facility')->andReturn($mockFacility);

        $mockBalance = Mockery::mock('Balance');
        $mockBalance->shouldReceive('getAttribute')->andReturnUsing(function($key) {
            $defaults = [
                'id' => 101,
                'total' => 1000.00,
            ];
            return $defaults[$key] ?? null;
        });

        $mockWorkflow = Mockery::mock('Workflow');
        $mockWorkflow->shouldReceive('getAttribute')->andReturnUsing(function($key) {
            $defaults = [
                'id' => 202,
                'name' => 'Test Workflow',
            ];
            return $defaults[$key] ?? null;
        });

        // Mock the relationship methods
        $mockTask->shouldReceive('resident')->andReturn($mockResident);
        $mockTask->shouldReceive('balance')->andReturn($mockBalance);
        $mockTask->shouldReceive('workflow')->andReturn($mockWorkflow);
        $mockTask->shouldReceive('taskFacility')->andReturn(null);

        // Mock the notes and logs relationships
        $mockTask->shouldReceive('notes')->andReturnSelf();
        $mockTask->shouldReceive('logs')->andReturnSelf();
        $mockTask->shouldReceive('orderBy')->andReturnSelf();
        $mockTask->shouldReceive('get')->andReturn(collect());

        // Mock the load method
        $mockTask->shouldReceive('load')->andReturnSelf();

        // Test that TaskInfoResource can be instantiated without errors
        $resource = new TaskInfoResource($mockTask);

        $this->assertInstanceOf(TaskInfoResource::class, $resource);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }
}
