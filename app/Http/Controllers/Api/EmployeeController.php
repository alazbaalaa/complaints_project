<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\Interfaces\ComplaintRepositoryInterface;
use App\Services\ComplaintService;
use App\Http\Responses\ApiResponse;
use App\Http\Requests\Employee\UpdateStatusRequest;
use App\Http\Requests\Employee\RequestMoreInfoRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class EmployeeController extends Controller
{
    protected $complaintRepo;
    protected $complaintService;

    public function __construct(ComplaintRepositoryInterface $complaintRepo, ComplaintService $complaintService)
    {
        $this->complaintRepo = $complaintRepo;
        $this->complaintService = $complaintService;
    }

    // GET /api/dashboard/complaints
    public function listForAgency(Request $request)
    {
        $filters = $request->only(['status']);
        $agId = $request->user()->government_agency_id;
        $data = \App\Models\Complaint::where('government_agency_id', $agId)
            ->when($filters['status'] ?? null, fn($q,$s)=>$q->where('status',$s))
            ->orderByDesc('created_at')->get();

        return ApiResponse::success($data, 'Agency complaints retrieved');
    }

    // POST /api/dashboard/complaints/{uuid}/lock
    public function lockComplaint(Request $request, $uuid)
    {
        $complaint = $this->complaintRepo->findByUuid($uuid);
        if (!$complaint) return ApiResponse::notFound('Complaint not found');

        if ($complaint->locked_by && $complaint->locked_by != $request->user()->id) {
            return ApiResponse::error('Locked by another user', null, 423);
        }

        $this->complaintRepo->lock($complaint->id, $request->user()->id);

        DB::table('complaint_histories')->insert([
            'complaint_id' => $complaint->id,
            'action' => 'locked',
            'old_value' => null,
            'new_value' => $request->user()->id,
            'note' => 'Locked by employee',
            'performed_by' => $request->user()->id,
            'created_at' => now()
        ]);

        return ApiResponse::success(null, 'Complaint locked');
    }

    // PUT /api/dashboard/complaints/{uuid}/status
    public function updateStatus(UpdateStatusRequest $request, $uuid)
    {
        $complaint = $this->complaintRepo->findByUuid($uuid);
        if (!$complaint) return ApiResponse::notFound('Complaint not found');

        if ($request->user()->government_agency_id != $complaint->government_agency_id) {
            return ApiResponse::forbidden('Forbidden');
        }

        $old = $complaint->status;
        $this->complaintRepo->updateStatus($complaint->id, $request->input('status'));

        DB::table('complaint_histories')->insert([
            'complaint_id' => $complaint->id,
            'action' => 'status_change',
            'old_value' => $old,
            'new_value' => $request->input('status'),
            'note' => $request->input('note'),
            'performed_by' => $request->user()->id,
            'created_at' => now()
        ]);

        // notify citizen:
        DB::table('notifications')->insert([
            'uuid' => Str::uuid(),
            'user_id' => $complaint->user_id,
            'sender_id' => $request->user()->id,
            'title' => ' change statement complaint',
            'message' => "statue complaint  {$complaint->reference_code} changed to   {$request->input('status')}",
            'notification_type' => 'info',
            'notifiable_id' => $complaint->id,
            'notifiable_type' => \App\Models\Complaint::class,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return ApiResponse::success(null, 'Status updated');
    }

    // POST /api/dashboard/complaints/{uuid}/request-info
    public function requestInfo(RequestMoreInfoRequest $request, $uuid)
    {
        $complaint = $this->complaintRepo->findByUuid($uuid);
        if (!$complaint) return ApiResponse::notFound('Complaint not found');

        DB::table('complaint_histories')->insert([
            'complaint_id' => $complaint->id,
            'action' => 'request_info',
            'old_value' => null,
            'new_value' => $request->input('message'),
            'note' => 'Employee requested additional info',
            'performed_by' => $request->user()->id,
            'created_at' => now()
        ]);

        // notification
        DB::table('notifications')->insert([
            'uuid' => Str::uuid(),
            'user_id' => $complaint->user_id,
            'sender_id' => $request->user()->id,
            'title' => ' aske for addition informaition', // طلب معلومات إضافية
            'message' => $request->input('message'),
            'notification_type' => 'info',
            'notifiable_id' => $complaint->id,
            'notifiable_type' => \App\Models\Complaint::class,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return ApiResponse::success(null, 'Request sent to citizen');
    }
}
