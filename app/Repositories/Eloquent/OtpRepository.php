<?php

namespace App\Repositories\Eloquent;

use App\Models\OtpCode;
use App\Repositories\Interfaces\OtpRepositoryInterface;
use Carbon\Carbon;

class OtpRepository implements OtpRepositoryInterface
{
    public function create(array $data)
    {
        return OtpCode::create($data);
    }

    public function getLatestByUser($userId)
    {
        return OtpCode::where('user_id', $userId)
            ->latest()
            ->first();
    }

    public function verifyOtp($userId, string $code)
    {
        $otp = $this->getLatestByUser($userId);

        if (!$otp) return false;
        if ($otp->code !== $code) return false;
        if ($otp->expires_at < Carbon::now()) return false;

        return true;
    }
}
