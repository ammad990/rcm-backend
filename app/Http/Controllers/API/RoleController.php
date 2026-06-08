<?php

namespace App\Http\Controllers\API;

use Gate;

use App\Http\Controllers\Controller;
use App\ARP\Role\Services\RoleService;
use App\Http\Resources\Role\RolePositions as RolePositionsResource;


/**
 * Class RoleController
 *
 * @group Role management
 *
 * @package App\Http\Controllers\API
 */
class RoleController extends Controller
{
    /**
     * @var RoleService
     */
    private $roleService;

    /**
     * RoleController constructor.
     * @param RoleService $roleService
     */
    public function __construct(RoleService $roleService)
    {
        $this->roleService = $roleService;
    }

    /**
     * Display a listing of the roles with positions for company.
     *
     * @response {
     * "data": [{
     *   "id": 1,
     *   "name": "admin",
     *   "positions": [{
     *       "id": 1,
     *       "name": "BOM",
     *       "one_per_facility": 1,
     *       "required_per_facility": 1,
     *       "popover": "<p><b> BOM(Business Office Manager)</b></p>\n                          <ul class=\"d-flex flex-column\">\n                              <li>Can access the selected Facility.</li>\n                              <li>There can only be <b>one BOM per Facility</b></li>\n                              <li>If the Facility you want to assign is grayed out, then first un-assign the existing BOM from this Facility. Then this Facility will be available to re-assign.</li>\n                              <li>They will be assigned Tasks in Workflows if the Owner rule is: 'BOM for the Resident's Facility'</li>\n                          </ul>\n            "
     *      },{
     *       "id": 6,
     *       "name": "Collector",
     *       "one_per_facility": 0,
     *       "required_per_facility": 1,
     *       "popover": "<p><b>Collector</b></p>\n                          <ul class=\"d-flex flex-column\">\n                              <li>Can access the selected Facilities.</li>\n                              <li>There can be <b>multiple Collector's per Facility</b>.</li>\n                              <li>They will be assigned Tasks in a Workflow if the Owner Rule is: 'Collector for the Resident's Facility'</li>\n                          </ul>\n            "
     *      }]
     *  },
     * {
     *    "id": 2,
     *    "name": "staff",
     *    "positions": [{
     *       "id": 15,
     *       "name": "MCR Biller",
     *       "one_per_facility": 0,
     *       "required_per_facility": 1,
     *       "popover": "<p><b>MCR Biller</b></p>\n                          <ul class=\"d-flex flex-column\">\n                              <li>Can access the selected Facilities.</li>\n                              <li>There can be <b>multiple MCR Biller's per Facility</b>.</li>\n                              <li>They will be assigned Tasks in a Workflow if the Owner Rule is: 'MCR Biller for the Resident's Facility'</li>\n                          </ul>\n            "
     *       }]
     * }]
     * }
     */
    public function index()
    {
        $response = Gate::inspect('viewAny', 'App\Role');
        if ($response->allowed()) {
            return RolePositionsResource::collection($this->roleService->getRolesWithPositions());
        } else {
            return response()->json(['message' => $response->message()], $response->code());
        }
    }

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
//     * @param  \App\Role  $role
//     * @return \Illuminate\Http\Response
//     */
//    public function show(Role $role)
//    {
//        //
//    }
//
//    /**
//     * Update the specified resource in storage.
//     *
//     * @param  \Illuminate\Http\Request  $request
//     * @param  \App\Role  $role
//     * @return \Illuminate\Http\Response
//     */
//    public function update(Request $request, Role $role)
//    {
//        //
//    }
//
//    /**
//     * Remove the specified resource from storage.
//     *
//     * @param  \App\Role  $role
//     * @return \Illuminate\Http\Response
//     */
//    public function destroy(Role $role)
//    {
//        //
//    }
}
