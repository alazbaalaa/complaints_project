<?php

namespace App\Services;

use App\Repositories\Interfaces\NotificationRepositoryInterface;

class NotificationService
{
    protected $notifications;

    public function __construct(NotificationRepositoryInterface $notifications)
    {
        $this->notifications = $notifications;
    }

    public function getForUser($userId)
    {
        return $this->notifications->getUserNotifications($userId);
    }

    public function create(array $data)
    {
        return $this->notifications->create($data);
    }

    public function markAsRead($id)
    {
        return $this->notifications->markAsRead($id);
    }
}
