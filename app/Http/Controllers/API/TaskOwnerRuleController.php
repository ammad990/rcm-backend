<?php

namespace App\Http\Controllers\API;


use App\Models\TaskOwnerRule;

use Gate;
use Auth;
use App\Http\Controllers\Controller;

use App\ARP\Task\Services\TaskOwnerRuleService;

use App\Http\Requests\Task\Template\TaskOwnerRuleIndexRequest;
use App\Http\Requests\Task\Template\TaskOwnerRuleStoreRequest;
use App\Http\Requests\Task\Template\TaskOwnerRuleUpdateRequest;

use App\Http\Resources\Task\Template\TaskOwnerRule as TaskOwnerRuleResource;
use App\Http\Resources\Task\Template\TaskOwnerRules;

/**
 * Class TaskOwnerRuleController
 *
 *@group Task Owner Rules management
 *
 * @package App\Http\Controllers\API
 */
class TaskOwnerRuleController extends Controller
{
    /**
     * @var TaskOwnerRuleService
     */
    protected $taskOwnerRuleService;

    /**
     * ReportController constructor.
     *
     * @param ReportService $reportService
     */
    public function __construct(TaskOwnerRuleService $taskOwnerRuleService)
    {
        $this->taskOwnerRuleService = $taskOwnerRuleService;
    }

    /**
     * Display a listing of the resource.

     * @urlParam search The data for search by: workflow template name
     * @urlParam report_id The data for filter Owner Rules by report with which they related. Default none.
     * @urlParam active The data for filter Owner Rules by state. Default none. Available values: true, false
     * @urlParam attached_to The data for filter development rules by name of resource with which they related. Available values: Resident, Balance. Default none.
     *
     * @response {
     * "data": [  {
     *  "id": 1,
     *  "name": "BOM for this Resident's Facility",
     *  "current_rule": "BOM for the Resident's facility",
     *  "awaiting_implementation": {
     *      "name": "dfdfgd",
     *      "new_rule": "11IF Facility is in (EDINA) THEN assign to jhoanna@edenseniorhc.com\nIF Facility is in (PARKVIEW) THEN assign to parkview@edenseniorhc.com\nIF Facility is in (OMRO) THEN assign to omro@edenseniorhc.com\nIF Facility is in (OSHKOSH) THEN assign to natalie@edenseniorhc.com\nIF Facility is in (WI RAPIDS) THEN assign to wirapids@edenseniorhc.com\nIF Facility is in (LAKESIDE, APPLETON) THEN assign to rose@edenseniorhc.com\nIF Facility is in (FONDDULAC) THEN assign to cynthia@edenseniorhc.com\nIF Facility is in (Talahi, Maple Manor) THEN assign to erica@edenseniorhc.com\nELSE assign to the Biller for Resident's Facility, or else to the BOM for the Resident's Facility",
     *      "report_id": "5"
     *  },
     * "editor_id": 91,
     * "required": 0,
     * "report": {
     *      "id": 4,
     *      "name": "Optima Therapy",
     *      "site": "OptimaHCS.com"
     * }
     * }]
     * }
     *

     * @return \Illuminate\Http\Response
     */
    public function index(TaskOwnerRuleIndexRequest $request)
    {
        $response = Gate::inspect('viewAny', 'App\TaskOwnerRule');
        if ($response->allowed()) {
            return TaskOwnerRules::collection($this->taskOwnerRuleService->getOwnerRules($request->all()));
        } else {
            return response()->json(['message' => $response->message()], $response->code());
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @response {
     *   "message": "The data successfully saved!",
     *   "task_owner_rule": {
     *      "id": 1,
     *      "name": "BOM for this Resident's Facility",
     *      "current_rule": "BOM for the Resident's facility",
     *      "awaiting_implementation": {
     *          "name": "dfdfgd",
     *          "new_rule": "11IF Facility is in (EDINA) THEN assign to jhoanna@edenseniorhc.com\nIF Facility is in (PARKVIEW) THEN assign to parkview@edenseniorhc.com\nIF Facility is in (OMRO) THEN assign to omro@edenseniorhc.com\nIF Facility is in (OSHKOSH) THEN assign to natalie@edenseniorhc.com\nIF Facility is in (WI RAPIDS) THEN assign to wirapids@edenseniorhc.com\nIF Facility is in (LAKESIDE, APPLETON) THEN assign to rose@edenseniorhc.com\nIF Facility is in (FONDDULAC) THEN assign to cynthia@edenseniorhc.com\nIF Facility is in (Talahi, Maple Manor) THEN assign to erica@edenseniorhc.com\nELSE assign to the Biller for Resident's Facility, or else to the BOM for the Resident's Facility",
     *          "report_id": "5"
     *      },
     *   "editor_id": 91,
     *   "required": 0,
     *   "report": []
     *  }
     * }
     *
     * @param TaskOwnerRuleStoreRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(TaskOwnerRuleStoreRequest $request)
    {
        $response = Gate::inspect('create', 'App\TaskOwnerRule');
        if ($response->allowed()) {
            $taskOwnerRule = $this->taskOwnerRuleService->createOwnerRule($request->all());
            return response()->json([
                'message' => __('success.data_saved'),
                'task_owner_rule' => new TaskOwnerRuleResource($taskOwnerRule)
            ], 200);
        } else {
            return response()->json(['message' => $response->message()], $response->code());
        }
    }

//
//    /**
//     * Display the specified resource.
//     *
//     * @param  \App\TaskOwnerRule  $taskOwnerRule
//     * @return \Illuminate\Http\Response
//     */
//    public function show(TaskOwnerRule $taskOwnerRule)
//    {
//        //
//    }
//

    /**
     *  Update the specified resource in storage.
     *
     * @urlParam name The new name of rule
     * @urlParam new_rule The new rule text
     * @urlParam report_id The id of report which related with the rule
     *
     * @response {
     *   "message": "The data successfully saved!",
     *   "task_owner_rule": {
     *      "id": 1,
     *      "name": "BOM for this Resident's Facility",
     *      "current_rule": "BOM for the Resident's facility",
     *      "awaiting_implementation": {
     *          "name": "dfdfgd",
     *          "new_rule": "11IF Facility is in (EDINA) THEN assign to jhoanna@edenseniorhc.com\nIF Facility is in (PARKVIEW) THEN assign to parkview@edenseniorhc.com\nIF Facility is in (OMRO) THEN assign to omro@edenseniorhc.com\nIF Facility is in (OSHKOSH) THEN assign to natalie@edenseniorhc.com\nIF Facility is in (WI RAPIDS) THEN assign to wirapids@edenseniorhc.com\nIF Facility is in (LAKESIDE, APPLETON) THEN assign to rose@edenseniorhc.com\nIF Facility is in (FONDDULAC) THEN assign to cynthia@edenseniorhc.com\nIF Facility is in (Talahi, Maple Manor) THEN assign to erica@edenseniorhc.com\nELSE assign to the Biller for Resident's Facility, or else to the BOM for the Resident's Facility",
     *          "report_id": "5"
     *      },
     *   "editor_id": 91,
     *   "required": 0,
     *   "report": []
     *  }
     * }
     *
     * @param TaskOwnerRuleUpdateRequest $request
     * @param TaskOwnerRule $taskOwnerRule
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(TaskOwnerRuleUpdateRequest $request, TaskOwnerRule $taskOwnerRule)
    {
        $response = Gate::inspect('update', $taskOwnerRule);
        if ($response->allowed()) {
            $taskOwnerRule = $this->taskOwnerRuleService->updateOwnerRule($taskOwnerRule, $request->all());
            return response()->json([
                'message' => __('success.data_saved'),
                'task_owner_rule' => new TaskOwnerRuleResource($taskOwnerRule)
            ], 200);
        } else {
            return response()->json(['message' => $response->message()], $response->code());
        }
    }
//
//    /**
//     * Remove the specified resource from storage.
//     *
//     * @param  \App\TaskOwnerRule  $taskOwnerRule
//     * @return \Illuminate\Http\Response
//     */
//    public function destroy(TaskOwnerRule $taskOwnerRule)
//    {
//        //
//    }
}
