<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Cache;
use Illuminate\Http\Request;

class ThrottleLoginAttemptsMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $email = $request->input('email');

        if (!$email) {
            return $next($request);
        }

        $key = "login_attempts:" . $email;

        // إذا كان محجوب حالياً
        if (Cache::has($key . ':blocked')) {
            return response()->json([
                "message" => "Too many attempts. Please try again later."
            ], 429);
        }

        $response = $next($request);

        // لو نجح الدخول <- reset counter
        if ($response->status() === 200) {
            Cache::forget($key);
            return $response;
        }

        // زيادة عدد المحاولات
        $attempts = Cache::get($key, 0) + 1;
        Cache::put($key, $attempts, now()->addMinutes(1));

        if ($attempts >= 5) {
            Cache::put($key . ':blocked', true, now()->addMinutes(2));

            return response()->json([
                "message" => "Account locked temporarily due to too many login attempts."
            ], 429);
        }

        return $response;
    }
}
