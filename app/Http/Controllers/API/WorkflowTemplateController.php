<?php

namespace App\Http\Controllers\API;

use App\Models\WorkflowTemplate;
use App\Models\TestWorkflowFiles;
use Illuminate\Support\Facades\Gate;
use App\Http\Controllers\Controller;
use Auth;
use App\ARP\Workflow\Services\WorkflowTemplateService;
use Illuminate\Http\Request;
use App\Http\Requests\Workflow\Template\DevelopmentRulesIndexRequest;
use App\Http\Requests\Workflow\Template\WorkflowTemplatesIndexRequest;
use App\Http\Requests\Workflow\Template\WorkflowTemplatesUpdateRequest;
use App\Http\Requests\Workflow\Template\WorkflowTemplateUpdateRequest;
use App\Http\Requests\Workflow\Template\WorkflowTemplateCreateRequest;
use App\Http\Requests\Workflow\Template\WorkflowTemplateUpdateRulesRequest;

use App\Http\Resources\Workflow\Template\WorkflowTemplates as WorkflowTemplatesResource;
use App\Http\Resources\Workflow\Template\WorkflowTemplate as WorkflowTemplateResource;
use App\Http\Resources\Workflow\Template\DevelopmentRules as DevelopmentRulesResource;
use App\Http\Requests\Workflow\Template\WorkflowTemplateReports;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Response;

/**
 * Class WorkflowTemplateController
 *
 * @group Workflow Templates management
 *
 * @package App\Http\Controllers\API
 */
class WorkflowTemplateController extends Controller
{
    protected $workflowTemplateService;


    /**
     * WorkflowTemplateController constructor.
     * @param WorkflowTemplateService $workflowTemplateService
     */
    public function __construct(WorkflowTemplateService $workflowTemplateService)
    {
        $this->workflowTemplateService = $workflowTemplateService;
    }

    /**
     * Display a listing of the resource.
     *
     * @urlParam search The data for search by: workflow template name
     * @urlParam attached_to The data for filter workflow templates by name of resource with which they related. Available values: Resident, Balance. Default none.
     * @urlParam report_id The data for filter workflow templates by report with which they related. Default none.
     * @urlParam creator_id The data for filter workflow templates by creator with which they related. Default none.
     *
     * @response {
     * "data": [ {
     *      "id": 27,
     *      "code": 1,
     *      "name": "Admissions",
     *      "attached_to": "Resident",
     *      "creator_id": 91,
     *      "editor_id": null,
     *      "color": "#993388",
     *      "order": 1,
     *      "required": 0,
     *      "current_trigger": "\r\n                    IF<br>\r\n                    Resident appears in the \"Action Summary\" report AND<br>\r\n                    action code \"AA\" or \"RA\" or \"TI\"<br>\r\n                    <br>\r\n                    THEN trigger this Workflow<br>\r\n                    <br>\r\n                    Developer note:<br>\r\n                    - the Action Summary report is imported once per day, with records created the previous day<br>\r\n                    - no exception handling needed\r\n                ",
     *      "awaiting_implementation": {
     *          "report_id": "5",
     *          "new_trigger": "new rule",
     *          "development_rule_ids": [
     *              "7"
     *          ]
     *      },
     *      "development_rule_ids": "[]",
     *      "report": {
     *          "id": 6,
     *          "name": "Enterprise Action Summary",
     *          "site": ""
     *      },
     * "tasks_template": [{
     *      "id": 187,
     *      "name": "Signed Admission Agreement/Contract uploaded into EMR. Completed Admission Checklist signed off on and in EMR",
     *      "description": "",
     *      "order": 1,
     *      "due_date": 3,
     *      "editor_id": null,
     *      "owner_rule": {
     *           "id": 1,
     *           "name": "BOM for this Resident's Facility",
     *           "editor_id": null
     *      }
     *  },{
     *      "id": 197,
     *      "name": "Resident added to Managed Care or Pending tracker if applicable",
     *      "description": "",
     *      "order": 10,
     *      "due_date": 3,
     *      "editor_id": null,
     *      "owner_rule": {
     *           "id": 1,
     *           "name": "BOM for this Resident's Facility",
     *           "editor_id": null
     *      }
     * }]
     *}]
     *}
     *
     * @param WorkflowTemplatesIndexRequest $request
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function index(WorkflowTemplatesIndexRequest $request)
    {
        $response = Gate::inspect('viewAny', 'App\Models\WorkflowTemplate');
        if ($response->denied()) {
            return response()->json(['message' => $response->message()], $response->code());
        }

        try {
            $workflowTemplate = $this->workflowTemplateService->getWorkflowTemplates($request->all());
            return WorkflowTemplatesResource::collection($workflowTemplate);
        } catch (\Exception $exception) {
            Log::error($exception->getMessage());
            return response()->json(['message' => 'Server Error'], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     * @bodyParam name string required The name of new Workflow Template
     * @bodyParam attached_to required The name of resource with which the Workflow Template related. Available values: Resident, Balance. Default none.
     * @bodyParam color string required The color of new Workflow Template
     * @bodyParam creator_id string required The creator_id of new Workflow Template
     * @bodyParam task_templates array The array of data (name, ? description, due_date, owner_rule_id) new Task Templates which will be related with Workflow Template. Example: &task_templates[0][name]=New Task1 Name&task_templates[0][due_date]=3&task_templates[0][description]=some text&task_templates[0][owner_rule_id]=2&task_templates[1][name]=New Task2 Name&task_templates[1][due_date]=4&task_templates[1][owner_rule_id]=1
     *
     * @response {
     *  "message": "The Workflow Template successfully created!",
     *  "workflow_template": {
     *  "id": 632,
     *  "code": 39,
     *  "name": "fgnjhbgf1393",
     *  "attached_to": "Resident",
     *  "creator_id": 91,
     *  "editor_id": 91,
     *  "color": "#bd9916b8",
     *  "order": 15,
     *  "required": 0,
     *  "current_trigger": null,
     *   "awaiting_implementation": {
     *      "report_id": "5",
     *      "new_trigger": "new rule",
     *      "development_rule_ids": [
     *          "7"
     *      ]
     *   },
     *  "development_rule_ids": null,
     *  "state": 1,
     *  "report": [],
     *  "tasks_template": [{
     *       "id": 4211,
     *       "name": "lkjkljiuioui",
     *       "description": null,
     *       "order": 1,
     *       "due_date": 4,
     *       "editor_id": 91,
     *       "owner_rule": {
     *           "id": 1,
     *           "name": "BOM for this Resident's Facility",
     *           "editor_id": 91
     *       }
     * },
     * {
     *     "id": 4212,
     *     "name": "lkjkljiuioui4",
     *     "description": "dsf",
     *     "order": 2,
     *     "due_date": 3,
     *     "editor_id": 91,
     *     "owner_rule": {
     *         "id": 7,
     *         "name": "Christine Solis",
     *         "editor_id": 91
     *     }
     *  }]
     *  }
     * }
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(WorkflowTemplateCreateRequest $request)
    {
        $response = Gate::inspect('create', 'App\WorkflowTemplate');
        if ($response->allowed()) {
            $workflowTemplate = $this->workflowTemplateService->createWorkflowTemplate($request->all());
            $user = auth()->user();
            Log::info("Workflow Templates - New workflow - Created '{$workflowTemplate->name}' attached to : {$workflowTemplate->attached_to} at {$user->company->name} ({$user->company->external_id}) by {$user->email}");
            return response()->json([
                    'message' => __('success.data_created', ['name' => 'Workflow Template']),
                    'workflow_template' => new WorkflowTemplateResource($workflowTemplate)
                ]
                , 200);
        } else {
            Log::warning("Workflow Templates -  New workflow - Permission denied".$response->message());
            return response()->json(['message' => $response->message()], $response->code());
        }
    }

//    /**
//     * Display the specified resource.
//     *
//     * @param  \App\WorkflowTemplate  $workflowTemplate
//     * @return \Illuminate\Http\Response
//     */
//    public function show(WorkflowTemplate $workflowTemplate)
//    {
//        //
//    }
//

    /**
     * Update the Workflow Template with related Task Templates.
     *
     * @urlParam name string required The name of Workflow Template
     * @urlParam attached_to required The name of resource with which the Workflow Template related. Available values: Resident, Balance. Default none.
     * @urlParam color string required The color of Workflow Template
     * @urlParam creator_id string required The creator_id of Workflow Template
     * @urlParam task_templates array The array of data (? id, name, ? description, due_date, owner_rule_id) Task Templates related with Workflow Template. Example: &task_templates[0][name]=Exist Task1 Name&task_templates[0][due_date]=3&task_templates[0][description]=some text&task_templates[0][owner_rule_id]=2&task_templates[0][id]=187&task_templates[1][name]=New Task2 Name&task_templates[1][due_date]=4&task_templates[1][owner_rule_id]=1
     * @urlParam state boolean If state is true - the template is activate for automatic triggering on imports.
     *
     * @response {
     * "message": "The Workflow Template successfully updated!",
     * "workflow_template": {
     *      "id": 27,
     *      "code": 1,
     *      "name": "fgnjhbgf13",
     *      "attached_to": "Resident",
     *      "creator_id": 139,
     *      "editor_id": 91,
     *      "color": "#239933887",
     *      "order": 1,
     *      "required": 0,
     *      "current_trigger": "\r\n                    IF<br>\r\n                    Resident appears in the \"Action Summary\" report AND<br>\r\n                    action code \"AA\" or \"RA\" or \"TI\"<br>\r\n                    <br>\r\n                    THEN trigger this Workflow<br>\r\n                    <br>\r\n                    Developer note:<br>\r\n                    - the Action Summary report is imported once per day, with records created the previous day<br>\r\n                    - no exception handling needed\r\n                ",
     *      "awaiting_implementation": {
     *          "report_id": "5",
     *          "new_trigger": "new rule",
     *          "development_rule_ids": [
     *              "7"
     *          ]
     *      },
     *      "development_rule_ids": [],
     *      "state": 1,
     *      "report": {
     *         "id": 6,
     *         "name": "Enterprise Action Summary",
     *         "site": ""
     *      },
     *      "tasks_template": [{
     *          "id": 4196,
     *          "name": "Task name",
     *          "description": null,
     *          "order": 1,
     *          "due_date": 1,
     *          "editor_id": 91,
     *           "owner_rule": {
     *                "id": 1,
     *                "name": "BOM for this Resident's Facility",
     *                "editor_id": 91
     *           }
     *      }]
     * }
     * }
     * @param WorkflowTemplateUpdateRequest $request
     * @param WorkflowTemplate $workflowTemplate
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(WorkflowTemplateUpdateRequest $request, WorkflowTemplate $workflowTemplate)
    {
        $response = Gate::inspect('update', $workflowTemplate);
        $user = auth()->user();
        if ($response->allowed()) {
            $workflowTemplate = $this->workflowTemplateService->updateWorkflowTemplate($workflowTemplate,
                $request->all());
            Log::info("Workflow Templates - Update - {$workflowTemplate->name} has been updated by {$user->email}");
            return response()->json([
                    'message' => __('success.data_updated', ['name' => 'Workflow Template']),
                    'workflow_template' => new WorkflowTemplateResource($workflowTemplate)
                ]
                , 200);
        } else {
            Log::warning("Workflow Templates -  New workflow - Permission denied".$response->message());
            return response()->json(['message' => $response->message()], $response->code());
        }
    }

    /**
     * Update rules of the Workflow Template.
     *
     * @urlParam new_trigger string required The new Workflow Template business rules
     * @urlParam development_rule_ids array The list development rules for the Workflow Template
     * @urlParam report_id string The id of report, related with Workflow Template
     *
     * @response {
     * "message": "The data successfully saved!",
     * "workflow_template": {
     *      "id": 27,
     *      "code": 1,
     *      "name": "Admission",
     *      "attached_to": "Resident",
     *      "creator_id": 139,
     *      "editor_id": 91,
     *      "color": "#239933887",
     *      "order": 1,
     *      "required": 0,
     *      "current_trigger": "\r\n                    IF<br>\r\n                    Resident appears in the \"Action Summary\" report AND<br>\r\n                    action code \"AA\" or \"RA\" or \"TI\"<br>\r\n                    <br>\r\n                    THEN trigger this Workflow<br>\r\n                    <br>\r\n                    Developer note:<br>\r\n                    - the Action Summary report is imported once per day, with records created the previous day<br>\r\n                    - no exception handling needed\r\n                ",
     *      "awaiting_implementation": {
     *          "report_id": "5",
     *          "new_trigger": "new rule",
     *          "development_rule_ids": [
     *              "7"
     *          ]
     *      },
     *      "development_rule_ids": [],
     *      "report": {
     *         "id": 6,
     *         "name": "Enterprise Action Summary",
     *         "site": ""
     *      },
     *      "tasks_template": [{
     *          "id": 4196,
     *          "name": "Task name",
     *          "description": null,
     *          "order": 1,
     *          "due_date": 1,
     *          "editor_id": 91,
     *          "owner_rule": {
     *              "id": 1,
     *              "name": "BOM for this Resident's Facility",
     *              "editor_id": 91
     *          }
     *    }]
     * }
     * }
     * @param \Illuminate\Http\Request $request
     * @param \App\WorkflowTemplate $workflowTemplate
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateWorkflowTemplateRules(WorkflowTemplateUpdateRulesRequest $request, WorkflowTemplate $workflowTemplate)
    {
        $response = Gate::inspect('update', $workflowTemplate);
        if ($response->allowed()) {

            if (!$request->has('new_trigger')) {
                $workflowTemplate = $this->workflowTemplateService->updateReportForWorkflowTemplateRules($workflowTemplate, $request->all());
            } else {
                $workflowTemplate = $this->workflowTemplateService->updateWorkflowTemplateRules($workflowTemplate, $request->all());
            }

            $user = auth()->user();

            if (!$workflowTemplate->business_rules && $workflowTemplate->awaiting_implementation) {
                Log::info("Workflow Templates - Automatic Trigger Rule - Automatic workflow is awaiting implementation at {$user->company->name} ({$user->company->external_id}) by {$user->email}", ['awaiting_implementation' => $workflowTemplate->awaiting_implementation]);
            } else {
                Log::info("Workflow Templates - Updated workflow template trigger rule at {$user->company->name} ({$user->company->external_id}) by {$user->email}");
            }


            return response()->json([
                    'message' => __('success.data_saved', ['name' => 'Workflow Template']),
                    'workflow_template' => new WorkflowTemplateResource($workflowTemplate)
                ]
                , 200);
        } else {
            return response()->json(['message' => $response->message()], $response->code());
        }
    }

//
//    /**
//     * Remove the specified resource from storage.
//     *
//     * @param  \App\WorkflowTemplate  $workflowTemplate
//     * @return \Illuminate\Http\Response
//     */
//    public function destroy(WorkflowTemplate $workflowTemplate)
//    {
//        //
//    }

    /**
     * Update Workflow Templates (reorder, delete).
     *
     * @bodyParam ids required The array ids of active Workflow template, which need reorder and save.
     *
     * @response {
     * "message": "The Workflow Templates successfully updated!",
     * "workflow_templates": [ {
     *      "id": 27,
     *      "code": 1,
     *      "name": "Admissions",
     *      "attached_to": "Resident",
     *      "creator_id": 91,
     *      "editor_id": null,
     *      "color": "#993388",
     *      "order": 1,
     *      "required": 0,
     *      "current_trigger": "\r\n                    IF<br>\r\n                    Resident appears in the \"Action Summary\" report AND<br>\r\n                    action code \"AA\" or \"RA\" or \"TI\"<br>\r\n                    <br>\r\n                    THEN trigger this Workflow<br>\r\n                    <br>\r\n                    Developer note:<br>\r\n                    - the Action Summary report is imported once per day, with records created the previous day<br>\r\n                    - no exception handling needed\r\n                ",
     *      "new_trigger": null,
     *      "development_rule_ids": "[]",
     *      "state": 1,
     *      "report": {
     *          "id": 6,
     *          "name": "Enterprise Action Summary",
     *          "site": ""
     *      },
     * "tasks_template": [{
     *      "id": 187,
     *      "name": "Signed Admission Agreement/Contract uploaded into EMR. Completed Admission Checklist signed off on and in EMR",
     *      "description": "",
     *      "order": 1,
     *      "due_date": 3,
     *      "editor_id": null,
     *      "owner_rule": {
     *           "id": 1,
     *           "name": "BOM for this Resident's Facility",
     *           "editor_id": null
     *      }
     *     },
     *     {
     *      "id": 197,
     *      "name": "Resident added to Managed Care or Pending tracker if applicable",
     *      "description": "",
     *      "order": 10,
     *      "due_date": 3,
     *      "editor_id": null,
     *      "owner_rule": {
     *           "id": 1,
     *           "name": "BOM for this Resident's Facility",
     *           "editor_id": null
     *      }
     *     }]
     *  }]
     *}
     *
     * @param WorkflowTemplatesUpdateRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateWorkflowTemplates(WorkflowTemplatesUpdateRequest $request)
    {
        $this->workflowTemplateService->updateWorkflowTemplates($request->all());
        $workflowTemplate = $this->workflowTemplateService->getWorkflowTemplates([]);
        return response()->json([
                'message' => __('success.data_updated', ['name' => 'Workflow Templates']),
                'workflow_templates' => WorkflowTemplatesResource::collection($workflowTemplate)]
            , 200);
    }

    /**
     * Display the name of resources which can be attached with Workflow Templates.
     *
     * @response [
     *   "Resident",
     *   "Balance"
     * ]
     *
     * @return array|\Illuminate\Http\JsonResponse
     */
    public function attachedToIndex()
    {
        $response = Gate::inspect('viewAny', 'App\Models\WorkflowTemplate');
        if ($response->allowed()) {
            return $this->workflowTemplateService->getListAttachedTo();
        } else {
            return response()->json(['message' => $response->message()], $response->code());
        }
    }

    /**
     * Display the list of Workflow Templates development rules.
     *
     * @urlParam attached_to The data for filter development rules by name of resource with which they related. Available values: Resident, Balance. Default none.
     *
     * @response {
     * "data": [{
     *      "id": 6,
     *      "name": "The Resident does not have this workflow active already",
     *      "attached_to": "Resident"
     * },
     * {
     *      "id": 10,
     *      "name": "The Balance does not already have any workflow non-archived",
     *      "attached_to": "Balance"
     * }]
     * }
     *
     * @return \Illuminate\Http\JsonResponse|void
     */
    public function developmentRulesIndex(DevelopmentRulesIndexRequest $request)
    {
        $response = Gate::inspect('viewAny', 'App\Models\WorkflowTemplate');
        if ($response->allowed()) {
            $devRules = $this->workflowTemplateService->getListDevelopmentRules($request->all());
            // Sort the development rules for balance and bucket
            // "The Balance/Bucket does not have this workflow active or inactive for the same workflow detail"
            // to show before "The Balance/Bucket does not already have any workflow non-archived"
            $devRulesOrdered = $devRules->sortBy(function($item) {
                $code = $item['code'];
                switch ($item['code']) {
                    case 11:
                        $code = 8.5;
                        break;
                    case 10:
                        $code = 4.5;
                        break;
                    default:
                        $code = $item['code'];
                        break;
                }
                return $code;
            })->values();
            return DevelopmentRulesResource::collection($devRulesOrdered);
        } else {
            return response()->json(['message' => $response->message()], $response->code());
        }
    }

    /**
     * Display the name of reports which can be attached with Workflow Templates.
     *
     * @response [
     *   "Resident",
     *   "Balance"
     * ]
     *
     * @return array|\Illuminate\Http\JsonResponse
     */
    public function workflowReports(WorkflowTemplateReports $request)
    {
        $response = Gate::inspect('viewAny', 'App\Models\WorkflowTemplate');
        if ($response->allowed()) {
            $reports = $this->workflowTemplateService->getWorkflowReports($request->all());
            return response()->json($reports);
        } else {
            return response()->json(['message' => $response->message()], $response->code());
        }
    }

    public function workflowAttachments()
    {
        $response = Gate::inspect('viewAny', 'App\Models\WorkflowTemplate');
        if ($response->allowed()) {
            $attachments = $this->workflowTemplateService->getWorkflowAttachments();
            return response()->json($attachments);
        } else {
            return response()->json(['message' => $response->message()], $response->code());
        }
    }

    public function workflowTypes()
    {
        $response = Gate::inspect('viewAny', 'App\Models\WorkflowTemplate');
        if ($response->allowed()) {
            $attachments = $this->workflowTemplateService->getWorkflowTypes();
            return response()->json($attachments);
        } else {
            return response()->json(['message' => $response->message()], $response->code());
        }
    }

    public function workflowSettings(WorkflowTemplateReports $request)
    {
        $response = Gate::inspect('viewAny', 'App\Models\WorkflowTemplate');
        if ($response->allowed()) {
            $settings = $this->workflowTemplateService->saveWorkflowSettings($request->all());
            $user = auth()->user();
            Log::info("Workflow Template - Workflow builder (new style) - Create new workflow template at {$user->company->name} ({$user->company->external_id}) by {$user->email} associate with {$settings->attached_to} and the type is : {$settings->workflow_type}", ['workflow_template' => $settings]);
            return response()->json($settings);
        } else {
            return response()->json(['message' => $response->message()], $response->code());
        }
    }

    /**
     * Update the state of a workflow template
     * @param Request $request
     */
    public function updateState(Request $request)
    {
        $response = Gate::inspect('viewAny', 'App\Models\WorkflowTemplate');
        if ($response->allowed()) {
            $validatedData = $request->validate([
                'id' => 'required|integer',
                'state' => 'required|integer',
            ]);
            $result = $this->workflowTemplateService->updateWorkflowState($validatedData);
            if (!$result) {
                return response()->json(['message' => 'Unable to update state.'], 500);
            }
            return response()->json([
                    'message' => __('success.data_updated', ['name' => 'Workflow Templates']),
                ]
                , 200);
        } else {
            return response()->json(['message' => $response->message()], $response->code());
        }
    }

    /**
     * Clone the workflow template
     * @param int $workflowTemplateId
     * @return \Illuminate\Http\JsonResponse
     */
    public function templateClone(int $workflowTemplateId)
    {
        $response = Gate::inspect('viewAny', 'App\Models\WorkflowTemplate');
        if (!$response->allowed()) {
            return response()->json(['message' => $response->message()], $response->code());
        }
        if (!$workflowTemplateId) {
            return response()->json(['message' => 'Workflow Template ID is required.'], Response::HTTP_BAD_REQUEST);
        }
        $workflowTemplate = $this->workflowTemplateService->cloneWorkflowTemplate($workflowTemplateId);
        if (!$workflowTemplate) {
            return response()->json(['message' => 'Unable to clone Workflow Template.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
        return response()->json([
            'message' => __('success.data_updated', ['name' => 'Workflow Template']),
            'workflow_template' => new WorkflowTemplateResource($workflowTemplate)
        ], Response::HTTP_OK);
    }

    /**
     * Save the workflow Builder Rules
     * @param int $workflowTemplateId
     * @return \Illuminate\Http\JsonResponse
     */
    public function workflowBuilderRules(int $workflowTemplateId, Request $request)
    {
        $response = Gate::inspect('viewAny', 'App\Models\WorkflowTemplate');
        if (!$response->allowed()) {
            return response()->json(['message' => $response->message()], $response->code());
        }
        if (!$workflowTemplateId) {
            return response()->json(['message' => 'Workflow Template ID is required.'], Response::HTTP_BAD_REQUEST);
        }
        $workflowTemplate = $this->workflowTemplateService->updateWorkflowBuilderRules($workflowTemplateId, $request->all());
        if (!$workflowTemplate) {
            return response()->json(['message' => 'Unable to update Workflow Rules.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
        $user = auth()->user();
        Log::info("Workflow Templates - Workflow builder (new style) - Workflow rules updated successfully at {$user->company->name} ({$user->company->external_id}) by {$user->email}", ['workflow_template' => $workflowTemplate]);

        return response()->json([
            'message' => __('success.data_updated', ['name' => 'Workflow Setting']),
            'workflow_template' => new WorkflowTemplateResource($workflowTemplate)
        ], Response::HTTP_OK);
    }

    public function testWorkflowReports($request)
    {
        $user = Auth::user();
        $reports = TestWorkflowFiles::select('id', 'file_name', 'report_id')->where('user_id', $user->id)
            ->where('company_id', $user->company_id)
            ->where('report_id', $request)
            ->whereNull('deleted_at')
            ->get();
        return response()->json($reports, Response::HTTP_OK);

    }

    /**
     * Test and fetch workflow builder rules based on the provided ReportId, and Rules.
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function testWorkflowRules(Request $request)
    {
        $validated = $request->validate([
            'report_id' => 'required|integer',
            'template_id' => 'required|integer',
            'rules' => 'required|array',
        ]);
        $workflowService = APP('App\ARP\Workflow\Services\WorkflowBuilderService');
        $data['data'] = $workflowService->executeWorkflowTest($request);
        return response()->json($data, Response::HTTP_OK);
    }

    /*
     * @param workflowTemplateId $request
     * @return \Illuminate\Http\JsonResponse
     * @throws \Exception
    */
    public function destroy($request)
    {
        $template = WorkflowTemplate::findOrFail($request);
        $response = Gate::inspect('delete', $template);
        if (!$response->allowed()) {
            return response()->json(['message' => $response->message()], $response->code());
        }
        $deleted = $this->workflowTemplateService->deleteWorkflowTemplate($request);
        if (!$deleted) {
            return response()->json([
                'message' => "Error deleting the workflow template."
            ], 400);
        }
        return response()->json(['message' => __('success.data_deleted', ['name' => 'Workflow'])], 200);
    }
}
