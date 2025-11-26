<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\AuthService;
use App\Http\Responses\ApiResponse;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    protected $auth;

    public function __construct(AuthService $auth)
    {
        $this->auth = $auth;
    }

    /**
     * POST /api/auth/login
     */
    public function login(LoginRequest $request)
    {
        try {
            $payload = $request->validated();
            $result = $this->auth->login($payload);

            // result expects ['token' => ..., 'user' => ...]
            return ApiResponse::success('Login successful', $result, 200);
        } catch (ValidationException $e) {
            return ApiResponse::error('Invalid credentials', $e->errors(), 422);
        } catch (\Exception $e) {
            return ApiResponse::error($e->getMessage(), null, 500);
        }
    }

    /**
     * POST /api/auth/logout
     */
    public function logout(Request $request)
    {
        $user = $request->user();
        if ($user && $user->currentAccessToken()) {
            $user->currentAccessToken()->delete();
        }

        return ApiResponse::success('Logged out');
    }
}

