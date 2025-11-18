<?php

namespace App\Services;

use App\Repositories\Interfaces\ComplaintRepositoryInterface;
use App\Repositories\Interfaces\ComplaintHistoryRepositoryInterface;
use Illuminate\Support\Str;

class ComplaintService
{
    protected $complaints, $history;

    public function __construct(
        ComplaintRepositoryInterface $complaints,
        ComplaintHistoryRepositoryInterface $history
    ) {
        $this->complaints = $complaints;
        $this->history = $history;
    }

    /*
     //
      Create complaint
     
    */
    public function create(array $data)
    {
        $data['reference_code'] = strtoupper(Str::random(10));
        $data['uuid'] = Str::uuid();

        $complaint = $this->complaints->create($data);

        // history
        $this->history->create([
            'complaint_id' => $complaint->id,
            'action' => 'created',
            'old_value' => '',
            'new_value' => 'new',
            'performed_by' => $complaint->user_id,
            'created_at' => now(),
        ]);

        return $complaint;
    }

    /*
     
      List complaints of user
     
    */
    public function getMyComplaints($userId)
    {
        return $this->complaints->findByUser($userId);
    }

    /*
     
      Complaint details
     
    */
    public function findByUuid($uuid)
    {
        return $this->complaints->findByUuid($uuid);
    }

    /*
     
      Update status
     
    */
    public function updateStatus($complaintId, $status, $performedBy)
    {
        $this->complaints->updateStatus($complaintId, $status);

        $this->history->create([
            'complaint_id' => $complaintId,
            'action' => "status_changed",
            'old_value' => '',
            'new_value' => $status,
            'performed_by' => $performedBy,
            'created_at' => now(),
        ]);
    }
}
