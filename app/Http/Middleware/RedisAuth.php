<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedisAuth
{
    public function handle($request, Closure $next)
    {
        $token = $request->bearerToken();
        if (!$token) {
            return response()->json(['error' => 'Unauthorized'], Response::HTTP_UNAUTHORIZED);
        }
        $userId = Redis::get("token:{$token}");
        if (!$userId) {
            return response()->json(['error' => 'Invalid or expired token'], Response::HTTP_UNAUTHORIZED);
        }
        Auth::loginUsingId($userId);
        return $next($request);
    }
}
