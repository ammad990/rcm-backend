<?php

namespace App\Http\Controllers\API;

use App\Models\User;

use Auth;
use Gate;
use App\Http\Controllers\Controller;

use App\ARP\User\Repositories\UserRepository;
use App\ARP\User\Services\UserService;
use App\ARP\User\Services\UserRoleService;
use App\ARP\User\Services\UserPermissionService;
use App\ARP\Facility\Services\FacilityUserService;
use App\Http\Requests\User\StaffUserUpdateRequest;
use App\Http\Requests\User\UserStoreRequest;
use App\Http\Requests\User\UserIndexRequest;
use App\Http\Requests\User\UserUpdateRequest;
use App\Http\Requests\User\UserSoftDeleteRequest;
use App\Http\Requests\User\UserForceDeleteRequest;
use App\Http\Requests\User\UserUpdateStatisticsSubscription;

use App\Http\Resources\User\User as UserResource;
use App\Http\Resources\User\Users as UsersResource;
use App\Http\Resources\User\UserMainTasksAdmin as UserMainTasksAdminResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

/**
 * Class UserController
 *
 * @group User management
 *
 * @package App\Http\Controllers\API
 */
class UserController extends Controller
{
    /**
     * @var UserRepository
     */
    private $userRepository;

    /**
     * @var UserRoleService
     */
    private $userRoleService;

    /**
     * @var UserService
     */
    private $userService;

    /**
     * @var FacilityUserService
     */
    private $facilityUserService;

    /**
    * @var UserPermissionsService
    */
    private $userPermissionService;
    /**
     * UserController constructor.
     *
     * @param UserRepository $userRepository
     * @param UserRoleService $userRoleService
     * @param UserService $userService
     */
    public function __construct(UserRepository      $userRepository,
                                UserRoleService     $userRoleService,
                                UserService         $userService,
                                UserPermissionService  $userPermissionService,
                                FacilityUserService $facilityUserService)
    {
        $this->userRepository = $userRepository;
        $this->userRoleService = $userRoleService;
        $this->userService = $userService;
        $this->facilityUserService = $facilityUserService;
        $this->userPermissionService = $userPermissionService;
    }

    /**
     * Display a listing of the resources.
     *
     * @urlParam facility_id The facility id for filter users by facility
     * @urlParam with_deleted The boolean value. If true - get the users list with deleted users, default false
     * @urlParam workflow_templates_editor The boolean value. If exists - get the users which can edit Templates, default without this filter
     * @urlParam all The boolean value, if true - get all company users
     *
     * @response {
     * "data": [{
     *  "id": 130,
     *  "first_name": "Addison",
     *  "last_name": "Julian",
     *  "main_tasks_admin": true,
     *  "workflow_templates_creator": true,
     *  "workflow_templates_editor": true,
     *  "deleted_at": null,
     *  "email_notifications": 1,
     *  "email": "test@email.com",
     *  "phone": "1234567890",
     *  "roles": [{ "id": 1, "name": "admin"}]
     * },{
     *  "id": 131,
     *  "first_name": "Addison",
     *  "last_name": "Julian",
     *  "email": "test1@email.com",
     *  "phone": "1234567891",
     *  "roles": [{ "id": 2, "name": "staff"}]
     * }],
     * "company": {
     *      "external_id": 12345,
     *      "name": "Demo Nursing Home",
     *      "website": null
     *   },
     *   "child_users_companies": [{
     *       "external_id": 8,
     *       "name": "Oasis",
     *       "website": null
     *   },
     *   {
     *      "external_id": 1,
     *      "name": "Eden Senior Care",
     *       "website": null
     *   }],
     *   "parent_users_companies": [{
     *      "external_id": 12345,
     *      "name": "Demo Nursing Home",
     *      "website": null
     *   }],
     *  "parent_emails": []
     *}
     *
     * @return \Illuminate\Contracts\Routing\ResponseFactory|\Illuminate\Http\Resources\Json\AnonymousResourceCollection|\Illuminate\Http\Response
     */
    public function index(UserIndexRequest $request)
    {
        $users = $this->userService->getUsers($request->all());
        return UsersResource::collection($users);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @bodyParam first_name string required The first name of the user
     * @bodyParam last_name string required The last name of the user
     * @bodyParam email string required The email of the user
     * @bodyParam phone string required The phone of the user
     * @bodyParam password string required The password of the user
     * @bodyParam password_confirmation string required The password confirmation of the user
     * @bodyParam email_notifications required The boolean value. If 'true', tasks email notifications will be turned on. Default value 'false'
     * @bodyParam role_id string required The role id
     * @bodyParam positions array The positions with facilities id, example: [['position_id' => 3, facilities => [5,1]]]
     * @bodyParam create_user_relations_confirmed boolean The confirmation creation the child or/and parent user
     *
     * @response {
     * "data": {
     *  "id": 130,
     *  "first_name": "Addison",
     *  "last_name": "Julian",
     *  "main_tasks_admin": false,
     *  "workflow_templates_creator": false,
     *  "workflow_templates_editor": false,
     *  "deleted_at": null,
     *  "email_notifications": 0,
     *  "email": "test@email.com",
     *  "phone": "1234567890",
     *  "roles": [{ "id": 2, "name": "staff"}],
     *  "positions": [{
     *      "position_id": 3,
     *      "position_name": "Biller",
     *      "facility_id": 5,
     *      "facility": {
     *           "id": 5,
     *          "name": "Edenbrook of Appleton"
     *      }
     * },
     *  {
     *      "position_id": 3,
     *      "position_name": "Biller",
     *      "facility_id": 1,
     *      "facility": {
     *          "id": 1,
     *          "name": "Edenbrook of Appleton"
     *      }
     * }],
     * "company": {
     *      "external_id": 12345,
     *      "name": "Demo Nursing Home",
     *      "website": null
     *   },
     *   "child_users_companies": [{
     *       "external_id": 8,
     *       "name": "Oasis",
     *       "website": null
     *   },
     *   {
     *      "external_id": 1,
     *      "name": "Eden Senior Care",
     *       "website": null
     *   }],
     *   "parent_users_companies": [{
     *      "external_id": 12345,
     *      "name": "Demo Nursing Home",
     *      "website": null
     *   }],
     *  "parent_emails": []
     * }
     *}
     *
     * @param UserStoreRequest $request
     * @return UserResource
     */
    public function store(UserStoreRequest $request): UserResource
    {
        $user = $this->userService->createUser($request);
        return new UserResource($user);
    }

    /**
     * Display the specified resource.
     *
     * @urlParam id required The ID of the user
     *
     * @response {
     * "data": {
     *  "id": 130,
     *  "first_name": "Addison",
     *  "last_name": "Julian",
     *  "main_tasks_admin": false,
     *  "workflow_templates_creator": false,
     *  "workflow_templates_editor": false,
     *  "deleted_at": null,
     *  "email_notifications": 1,
     *  "email": "test@email.com",
     *  "phone": "1234567890",
     *  "roles": [{ "id": 2, "name": "staff"}],
     *  "positions": [{
     *      "role_id": 2,
     *      "position_id": 3,
     *      "position_name": "Biller",
     *      "facility_id": 5,
     *      "facility": {
     *           "id": 5,
     *          "name": "Edenbrook of Appleton"
     *      }
     * },
     *  {
     *      "role_id": 2,
     *      "position_id": 3,
     *      "position_name": "Biller",
     *      "facility_id": 1,
     *      "facility": {
     *          "id": 1,
     *          "name": "Edenbrook of Appleton"
     *      }
     * }],
     * "company": {
     *      "external_id": 12345,
     *      "name": "Demo Nursing Home",
     *      "website": null
     *   },
     *   "child_users_companies": [{
     *       "external_id": 8,
     *       "name": "Oasis",
     *       "website": null
     *   },
     *   {
     *      "external_id": 1,
     *      "name": "Eden Senior Care",
     *       "website": null
     *   }],
     *   "parent_users_companies": [{
     *      "external_id": 12345,
     *      "name": "Demo Nursing Home",
     *      "website": null
     *   }],
     *  "parent_emails": []
     * }
     *}
     *
     * @param User $user
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(User $user)
    {
        $response = Gate::inspect('view', $user);
        if ($response->allowed()) {
            $user->load(['positions', 'facilitiesWithUser' => function ($query) {
                $query->where('enabled', true);
            }, 'roles']);
            $user->include_facility_users = false;
            return new UserResource($user);
        } else {
            return response()->json(['message' => $response->message()], $response->code());
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @urlParam first_name required The first name of the user
     * @urlParam last_name required The last name of the user
     * @urlParam email required The email of the user
     * @urlParam phone required The phone of the user
     * @urlParam email_notifications required The boolean value. If 'true', tasks email notifications will be turned on.
     * @urlParam role_id required The role id
     * @urlParam positions The positions with facilities id, example: [['position_id' => 3, facilities => [5,1]]]
     * @urlParam create_user_relations_confirmed boolean The confirmation creation the child or/and parent user
     *
     * @response {
     * "data": {
     *  "id": 130,
     *  "first_name": "Addison",
     *  "last_name": "Julian",
     *  "main_tasks_admin": false,
     *  "workflow_templates_creator": false,
     *  "workflow_templates_editor": false,
     *  "deleted_at": null,
     *  "email_notifications": 1,
     *  "email": "test@email.com",
     *  "phone": "1234567890",
     *  "roles": [{ "id": 2, "name": "staff"}],
     *  "positions": [{
     *      "role_id": 2,
     *      "position_id": 3,
     *      "position_name": "Biller",
     *      "facility_id": 5,
     *      "facility": {
     *           "id": 5,
     *          "name": "Edenbrook of Appleton"
     *      }
     * },
     *  {
     *      "role_id": 2,
     *      "position_id": 3,
     *      "position_name": "Biller",
     *      "facility_id": 1,
     *      "facility": {
     *          "id": 1,
     *          "name": "Edenbrook of Appleton"
     *      }
     * }],
     * "company": {
     *      "external_id": 12345,
     *      "name": "Demo Nursing Home",
     *      "website": null
     *   },
     *   "child_users_companies": [{
     *       "external_id": 8,
     *       "name": "Oasis",
     *       "website": null
     *   },
     *   {
     *      "external_id": 1,
     *      "name": "Eden Senior Care",
     *       "website": null
     *   }],
     *   "parent_users_companies": [{
     *      "external_id": 12345,
     *      "name": "Demo Nursing Home",
     *      "website": null
     *   }],
     *  "parent_emails": []
     * }
     *}
     *
     * @param UserUpdateRequest $request
     * @param User $user
     * @return UserResource
     */
    public function update(UserUpdateRequest $request, User $user)
    {
        $user = $this->userService->updateUser($request, $user);
        return new UserResource($user);
    }

    public function updateStaff(StaffUserUpdateRequest $request, User $user)
    {
        $user = $this->userService->updateStaffUser($request, $user);
        return new UserResource($user);
    }

    /**
     * Remove the specified resource from storage (Soft Delete).
     *
     * @bodyParam id required The ID of the user
     *
     * @response {
     *   "message": "User has been successfully deleted"
     * }
     *
     * @param UserSoftDeleteRequest $request
     * @return \Illuminate\Http\JsonResponse
     * @throws \Exception
     */
    public function softDelete(UserSoftDeleteRequest $request)
    {
        $user = User::find($request->id);
        $this->facilityUserService->userSyncFacility($user, []);
        $this->userRepository->delete($request->id);
        return response()->json(["message" => __('user.deleted')], 200);
    }

    /**
     * Remove the specified resource from storage at all (Force Delete).
     *
     * @bodyParam id required The ID of the user
     *
     * @response {
     *   "message": "User has been successfully deleted"
     * }
     *
     * @param UserForceDeleteRequest $request
     * @return \Illuminate\Contracts\Routing\ResponseFactory|\Illuminate\Http\JsonResponse|\Illuminate\Http\Response
     */
    public function forceDelete(UserForceDeleteRequest $request)
    {
        $user = User::withTrashed()->find($request->id);
        $response = Gate::inspect('forceDelete', User::withTrashed()->find($request->id));

        if ($response->allowed()) {
            $this->userRepository->forceDelete($request->id);
            return response()->json(["message" => __('user.deleted')], 200);
        } else {
            return response()->json(['message' => $response->message()], $response->code());
        }
    }

    /**
     * Send invitation email to the user
     *
     * @urlParam id required The id of the user
     *
     * @response {
     *   "message": "Invitation email successfully sent!"
     * }
     *
     * @param User $user
     * @return \Illuminate\Http\JsonResponse
     */
    public function sendInviteEmail(User $user)
    {
        $response = Gate::inspect('create', User::class);
        if ($response->allowed()) {
            $this->userService->sendInviteEmail($user);
            return response()->json(['message' => __('success.invite_sent')], 200);
        } else {
            return response()->json(['message' => $response->message()], $response->code());
        }
    }

    /**
     * Display the information about main tasks admin for company
     *
     * @response {
     *  "data": {
     *      "id": 74,
     *      "first_name": "Addison",
     *      "last_name": "Julian",
     *      "main_tasks_admin": true,
     *      "deleted_at": null,
     *      "email": "jany13@example.org",
     *      "phone": "+9771263085894",
     *      "parent_emails": []
     *  }
     * }
     * @return UserMainTasksAdminResource|\Illuminate\Http\JsonResponse
     */
    public function getMainTasksAdmin()
    {
        $response = Gate::inspect('viewMainTasksAdmin', User::class);
        if ($response->allowed()) {
            $taskOwner = $this->userRepository->getMainTasksAdminForCompany(Auth::user()->company_id);
            if($taskOwner) {
                return new UserMainTasksAdminResource($taskOwner);
            }
            return response()->json(['data' => []], 200);
        } else {
            return response()->json(['message' => $response->message()], $response->code());
        }
    }

    /**
     * Updating the statistics subscription for the authorized user
     *
     * @urlParam state string The state of the user statistics subscription. Available values: 0 - disable, 1 - daily, 2 - weekly, 3 - monthly
     */
    public function updateStatisticsSubscription(UserUpdateStatisticsSubscription $request)
    {
        $this->userService->updateStatisticsSubscription($request->state);
        $user = auth()->user();
        Log::info("Dashboard - Subscription - Statistics subscription updated to {$request->state} at {$user->company?->name} ({$user->company?->external_id}) by {$user->email}");
        return response()->json(['message' => __('success.data_updated', ['name' => 'Dashboard subscription'])], 200);
    }
    /**
     * @param $userId
     * @return \Illuminate\Http\JsonResponse
     */
    public function getUserPermissions($user_id)
    {
        $permissions  = $this->userPermissionService->getPermissions($user_id);
        if ($permissions) {
            return response()->json($permissions);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Permissions not found for this user.'
            ], 404);
        }
    }

}
