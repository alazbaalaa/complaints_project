<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SystemHelper
{
    /*
     |--------------------------------------------------------------------------
     | Generate Unique Reference Code (Complaint Tracking Code)
     |--------------------------------------------------------------------------
     */
    public static function generateReferenceCode()
    {
        return strtoupper(Str::random(10));
    }


    /*
     |--------------------------------------------------------------------------
     | API Response Unified Format
     |--------------------------------------------------------------------------
    */
    public static function success($data = null, $message = "Success")
    {
        return response()->json([
            'status' => true,
            'message' => $message,
            'data' => $data
        ], 200);
    }

    public static function error($message = "Failed", $code = 400)
    {
        return response()->json([
            'status' => false,
            'message' => $message,
        ], $code);
    }


    /*
     |--------------------------------------------------------------------------
     | File Upload Handler
     |--------------------------------------------------------------------------
     */
    public static function uploadFile($file, $directory)
    {
        $fileName = Str::uuid() . "." . $file->getClientOriginalExtension();
        $path = $file->storeAs($directory, $fileName, 'public');

        return [
            'path' => $path,
            'url' => asset('storage/' . $path),
            'extension' => $file->getClientOriginalExtension(),
            'mime' => $file->getMimeType()
        ];
    }


    /*
     |--------------------------------------------------------------------------
     | Delete File
     |--------------------------------------------------------------------------
     */
    public static function deleteFile($path)
    {
        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }


    /*
     |--------------------------------------------------------------------------
     | Create Folder If Not Exist
     |--------------------------------------------------------------------------
     */
    public static function ensureDirectory($directory)
    {
        if (!Storage::disk('public')->exists($directory)) {
            Storage::disk('public')->makeDirectory($directory);
        }
    }
}
