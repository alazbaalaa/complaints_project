<?php

namespace App\Repositories\Interfaces;

interface NotificationRepositoryInterface
{
    public function getUserNotifications($userId);
    public function create(array $data);
    public function markAsRead($id);
}
