<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Complaint;
use App\Services\ComplaintService;
use App\Repositories\Interfaces\ComplaintRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use App\Models\ComplaintExtraInfo;

class EmployeeController extends Controller
{
    protected $complaintRepo;
    protected $complaintService;

    public function __construct(
        ComplaintRepositoryInterface $complaintRepo,
        ComplaintService $complaintService
    ) {
        $this->complaintRepo = $complaintRepo;
        $this->complaintService = $complaintService;
    }

    /**
     * عرض شكاوى الجهة
     */
    public function listForAgency(Request $request)
    {
        $agencyId = $request->user()->government_agency_id;
        $status = $request->get('status');

        $complaints = Complaint::where('government_agency_id', $agencyId)
            ->when($status, fn($q) => $q->where('status', $status))
            ->orderByDesc('created_at')
            ->with(['user', 'type'])
            ->get();

        return response()->json($complaints);
    }

    public function show($id)
    {
    $employee = auth()->user();

    // الشكوى فقط من نفس الجهة يلي يبشتغل فيها الموظف
    $complaint = Complaint::where('id', $id)
        ->where('government_agency_id', $employee->government_agency_id)
        ->with([
            'user:id,first_name,middle_name,last_name,phone',
            'type:id,name',
            'media',
            'history' => function ($query) {
                $query->orderBy('created_at', 'asc');
            }
        ])
        ->first();

    if (!$complaint) {
        return response()->json(['message' => 'Complaint not found'], 404);
    }

    return response()->json([
        'message' => 'Success',
        'complaint' => $complaint
    ]);
    }


    /**
     * قفل الشكوى لمدة 15 دقيقة
     */
    public function lockComplaint(Request $request, $id)
    {
        $employee = $request->user();
        $complaint = Complaint::where('id', $id)->first();

        if (!$complaint) return response()->json(['message' => 'Complaint not found'], 404);

        if ($complaint->government_agency_id !== $employee->government_agency_id)
            return response()->json(['message' => 'Forbidden'], 403);

        // Check lock status
        if ($complaint->locked_by && $complaint->locked_by != $employee->id) {
            // If lock expired → free it
            if ($complaint->lock_expires_at && Carbon::now()->greaterThan($complaint->lock_expires_at)) {
                $complaint->locked_by = null;
                $complaint->lock_expires_at = null;
                $complaint->save();
            } else {
                return response()->json(['message' => 'Complaint locked by another employee'], 423);
            }
        }

        // Lock for current employee
        $complaint->locked_by = $employee->id;
        $complaint->lock_expires_at = Carbon::now()->addMinutes(15);
        $complaint->save();

        DB::table('complaint_histories')->insert([
            'complaint_id' => $complaint->id,
            'action'       => 'lock',
            'new_value'    => $employee->id,
            'performed_by' => $employee->id,
            'created_at'   => now()
        ]);

        return response()->json(['message' => 'Complaint locked for 15 minutes']);
    }

    /**
     * تحديث حالة الشكوى
     */
    public function updateStatus(Request $request, $id)
    {
    $employee = $request->user();
    $complaint = Complaint::where('id', $id)->first();

    if (!$complaint) return response()->json(['message' => 'Not found'], 404);

    if ($complaint->government_agency_id !== $employee->government_agency_id)
        return response()->json(['message' => 'Forbidden'], 403);

    // Must be locked by this employee
    if ($complaint->locked_by !== $employee->id)
        return response()->json(['message' => 'You must lock complaint first'], 423);

    $newStatus = $request->get('status');
    $note      = $request->get('note');

    $oldStatus = $complaint->status;
    $complaint->status = $newStatus;
    $complaint->save();

    DB::table('complaint_histories')->insert([
        'complaint_id' => $complaint->id,
        'action'       => 'status_change',
        'old_value'    => $oldStatus,
        'new_value'    => $newStatus,
        'note'         => $note,
        'performed_by' => $employee->id,
        'created_at'   => now()
    ]);

    // Insert Notification 
    DB::table('notifications')->insert([
        'user_id'           => $complaint->user_id,
        'sender_id'         => $employee->id,
        'title'             => 'تغيير حالة الشكوى',
        'message'           => "تم تغيير حالة شكواك إلى: {$newStatus}",
        'notification_type' => 'info',
        'notifiable_id'     => $complaint->id,
        'notifiable_type'   => Complaint::class,
        'created_at'        => now(),
        'updated_at'        => now(),
    ]);

    return response()->json(['message' => 'Status updated']);
    }

    public function addInternalNote(Request $request, $id)
    {
    $request->validate([
        'note' => 'required|string'
    ]);

    $complaint = Complaint::findOrFail($id);

    // Ensure complaint is locked by this employee
    if ($complaint->locked_by != auth()->id()) {
        return response()->json(['message' => 'You must lock complaint first'], 403);
    }

    $note = $complaint->notes()->create([
        'employee_id' => auth()->id(),
        'note'        => $request->note,
    ]);

    return response()->json([
        'message' => 'Note added successfully',
        'note'    => $note
    ], 201);
    }


    /**
     * طلب معلومات إضافية من المواطن
     */
    public function requestInfo(Request $request, $id)
    {
        $employee = $request->user();
        $message = $request->message;

        $complaint = Complaint::where('id', $id)->first();
        if (!$complaint) return response()->json(['message' => 'Not found'], 404);

        DB::table('complaint_histories')->insert([
            'complaint_id' => $complaint->id,
            'action'       => 'request_more_info',
            'new_value'    => $message,
            'note'         => 'Employee requested more info',
            'performed_by' => $employee->id,
            'created_at'   => now()
        ]);

        DB::table('notifications')->insert([
            //'id'              => Str::id(),
            'user_id'           => $complaint->user_id,
            'sender_id'         => $employee->id,
            'title'             => 'طلب معلومات إضافية',
            'message'           => $message,
            'notification_type' => 'info',
            'notifiable_id'     => $complaint->id,
            'notifiable_type'   => Complaint::class,
            'created_at'        => now(),
            'updated_at'        => now()
        ]);

        return response()->json(['message' => 'Request sent']);
    }

    // اعطاء الشكوى لموظف اهر 
    public function assignComplaint(Request $request, $id)
    {
        $v = Validator::make($request->all(), [
            'assignee_id' => 'required|exists:users,id'
        ]);
        if ($v->fails()) return response()->json(['errors'=>$v->errors()],422);

        $complaint = $this->complaintRepo->findById($id);
        if (!$complaint) return response()->json(['message'=>'Not found'],404);

        // تأكد أن الموظف ينتمي لنفس الجهة
        $assignee = \App\Models\User::find($request->input('assignee_id'));
        if (!$assignee || $assignee->government_agency_id != $request->user()->government_agency_id) {
            return response()->json(['message'=>'Assignee must belong to the same agency'],403);
        }

        $this->complaintService->assign($complaint->id, $assignee->id, $request->user()->id);

        // سجل إشعار للمواطن
        DB::table('notifications')->insert([
            //'id' => (string) \Illuminate\Support\Str::id(),
            'user_id' => $complaint->user_id,
            'sender_id' => $request->user()->id,
            'title' => 'تم تحويل الشكوى إلى موظف آخر',
            'message' => "شكواك {$complaint->reference_code} تم تحويلها إلى موظف",
            'notification_type' => 'info',
            'notifiable_id' => $complaint->id,
            'notifiable_type' => \App\Models\Complaint::class,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return response()->json(['message'=>'Assigned']);
    }

    public function viewExtraInfo(Request $request, $id)
    {
    $employee = $request->user();

    $complaint = Complaint::find($id);
    if (!$complaint) return response()->json(['message'=>'Not found'], 404);

    if ($complaint->government_agency_id !== $employee->government_agency_id) {
        return response()->json(['message'=>'Forbidden'], 403);
    }

    $extras = $complaint->extraInfo()->with('sender')->orderByDesc('created_at')->get();

    return response()->json(['extra_info' => $extras]);
    }
}


