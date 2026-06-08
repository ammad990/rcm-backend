<?php

namespace App\Http\Controllers\API\Auth;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Http\Requests\User\UserLoginSubCompanyRequest;
use App\Http\Requests\User\CompanyCode;
use App\Http\Resources\User\UserLogin  as UserResource;
use App\ARP\User\Services\UserService;
use App\Helpers\ARPCache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;

/**
 * Class LoginChildController
 *
 * @group User management
 *
 * @package App\Http\Controllers\API\Auth
 */
class LoginSubCompanyController extends Controller
{
    /**
     * @var UserService
     */
    protected $userService;

    /**
     * LoginChildController constructor.
     * @param UserService $userService
     */
    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    /**
     * Login a user to related company
     *
     * @bodyParam company_name string required The company name for login the user
     *
     * @response {
     * "data": {
     *  "id": 74,
     *   "first_name": "Addison",
     *   "last_name": "Julian",
     *   "email": "pamela@edenseniorhc.test",
     *   "workflow_templates_editor": 0,
     *   "main_tasks_admin": 1,
     *   "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9.eyJhdWQiOiIxIiwianRpIjoiNzJmMmE4ZGJjNTZmZTJiNWM4YjA0ZDlmMTc5OTUxYWM3NDUyMmEwMGFhZjNhZDczOThmODRiODM1YTAyM2ZhNTQ5NGYwZDFhMGVhMjA5ZDkiLCJpYXQiOjE1ODY5NDkxMTksIm5iZiI6MTU4Njk0OTExOSwiZXhwIjoxNTg3MDM1NTE5LCJzdWIiOiI3NCIsInNjb3BlcyI6W119.RWBOI5xkAJDQ3vhiUBJj9jkwSloa0DDYJUXeqTgXtkI-KFGraXH675MqCkSQlyh2XGphzRjvKW3_LGKW3Pzxnhr6TaxcXwHdrXyH3IHQuwtmVXL9d-EkDurkoxYS7HJ4R5xT2XemRdrIcS6hGqM8V0mhh0T42Ni2E76C_lZjzeBPHyNZnFDYLFiXF3ZDrVGoeECrhHXS5hur7S52glG0-Hv2NzsXhX2zrc6gXzFSnjl86sDZjSm_qACg4ait7qujCV2IXwf4R-QD2Knk-vQiUNmsyHaP_KwED43Ic9dO13RB0piYknIPTaMMtHDN9qY11zR0D5HJ7n-mA0c_5ItmDZcKNNG26mFP98LdlpAR8zC5Y2y5K1T6wQO16N4qshB-61PKSxzVUU1P36EuAGLuvf8QoaYksR5yhz6sUxchWFsbqR_EqEgndulmjnp2oiCqHss1f2Fwn1Pm2BcQwLPQk3VZbA-pAxye0gYKg-2tkDkaCv_ooa-idVSjRL3gg2ZWAMDrv9rBPfAuis-WUGxmOPn7sLY53RLdbx2i5wm59wSw7eA5OUMNVeq9DoxPK8keRnzTOQyXzVWKVwD9ZOKLeJS33rN62kulTWhb04pCP4iTZ8LvPTbPHirKfi8tVmh7W_jN7folw8f0Wv589h_1r89llN3GiM2boAaTdczw2qw",
     *   "expires_at": "2020-04-16T11:11:59.000000Z",
     *   "token_type": "bearer",
     *   "roles": ["admin"],
     *   "positions": [],
     *   "statistics_subscription": 2,
     *   "company": {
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
     *      "website": null
     *   }],
     *   "parent_users_companies": [{
     *      "external_id": 12345,
     *      "name": "Demo Nursing Home",
     *      "website": null
     *   }],
     *  "parent_emails": ["user@mail.com"]
     * }
     * }
     */
    public function loginToSubCompany(UserLoginSubCompanyRequest $request)
    {
        ARPCache::forget('user:' . auth()->id());
        $user = $this->userService->getSubCompanyUser($request->company_name);
        if (!auth()->user()->company) {
            $token = Redis::get("user_token:".auth()->id());
        } else {
            $token = $user->createToken('Laravel Password Grant Client')->accessToken;
        }
        $user?->clearUserCache();
        $user->login_at = Carbon::now();
        $user->withAccessToken($token);
        $user->save();
        Redis::set("user_token:{$user->id}", $token);
        Redis::set("token:{$token}", $user->id);
        Redis::expire("user_token:{$user->id}", 12 * 3600);
        Redis::expire("token:{$token}", 12 * 3600);
        $expiresAt = now()->addSeconds(12 * 3600)->toDateTimeString();
        Log::info("Sub Company Login to {$user->company->name} ({$user->company->external_id}) with email: {$user->email}");
        return new UserResource($user, $token, $expiresAt);
    }
    public function companyCode(CompanyCode $request)
    {
        $token = Redis::get("user_token:".auth()->id()."");
        Redis::del("token:{$token}");
        Redis::del("user_token:".auth()->id()."");
        $user = $this->userService->getSubCompanyByCode($request->code);
        $user->withAccessToken($token);
        Redis::set("user_token:{$user->id}", $token);
        Redis::set("token:{$token}", $user->id);
        Redis::expire("user_token:{$user->id}", 12 * 3600);
        Redis::expire("token:{$token}", 12 * 3600);
        $expiresAt = now()->addSeconds(12 * 3600)->toDateTimeString();
        return new UserResource($user, $token, $expiresAt);
    }
}
