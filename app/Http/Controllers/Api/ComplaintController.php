<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\ComplaintService;
use App\Services\MediaService;
use App\Http\Responses\ApiResponse;
use App\Http\Requests\Citizen\CreateComplaintRequest;
use App\Http\Requests\Citizen\AdditionalInfoRequest;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class ComplaintController extends Controller
{
    protected $complaintService;
    protected $mediaService;

    public function __construct(ComplaintService $complaintService, MediaService $mediaService)
    {
        $this->complaintService = $complaintService;
        $this->mediaService = $mediaService;
    }

    // GET /api/my-complaints
    public function index(Request $request)
    {
        $user = $request->user();
        $data = $this->complaintService->getMyComplaints($user->id);
        return ApiResponse::success($data, 'My complaints retrieved');
    }

    // POST /api/complaints
    public function store(CreateComplaintRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;
        $data['priority'] = $data['priority'] ?? 'MEDIUM';

        // migration fields
        $data['reference_code'] = strtoupper(Str::random(10));
        $data['assigned_to'] = null;
        $data['updated_by'] = $request->user()->id;

        $complaint = $this->complaintService->create($data);

        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $this->mediaService->upload($complaint->id, $file, $request->user()->id);
            }
        }

        return ApiResponse::created('Complaint created successfully', $complaint);
    }

    // GET /api/complaints/{uuid}
    public function show($uuid)
    {
        $complaint = $this->complaintService->findByUuid($uuid);
        if (!$complaint) return ApiResponse::notFound('Complaint not found');
        return ApiResponse::success($complaint, 'Complaint retrieved');
    }

    // POST /api/complaints/{uuid}/additional-info
    public function submitAdditionalInfo(AdditionalInfoRequest $request, $uuid)
    {
        $complaint = $this->complaintService->findByUuid($uuid);
        if (!$complaint) return ApiResponse::notFound('Complaint not found');

        DB::table('complaint_histories')->insert([
            'complaint_id' => $complaint->id,
            'action' => 'citizen_additional_info',
            'old_value' => null,
            'new_value' => $request->input('message'),
            'note' => 'Citizen provided additional info',
            'performed_by' => $request->user()->id,
            'created_at' => now()
        ]);

        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $this->mediaService->upload($complaint->id, $file, $request->user()->id);
            }
        }

        return ApiResponse::success(null, 'Additional info submitted');
    }
}
