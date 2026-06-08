<?php

namespace App\Http\Controllers\API\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;
use App\Http\Requests\User\UserResetPasswordRequest;
use App\ARP\User\Services\UserService;
use App\ARP\User\Repositories\UserRepository;
use Exception;
use Illuminate\Support\Facades\Log;

/**
 * @group User management
 *
 * Class ForgotPasswordController
 * @package App\Http\Controllers\API\Auth
 */
class ForgotPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset emails and
    | includes a trait which assists in sending these notifications from
    | your application to your users. Feel free to explore this trait.
    |
    */

    use SendsPasswordResetEmails;

    /**
     * @var UserService
     */
    private $userService;

    /**
     * @var UserRepository
     */
    private $userRepository;

    /**
     * ForgotPasswordController constructor.
     * @param UserService $userService
     * @param UserRepository $userRepository
     */
    public function __construct(UserService $userService,
                                UserRepository $userRepository){
        $this->userService = $userService;
        $this->userRepository = $userRepository;

    }

    /**
     * Send reset password link to email
     *
     * @bodyParam email string required The email of the user
     *
     * @response 200 {
     *  "message": "We have emailed your password reset link!"
     * }
     *
     * @response 403 {
     *  "message": "We can't find a user with that email address."
     * }
     *
     * @param UserResetPasswordRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function sendResetLinkEmail(UserResetPasswordRequest $request)
    {
        try{
            $user = $this->userRepository->getBy('email', $request->email);
            $this->userService->resetPasswordEmail($user);
            Log::info("Reset password email sent to {$user->email}");
            return response()->json(["message"=> __('passwords.sent')], 200);
        } catch (Exception $exception){
            Log::error("Failed to send reset password email: {$request->email} | {$exception->getMessage()}");
            return response()->json(["message"=> __('passwords.user')], 403);
        }
    }
}
