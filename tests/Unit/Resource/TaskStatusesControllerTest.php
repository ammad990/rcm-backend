<?php

namespace App\Http\Controllers\API;

use App\ARP\Task\Services\TaskStatusesService;
use App\Http\Requests\Task\Statuses\CompanyTaskStatusesStoreRequest;
use Illuminate\Http\JsonResponse;
use Mockery;
use PHPUnit\Framework\TestCase;

class TaskStatusesControllerTest extends TestCase
{
    protected function tearDown(): void
    {
        Mockery::close();
    }

    public function testStore()
    {
        $userId = 42;

        $payload = [
            ['id' => 1, 'enabled' => true, 'list_order' => 0],
            ['id' => 2, 'enabled' => false, 'list_order' => 1],
        ];

        $mockService = Mockery::mock(TaskStatusesService::class);
        $mockService->shouldReceive('update')
            ->once()
            ->with($payload, $userId);

        $mockRequest = Mockery::mock(CompanyTaskStatusesStoreRequest::class);
        $mockRequest->shouldReceive('all')->once()->andReturn($payload);
        $mockRequest->shouldReceive('user')->once()->andReturn((object)['id' => $userId]);

        $controller = new TaskStatusesController($mockService);

        $response = $controller->store($mockRequest);

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals(['message' => 'Changes saved successfully'], $response->getData(true));
    }
}
