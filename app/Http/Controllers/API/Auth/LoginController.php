<?php

namespace App\Http\Controllers\API\Auth;

use App\Models\User;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Carbon\Carbon;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Exception;
use App\Http\Resources\User\UserLogin as UserResource;
use App\Http\Requests\User\UserLoginRequest;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;

/**
 * Class LoginController
 *
 * @group User management
 *
 * @package App\Http\Controllers\API\Auth
 */
class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    /**
     * Login a user
     *
     * @bodyParam password string required The password of the user
     * @bodyParam email string required The email of the user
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
     *       "website": null
     *   }],
     *   "parent_users_companies": [{
     *      "external_id": 12345,
     *      "name": "Demo Nursing Home",
     *      "website": null
     *   }],
     *  "parent_emails": []
     * }
     * }
     */
    public function login(UserLoginRequest $request)
    {

        $user = User::where('email', $request->email)->with('child_users.company', 'parent_users.child_users.company')->first();
        $token = null;
        if ($user) {
            $user?->clearUserCache();
            $user->login_at = Carbon::now();
            $user->save();

            $token = $user->createToken('Laravel Password Grant Client');

            Redis::set("user_token:{$user->id}", $token->accessToken);
            Redis::set("token:{$token->accessToken}", $user->id);
            Redis::expire("user_token:{$user->id}", 12 * 3600);
            Redis::expire("token:{$token->accessToken}", 12 * 3600);

            Log::info("Logged in user {$user->id} with email {$user->email}");
        }
        return new UserResource($user, $token?->accessToken, $token?->token?->expires_at);
    }

    /**
     * Logout a user
     *
     * @response {
     *   "message": "You have been successfully logged out!"
     * }
     */
    public function logout(Request $request) {
        $user = $request->user();

        if($user){
            $user->clearUserCache();
        }

        $accessToken = $request->bearerToken();
        if ($accessToken) {
            Redis::del("token:{$accessToken}");
        }

        $token = $user->token();
        if ($token) {
            $token->revoke();
            Log::info("Logged out from {$request->user()->email}");
        }

        return response()->json(["message"=> __('user.logout')], 200);
    }
}
