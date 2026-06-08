<?php

namespace App\Http\Controllers\API\Facility;

use Gate;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\ARP\Facility\Repositories\FacilityRepository;
use App\ARP\Facility\Services\FacilityService;

use App\Http\Resources\Facility\Facility as FacilityResource;

use App\Http\Requests\Facility\FacilityIndexRequest;
use App\Http\Requests\Facility\FacilityUpdateAllRequest;
use Illuminate\Support\Facades\Log;

/**
 * Class FacilityController
 *
 * @group Facility management
 *
 * @package App\Http\Controllers\API
 */
class FacilityController extends Controller
{
    /**
     * @var FacilityRepository
     */
    private $facilityRepository;

    /**
     * @var FacilityService
     */
    private $facilityService;

    /**
     * FacilityController constructor.
     * @param FacilityRepository $facilityRepository
     * @param FacilityService $facilityService
     */
    public function __construct(FacilityRepository $facilityRepository, FacilityService $facilityService)
    {
        $this->facilityRepository = $facilityRepository;
        $this->facilityService = $facilityService;
    }

    /**
     * Display a listing of the resource.
     *
     * @urlParam name The data for search facilities by name
     * @urlParam enabled The boolean value for filter facilities by enabled/disabled.
     * @urlParam all The boolean value, if true - get all company facilities
     *
     * @response {
     * "data": [{
     *  "id": 1,
     *  "name": "f1_65",
     *  "code": "27",
     *  "npi": "14141212",
     *  "tax_id": "214131121",
     *  "address": "NC 12 NYC, US",
     *  },
     *  {
     *  "id": 5,
     *  "name": "f1_65",
     *  "code": "23",
     * }]
     * }
     * @return \Illuminate\Http\Response
     */
    public function index(FacilityIndexRequest $request)
    {
        $response = Gate::inspect('viewAny', 'App\Facility');
        if ($response->allowed()) {
            return FacilityResource::collection($this->facilityService->getFacilities($request->all()));
        } else {
            return response()->json(['message' => $response->message()], $response->code());
        }
    }


//
//    /**
//     * Store a newly created resource in storage.
//     *
//     * @param  \Illuminate\Http\Request  $request
//     * @return \Illuminate\Http\Response
//     */
//    public function store(Request $request)
//    {
//        //
//    }
//
//    /**
//     * Display the specified resource.
//     *
//     * @param  \App\Facility  $facility
//     * @return \Illuminate\Http\Response
//     */
//    public function show(Facility $facility)
//    {
//        //
//    }
    /**
     * Update resources data in storage..
     *
     * @urlParam data array The facilities with id and notes allowed status and enabled state, example: data[0][id]=1&data[0][enabled]=1
     *
     * @response {
     * "message": "The facilities successfully updated!",
     * "facilities": [{
     *      "id": 20,
     *      "name": "Edenbrook of Appleton",
     *      "code": "27",
     *      "npi": "14141212",
     *      "tax_id": "214131121",
     *      "address": "NC 12 NYC, US",
     *      "enabled": 0
     * }, {
     *      "id": 348,
     *      "name": "Avantara Arrowhead",
     *      "code": "46",
     *      "npi": "14141212",
     *      "tax_id": "214131121",
     *      "address": "NC 12 NYC, US",
     *      "enabled": 0
     * }]
     * }
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateAll(FacilityUpdateAllRequest $request)
    {
        $response = Gate::inspect('updateAll', 'App\Facility');
        $user = auth()->user();
        if ($response->allowed()) {
            $facilities = $this->facilityService->updateFacilitiesNotesAllowed($request->all()['data']);
            $facilityMessage = $facilities->map(function ($facility) {
                return "{$facility->name} is " . ($facility->enabled ? 'enabled' : 'disabled');
            })->join(", ");
            Log::info("Settings - Facilities updated at company: {$user->company->name} ({$user->company->external_id}) by {$user->email}. {$facilityMessage}");

            return response()->json([
                    'message' => __('success.data_updated', ['name' => 'facilities']),
                    'facilities' => FacilityResource::collection($facilities)]
                , 200);
        } else {
            Log::warning('Settings - Authorization failed for updating facilities. user id: ' . $user->id . " message: " . $response->message());
            return response()->json(['message' => $response->message()], $response->code());
        }
    }
//    /**
//     * Update the specified resource in storage.
//     *
//     * @param  \Illuminate\Http\Request  $request
//     * @param  \App\Facility  $facility
//     * @return \Illuminate\Http\Response
//     */
//    public function update(Request $request, Facility $facility)
//    {
//        //
//    }
//
//    /**
//     * Remove the specified resource from storage.
//     *
//     * @param  \App\Facility  $facility
//     * @return \Illuminate\Http\Response
//     */
//    public function destroy(Facility $facility)
//    {
//        //
//    }

}
