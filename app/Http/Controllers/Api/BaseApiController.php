<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Responses\ApiResponse;

class BaseApiController extends Controller
{
    public function success($message = null, $data = null, $status = 200)
    {
        return ApiResponse::success($message, $data, $status);
    }

    public function error($message = null, $errors = null, $status = 422)
    {
        return ApiResponse::error($message, $errors, $status);
    }

    public function notFound($message = 'Not Found')
    {
        return ApiResponse::notFound($message);
    }

    public function created($message = 'Created', $data = null)
    {
        return ApiResponse::created($message, $data);
    }
}
