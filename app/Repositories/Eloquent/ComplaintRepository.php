<?php

namespace App\Repositories\Eloquent;

use App\Models\Complaint;
use App\Repositories\Interfaces\ComplaintRepositoryInterface;

class ComplaintRepository implements ComplaintRepositoryInterface
{
    public function create(array $data)
    {
        return Complaint::create($data);
    }

    public function findByUuid($uuid)
    {
        return Complaint::where('uuid', $uuid)
            ->with(['media', 'histories', 'complaintType', 'governmentAgency'])
            ->first();
    }

    public function findByUser($userId)
    {
        return Complaint::where('user_id', $userId)->get();
    }

    public function updateStatus($id, $status)
    {
        return Complaint::where('id', $id)->update(['status' => $status]);
    }

    public function lock($id, $userId)
    {
        return Complaint::where('id', $id)->update(['locked_by' => $userId]);
    }

    public function unlock($id)
    {
        return Complaint::where('id', $id)->update(['locked_by' => null]);
    }
}
