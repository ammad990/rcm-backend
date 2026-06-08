<?php

namespace App\Http\Controllers\API;

use App\ARP\Staff\Services\StaffService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Staff\StaffIndexRequest;
use App\Http\Resources\Staff\Staffs as StaffsResource;

class StaffController extends Controller
{
    private $staffService;

    public function __construct(StaffService $staffService)
    {
        $this->staffService = $staffService;
    }

    public function index(StaffIndexRequest $request)
    {
        return StaffsResource::collection($this->staffService->getUsers($request->all()));
    }
}
