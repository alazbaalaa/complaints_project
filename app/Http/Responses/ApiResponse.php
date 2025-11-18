<?php

namespace App\Http\Responses;

class ApiResponse
{
    public static function success($message = null, $data = null, $status = 200)
    {
        return response()->json([
            'status'  => true,
            'message' => $message,
            'data'    => $data
        ], $status);
    }

    public static function error($message = null, $errors = null, $status = 422)
    {
        return response()->json([
            'status'  => false,
            'message' => $message,
            'errors'  => $errors
        ], $status);
    }

    public static function notFound($message = 'Not Found')
    {
        return self::error($message, null, 404);
    }

    public static function unauthorized($message = 'Unauthorized')
    {
        return self::error($message, null, 401);
    }

    public static function forbidden($message = 'Forbidden')
    {
        return self::error($message, null, 403);
    }

    public static function created($message = 'Created', $data = null)
    {
        return self::success($message, $data, 201);
    }
}
