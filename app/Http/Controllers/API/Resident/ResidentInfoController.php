<?php

namespace App\Http\Controllers\API\Resident;

use App\Http\Controllers\Controller;
use App\ARP\Resident\Services\ResidentInfoService;

use App\Models\Resident;

use App\Http\Requests\Resident\ResidentInfoStoreRequest;
use App\Http\Requests\Resident\ResidentInfoUpdateRequest;

use App\Http\Resources\Resident\ResidentInfoResource;


/**
 * Class ResidentInfoController
 *
 * @group Resident management
 *
 * @package App\Http\Controllers\API
 */
class ResidentInfoController extends Controller
{
    /**
     * @var ResidentInfoService
     */
    private $residentInfoService;

    /**
     * @param ResidentInfoService $residentInfoService
     */
    public function __construct(ResidentInfoService $residentInfoService)
    {
        $this->residentInfoService = $residentInfoService;
    }

    /**
     * Store an information of the resident.
     *
     * @response {
     *    "data": {
     *    "summary": "test",
     *    "creator_id": 91,
     *    "editor_id": null,
     *    "created_at": "01/06/22, 2:22pm",
     *    "updated_at": "01/06/22, 2:22pm"
     *    }
     * }
     * @param ResidentInfoStoreRequest $request
     * @param Resident $resident
     * @return ResidentInfoResource
     */
    public function store(ResidentInfoStoreRequest $request, Resident $resident)
    {
        $this->residentInfoService->createInfo($resident, $request->all());
        return new ResidentInfoResource($resident->residentInfo);
    }

    /**
     * Update an information of the resident.
     *
     * @response {
     *    "data": {
     *    "summary": "test",
     *    "creator_id": 91,
     *    "editor_id": null,
     *    "created_at": "01/06/22, 2:22pm",
     *    "updated_at": "01/06/22, 2:22pm"
     *    }
     * }
     * @param ResidentInfoUpdateRequest $request
     * @param Resident $resident
     * @return ResidentInfoResource
     */
    public function update(ResidentInfoUpdateRequest $request, Resident $resident)
    {
        $this->residentInfoService->updateInfo($resident, $request->all());
        return new ResidentInfoResource($resident->residentInfo);
    }
}
