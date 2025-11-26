<?php

namespace App\Services;

use App\Models\Complaint;
use App\Models\GovernmentAgency;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Repositories\Interfaces\ComplaintRepositoryInterface;
use App\Repositories\Interfaces\ComplaintHistoryRepositoryInterface;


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
     | Create complaint
     | (لا ننشئ UUID هنا حسب طلبك)
     */
    public function create(array $data)
    {
        // ensure reference_code exists (migration requires it)
        if (empty($data['reference_code'])) {
            $data['reference_code'] = strtoupper(Str::random(10));
        }

        $complaint = $this->complaints->create($data);

        // record history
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
     | List complaints of user
     */
    public function getMyComplaints($userId)
    {
        return $this->complaints->findByUser($userId);
    }

    /*
     | Complaint details
     */
    public function findById($id)
    {
        return $this->complaints->findById($id);
    }

    // public function findByUuid($id)
    // {
    //     // keep method for backward compatibility if used elsewhere
    //     return $this->complaints->findByUuid($id);
    // }

    /*
     | Update status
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

    /*
     | Assign complaint to employee
     */
    public function assign($complaintId, $assigneeId, $performedBy)
    {
        $this->complaints->assign($complaintId, $assigneeId);

        $this->history->create([
            'complaint_id' => $complaintId,
            'action' => "assigned",
            'old_value' => '',
            'new_value' => $assigneeId,
            'performed_by' => $performedBy,
            'created_at' => now(),
        ]);
    }
}
