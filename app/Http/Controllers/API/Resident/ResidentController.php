<?php

namespace App\Http\Controllers\API\Resident;

use App\ARP\Resident\Repositories\ResidentRepository;
use App\ARP\Resident\Services\ResidentService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Resident\ResidentIndexRequest;
use App\Http\Requests\Resident\ResidentNotesRequest;
use App\Http\Requests\Resident\ResidentUpdateRequest;
use App\Http\Requests\Resident\ResidentStoreRequest;
use App\Http\Resources\Resident\Resident as ResidentResource;
use App\Http\Resources\Resident\ResidentNotes as ResidentNotesResource;
use App\Http\Resources\Resident\Residents as ResidentsResource;
use App\Http\Resources\Resident\ResidentWithBalance as ResidentWithBalanceResource;
use App\Http\Resources\Resident\ResidentsOnly as ResidentsOnlyResource;
use App\Http\Resources\Resident\ResidentBalance as ResidentBalanceResource;
use App\Http\Resources\Resident\ResidentBucket as ResidentBucketResource;
use App\Models\Resident;
use Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;

use function __;
use function collect;
use function response;

/**
 * Class ResidentController
 *
 * @group Resident management
 *
 * @package App\Http\Controllers\API
 */
class ResidentController extends Controller
{
    /**
     * @var ResidentRepository
     */
    private $residentRepository;

    /**
     * @var ResidentService
     */
    private $residentService;

    /**
     * ResidentController constructor.
     * @param ResidentRepository $residentRepository
     * @param ResidentService $residentService
     */
    public function __construct(ResidentRepository $residentRepository,
                                ResidentService    $residentService)
    {
        $this->residentService = $residentService;
        $this->residentRepository = $residentRepository;
    }

    /**
     * Display a listing of the resource.
     *
     * @urlParam page The current page number. Default 1
     * @urlParam per_page The count records on the page. Default 25
     * @urlParam resident The data for filter by resident: first name, last name, resident id
     * @urlParam birth_date The data for filter by resident birth date in format Y-m-d
     * @urlParam facility The data for filter by resident facility name
     * @urlParam discharged_date The data for filter by resident discharged date in format Y-m-d
     * @urlParam search The data for search by : resident first name, resident last name, resident id, facility name
     *
     * @response {
     * "current_page": 1,
     * "data": [{
     *  "id": 2760,
     *  "first_name": "Jack",
     *  "last_name": "Nelson",
     *  "resident_id": "4695",
     *  "birth_date": "1939-08-15",
     *  "discharged_date": null,
     *  "balance": {
     *      "total": "92331.23"
     *  },
     * "facility": {
     *      "id": 15,
     *      "name": "Talahi Nursing & Rehab Center, LLC"
     * },
     * "info": {
     *      "summary": "test info",
     *      "creator_id": 91,
     *      "editor_id": null,
     *      "created_at": "01/06/22, 1:17pm",
     *      "updated_at": "01/06/22, 2:45pm",
     *    }
     * }],
     * "first_page_url": "http://.../api/residents?page=1",
     * "from": 1,
     * "last_page": 1,
     * "last_page_url": "http://.../api/residents?page=1",
     * "next_page_url": null,
     * "path": "http://.../api/residents",
     * "per_page": "25",
     * "prev_page_url": null,
     * "to": 1,
     * "total": 1
     * }
     *
     * @return \Illuminate\Http\Response
     */
    public function index(ResidentIndexRequest $request)
    {
        $response = Gate::inspect('viewAny', 'App\Resident');
        if ($response->allowed()) {
            $residents = $this->residentService->getResidents($request->all())->toArray();
            $residents['data'] = ResidentsResource::collection($residents['data']);
            return $residents;
        } else {
            return response()->json(['message' => $response->message()], $response->code());
        }
    }

    /**
     * Display a listing of the resource (residents with balances).
     *
     * @response {
     * "data": [{
     *      "id": 44829,
     *      "resident_id": "10175",
     *      "first_name": "JAMES",
     *      "last_name": "VANDENBOOGART",
     *      "facility_id": 27,
     *      "balances": [ {
     *           "id": 84816,
     *           "total": "26141.81",
     *           "payer": {
     *               "id": 379,
     *               "desc": "Medicare Wisconsin (WI)"
     *           }
     *         }]
     *      }]
     * }
     *
     * @return \Illuminate\Http\Response
     */
    public function residentsWithBalances()
    {
        $response = Gate::inspect('viewAny', 'App\Resident');
        if ($response->allowed()) {
            $residents = $this->residentRepository->getWithBalancesForRole();
            $residents = collect($residents)->groupBy('resident_id');
            return ResidentWithBalanceResource::collection($residents);
        } else {
            return response()->json(['message' => $response->message()], $response->code());
        }
    }
    public function residentsOnly(Request $request)
    {
        $response = Gate::inspect('viewAny', 'App\Resident');
        if ($response->allowed()) {
            $residents = $this->residentRepository->getResidentsOnly($request);
            return ResidentsOnlyResource::collection($residents);
        } else {
            return response()->json(['message' => $response->message()], $response->code());
        }
    }
    public function residentsTaskBalances(Request $request)
    {
        $response = Gate::inspect('viewAny', 'App\Resident');
        if ($response->allowed()) {
            $residents = $this->residentRepository->getResidentsWithBalances($request);
            return ResidentsOnlyResource::collection($residents);
        } else {
            return response()->json(['message' => $response->message()], $response->code());
        }
    }
    public function residentsTaskBuckets(Request $request)
    {
        $response = Gate::inspect('viewAny', 'App\Resident');
        if ($response->allowed()) {
            $residents = $this->residentRepository->getResidentsWithBuckets($request);
            return ResidentsOnlyResource::collection($residents);
        } else {
            return response()->json(['message' => $response->message()], $response->code());
        }
    }

    public function residentsBalance(Resident $resident)
    {
        $response = Gate::inspect('viewAny', 'App\Resident');
        if ($response->allowed()) {
            $residents = $this->residentRepository->getResidentBalance($resident);
            return ResidentBalanceResource::collection($residents);
        } else {
            return response()->json(['message' => $response->message()], $response->code());
        }
    }

    public function residentsBucket(Resident $resident)
    {
        $response = Gate::inspect('viewAny', 'App\Resident');
        if ($response->allowed()) {
            $residents = $this->residentRepository->getResidentBucket($resident);
            return ResidentBucketResource::collection($residents);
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
    /**
     * Display the specified resource.
     *
     * @urlParam id required The ID of the resident
     *
     * @response {
     * "data": {
     *  "id": 54271,
     *  "first_name": "Jack",
     *  "last_name": "Nelson",
     *  "resident_id": "4695",
     *  "birth_date": "1939-08-15",
     *  "total_ar": "92331.23",
     *  "facility": {
     *      "id": 91,
     *      "name": "Talahi Nursing & Rehab Center, LLC"
     *  },
     *  "discharged_date": null,
     *  "contact": {
     *      "first_name": "April",
     *      "last_name": "Dietz",
     *      "number": "4228575"
     *   },
     *  "info": {
     *      "summary": "test info",
     *      "creator_id": 91,
     *      "editor_id": null,
     *      "created_at": "01/06/22, 1:17pm",
     *      "updated_at": "01/06/22, 2:45pm",
     *    }
     *  }
     * }
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show(Resident $resident)
    {
        $response = Gate::inspect('view', $resident);
        if ($response->allowed()) {
            return new ResidentResource($resident);
        } else {
            return response()->json(['message' => $response->message()], $response->code());
        }
    }

    /**
     * Display additional notes about resident
     *
     * @urlParam categories The array of data for filter by category of information. Available values: Balance Notes, Bucket Notes, Resident Notes, EMR Notes, Task Notes, Task logs, Workflow logs. Default selected all categories
     * @urlParam search The data for search.
     *
     * @response {
     *  "data": [{
     *   "id": 1,
     *   "resident_id": 1774,
     *   "balance_id": null,
     *   "type": "Call",
     *   "note": "have been emailing back and forth with son regarding bill. he made 1 payment. now she has been discharged and contacted son again for payment, he said he would soon 9/3/20",
     *   "category": "EMR Notes",
     *   "created_by": "Diane Willette",
     *   "created_at": "Fri 09/04/2020 03:43pm"
     * },{
     *   "id": 2,
     *   "user_id": 91,
     *   "message": "To do ...",
     *   "resident_first_name": "Joanne",
     *   "resident_last_name": "Palmquist",
     *   "updated_at": "2020-09-30 16:17:02",
     *   "deleted_at": "2020-09-30 16:17:02",
     *   "category": "Resident Notes",
     *   "created_by": "Pamela Rice",
     *   "created_at": "Fri 09/18/2020 12:21pm"
     * },{
     *   "id": 3,
     *   "balance_id": 1935,
     *   "user_id": 154,
     *   "message": "added to managed care tracker",
     *   "payer_desc": "Private Pay Minnesota Rugs",
     *   "balance_total": "6630.48",
     *   "updated_at": "2020-09-30 16:17:02",
     *   "deleted_at": "2020-09-30 16:17:02",
     *   "category": "Balance Notes",
     *   "created_by": "Jean Perius",
     *   "created_at": "Tue 09/15/2020 03:15pm"
     * },{
     *   "id": 4,
     *   "task_id": 113445,
     *   "task_name": "Immediately complete Rep Payee paper work for Resident's liability payment",
     *   "workflow_id": 26762,
     *   "balance_id": 13282,
     *   "user_id": 139,
     *   "message": "Res dc'd home on 8/25/2020",
     *   "updated_at": "2020-09-30 16:17:02",
     *   "deleted_at": "2020-09-30 16:17:02",
     *   "category": "Task Notes",
     *   "created_by": "Erica Magaard",
     *   "created_at": "Wed 09/09/2020 11:10pm"
     * },{
     *   "id": 5,
     *   "workflow_id": 1136,
     *   "workflow_name": "Get Continuing Auth",
     *   "workflow_description": null,
     *   "resident_id": 6509,
     *   "balance_id": 144095,
     *   "user_id": null,
     *   "type": "archived",
     *   "category": "Workflow logs",
     *   "created_by": null,
     *   "created_at": "Mon 07/13/2020 12:00am"
     * },{
     *   "id": 6,
     *   "task_id": 6499,
     *   "task_name": "Work with MDS and therapy to submit request for continuing auth",
     *   "task_state": 0,
     *   "user_id": 1,
     *   "detail": "Working-->Done",
     *   "event": "status",
     *   "category": "Task logs",
     *   "created_by": "Yadira Manley",
     *   "created_at": "Wed 07/08/2020 08:43am"
     * },{
     *   "balance_id": 9185,
     *   "user_id": 457,
     *   "message": "In iCare Portal- In Set to Finalize status",
     *   "bucket_name": "bucket_180",
     *   "updated_at": "Thu 03/04/2021 06:17pm",
     *   "deleted_at": null,
     *   "id": 312,
     *   "category": "Bucket Notes",
     *   "created_by": "Marie Luther",
     *   "created_at": "Thu 03/04/2021 06:17pm"
     *   }
     *  ]
     * }
     *
     * @param Resident $resident
     * @param ResidentNotesRequest $request
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function residentNotes(Resident $resident, ResidentNotesRequest $request)
    {
        $response = Gate::inspect('view', $resident);
        if ($response->allowed()) {
            return ResidentNotesResource::collection($this->residentService->getResidentNotes($resident, $request->all()));
        } else {
            return response()->json(['message' => $response->message()], $response->code());
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @urlParam note The optional of resident
     *
     * @response {
     *   "message": "The data successfully saved!"
     * }
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function update(ResidentUpdateRequest $request, Resident $resident)
    {
        $response = Gate::inspect('update', $resident);
        if ($response->allowed()) {
            $this->residentService->updateResidents($resident, $request->all());
            return response()->json(['message' => __('success.data_saved')], 200);

        } else {
            return response()->json(['message' => $response->message()], $response->code());
        }
    }

    public function getResidentById($id)
    {
        $resident = $this->residentRepository->getResidentById($id);
        if (!$resident->count()) {
            return response()->json(['data' => []]);
        }
        return response()->json(['data' => $resident]);
    }

    public function store(ResidentStoreRequest $request)
    {
        $response = Gate::inspect('viewAny', Resident::class);

        if ($response->denied()) {
            return response()->json(['message' => $response->message()], $response->code());
        }
        $resident = $this->residentService->createResident($request->all());
        $user = auth()->user();
        Log::info("Residents - Create - New Resident '{$resident->first_name} {$resident->middle_name} {$resident->last_name}' at {$user->company->name} ({$user->company->external_id}) by {$user->email}", ['resident' => $resident]);
        return response()->json([
            'message' => __('success.data_created', ['name' => 'Resident']),
            'data' => $resident
        ], 200);
    }
//
//    /**
//     * Remove the specified resource from storage.
//     *
//     * @param  int  $id
//     * @return \Illuminate\Http\Response
//     */
//    public function destroy($id)
//    {
//        //
//    }
}
