<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\MediaService;
use App\Services\ComplaintService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Repositories\Interfaces\ComplaintRepositoryInterface;

class MediaController extends Controller
{
    protected $mediaService;
    protected $complaintService;

    public function __construct(MediaService $mediaService, ComplaintService $complaintService)
    {
        $this->mediaService = $mediaService;
        $this->complaintService = $complaintService;
    }

    /**
     * Citizen/Employee uploads media for a complaint
     * POST /api/complaints/{id}/media
     */
    public function upload(Request $request, $complaintId)
    {
        // Validate file
        $v = Validator::make($request->all(), [
            'file' => 'required|file|max:10240|mimes:jpg,jpeg,png,pdf,doc,docx'
        ]);

        if ($v->fails()) {
            return response()->json(['errors' => $v->errors()], 422);
        }

        // Retrieve complaint by ID
        $complaint = $this->complaintService->findById($complaintId);

        if (!$complaint) {
            return response()->json(['message' => 'Complaint not found'], 404);
        }

        // Citizen permissions → can upload only to their own complaint
        if ($request->user()->hasRole('citizen') && 
            $complaint->user_id !== $request->user()->id) {

            return response()->json(['message' => 'Forbidden'], 403);
        }

        // Employee permissions → must belong to same agency
        if ($request->user()->hasRole('employee') &&
            $request->user()->government_agency_id !== $complaint->government_agency_id) {

            return response()->json(['message' => 'Forbidden'], 403);
        }

        // Upload
        $media = $this->mediaService->upload(
            $complaint->id,
            $request->file('file'),
            $request->user()->id
        );

        // History
        DB::table('complaint_histories')->insert([
            'complaint_id' => $complaint->id,
            'action'       => 'file_uploaded',
            'old_value'    => null,
            'new_value'    => $media->path,
            'note'         => 'Media file uploaded',
            'performed_by' => $request->user()->id,
            'created_at'   => now(),
        ]);

        return response()->json([
            'message' => 'File uploaded successfully',
            'media'   => $media
        ], 201);
    }
}
