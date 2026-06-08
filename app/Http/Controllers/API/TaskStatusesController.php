<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\ARP\Task\Services\TaskStatusesService;
use App\Http\Requests\Task\Statuses\CompanyTaskStatusesStoreRequest;
use App\Http\Requests\Task\Statuses\TaskStatusesIndexRequest;
use App\Http\Resources\Task\TaskStatuses as TaskStatusesResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Class TaskStatusesController
 *
 * @group Task management
 *
 * @package App\Http\Controllers\API
 */
class TaskStatusesController extends Controller
{
    /**
     * @var TaskStatusesService
     */
    protected $taskStatusesService;

    /**
     * TaskStatusesController constructor.
     * @param TaskStatusesService $taskStatusesService
     */
    public function __construct(TaskStatusesService $taskStatusesService)
    {
        $this->taskStatusesService = $taskStatusesService;
    }

    /**
     * Display a listing of the task statuses.
     *
     * @urlParam enabled The boolean value for filter statuses for company
     *
     * @response {
     *   "data": [
     *           {
     *              "name": "stuck",
     *              "code": 0,
     *              "color": "#ff3d71",
     *              "enabled": 1,
     *              "description": ""
     *           },
     *           {
     *              "name": "working",
     *              "code": 1,
     *              "color": "#ffaa00",
     *              "enabled": 1,
     *              "description": ""
     *           },
     *           {
     *              "name": "done",
     *              "code": 2,
     *              "color": "#00d68f",
     *              "enabled": 1,
     *              "description": ""
     *           },
     *           {
     *              "name": "not needed",
     *              "code": 3,
     *              "color": "#0095ff",
     *              "enabled": 1,
     *              "description": ""
     *           }
     *       ]
     *   }
     *
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function index(TaskStatusesIndexRequest $request)
    {
        return TaskStatusesResource::collection($this->taskStatusesService->getStatuses($request->all()));
    }

    public function store(CompanyTaskStatusesStoreRequest $request)
    {
        $this->taskStatusesService->update($request->all(), $request->user()?->id);
        return new JsonResponse(['message' => 'Changes saved successfully']);
    }
}
