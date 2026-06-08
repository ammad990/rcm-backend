<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;

use App\ARP\Task\Services\TaskService;
use App\ARP\Workflow\Services\WorkflowService;
use App\ARP\Balance\Services\BalanceService;

use App\Http\Requests\Dashboard\DashboardFiltersRequest;

use App\Http\Resources\Dashboard\ARPerIncompleteTaskResource;
use App\Http\Resources\Dashboard\ARPerIncompleteWorkflowResource;
use App\Http\Resources\Dashboard\ARTotalSumResource;
use App\Http\Resources\Dashboard\ARIncompleteWorkflowPerFacility;
use App\Http\Resources\Dashboard\ARPerFacility;
use App\Http\Resources\Dashboard\ARBucketsPerIncompleteWorkflow;
use App\Http\Resources\Dashboard\ARIncompleteTasksPerStaff;
use App\Http\Resources\Dashboard\IncompleteTasksCountPerStaff;
use App\Http\Resources\Dashboard\IncomplateTasksPerStaff;
use App\Http\Resources\Dashboard\ARPerPayer;
use Illuminate\Support\Facades\Log;

/**
 * Class DashboardController
 *
 * @group Dashboard management
 *
 * @package App\Http\Controllers\API
 */
class DashboardController extends Controller
{
    /**
     * @var TaskRepository
     */
    protected $taskService;

    /**
     * @var WorkflowService
     */
    protected $workflowService;

    /**
     * @var BalanceService
     */
    protected $balanceService;

    /**
     * DashboardController constructor.
     *
     * @param TaskService $taskService
     * @param WorkflowService $workflowService
     * @param BalanceService $balanceService
     */
    public function __construct(TaskService $taskService,
                                WorkflowService $workflowService,
                                BalanceService $balanceService)
    {
        $this->taskService = $taskService;
        $this->workflowService = $workflowService;
        $this->balanceService = $balanceService;
    }

    /**
     * AR per Incomplete Task
     *
     * @urlParam facilities The array of facilities id for filter workflows with balances by facilities
     *
     * @response {
     * "data": [{
     *      "name": "Signed Admission Agreement/Contract uploaded into EMR",
     *      "total": "-834.27"
     *      },
     *      {
     *      "name": "Completed Admisison Checklist signed off on and in EMR",
     *      "total": "-834.27"
     *      },
     *      {
     *      "name": "POA papwerowrk  for anyone not their own person ",
     *      "total": "-834.27"
     *      }]
     * }
     *
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function getARPerIncompleteTask(DashboardFiltersRequest $request)
    {
        return ARPerIncompleteTaskResource::collection($this->taskService->taskNotDoneBalanceTotal($request->all()));
    }

    /**
     * AR per Incomplete Workflow
     *
     * @urlParam facilities The array of facilities id for filter workflows with balances by facilities
     *
     * @response {
     * "data": [ {
     *      "name": "Admissions",
     *      "total": "-834.27"
     *      },
     *      {
     *      "name": "Payer change",
     *      "total": "1926.92"
     *      }]
     * }
     *
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function getARPerIncompleteWorkflow(DashboardFiltersRequest $request)
    {
        $incompleteWorkflowsTotal = $this->workflowService->workflowIncompletePerBucketsBalancesTotal($request->all());
        return ARPerIncompleteWorkflowResource::collection($incompleteWorkflowsTotal);
    }

    /**
     * AR total Sum
     *
     * @urlParam facilities The array of facilities id for filter workflows with balances by facilities
     *
     * @response {
     *  "data": {
     *      "total": "4,784,776.74",
     *      "completeWorkflows": "0.00",
     *      "incompleteOntimeWorkflows": "714,753.22",
     *      "incompleteOverdueWorkflows": "0.00",
     *      "balancesWithoutWorkflows": "4,070,023.52"
     *  }
     * }
     *
     * @return ARTotalSumResource
     */
    public function getARTotalSum(DashboardFiltersRequest $request)
    {
        $user = auth()->user();
        Log::info("Dashboard - Visit - ARTotalSum by {$user->email} at {$user->company?->name} ({$user->company?->external_id})");
        return new ARTotalSumResource($this->workflowService->workflowNotArchivedBalancesTotalSum($request->all()));
    }

    /**
     * AR (Incomplete Workflow) per Facility
     *
     * @urlParam facilities The array of facilities id for filter workflows with balances by facilities
     *
     * @response {
     * "data": [ {
     *      "name": "Edenbrook of Appleton",
     *      "total_ontime": 1300520.4600000011,
     *      "total_overdue": 1432400.8500000008,
     *      "total": 2732921.310000002,
     *      "total_ontime_sum": 7313409.970000003,
     *      "total_overdue_sum": 7898994.240000003,
     *      "total_sum": 15212404.210000006
     *      }]
     * }
     *
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function getARIncompleteWorkflowPerFacility(DashboardFiltersRequest $request)
    {
        return ARIncompleteWorkflowPerFacility::collection($this->workflowService->workflowIncompletePerFacilityBalancesTotal($request->all()));
    }

    /**
     * AR Buckets per Incomplete Workflow
     *
     * @urlParam facilities The array of facilities id for filter workflows with balances by facilities
     *
     * @response {
     * "data": [     {
     *      "name": "Payer change",
     *      "total": "1926.92",
     *      "buckets": {
     *      "360+": "0.00",
     *      "330": "0.00",
     *      "300": "0.00",
     *      "270": "0.00",
     *      "240": "0.00",
     *      "210": "0.00",
     *      "180": "0.00",
     *      "150": "0.00",
     *      "120": "0.00",
     *      "90": "0.00",
     *      "60": "819.84",
     *      "30": "1107.08",
     *      "current": "0.00"
     *      }
     *      }]
     * }
     *
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function getARBucketsPerIncompleteWorkflow(DashboardFiltersRequest $request)
    {
        $company = auth()->user()->company;
        ARBucketsPerIncompleteWorkflow::$company = $company;
        return ARBucketsPerIncompleteWorkflow::collection($this->workflowService->workflowIncompletePerBucketsBalancesTotal($request->all()));
    }

    /**
     * AR Incomplete Tasks Per Staff
     *
     * @urlParam facilities The array of facilities id for filter workflows with balances by facilities
     *
     * @response {
     * "data": [{
     *      "owner_id": 74,
     *      "first_name": "Addison",
     *      "last_name": "Julian",
     *      "count_overdue": 2,
     *      "total_overdue": 3607.04,
     *      "count_ontime": 30,
     *      "total_ontime": 28063.01,
     *      "count": 32,
     *      "total": 31670.05
     *      },
     *      {
     *      "owner_id": 75,
     *      "first_name": "Addison",
     *      "last_name": "Julian",
     *      "count_overdue": 1,
     *      "total_overdue": 81.5,
     *      "count_ontime": 0,
     *      "total_ontime": 0,
     *      "count": 1,
     *      "total": 81.5
     *    }]
     * }
     *
     * @param DashboardFiltersRequest $request
     * @return mixed
     */
    public function getARIncompleteTasksPerStaff(DashboardFiltersRequest $request)
    {
        return ARIncompleteTasksPerStaff::collection($this->taskService->taskIncompletePerStaffBalancesTotal($request->all()));
    }

    /**
     * Incomplete Tasks Per Staff
     *
     * @urlParam facilities The array of facilities id for filter workflows with balances by facilities
     *
     * @response {
     * "data": [{
     *      "owner_id": 447,
     *      "first_name": "Penny",
     *      "last_name": "Boyle",
     *      "count_overdue": 3,
     *      "total_overdue": 0,
     *      "count_ontime": 1941,
     *      "total_ontime": 1121892.2443333338,
     *      "count": 1944,
     *      "total": 1121892.2443333338,
     *      "totalSum": 5288322.718333335
     *   }, {
     *      "owner_id": 440,
     *      "first_name": "Sabrina",
     *      "last_name": "Van Horn",
     *      "count_overdue": 0,
     *      "total_overdue": 0,
     *      "count_ontime": 3304,
     *      "total_ontime": 848871.3966666667,
     *      "count": 3304,
     *      "total": 848871.3966666667,
     *      "totalSum": 5288322.718333335
     *   }]
     * }
     *
     * @param DashboardFiltersRequest $request
     * @return mixed
     */
    public function incompleteTasksPerStaff(DashboardFiltersRequest $request)
    {
        return IncomplateTasksPerStaff::collection($this->taskService->incompleteTasksPerStaff($request->all()));
    }

    /**
     * Incomplete Tasks Count Per Staff
     *
     * @urlParam facilities The array of facilities id for filter workflows with balances by facilities
     *
     * @response {
     * "data": [{
     *      "owner_id": 74,
     *      "first_name": "Addison",
     *      "last_name": "Julian",
     *      "count_overdue": 2,
     *      "count_ontime": 30
     *      },
     *      {
     *      "owner_id": 75,
     *      "first_name": "Addison",
     *      "last_name": "Julian",
     *      "count_overdue": 1,
     *      "count_ontime": 0
     *    }]
     * }
     *
     * @param DashboardFiltersRequest $request
     * @return mixed
     */
    public function taskIncompleteCountPerStaff(DashboardFiltersRequest $request)
    {
        return IncompleteTasksCountPerStaff::collection($this->taskService->taskIncompleteCountPerStaff($request->all()));
    }

    /**
     * AR per Facility
     *
     * @urlParam facilities The array of facilities id for filter workflows with balances by facilities
     *
     * @response {
     * "data": [ {
     *      "name": "Edenbrook of Appleton",
     *      "total": "-836.27"
     *      },
     *      {
     *      "name": "Edenbrook of Edina",
     *      "total": "1926.92"
     *      }]
     * }
     *
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function getARPerFacility(DashboardFiltersRequest $request)
    {
        return ARPerFacility::collection($this->balanceService->facilityBalancesTotal($request->all()));
    }

    /**
     * AR per Payer
     *
     * @urlParam facilities The array of facilities id for filter workflows with balances by facilities
     *
     * @response {
     *  "data": [ {
     *      "desc": "UCare",
     *      "total": "-8868.03",
     *      "totalSum": "1245688.96",
     *      "percent": -0.71
     *      },
     *      {
     *      "desc": "VA Rugs - Minnesota",
     *      "total": "-3736.54",
     *      "totalSum": "1245688.96",
     *      "percent": -0.3
     *      },
     *      {
     *      "desc": "Managed Care with Rugs-MN",
     *      "total": "-2951.64",
     *      "totalSum": "1245688.96",
     *      "percent": -0.24
     *  }]
     * }
     *
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function getARPerPayer(DashboardFiltersRequest $request)
    {
        return ARPerPayer::collection($this->balanceService->payerBalancesTotal($request->all()));

    }

}
