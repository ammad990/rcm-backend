<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;

use App\ARP\Position\Services\PositionService;
use App\ARP\Role\Services\RoleService;

use App\Http\Requests\Position\PositionsAttachUsersRequest;
use App\Http\Requests\Position\PositionStoreRequest;
use App\Http\Requests\Position\PositionUpdateRequest;
use Illuminate\Http\Request;
use App\Models\Position;
use Exception;
use App\Http\Resources\Position\Positions as PositionsResource;
use Illuminate\Support\Facades\Log;

/**
 * Class PositionController
 *
 * @group Positions management
 *
 * @package App\Http\Controllers\API
 */
class PositionController extends Controller
{
    /**
     * @var PositionService
     */
    protected $positionService;
    protected $roleService;

    /**
     * PositionController constructor.
     * @param PositionService $positionService
     */
    public function __construct(PositionService $positionService, RoleService $roleService)
    {
        $this->positionService = $positionService;
        $this->roleService = $roleService;
    }

    /**
     * Display a listing of the resource.
     *
     * @response {
     *   "data": [{
     *       "id": 10,
     *       "name": "ADBOM",
     *       "one_per_facility": 0,
     *       "required_per_facility": 1,
     *       "facilities": [{
     *           "id": 111,
     *           "name": "Peterson Park Health Care Center - SNF",
     *           "code": "100",
     *           "enabled": 0,
     *           "users": [395, 396]
     *       },
     *       {
     *           "id": 112,
     *           "name": "The Grove of Northbrook Living & Rehab LLC",
     *           "code": "1300",
     *           "enabled": 0,
     *           "users": []
     *       }]
     * },{
     *       "id": 10,
     *       "name": "Administrator (NHA)",
     *       "one_per_facility": 0,
     *       "required_per_facility": 0,
     *       "facilities": [{
     *           "id": 111,
     *           "name": "Peterson Park Health Care Center - SNF",
     *           "code": "100",
     *           "enabled": 0,
     *           "users": [395, 396]
     *       },
     *       {
     *           "id": 112,
     *           "name": "The Grove of Northbrook Living & Rehab LLC",
     *           "code": "1300",
     *           "enabled": 0,
     *           "users": []
     *       }]
     * }]
     * }
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return PositionsResource::collection($this->positionService->getPositionsWithFacilityUsers());
    }

    /**
     * Attach positions to users by facilities.
     *
     * @bodyParam positions array required The array positions with nested arrays with facilities and users, example: positions[0][position_id]=1&positions[0][facilities][0][facility_id]=20&positions[0][facilities][0][users][0]=149&positions[0][facilities][0][users][1]=146
     *
     * @response {
     *  "message": "The :name successfully updated!",
     * "positions": [{
     *       "id": 10,
     *       "name": "ADBOM",
     *       "one_per_facility": 0,
     *       "required_per_facility": 1,
     *       "facilities": [{
     *           "id": 111,
     *           "name": "Peterson Park Health Care Center - SNF",
     *           "code": "100",
     *           "enabled": 0,
     *           "users": [395, 396]
     *       },
     *       {
     *           "id": 112,
     *           "name": "The Grove of Northbrook Living & Rehab LLC",
     *           "code": "1300",
     *           "enabled": 0,
     *           "users": []
     *       }]
     * },{
     *       "id": 10,
     *       "name": "Administrator (NHA)",
     *       "one_per_facility": 0,
     *       "required_per_facility": 0,
     *       "facilities": [{
     *           "id": 111,
     *           "name": "Peterson Park Health Care Center - SNF",
     *           "code": "100",
     *           "enabled": 0,
     *           "users": [395, 396]
     *       },
     *       {
     *           "id": 112,
     *           "name": "The Grove of Northbrook Living & Rehab LLC",
     *           "code": "1300",
     *           "enabled": 0,
     *           "users": []
     *       }]
     * }]
     * }
     */
    public function attachUsers(PositionsAttachUsersRequest $request)
    {
        $this->positionService->attachUsers($request->all());
        Log::info('Users successfully attached to positions', [
            'positions' => $this->positionService->getPositionsWithFacilityUsers()->pluck('id'),
        ]);

        return response()->json([
                'message' => __('success.data_updated', ['name' => 'user\'s positions in facilities']),
                'positions' => PositionsResource::collection($this->positionService->getPositionsWithFacilityUsers())]
            , 200);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(PositionStoreRequest $request)
    {
        //
        try {
            $data = $request->only('name');
            $data['one_per_facility'] = request('one_per_facility', 0);
            $data['required_per_facility'] = request('required_per_facility', 0);
            $this->positionService->createCompanyPosition($data, $this->roleService->getRolesWhichHavePosition());
            $user = auth()->user();
            Log::info("Settings - Users Company Position - Position {$data['name']} created at {$user->company->name} ({$user->company->external_id}) by {$user->email}");
            return response()->json(['message' => __('success.position_created')], 200);
        } catch (Exception $e) {
            Log::error("Error creating position", ['error' => $e->getMessage()]);
            return preg_match('/parameter is not a valid address. please check documentation\b/', json_encode($e->getMessage())) ?
                response()->json(['message' => __('success.position_created') . ' ' . trans_choice('warning.send_email', 1)], 200) :
                response()->json(['message' => $e->getMessage()], 500);
        }
    }
//
//    /**
//     * Display the specified resource.
//     *
//     * @param  \App\Position  $position
//     * @return \Illuminate\Http\Response
//     */
//    public function show(Position $position)
//    {
//        //
//    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\Position $position
     * @return \Illuminate\Http\Response
     */
    public function update(PositionUpdateRequest $request, Position $position)
    {
        //
        $data = $request->only('name');
        $data['one_per_facility'] = request('one_per_facility', 0);
        $this->positionService->updatePosition($position, $data);
        $user = auth()->user();

        Log::info("Settings - Users Company Position - Position {$data['name']} updated successfully at {$user->company->name} ({$user->company->external_id}) by {$user->email}");
        return response()->json(['message' => __('success.data_updated', ['name' => 'Position'])], 200);

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\Position $position
     * @return \Illuminate\Http\Response
     */
    public function destroy(Position $position)
    {
        $user = auth()->user();
        $this->positionService->destroyPosition($position);
        Log::warning("Settings - Users Company Position - {$position->name} Deleted from {$user->company->name} by {$user->email}");
        return response()->json(['message' => __('success.data_deleted', ['name' => 'Position'])], 200);
    }
    /**
    * Get positions with custom user data.
    * @param  \Illuminate\Http\Request  $request
    * @return \Illuminate\Http\Response
    */
    public function positionTasks(Request $request) {
        return PositionsResource::collection($this->positionService->getPositionTasks($request->all()));
    }
}
