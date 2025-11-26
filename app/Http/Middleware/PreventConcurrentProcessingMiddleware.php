<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Complaint;

class PreventConcurrentProcessingMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $complaintId = $request->route('complaintId'); // ← اسم الباراميتر الجديد

        if (!$complaintId) {
            return $next($request);
        }

        $complaint = Complaint::find($complaintId);

        if (!$complaint) {
            return response()->json(['message' => 'Complaint not found'], 404);
        }

        // إذا الشكوى مقفولة من موظف آخر
        if ($complaint->locked_by && $complaint->locked_by != $request->user()->id) {
            return response()->json([
                'message' => 'Complaint is currently locked by another employee'
            ], 423);
        }

        // إذا لم تكن مقفولة → قم بقفلها الآن
        if (!$complaint->locked_by) {
            $complaint->locked_by = $request->user()->id;
            $complaint->save();
        }

        return $next($request);
    }
}
