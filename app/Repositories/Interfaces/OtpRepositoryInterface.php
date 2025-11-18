<?php

namespace App\Repositories\Interfaces;

interface OtpRepositoryInterface
{
    public function create(array $data);
    public function getLatestByUser($userId);
    public function verifyOtp($userId, string $code);
}
