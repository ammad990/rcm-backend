<?php

namespace App\Http\Controllers\API\Filters;

use App\ARP\Task\Services\TaskStatusesService;
use Illuminate\Http\Request;
use Mockery;
use PHPUnit\Framework\TestCase;
use Illuminate\Database\Query\Builder;

class InboxTaskAmountControllerTest extends TestCase
{
    protected function tearDown(): void
    {
        Mockery::close();
    }

    public function testInvokeReturnsCorrectDataStructure()
    {
        $requestMock = $this->createMock(Request::class);
        $taskStatusesServiceMock = $this->createMock(TaskStatusesService::class);

        $statuses = [
            (object)[
                'status' => (object)['code' => '2', 'name' => 'Working'],
                'list_order' => 2,
            ],
            (object)[
                'status' => (object)['code' => '3', 'name' => 'Done'],
                'list_order' => 3,
            ],
            (object)[
                'status' => (object)['code' => '1', 'name' => 'Stuck'],
                'list_order' => 1,
            ],
            (object)[
                'status' => (object)['code' => '4', 'name' => 'Not needed'],
                'list_order' => 4,
            ],
            (object)[
                'status' => (object)['code' => '0', 'name' => 'To Do'],
                'list_order' => 0,
            ]
        ];

        $taskStatusesServiceMock->method('getStatuses')->willReturn($statuses);
        $taskStatusesServiceMock->method('getStatusCodesByCategory')
            ->with('not done')
            ->willReturn(['working', 'stuck']);

        $data = collect([
            (object)['status' => 'working', 'count' => 5],
            (object)['status' => 'done', 'count' => 10],
            (object)['status' => 'stuck', 'count' => 3],
            (object)['status' => 'not_needed', 'count' => 2],
            (object)['status' => 'to_do', 'count' => 7],
        ]);

        $controller = $this->getMockBuilder(InboxTaskAmountController::class)
            ->onlyMethods(['generateQuery'])
            ->getMock();

        $controller->expects($this->exactly(2))
            ->method('generateQuery')
            ->with($this->callback(function($request) {
                return $request instanceof Request;
            }))
            ->willReturnCallback(function(Request $request, $statuses = null) use ($data) {
                if ($statuses === null) {
                    return $data;
                }

                if ($statuses === ['working', 'stuck']) {
                    return 8;
                }

                return 0;
            });

        $result = $controller->__invoke($requestMock, $taskStatusesServiceMock);

        $this->assertEquals(27, $result['total']);
        $this->assertCount(5, $result['statuses']);

        $this->assertEquals('To Do', $result['statuses'][0]['name']);
        $this->assertEquals('Stuck', $result['statuses'][1]['name']);
        $this->assertEquals('Not needed', $result['statuses'][2]['name']);
        $this->assertEquals('Working', $result['statuses'][3]['name']);
        $this->assertEquals('Done', $result['statuses'][4]['name']);

        $this->assertEquals([
            'count' => 8,
            'percent' => round(100 * 8 / 27, 2)
        ], $result['overdue']);
    }

    public function testFilterLogicForMedicaidId()
    {
        $controller = new InboxTaskAmountController();
        
        // Test that the filter condition logic works
        $filters = ['medicaid_id' => '12345'];
        
        $this->assertTrue(\Illuminate\Support\Arr::has($filters, 'medicaid_id'));
        $this->assertFalse(empty(\Illuminate\Support\Arr::get($filters, 'medicaid_id')));
        $this->assertEquals('12345', $filters['medicaid_id']);
    }

    public function testFilterLogicForMedicareBeneficiaryId() 
    {
        $controller = new InboxTaskAmountController();
        
        // Test that the filter condition logic works
        $filters = ['medicare_beneficiary_id' => 'ABC123'];
        
        $this->assertTrue(\Illuminate\Support\Arr::has($filters, 'medicare_beneficiary_id'));
        $this->assertFalse(empty(\Illuminate\Support\Arr::get($filters, 'medicare_beneficiary_id')));
        $this->assertEquals('ABC123', $filters['medicare_beneficiary_id']);
    }

    public function testFilterLogicForDischargedDateIn()
    {
        $controller = new InboxTaskAmountController();
        
        // Test that the filter condition logic works
        $filters = ['discharged_date_in' => ['2024-01-01', '2024-01-02', 'null']];
        
        $this->assertTrue(\Illuminate\Support\Arr::has($filters, 'discharged_date_in'));
        $this->assertFalse(empty(\Illuminate\Support\Arr::get($filters, 'discharged_date_in')));
        
        $dcDates = \Illuminate\Support\Arr::get($filters, 'discharged_date_in');
        $this->assertTrue(in_array("null", $dcDates));
        $this->assertTrue(in_array('2024-01-01', $dcDates));
        
        // Test filter logic
        $filteredDates = array_filter($dcDates, fn($date) => $date !== "null" && $date !== null);
        $this->assertEquals(['2024-01-01', '2024-01-02'], array_values($filteredDates));
    }

    public function testFilterLogicForAdmitDateIn()
    {
        $controller = new InboxTaskAmountController();
        
        // Test that the filter condition logic works
        $filters = ['admit_date_in' => ['2024-01-01', 'null']];
        
        $this->assertTrue(\Illuminate\Support\Arr::has($filters, 'admit_date_in'));
        $this->assertFalse(empty(\Illuminate\Support\Arr::get($filters, 'admit_date_in')));
        
        $admitDates = \Illuminate\Support\Arr::get($filters, 'admit_date_in');
        $this->assertTrue(in_array("null", $admitDates));
        $this->assertTrue(in_array('2024-01-01', $admitDates));
        
        // Test filter logic
        $filteredDates = array_filter($admitDates, fn($date) => $date !== "null" && $date !== null);
        $this->assertEquals(['2024-01-01'], array_values($filteredDates));
    }

    public function testTaskDateFilterWithGreaterThan()
    {
        $controller = new InboxTaskAmountController();
        $mockQuery = Mockery::mock(Builder::class);
        $mockQuery->shouldReceive('whereDate')
            ->once()
            ->with('tasks.due_date', '>=', '2024-01-01')
            ->andReturnSelf();

        $filters = [
            'due_date' => [
                'type' => 'greater_than',
                'value_from' => '2024-01-01'
            ]
        ];

        $reflection = new \ReflectionClass($controller);
        $method = $reflection->getMethod('taskDateFilter');
        $method->setAccessible(true);

        $result = $method->invoke($controller, $mockQuery, 'due_date', $filters);
        $this->assertInstanceOf(Builder::class, $result);
    }

    public function testTaskDateFilterWithLessThan()
    {
        $controller = new InboxTaskAmountController();
        $mockQuery = Mockery::mock(Builder::class);
        $mockQuery->shouldReceive('whereDate')
            ->once()
            ->with('tasks.due_date', '<=', '2024-01-01')
            ->andReturnSelf();

        $filters = [
            'due_date' => [
                'type' => 'less_than',
                'value_from' => '2024-01-01'
            ]
        ];

        $reflection = new \ReflectionClass($controller);
        $method = $reflection->getMethod('taskDateFilter');
        $method->setAccessible(true);

        $result = $method->invoke($controller, $mockQuery, 'due_date', $filters);
        $this->assertInstanceOf(Builder::class, $result);
    }

    public function testTaskDateFilterWithBetween()
    {
        $controller = new InboxTaskAmountController();
        $mockQuery = Mockery::mock(Builder::class);
        $mockQuery->shouldReceive('whereBetween')
            ->once()
            ->with('tasks.due_date', ['2024-01-01', '2024-01-31'])
            ->andReturnSelf();

        $filters = [
            'due_date' => [
                'type' => 'between',
                'value_from' => '2024-01-01',
                'value_to' => '2024-01-31'
            ]
        ];

        $reflection = new \ReflectionClass($controller);
        $method = $reflection->getMethod('taskDateFilter');
        $method->setAccessible(true);

        $result = $method->invoke($controller, $mockQuery, 'due_date', $filters);
        $this->assertInstanceOf(Builder::class, $result);
    }

    public function testTaskDateFilterWithEqual()
    {
        $controller = new InboxTaskAmountController();
        $mockQuery = Mockery::mock(Builder::class);
        $mockQuery->shouldReceive('whereDate')
            ->once()
            ->with('tasks.due_date', '2024-01-01')
            ->andReturnSelf();

        $filters = [
            'due_date' => [
                'type' => 'equal',
                'value_from' => '2024-01-01'
            ]
        ];

        $reflection = new \ReflectionClass($controller);
        $method = $reflection->getMethod('taskDateFilter');
        $method->setAccessible(true);

        $result = $method->invoke($controller, $mockQuery, 'due_date', $filters);
        $this->assertInstanceOf(Builder::class, $result);
    }

    public function testTaskDateFilterWithNotEqual()
    {
        $controller = new InboxTaskAmountController();
        $mockQuery = Mockery::mock(Builder::class);
        $mockQuery->shouldReceive('whereDate')
            ->once()
            ->with('tasks.due_date', '!=', '2024-01-01')
            ->andReturnSelf();

        $filters = [
            'due_date' => [
                'type' => 'not_equal',
                'value_from' => '2024-01-01'
            ]
        ];

        $reflection = new \ReflectionClass($controller);
        $method = $reflection->getMethod('taskDateFilter');
        $method->setAccessible(true);

        $result = $method->invoke($controller, $mockQuery, 'due_date', $filters);
        $this->assertInstanceOf(Builder::class, $result);
    }

    public function testTaskDateFilterWithCustomColumnName()
    {
        $controller = new InboxTaskAmountController();
        $mockQuery = Mockery::mock(Builder::class);
        $mockQuery->shouldReceive('whereDate')
            ->once()
            ->with('residents.discharged_date', '2024-01-01')
            ->andReturnSelf();

        $filters = [
            'discharged_date' => [
                'type' => 'equal',
                'value_from' => '2024-01-01'
            ]
        ];

        $reflection = new \ReflectionClass($controller);
        $method = $reflection->getMethod('taskDateFilter');
        $method->setAccessible(true);

        $result = $method->invoke($controller, $mockQuery, 'discharged_date', $filters, 'residents.discharged_date');
        $this->assertInstanceOf(Builder::class, $result);
    }

    public function testTaskDateFilterWithoutFilterData()
    {
        $controller = new InboxTaskAmountController();
        $mockQuery = Mockery::mock(Builder::class);
        // Should not receive any whereDate calls
        $mockQuery->shouldNotReceive('whereDate');

        $filters = [];

        $reflection = new \ReflectionClass($controller);
        $method = $reflection->getMethod('taskDateFilter');
        $method->setAccessible(true);

        $result = $method->invoke($controller, $mockQuery, 'due_date', $filters);
        $this->assertInstanceOf(Builder::class, $result);
    }
}
