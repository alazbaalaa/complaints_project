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

    public function index(Request $request)
{
    return response()->json(
        $this->notify->getForUser($request->user()->id)
    );
}

    public function markRead(Request $request, $id)
{
    $notification = \App\Models\Notification::find($id);

    if (!$notification || $notification->user_id != $request->user()->id) {
        return response()->json(['message' => 'Not found'], 404);
    }

    $this->notify->markAsRead($id);
    return response()->json(['message' => 'Marked read']);
}
}



