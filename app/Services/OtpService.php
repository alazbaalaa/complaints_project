<?php

namespace App\Services;

use App\Repositories\Interfaces\OtpRepositoryInterface;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;

class OtpService
{
    protected $otp, $users;

    public function __construct(
        OtpRepositoryInterface $otp,
        UserRepositoryInterface $users
    ) {
        $this->otp = $otp;
        $this->users = $users;
    }

    /*
     
      Generate OTP
    
    */
    public function sendOtp(string $email)
    {
        $user = $this->users->findByEmail($email);

        if (!$user) {
            $user = $this->users->create([
                'email' => $email,
                'is_active' => false
            ]);
        }

        $code = rand(100000, 999999);

        $this->otp->create([
            'code' => $code,
            'user_id' => $user->id,
            'expires_at' => now()->addMinutes(5)
        ]);

        // إرسال OTP بالبريد
        Mail::raw("Your verification code is: $code", function ($message) use ($email) {
            $message->to($email)->subject("OTP Verification");
        });

        return [
            'message' => 'OTP sent successfully',
            'user_id' => $user->id
        ];
    }

    /*
     
      Verify OTP
     
    */
    public function verifyOtp($userId, string $code)
    {
        $isValid = $this->otp->verifyOtp($userId, $code);

        return [
            'valid' => $isValid
        ];
    }
}
