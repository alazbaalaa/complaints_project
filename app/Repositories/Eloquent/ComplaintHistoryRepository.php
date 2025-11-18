<?php

namespace App\Repositories\Eloquent;

use App\Models\ComplaintHistory;
use App\Repositories\Interfaces\ComplaintHistoryRepositoryInterface;

class ComplaintHistoryRepository implements ComplaintHistoryRepositoryInterface
{
    public function create(array $data)
    {
        return ComplaintHistory::create($data);
    }

    public function getByComplaint($complaintId)
    {
        return ComplaintHistory::where('complaint_id', $complaintId)
            ->orderBy('created_at', 'DESC')
            ->get();
    }
}
