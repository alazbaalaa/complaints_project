<?php

namespace App\Repositories\Eloquent;

use App\Models\Complaint;
use App\Repositories\Interfaces\ComplaintRepositoryInterface;
use app\Services\ComplaintService;

class ComplaintRepository implements ComplaintRepositoryInterface
{
    
    // public function findById($id)
    // {
    //     return Complaint::where('reference_code', $id) // keep possible fallback 
    //         ->orWhere('id', $id) // in case older versions used uuid
    //         ->with(['media', 'histories', 'complaintType', 'governmentAgency', 'user'])
    //         ->first();
    // }

    public function create(array $data)
    {
        return Complaint::create($data);
    }

    // هذه الدالة الصحيحة الوحيدة
    public function findById($id)
    {
        return Complaint::with(['media', 'histories', 'complaintType', 'governmentAgency', 'user'])
            ->find($id);
    }

    public function findByUser($userId)
    {
        return Complaint::where('user_id', $userId)
                        ->orderByDesc('created_at')
                        ->get();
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

    public function assign($id, $assignedTo)
    {
        return Complaint::where('id', $id)->update(['assigned_to' => $assignedTo]);
    }
}
