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
        // استخراج الامتداد الحقيقي
        $extension = strtolower($file->getClientOriginalExtension()); // png, jpg...

        // استخراج MIME الحقيقي example: image/png
        $mimeType = $file->getMimeType();

        // استخراج النوع الأساسي للملف: image / video / application
        $type = explode('/', $mimeType)[0];

        // إنشاء اسم فريد للملف
        $filename = Str::uuid() . '.' . $extension;

        // المسار داخل التخزين
        $filePath = "complaints/{$complaintId}/{$filename}";

        // تخزين الملف داخل public storage
        $file->storeAs("public/complaints/{$complaintId}", $filename);

        // حفظ بالسجل
        return $this->media->create([
            'complaint_id' => $complaintId,
            'file_type'    => $type,       // image / video / application
            'extension'    => $extension,
            'path'         => $filePath,
            'mime_type'    => $mimeType,
            'created_by'   => $createdBy,
        ]);
    }

    public function getByComplaint($complaintId)
    {
        return $this->media->findByComplaint($complaintId);
    }
}

