<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\MediaService;
use App\Repositories\Interfaces\ComplaintRepositoryInterface;
use App\Http\Requests\Citizen\UploadMediaRequest;
use App\Http\Responses\ApiResponse;
use Illuminate\Support\Facades\DB;

class MediaController extends Controller
{
    protected $mediaService;
    protected $complaintRepo;

    public function __construct(MediaService $mediaService, ComplaintRepositoryInterface $complaintRepo)
    {
        $this->mediaService = $mediaService;
        $this->complaintRepo = $complaintRepo;
    }

    // POST /api/complaints/{uuid}/media
    public function upload(UploadMediaRequest $request, $uuid)
    {
        $complaint = $this->complaintRepo->findByUuid($uuid);
        if (!$complaint) return ApiResponse::notFound('Complaint not found');

        $media = $this->mediaService->upload($complaint->id, $request->file('file'), $request->user()->id);

        DB::table('complaint_histories')->insert([
            'complaint_id' => $complaint->id,
            'action' => 'file_uploaded',
            'old_value' => null,
            'new_value' => $media->path,
            'note' => 'File uploaded',
            'performed_by' => $request->user()->id,
            'created_at' => now()
        ]);

        return ApiResponse::created('Uploaded', $media);
    }
}
