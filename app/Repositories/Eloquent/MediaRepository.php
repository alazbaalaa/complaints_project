<?php

namespace App\Repositories\Eloquent;

use App\Models\Media;
use App\Repositories\Interfaces\MediaRepositoryInterface;

class MediaRepository implements MediaRepositoryInterface
{
    public function create(array $data)
    {
        return Media::create($data);
    }

    public function findByComplaint($complaintId)
    {
        return Media::where('complaint_id', $complaintId)->get();
    }
}
