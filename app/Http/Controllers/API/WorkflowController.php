<?php

namespace App\Http\Controllers\API;

use App\Http\Requests\Workflow\WorkflowBulkDeleteRequest;
use App\Models\Task;
use App\Models\Workflow;
use Illuminate\Http\Request;
use App\ARP\Workflow\Services\WorkflowLogService;
use App\Models\WorkflowLog;
use Gate;
use Exception;
use Auth;
use App\Http\Controllers\Controller;

use App\ARP\Workflow\Repositories\WorkflowRepository;
use App\ARP\Workflow\Repositories\WorkflowTemplateRepository;
use App\ARP\Workflow\Services\WorkflowService;
use App\ARP\Workflow\Services\WorkflowBucketService;

use App\Http\Requests\Workflow\WorkflowIndexRequest;
use App\Http\Requests\Workflow\WorkflowNameRequest;
use App\Http\Requests\Workflow\WorkflowForResident;
use App\Http\Requests\Workflow\WorkflowForBalance;
use App\Http\Requests\Workflow\WorkflowByBalance;
use App\Http\Requests\Workflow\WorkflowDestroyById;
use Illuminate\Support\Arr;
use App\Http\Resources\Workflow\Workflows as WorkflowsResource;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\Workflow\WorkflowForFacility;
use App\Http\Requests\Workflow\WorkflowForCompany;
use App\Http\Requests\Workflow\WorkflowForPayer;
use App\Http\Requests\Workflow\WorkflowForPayerType;
use App\Http\Requests\Workflow\WorkflowForStaff;
use App\Models\TaskTemplate;
use App\Http\Requests\Workflow\WorkflowByPatient;
use App\Models\WorkflowBucket;

/**
 * Class WorkflowController
 *
 * @group Workflow management
 *
 * @package App\Http\Controllers\API
 */
class WorkflowController extends Controller
{
    /**
     * @var WorkflowRepository
     */
    private $workflowRepository;

    /**
     * @var WorkflowService
     */
    private $workflowService;
    /**
     * @var workflowBucketService
     */
    private $workflowBucketService;
    /**
     * @var WorkflowTemplateRepository
     */
    protected $workflowTemplateRepository;

    private $workflowLogService;

    /**
     * WorkflowController constructor.
     * @param WorkflowRepository $workflowRepository
     * @param WorkflowTemplateRepository $workflowTemplateRepository
     * @param WorkflowService $workflowService
     */
    public function __construct(WorkflowRepository         $workflowRepository,
                                WorkflowTemplateRepository $workflowTemplateRepository,
                                WorkflowService            $workflowService,
                                workflowBucketService      $workflowBucketService,
                                WorkflowLogService         $workflowLogService
    )
    {
        $this->workflowRepository = $workflowRepository;
        $this->workflowTemplateRepository = $workflowTemplateRepository;
        $this->workflowService = $workflowService;
        $this->workflowBucketService = $workflowBucketService;
        $this->workflowLogService = $workflowLogService;
    }

    /**
     * Display a listing of the resource.
     *
     * @urlParam page The current page number. Default 1
     * @urlParam per_page The count records on the page. Default 25
     * @urlParam workflow_name The data for filter by workflow name. Default first workflow name by alphabet.
     * @urlParam resident The data for filter by resident: first name, last name, resident id
     * @urlParam tasks The data for filter by tasks order and statuses code, example: &tasks[0][order]=1&tasks[0][statuses][0]=Working&tasks[1][order]=2&tasks[1][statuses][0]=Done&tasks[2][order]=3&tasks[2][statuses][0]=1
     * @urlParam statuses The array of task statuses code filter workflows. Default no
     * @urlParam resident_id The data for filter by resident id
     * @urlParam facilities The array of facilities id for filter workflows by facilities
     * @urlParam assigned_me The boolean value for filter workflofs by tasks owner. If value 'true', will return workflows in which the auth user is the owner of at least one task. Default value 'false'
     *
     * @response {
     * "current_page": 1,
     * "data": [{
     *   "id": 65058,
     *   "name": "Test Workflow",
     *   "description": "",
     *   "color": "#ffffff",
     *   "due_date": "2020-05-18",
     *   "resident": {
     *       "id": 44852,
     *       "first_name": "KATHLEEN",
     *       "last_name": "GEORGE",
     *       "resident_id": "10136",
     *       "birth_date": "1955-04-15",
     *       "discharged_date": null,
     *       "admit": null,
     *       "contact": {
     *           "first_name": "KATHLEEN",
     *           "last_name": "GEORGE",
     *           "number": "68414"
     *       },
     *      "facility": {
     *          "id": 8,
     *          "name": "Fair Oaks Lodge",
     *          "notes_allowed": 1
     *      },
     *      "info": {
     *          "summary": "test info",
     *          "creator_id": 91,
     *          "editor_id": null,
     *          "created_at": "01/06/22, 1:17pm",
     *          "updated_at": "01/06/22, 2:45pm",
     *    }
     *   },
     *  "balance": {
     *      "id": 84846,
     *      "total": "5475.00",
     *      "insurance": "",
     *      "policy_number": "",
     *      "badge": {
     *          "total": 2,
     *          "new": 0
     *      },
     *      "payer": {
     *          "id": 28,
     *          "code": "PP",
     *          "code2": "MN",
     *          "desc": "Private Pay Minnesota Rugs"
     *      }
     *  },
     *  "statuses": {
     *       "code_0": 0,
     *        "code_1": 5,
     *        "code_2": 1,
     *        "code_5": 0
     * },
     * "tasks_count": 10,
     * "tasks": [{
     *      "id": 35279,
     *      "name": "Test task",
     *      "description": "Description for task",
     *      "status": "Stuck",
     *      "due_date": "2020-05-12",
     *      "order": null,
     *      "owner_id": 263,
     *      "creator_id": null,
     *      "notes_allowed": 1,
     *      "badge": {
     *          "total": 2,
     *          "new": 0
     *      }
     * }],
     * "tasks_one_time": [{
     *      "id": 35279,
     *      "name": "Test task 2",
     *      "description": "Description for task",
     *      "status": "Stuck",
     *      "due_date": "2020-05-12",
     *      "order": null,
     *      "owner_id": 263,
     *      "creator_id": null,
     *      "notes_allowed": 1,
     *      "badge": {
     *          "total": 2,
     *          "new": 0
     *      }
     * }]
     * }],
     * "first_page_url": "http://.../api/workflows?page=1",
     * "from": 1,
     * "last_page": 1,
     * "last_page_url": "http://.../api/workflows?page=1",
     * "next_page_url": null,
     * "path": "http://.../api/workflows",
     * "per_page": "25",
     * "prev_page_url": null,
     * "to": 1,
     * "total": 1
     * }
     *
     * @return \Illuminate\Http\Response
     */
    public function index(WorkflowIndexRequest $request)
    {
        $response = Gate::inspect('viewAny', 'App\Workflow');
        if ($response->allowed()) {
            $company = auth()->user()->company;
            $workflowsCollection = $this->workflowService->getWorkflows($request->all());
            $workflows = $workflowsCollection->toArray();

            $association = isset($workflowsCollection['data'][0]) ? $workflowsCollection['data'][0]->workflow_association : null;
            $workflowData = $this->workflowService->getWorkflowData($workflows, $association, $company);
            $workflows['data'] = WorkflowsResource::collection($workflowData['data']);

            if($request->workflow_id){
                $workflows['task_template_details'] = $this->workflowService->getTaskTemplateDetails($request->workflow_id);
            }

            $is_bucket = Arr::has($workflows, 'is_bucket') && $workflows['is_bucket'] === 1;

            $filterRequest = $request->all();

            //Applying Facility Filters
            $filterRequest['return_filters_by'] = 'facility_id';
            $filterCollection = $this->workflowService->getWorkflows($filterRequest);
            $workflows['filter_items'] = [
                'facilities' => $filterCollection->unique()->values(),
            ];

            //Applying Payer Filters
            $filterRequest['return_filters_by'] = 'payer_name';
            $filterCollection = $this->workflowService->getWorkflows($filterRequest);
            $workflows['payer_name'] = $this->workflowService->setWorkflowFilterValue($filterCollection);

            //Applying Payer Type Filters
            $filterRequest['return_filters_by'] = 'payer_type';
            $filterCollection = $this->workflowService->getWorkflows($filterRequest);
            $workflows['payer_type'] = $this->workflowService->setWorkflowFilterValue($filterCollection);


            if ($is_bucket) {
                //Applying Bucket Date Filters
                $filterRequest['return_filters_by'] = 'bucket_date';
                $filterCollection = $this->workflowService->getWorkflows($filterRequest);
                $workflows['bucket_dates'] = $this->workflowService->setWorkflowFilterValue($filterCollection);

                //Applying Bucket Period Filters
                $filterRequest['return_filters_by'] = 'bucket_name_current';
                $filterCollection = $this->workflowService->getWorkflows($filterRequest);
                $bucket_periods = $this->workflowService->setWorkflowFilterValue($filterCollection);
                $workflows['bucket_periods'] = $this->getBucketPeriods($bucket_periods);
            } else {
                if (!$workflows['data']->isEmpty()) {
                    $workflows['total_balances'] = $this->workflowService->getTotalWorkflows($request->all());
                } else {
                    $workflows['total_balances'] = 0;
                }
            }
            $sumPage = 0;
            foreach ($workflows['data'] as $item) {
                if (isset($item->balance_total)) {
                    $sumPage = bcadd($sumPage, $item->balance_total, 2);
                }
            }
            $workflows['is_bucket'] = $is_bucket;
            $workflows['total_page'] = floatval($sumPage);
            return $workflows;
        } else {
            return response()->json(['message' => $response->message()], $response->code());
        }
    }

    //This is used to get Period values from Bucket names
    public function getBucketPeriods($bucket_periods)
    {
        return $bucket_periods->map(function ($value) {
            return $value === "current" ? $value : str_replace("bucket_", "", $value);
        });
    }

//    /**
//     * Show the form for creating a new resource.
//     *
//     * @return \Illuminate\Http\Response
//     */
//    public function create()
//    {
//        //
//    }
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
//     * @param  \App\Workflow  $workflow
//     * @return \Illuminate\Http\Response
//     */
//    public function show(Workflow $workflow)
//    {
//        //
//    }
//
//    /**
//     * Show the form for editing the specified resource.
//     *
//     * @param  \App\Workflow  $workflow
//     * @return \Illuminate\Http\Response
//     */
//    public function edit(Workflow $workflow)
//    {
//        //
//    }
//
//    /**
//     * Update the specified resource in storage.
//     *
//     * @param  \Illuminate\Http\Request  $request
//     * @param  \App\Workflow  $workflow
//     * @return \Illuminate\Http\Response
//     */
//    public function update(Request $request, Workflow $workflow)
//    {
//        //
//    }
//
//    /**
//     * Remove the specified resource from storage.
//     *
//     * @param  \App\Workflow  $workflow
//     * @return \Illuminate\Http\Response
//     */
//    public function destroy(Workflow $workflow)
//    {
//        //
//    }

    /**
     * Display the list names of specified resource.
     *
     * @urlParam type The type of workflows. The types for create workflow by the admin panel. Available types: 'resident', 'balance'.
     * @urlParam filter_by_exist The boolean value for filter workflows list of names by active workflows for user role. Default value: false
     * @urlParam resident_id The parameter with resident id for filter workflows list of names by active workflows for resident.
     * @urlParam assigned_me The boolean value for filter workflofs list of names by tasks owner. If value 'true', will return workflows names in which the auth user is the owner of at least one task. Default value: false
     *
     * @response [
     *  "Managed Care (room and board) Initial upon Admission",
     *  "Managed Care (PT Part B)",
     *  "Managed Care (OT Part B)",
     *  "Managed Care (ST Part B)"
     * ]
     *
     * @param WorkflowNameRequest $request
     * @return array
     */
    public function workflowsName(WorkflowNameRequest $request)
    {
        return $this->workflowService->getNames($request->all());
    }

    /**
     * Attach the workflow to the resident.
     *
     * @bodyParam resident_id string required The resident id to attaching workflow
     * @bodyParam workflow_name string required The workflow name for creation workflow related with resident
     * @bodyParam description string The description for workflow
     *
     * @response {
     *  "message": "Workflow successfully created!"
     * }
     *
     * @param WorkflowForResident $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function workflowForResident(WorkflowForResident $request)
    {

        $response = Gate::inspect('createForResident', 'App\Workflow');

        if ($response->allowed()) {
            try {
                $this->workflowService->createWorkflowManualForResident(
                    $request->resident_id,
                    $request->workflow_name,
                    Auth::user()->company_id,
                    $request->description
                );

                Log::info('Workflow - Trigger - Resident - Workflow created successfully for resident', ['resident_id' => $request->resident_id]);

                return response()->json(['message' => __('success.workflow_created')], 200);
            } catch (Exception $e) {
                Log::error('Workflow - Trigger - Resident - Error creating workflow for resident', ['error_message' => $e->getMessage()]);

                if (preg_match('/parameter is not a valid address. please check documentation\b/', json_encode($e->getMessage()))) {
                    Log::warning('Workflow - Trigger - Resident - Invalid email address detected when creating workflow', ['resident_id' => $request->resident_id]);

                    return response()->json(['message' => __('success.workflow_created') . ' ' . trans_choice('warning.send_email', 2)], 200);
                } elseif (preg_match('/Client error: `POST https(.*)api.mailgun.net\b/', json_encode($e->getMessage()))) {
                    Log::warning('Workflow - Trigger - Resident - Mailer error detected when creating workflow', ['resident_id' => $request->resident_id]);

                    return response()->json(['message' => __('success.workflow_created') . ' ' . __('warning.mailer_error')], 200);
                } else {
                    return response()->json(['message' => $e->getMessage()], $e->getCode());
                }
            }
        } else {
            Log::warning('Workflow - Trigger - Resident - Permission denied for creating workflow for resident', ['resident_id' => $request->resident_id, 'reason' => $response->message()]);

            return response()->json(['message' => $response->message()], $response->code());
        }
    }


    /**
     * Attach the workflow to the balance.
     *
     * @bodyParam balance_id string required The balance id to attaching workflow
     * @bodyParam workflow_name string required The workflow name for creation workflow related with resident
     * @bodyParam description string The description for workflow
     *
     * @response {
     *  "message": "Workflow successfully created!"
     * }
     *
     * @param workflowForBalance $request
     * @return \Illuminate\Http\JsonResponse
     * @throws \Exception
     */
    public function workflowForBalance(WorkflowForBalance $request)
    {
        $response = Gate::inspect('createForBalance', 'App\Workflow');
        $user = auth()->user();
        if ($response->allowed()) {

            try {
                $this->workflowService->createWorkflowManualForBalance($request->balance_id, $request->workflow_name, Auth::user()->company_id, $request->description, $request->bucketType, $request->workflowId);
                Log::info("Workflow - Trigger - {$request->bucketType} - Workflow created successfully for balance at {$user->company->name} ({$user->company->external_id}) by {$user->email}", ['balance_id' => $request->balance_id]);

                return response()->json(['message' => __('success.workflow_created')], 200);
            } catch (Exception $e) {
                Log::error("Workflow - Trigger - Error creating workflow for $request->bucketType", ['error_message' => $e->getMessage()]);

                if (preg_match('/parameter is not a valid address. please check documentation\b/', json_encode($e->getMessage()))) {
                    Log::warning("Workflow - Trigger - $request->bucketType - Invalid email address detected when creating workflow at {$user->company->name} ({$user->company->external_id}) by {$user->email}", ['balance_id' => $request->balance_id]);

                    return response()->json(['message' => __('success.workflow_created') . ' ' . trans_choice('warning.send_email', 2)], 200);
                } elseif (preg_match('/Client error: `POST https(.*)api.mailgun.net\b/', json_encode($e->getMessage()))) {
                    Log::warning("Workflow - Trigger - $request->bucketType - Mailer error detected when creating workflow at {$user->company->name} ({$user->company->external_id}) by {$user->email}", ['balance_id' => $request->balance_id]);

                    return response()->json(['message' => __('success.workflow_created') . ' ' . __('warning.mailer_error')], 200);
                } else {
                    return response()->json(['message' => $e->getMessage()], 500);
                }
            }
        } else {
            Log::warning("Workflow - Trigger - $request->bucketType - Permission denied for creating workflow for balance at {$user->company->name} ({$user->company->external_id}) by {$user->email}", ['balance_id' => $request->balance_id, 'reason' => $response->message()]);

            return response()->json(['message' => $response->message()], $response->code());
        }
    }

    /*
     * @param WorkflowByBalance $request
     * @return \Illuminate\Http\JsonResponse
     * @throws \Exception
    */
    public function workflowsByBalance(WorkflowByBalance $request)
    {
        if ($request->get('bucket_type') == 'balance') {
            $workflows = $this->workflowService->getWorkflowsByBalance($request->all());
        } else {
            $workflows = $this->workflowBucketService->getWorkflowsByBucket($request->all());
        }
        return $workflows;
    }

    
    public function workflowsByPatient(WorkflowByPatient $request)
    {
        return $this->workflowService->getWorkflowsByPatient($request->all());
    }
    /*
     * @param workflowId $request
     * @return \Illuminate\Http\JsonResponse
     * @throws \Exception
    */
    public function workflowDestroyById($request)
    {
        $workflow = Workflow::findOrFail($request);
        $response = Gate::inspect('deleteWorkflow', $workflow);
        if ($response->allowed()) {
            $this->workflowService->destroyWorkflow($request);
            return response()->json(['message' => __('success.data_deleted', ['name' => 'Workflow'])], 200);
        }else {
            return response()->json(['message' => $response->message()], $response->code());
        }
    }

    public function workflowForFacility(WorkflowForFacility $request)
    {
        $response = Gate::inspect('createForFacility', 'App\Workflow');
        if ($response->allowed()) {
            try {
                $this->workflowService->createWorkflowManualForFacility($request->facility_id, $request->workflow_name, Auth::user()->company_id, $request->description);
                return response()->json(['message' => __('success.workflow_created')], 200);
            } catch (Exception $e) {
                return preg_match('/parameter is not a valid address. please check documentation\b/', json_encode($e->getMessage())) ?
                    response()->json(['message' => __('success.workflow_created') . ' ' . trans_choice('warning.send_email', 2)], 200) :
                    (preg_match('/Client error: `POST https(.*)api.mailgun.net\b/', json_encode($e->getMessage())) ?
                        response()->json(['message' => __('success.workflow_created') . ' ' . __('warning.mailer_error')], 200) :
                        response()->json(['message' => $e->getMessage()], $e->getCode())
                    );
            }
        } else {
            return response()->json(['message' => $response->message()], $response->code());
        }
    }

    public function workflowForCompany(WorkflowForCompany $request)
    {
        $response = Gate::inspect('createForCompany', 'App\Workflow');
        if ($response->allowed()) {
            try {
                $this->workflowService->createWorkflowManualForCompany($request->company_id, $request->workflow_name, Auth::user()->company_id, $request->description);
                return response()->json(['message' => __('success.workflow_created')], 200);
            } catch (Exception $e) {
                return preg_match('/parameter is not a valid address. please check documentation\b/', json_encode($e->getMessage())) ?
                    response()->json(['message' => __('success.workflow_created') . ' ' . trans_choice('warning.send_email', 2)], 200) :
                    (preg_match('/Client error: `POST https(.*)api.mailgun.net\b/', json_encode($e->getMessage())) ?
                        response()->json(['message' => __('success.workflow_created') . ' ' . __('warning.mailer_error')], 200) :
                        response()->json(['message' => $e->getMessage()], $e->getCode())
                    );
            }
        } else {
            return response()->json(['message' => $response->message()], $response->code());
        }
    }

    public function workflowForPayer(WorkflowForPayer $request)
    {
        $response = Gate::inspect('createForPayer', 'App\Workflow');
        if ($response->allowed()) {
            try {
                $this->workflowService->createWorkflowManualForPayer($request->payer_id, $request->workflow_name, Auth::user()->company_id, $request->description);
                return response()->json(['message' => __('success.workflow_created')], 200);
            } catch (Exception $e) {
                return preg_match('/parameter is not a valid address. please check documentation\b/', json_encode($e->getMessage())) ?
                    response()->json(['message' => __('success.workflow_created') . ' ' . trans_choice('warning.send_email', 2)], 200) :
                    (preg_match('/Client error: `POST https(.*)api.mailgun.net\b/', json_encode($e->getMessage())) ?
                        response()->json(['message' => __('success.workflow_created') . ' ' . __('warning.mailer_error')], 200) :
                        response()->json(['message' => $e->getMessage()], $e->getCode())
                    );
            }
        } else {
            return response()->json(['message' => $response->message()], $response->code());
        }
    }

    public function workflowForPayerType(WorkflowForPayerType $request)
    {
        $response = Gate::inspect('createForPayerType', 'App\Workflow');
        if ($response->allowed()) {
            try {
                $this->workflowService->createWorkflowManualForPayerType($request->payer_type_id, $request->workflow_name, Auth::user()->company_id, $request->description);
                return response()->json(['message' => __('success.workflow_created')], 200);
            } catch (Exception $e) {
                return preg_match('/parameter is not a valid address. please check documentation\b/', json_encode($e->getMessage())) ?
                    response()->json(['message' => __('success.workflow_created') . ' ' . trans_choice('warning.send_email', 2)], 200) :
                    (preg_match('/Client error: `POST https(.*)api.mailgun.net\b/', json_encode($e->getMessage())) ?
                        response()->json(['message' => __('success.workflow_created') . ' ' . __('warning.mailer_error')], 200) :
                        response()->json(['message' => $e->getMessage()], $e->getCode())
                    );
            }
        } else {
            return response()->json(['message' => $response->message()], $response->code());
        }
    }

    public function workflowForStaff(WorkflowForStaff $request)
    {
        $response = Gate::inspect('createForStaff', 'App\Workflow');
        if ($response->allowed()) {
            try {
                $this->workflowService->createWorkflowManualForStaff($request->staff_id, $request->workflow_name, Auth::user()->company_id, $request->description);
                return response()->json(['message' => __('success.workflow_created')], 200);
            } catch (Exception $e) {
                return preg_match('/parameter is not a valid address. please check documentation\b/', json_encode($e->getMessage())) ?
                    response()->json(['message' => __('success.workflow_created') . ' ' . trans_choice('warning.send_email', 2)], 200) :
                    (preg_match('/Client error: `POST https(.*)api.mailgun.net\b/', json_encode($e->getMessage())) ?
                        response()->json(['message' => __('success.workflow_created') . ' ' . __('warning.mailer_error')], 200) :
                        response()->json(['message' => $e->getMessage()], $e->getCode())
                    );
            }
        } else {
            return response()->json(['message' => $response->message()], $response->code());
        }
    }

    /**
     * @param WorkflowBulkDeleteRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function deleteWorkflowBulk(WorkflowBulkDeleteRequest $request)
    {
        try {
            if ($request->delete_all_workflows) {
                $queryParams = $request->query();
                $filteredParams = collect($queryParams)->except(['page', 'per_page'])->all();
                $workflowsCollection = $this->workflowService->getWorkflows($filteredParams);
                unset($workflowsCollection['is_bucket']);
                unset($workflowsCollection['workflow_type']);
                $workflowIds = collect($workflowsCollection)->pluck('workflow_id');
            } else {
                $workflowIds = (array) $request->ids;
            }
            if (!$request->delete_for_all_users) {
                $workflowIds = $this->workflowService->getOnlyUserWorkflows($workflowIds)->toArray();
            }
            $this->workflowService->destroyWorkflowsBulk($workflowIds);
            return response()->json(['message' => 'Workflow(s) successfully deleted!'], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }
    /**
     * @param WorkflowBulkDeleteRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function checkDuplicate(Request $request)
    {
        $conditions = ['name' => $request->workflow];
        $association = $request->association ?? '';
        $wfDetail = isset($request->detail) ? $request->detail : null;
        switch ($association) {
            case 'resident':
                $conditions['resident_id'] = $request->resident_id ?? $request->resident;
                $conditions['company_id'] = auth()->user()->company->id;
                break;
            case 'balance':
                $conditions['balance_id'] = $request->balance_id;
                break;
            case 'bucket':
                $workflowBucket = WorkflowBucket::where([
                    'balance_id' => $request->balance_id,
                    'bucket_name_current' => $request->bucket_name,
                ])->first();

                if (!$workflowBucket) {
                    return response()->json([
                        'exists' => false,
                        'workflow' => null
                    ]);
                }
                $conditions['bucket_id'] = $workflowBucket->id;
                break;
            case 'facility':
                $conditions['facility_id'] = $request->facility_id;
                break;
            case 'company':
                $conditions['company_id'] = auth()->user()->company->id;
                break;
            case 'payer':
                $conditions['payer_id'] = $request->payer_id;
                break;
            case 'payertype':
                $conditions['payer_type_id'] = $request->payer_type_id;
                break;
            case 'employee':
                $conditions['staff_id'] = $request->staff_id;
                break;
        }
        $existingWorkflow = Workflow::where($conditions)->orderBy('id', 'desc')->get();
        $matchedWorkflow = $existingWorkflow->first(function ($workflow) use ($wfDetail) {
            $dbDescription = trim($workflow->description) ?: null;
            return $this->normalizeHtmlText($dbDescription) === $this->normalizeHtmlText($wfDetail);
        });
        $detailMatched = $matchedWorkflow ? true : false;
        $matchedWorkflow = $matchedWorkflow ?? $existingWorkflow->first();
        if ($matchedWorkflow) {
            return response()->json([
                'exists' => true,
                'detailMatched' => $detailMatched,
                'workflow' => [
                    'id' => $matchedWorkflow->id,
                    'name' => $matchedWorkflow->name,
                    'description' => $matchedWorkflow->description ?? null,
                    'created_at' => $matchedWorkflow->created_at,
                    'user_id' => $matchedWorkflow->user_id ?? null,
                    'status' => $matchedWorkflow->status ?? 'active'
                ]
            ]);
        }
        return response()->json([
            'exists' => false,
            'workflow' => null
        ]);
    }
    /**
     * @param html $request
     * @return Normalized text
     */
    public  function normalizeHtmlText($html) {
        $text = html_entity_decode(strip_tags($html));
        $text = str_replace("\xc2\xa0", '', $text);
        $text = str_replace("\xA0", '', $text);
        $text = preg_replace('/\s+/u', '', $text);
        return trim($text);
    }
}
