<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Media;

class MediaPolicy
{
    public function view(User $user, Media $media)
    {
        return $user->id === $media->complaint->user_id
            || $user->id === $media->complaint->assigned_to
            || $user->hasRole('admin');
    }

    public function upload(User $user)
    {
        return $user->hasRole('citizen') || $user->hasRole('employee');
    }

    public function delete(User $user, Media $media)
    {
        return $user->hasRole('admin') || $user->id === $media->created_by;
    }
}
