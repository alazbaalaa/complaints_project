<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Notification;

class NotificationPolicy
{
    public function view(User $user, Notification $notification)
    {
        return $notification->user_id === $user->id || $user->hasRole('admin');
    }

    public function markAsRead(User $user, Notification $notification)
    {
        return $notification->user_id === $user->id;
    }

    public function create(User $user)
    {
        return $user->hasRole('admin') || $user->hasRole('employee');
    }
}
