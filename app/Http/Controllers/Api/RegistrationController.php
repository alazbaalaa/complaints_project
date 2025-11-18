<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\OtpService;
use App\Services\AuthService;
use App\Repositories\Interfaces\UserRepositoryInterface;
use App\Http\Responses\ApiResponse;
use App\Http\Requests\Auth\RequestOtpRequest;
use Illuminate\Support\Facades\Validator;

class RegistrationController extends Controller
{
    protected $otpService;
    protected $authService;
    protected $userRepo;

    public function __construct(
        OtpService $otpService,
        AuthService $authService,
        UserRepositoryInterface $userRepo
    ) {
        $this->otpService = $otpService;
        $this->authService = $authService;
        $this->userRepo = $userRepo;
    }

    /**
     * Step 1: send OTP
     * POST /api/auth/send-otp
     */
    public function sendOtp(RequestOtpRequest $request)
    {
        $resp = $this->otpService->sendOtp($request->input('email'));
        return ApiResponse::success($resp, null, 200);
    }

    /**
     * Step 2: verify OTP and complete registration
     * POST /api/auth/verify-register
     *
     * Note: your existing code passes many registration fields alongside otp + user_id.
     * We validate here similarly to previous implementation and then call AuthService->register.
     */
    public function verifyOtpAndRegister(Request $request)
    {
        $v = Validator::make($request->all(), [
            'user_id' => 'required|integer',
            'otp' => 'required|digits:6',
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'middle_name' => 'nullable|string',
            'phone' => 'nullable|string|unique:users,phone',
            'identity_number' => 'nullable|string|unique:users,identity_number',
            'password' => 'required|min:6'
        ]);

        if ($v->fails()) {
            return ApiResponse::error('Validation failed', $v->errors(), 422);
        }

        $userId = $request->input('user_id');
        $otp = $request->input('otp');

        $valid = $this->otpService->verifyOtp($userId, $otp);
        if (!($valid['valid'] ?? false)) {
            return ApiResponse::error('Invalid or expired OTP', null, 422);
        }

        $user = $this->userRepo->findById($userId);
        if (!$user) {
            return ApiResponse::notFound('User not found');
        }

        $payload = $v->validated();
        unset($payload['otp']);
        // keep original email (was stored when requesting OTP)
        $payload['email'] = $user->email;
        $payload['user_id'] = $userId;

        try {
            $result = $this->authService->register($payload); // returns ['token','user']
            return ApiResponse::created('Registration completed', $result);
        } catch (\Exception $e) {
            return ApiResponse::error($e->getMessage(), null, 500);
        }
    }
}
