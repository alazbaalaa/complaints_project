<?php

namespace App\Services;

use App\Repositories\Interfaces\MediaRepositoryInterface;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaService
{
    protected $media;

    public function __construct(MediaRepositoryInterface $media)
    {
        $this->media = $media;
    }

    public function upload($complaintId, $file, $createdBy)
    {
        $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs("complaints/$complaintId", $filename, 'public');

        return $this->media->create([
            'complaint_id' => $complaintId,
            'file_type' => $file->getClientOriginalExtension(),
            'extension' => $file->getClientOriginalExtension(),
            'path' => $path,
            'mime_type' => $file->getMimeType(),
            'created_by' => $createdBy
        ]);
    }

    public function getByComplaint($complaintId)
    {
        return $this->media->findByComplaint($complaintId);
    }
}
