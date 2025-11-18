<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\NotificationService;
use App\Http\Responses\ApiResponse;

class NotificationController extends Controller
{
    protected $notify;

    public function __construct(NotificationService $notify)
    {
        $this->notify = $notify;
    }

    // GET /api/notifications
    public function index(Request $request)
    {
        $list = $this->notify->getForUser($request->user()->id);
        return ApiResponse::success($list, 'Notifications retrieved');
    }

    // POST /api/notifications/{id}/read
    public function markRead(Request $request, $id)
    {
        $this->notify->markAsRead($id);
        return ApiResponse::success(null, 'Marked read');
    }
}
