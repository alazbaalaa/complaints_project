<?php

namespace App\Repositories\Eloquent;

use App\Models\Notification;
use App\Repositories\Interfaces\NotificationRepositoryInterface;

class NotificationRepository implements NotificationRepositoryInterface
{
    public function getUserNotifications($userId)
    {
        return Notification::where('user_id', $userId)
            ->orderBy('created_at', 'DESC')
            ->get();
    }

    public function create(array $data)
    {
        return Notification::create($data);
    }

    public function markAsRead($id)
    {
        return Notification::where('id', $id)
            ->update(['read_at' => now()]);
    }
}
