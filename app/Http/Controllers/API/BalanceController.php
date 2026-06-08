<?php

namespace App\Http\Controllers\API;

use App\ARP\Bucket\Services\BucketService;
use App\ARP\ColorLabelLog\ColorLabelLogService;
use Gate;
use App\Models\Balance;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

use App\ARP\Balance\Repositories\BalanceRepository;
use App\ARP\Balance\Services\BalanceService;
use App\ARP\Balance\Services\BalanceServiceARAging;
use App\ARP\Payer\Repositories\PayerRepository;
use App\Http\Requests\Balance\BalanceByIdRequest;
use App\Http\Requests\Balance\BalanceIndexRequest;
use App\Http\Requests\Balance\BalanceInfoRequest;
use App\Http\Requests\Balance\BalanceWatchedRequest;
use App\Http\Resources\Balance\Balances as BalancesResource;
use App\Http\Resources\Balance\Balance as BalanceResource;
use App\Http\Resources\Balance\BalanceInfo as BalanceInfoResource;
use App\Http\Resources\Balance\MaxBalanceAndBuckets as MaxBalanceAndBucketsResource;
use App\Traits\BadgeTrait;
use Auth;
use Illuminate\Support\Facades\Log;

/**
 * Class BalanceController
 *
 * @group Balance management
 *
 * @package App\Http\Controllers\API
 */
class BalanceController extends Controller
{
    /**
     * @var BalanceRepository
     */
    protected $balanceRepository;
    use BadgeTrait;

    /**
     * @var BalanceService
     */
    protected $balanceService;

    /**
     * @var BalanceService
     */
    protected $balanceServiceARAging;

    /**
     * @var PayerRepository
     */
    protected $payerRepository;

    protected $bucketService;

    protected $colorLabelLogService;

    /**
     * BalanceController constructor.
     * @param BalanceRepository $balanceRepository
     * @param BalanceService $balanceService
     * @param PayerRepository $payerRepository
     */
    public function __construct(BalanceRepository     $balanceRepository,
                                BalanceService        $balanceService,
                                BucketService         $bucketService,
                                ColorLabelLogService  $colorLabelLogService,
                                BalanceServiceARAging $balanceServiceARAging,
                                PayerRepository       $payerRepository)
    {
        $this->balanceRepository = $balanceRepository;
        $this->balanceService = $balanceService;
        $this->balanceServiceARAging = $balanceServiceARAging;
        $this->payerRepository = $payerRepository;
        $this->bucketService = $bucketService;
        $this->colorLabelLogService = $colorLabelLogService;
    }

    /**
     * Display a listing of the resource.
     *
     * @urlParam page The current page number. Default without pagination
     * @urlParam per_page The count records on the page. Default 25
     * @urlParam resident The data for filter by resident: first name, last name, resident id
     * @urlParam discharged_date The data for filter by resident discharged date in format Y-m-d
     * @urlParam payers The array with payer ids for filter by payer id
     * @urlParam payer_types The array of payer type ids for filter by payer type
     * @urlParam workflow The data for filter by workflow display name
     * @urlParam workflows The array of workflow names for filter by workflows name.
     * @urlParam resident_id The data for filter by resident id
     * @urlParam facilities The array of facilities id for filter balances by facilities
     * @urlParam search The data for search by : facility name, resident first name, resident last name, resident id, payer description, workflow name
     * @urlParam discharged_date_type The data for filter balances by residents with/without discharged date. Available values: with_date,without_date. Default filter is absent
     * @urlParam order_by The array for order by columns. Array consist sub arrays with keys: column, order. Available column values: total,current,bucket_30,bucket_60,bucket_90,bucket_120,bucket_150,bucket_180,bucket_210,bucket_240,bucket_270,bucket_300,bucket_330,bucket_360. Available order values: asc,desc. Example: &order_by[0][column]=total&order_by[0][order]=desc
     * @urlParam buckets_colors The array for order by columns. Array consist sub arrays with keys: bucket_name, colors. Available bucket_name values: current,bucket_30,bucket_60,bucket_90,bucket_120,bucket_150,bucket_180,bucket_210,bucket_240,bucket_270,bucket_300,bucket_330,bucket_360. The colors is an array with colors. Example: &buckets_colors[0][bucket_name]=bucket_30&buckets_colors[0][colors][0]=%236aa8e7
     * @urlParam sorting_id The id of settings with rules for sorting results
     *
     * @response {
     * "current_page": 2,
     * "data": [{
     *   "id": 104428,
     *   "total": "92113.25",
     *   "current": "8668.53",
     *   "bucket_30": {
     *      "balance": "8269.62",
     *      "color": "#45678",
     *      "badge": {
     *          "total": 34,
     *          "new": 24
     *      }
     *   },
     *   "bucket_60": {
     *      "balance": "9109.04",
     *      "color": null,
     *      "badge": {
     *          "total": 0,
     *          "new": 0
     *      }
     *   },
     *   "bucket_90": {
     *      "balance": "8815.20",
     *      "color": null,
     *      "badge": {
     *          "total": 0,
     *          "new": 0
     *      }
     *   },
     *   "bucket_120": {
     *      "balance": "9295.04",
     *      "color": null,
     *      "badge": {
     *          "total": 0,
     *          "new": 0
     *      }
     *   },
     *   "bucket_150": {
     *      "balance": "9295.04",
     *      "color": null,
     *      "badge": {
     *          "total": 0,
     *          "new": 0
     *       }
     *   },
     *   "bucket_180": {
     *      "balance": "8995.20",
     *      "color": "#45674",
     *      "badge": {
     *          "total": 0,
     *          "new": 0
     *      }
     *   },
     *   "bucket_210": {
     *       "balance": "8704.49",
     *       "color": null,
     *       "badge": {
     *           "total": 0,
     *           "new": 0
     *       }
     *   },
     *   "bucket_240": {
     *       "balance": "8423.70",
     *       "color": null,
     *       "badge": {
     *           "total": 0,
     *           "new": 0
     *       }
     *   },
     *   "bucket_270": {
     *       "balance": "9544.49",
     *       "color": null,
     *       "badge": {
     *           "total": 0,
     *           "new": 0
     *       }
     *   },
     *   "bucket_300": {
     *       "balance": "10430.68",
     *       "color": null,
     *       "badge": {
     *           "total": 0,
     *           "new": 0
     *       }
     *   },
     *   "bucket_330": {
     *       "balance": "11374.52",
     *       "color": null,
     *       "badge": {
     *           "total": 0,
     *           "new": 0
     *       }
     *   },
     *   "bucket_360": {
     *       "balance": "43424.09",
     *       "color": null,
     *       "badge": {
     *           "total": 0,
     *           "new": 0
     *       }
     *   },
     *   "insurance_co": "",
     *   "policy_number": "",
     *   "badge": {
     *      "total": 2,
     *      "new": 0
     *   },
     *   "facility": {
     *      "id": 91,
     *      "name": "Talahi Nursing & Rehab Center, LLC",
     *   },
     *   "resident": {
     *      "id": 54271,
     *      "first_name": "Jack",
     *      "last_name": "Nelson",
     *      "resident_id": "4695",
     *      "birth_date": "1939-08-15",
     *      "discharged_date": null,
     *      "admit": null,
     *      "contact": {
     *          "first_name": "April",
     *          "last_name": "Dietz",
     *          "number": "4228575"
     *      },
     *      "info": {
     *          "summary": "test info",
     *          "creator_id": 91,
     *          "editor_id": null,
     *          "created_at": "01/06/22, 1:17pm",
     *          "updated_at": "01/06/22, 2:45pm",
     *    }
     *   },
     *   "payer": {
     *      "id": 545,
     *      "desc": "Private Pay Minnesota Rugs",
     *      "code": "PP",
     *      "code2": "MN",
     *      "type": "Private"
     *   },
     *   "workflow": {
     *      "id": 84677,
     *      "name": "Managed Care (PT Part B)",
     *      "description": "From: Wisconsin Medicaid <br>to: Hospice Wisconsin Medicaid",
     *      "color": "#b6f4f2",
     *      "due_date": "08/04/20",
     *       "tasks": [{
     *          "id": 21780,
     *          "name": "Prioritize In-House Private Pay balances, and then work Discharged Private Pay balances.",
     *          "order": 1,
     *          "due_date": "10/04/20",
     *          "status": "1",
     *          "owner_first_name": "Sylvan",
     *          "owner_last_name": "Desmond",
     *          "owner_deleted_at": null
     *      },{
     *          "id": 21781,
     *          "name": "Reach out to Resident or Responsible Party",
     *          "order": 2,
     *          "due_date": "10/04/20",
     *          "status": "2",
     *          "owner_first_name": "Sylvan",
     *          "owner_last_name": "Desmond",
     *          "owner_deleted_at": null
     *      }]
     *   }
     *   }],
     * "first_page_url": "http://.../api/balances?page=1",
     * "from": 2,
     * "last_page": 6430,
     * "last_page_url": "http://.../api/balances?page=6430",
     * "next_page_url": "http://.../api/balances?page=3",
     * "path": "http://.../api/balances",
     * "per_page": "1",
     * "prev_page_url": "http://.../api/balances?page=1",
     * "to": 2,
     * "total": 6430
     * }
     * @return \Illuminate\Http\Response
     */
    public function index(BalanceIndexRequest $request)
    {
        $balances = $this->balanceService->getBalances($request->all())->toArray();
        $balances['data'] = $this->balanceServiceARAging->getBalancesData($balances['data']);
        $companyId = Auth::user()->company_id;
        $wdata = $this->balanceService->getGroupedWorkflows($companyId);
        $balances['filter_items']['wf_mapping'] = $wdata;
        return $balances;
    }


    /**
     * Display the specified resource.
     *
     * @urlParam id required The ID of the balance
     *
     * @response {
     * "data": {
     *  "id": 4,
     *  "insurance": "",
     *  "policy_number": "",
     *  "resident": {
     *      "id": 2,
     *      "first_name": "SHIRLEY",
     *      "last_name": "STOFFREGEN",
     *      "resident_id": "8864",
     *      "birth_date": "1935-02-14",
     *      "discharge_date": null,
     *      "admit": null,
     *      "contact": {
     *          "id": 2,
     *          "first_name": "Julie",
     *          "last_name": "Archequette, Golden Care Services",
     *          "number": "67235"
     *      }
     *  },
     *  "payer": {
     *      "id": 4,
     *      "desc": "Wisconsin Medicaid",
     *      "code": "MCD",
     *      "code2": "WI",
     *      "type": "Medicaid",
     *      "total": "1461795.86"
     *  },
     *  "workflow": {
     *      "id": 4,
     *      "name": "Managed Care (room and board) Initial upon Admission",
     *      "description": "From: Wisconsin Medicaid <br>to: Hospice Wisconsin Medicaid"
     *  }
     *  }
     * }
     * @param \App\Balance $balance
     * @return \Illuminate\Http\Response
     */
    public function show($id, Request $request)
    {
        $balance = Balance::withTrashed()->findOrFail($id);
        $response = Gate::inspect('view', $balance);
        if ($response->allowed()) {
            $balances = $this->balanceService->getBalances(['balance_id' => $balance->id, 'page' => 1, 'per_page' => 25, 'all_facilities' => $request->get('all_facilities')])->toArray();
            if(count($balances['data']) > 0 && $balance->deleted_at) {
                $balances['data'][0]->balance_deleted_at = $balance->deleted_at->format('Y-m-d H:i:s');
            }
            $balances['data'] = BalancesResource::collection(collect($balances['data']));
            if (count($balances['data']) > 0) return $balances['data'][0];
            return null;
        } else {
            return response()->json(['message' => $response->message()], $response->code());
        }
    }

    /**
     * Display additional info about balance
     *
     * @urlParam categories array The array of data for filter by category of information. Available values: Balance Notes, Bucket Notes, EMR Notes, Resident Notes, Task Notes, Task logs, Workflow logs. Default selected all categories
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
     * }, {
     *   "id": 2,
     *   "user_id": 91,
     *   "message": "test1",
     *   "resident_first_name": "Joanne",
     *   "resident_last_name": "Palmquist",
     *   "updated_at": "2020-09-30 16:17:02",
     *   "deleted_at": "2020-09-30 16:17:02",
     *   "category": "Resident Notes",
     *   "created_by": "Pamela Rice",
     *   "created_at": "Fri 09/18/2020 01:12pm"
     * }, {
     *   "id": 3,
     *   "balance_id": 1945,
     *   "user_id": 91,
     *   "message": "test2",
     *   "payer_desc": "Private Pay Minnesota Rugs",
     *   "balance_total": "874381.31",
     *   "updated_at": "2020-09-30 16:17:02",
     *   "deleted_at": "2020-09-30 16:17:02",
     *   "category": "Balance Notes",
     *   "created_by": "Pamela Rice",
     *   "created_at": "Fri 09/18/2020 01:44pm"
     * },{
     *   "id": 4,
     *   "workflow_id": 1136,
     *   "workflow_name": "Get Continuing Auth",
     *   "workflow_description": null,
     *   "resident_id": 6509,
     *   "user_id": null,
     *   "type": "done",
     *   "category": "Workflow logs",
     *   "created_by": null,
     *   "created_at": "Wed 07/08/2020 08:43am"
     * },{
     *   "id": 5,
     *   "task_id": 113453,
     *   "task_name": "Reach out to Resident or Responsible Party",
     *   "workflow_id": 26764,
     *   "user_id": 139,
     *   "message": "Left VM for son",
     *   "updated_at": "2020-09-30 16:17:02",
     *   "deleted_at": "2020-09-30 16:17:02",
     *   "category": "Task Notes",
     *   "created_by": "Erica Magaard",
     *   "created_at": "Wed 07/29/2020 09:29pm"
     * },{
     *   "id": 6,
     *   "task_id": 6499,
     *   "task_name": "Work with MDS and therapy to submit request for continuing auth",
     *   "task_state": 1,
     *   "user_id": 1,
     *   "detail": "Working-->Done",
     *   "event": "status",
     *   "category": "Task logs",
     *   "created_by": "Yadira Manley",
     *   "created_at": "Wed 07/08/2020 08:43am"
     * },{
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
     * @param Balance $balance
     * @return \Illuminate\Http\JsonResponse|static
     */
    public function balanceInfo($id, BalanceInfoRequest $request)
    {
        $balance = Balance::withTrashed()->findOrFail($id);
        $response = Gate::inspect('view', $balance);
        if ($response->allowed()) {
            return BalanceInfoResource::collection($this->balanceService->getBalanceInfo($balance, $request->all()));
        } else {
            return response()->json(['message' => $response->message()], $response->code());
        }
    }

    /**
     * Mark the user watched notes for the balance
     *
     * @bodyParam categories array The array categories of information. Available values: EMR Notes, Balance Notes, Bucket Notes, Workflow log, Task Notes, Task logs. Default watched all categories
     *
     * @response {}
     *
     * @param Balance $balance
     * @param BalanceWatchedRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function balanceWatched(Balance $balance, BalanceWatchedRequest $request)
    {
        $response = Gate::inspect('view', $balance);
        if ($response->allowed()) {
            $this->balanceService->balanceWatched($balance, $request->all());
            $badges = $balance->badges;

            $badge = $this->prepareBalanceBadgeData(
                [$balance->count_emr_notes,
                    $badges->count_balance_notes,
                    $badges->count_task_notes],
                $badges->count_users_watched_notes
            );
            return response()->json(['badge' => $badge, 'notes' => $balance->getAllNotes()], 200);
        } else {
            return response()->json(['message' => $response->message()], $response->code());
        }
    }

    /**
     * Display max values by balances total, current and buckets
     *
     * @response {
     *  "data": {
     *  "total": "110466.32",
     *  "current": "17580.96",
     *  "bucket_30": "20022.50",
     *  "bucket_60": "13935.62",
     *  "bucket_90": "16395.58",
     *  "bucket_120": "15220.59",
     *  "bucket_150": "11400.00",
     *  "bucket_180": "12180.00",
     *  "bucket_210": "9229.11",
     *  "bucket_240": "18600.30",
     *  "bucket_270": "14948.93",
     *  "bucket_300": "13041.72",
     *  "bucket_330": "12854.56",
     *  "bucket_360": "60672.19"
     *  }
     * }
     *
     * @return MaxBalanceAndBucketsResource
     */
    public function maxBalanceAndBuckets()
    {
        return new MaxBalanceAndBucketsResource($this->balanceService->maxBalanceAndBuckets());
    }

    /**
     * Update the specified resource in storage.
     *
     * @urlParam note The optional of resident
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\Balance $balance
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Balance $balance)
    {
        $response = Gate::inspect('update', $balance);
        if ($response->allowed()) {
            $note_id = $this->balanceService->updateBalance($balance, $request->all());
            if ($note_id !== null) {
                return response()->json(['message' => __('success.data_saved'), 'note_id' => $note_id], 200);
            }
            return response()->json(['message' => __('success.data_saved')], 200);
        }
        return response()->json(['message' => $response->message()], $response->code());
    }

    public function balanceColor(Request $request, Balance $balance)
    {
        \App\Models\BalanceBadges::updateOrCreate(['balance_id' => $balance->id], [
            'balance_color' => $request->color
        ]);
        $request['bucket_name'] = 'total';
        $request['bucket_name_current'] = 'total';
        $request['bucket_balance'] = $balance->total;
        $this->bucketService->saveBucketDetail($balance,$request);
        $result = $this->colorLabelLogService->getLastColorLabelLog(Auth::user()->company->id);
        $colorLog = $this->colorLabelLogService->getColorLabelDate($balance->id, 'total');
        if($colorLog){
            $result['label_date'] = $colorLog;
        }
        $user = auth()->user();
        Log::info("AR Aging - Balance Details - Applied new color '{$request->color}' to balance id: {$balance->id} at {$user->company?->name} ({$user->company?->external_id}) by {$user->email}");
        return $result;
    }

    public function getBalanceDetailsById(BalanceByIdRequest $request)
    {
        $balance = $this->balanceService->getBalanceById($request->id);
        if (!$balance) {
            return ['data' => null];
        }

        $data = $this->balanceServiceARAging->getBalancesData([$balance]);
        if (!$data || !isset($data[0])) {
            return ['data' => null];
        }
        return ['data' => $data[0] ?? []];
    }
}
