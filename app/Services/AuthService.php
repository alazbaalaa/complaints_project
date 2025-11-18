<?php

namespace App\Services;

use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthService
{
    protected $users;

    public function __construct(UserRepositoryInterface $users)
    {
        $this->users = $users;
    }

    /*
    //
     Login
    //
    */
    public function login(array $data)
    {
        $user = $this->users->findByEmail($data['email']);

        if (!$user || !Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Invalid credentials.'],
            ]);
        }

        if (!$user->is_active) {
            throw ValidationException::withMessages([
                'email' => ['Account is not active yet.'],
            ]);
        }

        $user->update([
            'last_login_at' => now()
        ]);

        $token = $user->createToken("auth_token")->plainTextToken;

        return [
            'token' => $token,
            'user'  => $user
        ];
    }

    /*
    
     Register (after OTP verification)
    //
    | هنا نقطة الإصلاح الأساسية:
    | - نستخدم UPDATE وليس CREATE
    | - نستخدم user_id القادم من RegistrationController
    
    */
    public function register(array $data)
    {
        // جلب المستخدم الأصلي الذي تم إنشاؤه عند sendOtp
        $user = $this->users->findById($data['user_id']);

        if (!$user) {
            throw new \Exception("User not found");
        }

        // لا نريد user_id داخل update payload
        unset($data['user_id']);

        //  تحديث بيانات المستخدم
        $user->update([
            'first_name'      => $data['first_name'],
            'middle_name'     => $data['middle_name'] ?? null,
            'last_name'       => $data['last_name'],
            'phone'           => $data['phone'],
            'identity_number' => $data['identity_number'],
            'password'        => Hash::make($data['password']),
            'is_active'       => true,
        ]);

        // إعطاء دور المواطن
        if (!$user->hasRole('citizen')) {
            $user->assignRole('citizen');
        }

        //  إنشاء التوكن
        $token = $user->createToken("auth_token")->plainTextToken;

        return [
            'token' => $token,
            'user'  => $user
        ];
    }
}
