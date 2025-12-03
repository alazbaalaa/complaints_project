<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\Interfaces\AgencyRepositoryInterface;
use App\Repositories\Interfaces\UserRepositoryInterface;
use App\Models\GovernmentAgency;
use App\Models\ComplaintType;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use PDF; // facade for barryvdh/laravel-dompdf

// class AdminController extends Controller
// {
//     /**
//      * -------------------------------
//      * إدارة الجهات Government Agencies
//      * -------------------------------
//      */

//     // GET: /api/admin/agencies
//     public function listAgencies()
//     {
//         return response()->json(GovernmentAgency::with('address')->get());
//     }

//     // POST: /api/admin/agencies
//     public function createAgency(Request $request)
//     {
//         $v = Validator::make($request->all(), [
//             'agency_name' => 'required|string|unique:government_agencies,agency_name',
//             'email'       => 'required|email',
//             'phone'       => 'required|string',
//             'description' => 'nullable|string'
//         ]);

//         if ($v->fails())
//             return response()->json(['errors' => $v->errors()], 422);

//         $agency = GovernmentAgency::create($v->validated());

//         return response()->json(['message' => 'Agency created', 'agency' => $agency], 201);
//     }

//     // PUT: /api/admin/agencies/{id}
//     public function updateAgency(Request $request, $id)
//     {
//         $agency = GovernmentAgency::find($id);
//         if (!$agency) return response()->json(['message' => 'Not found'], 404);

//         $v = Validator::make($request->all(), [
//             'agency_name' => 'sometimes|string|unique:government_agencies,agency_name,' . $id,
//             'email'       => 'sometimes|email',
//             'phone'       => 'sometimes|string',
//             'description' => 'sometimes|string'
//         ]);

//         if ($v->fails())
//             return response()->json(['errors' => $v->errors()], 422);

//         $agency->update($v->validated());

//         return response()->json(['message' => 'Updated', 'agency' => $agency]);
//     }

//     // DELETE: /api/admin/agencies/{id}
//     public function deleteAgency($id)
//     {
//         $agency = GovernmentAgency::find($id);
//         if (!$agency) return response()->json(['message' => 'Not found'], 404);

//         $agency->delete();

//         return response()->json(['message' => 'Deleted']);
//     }


//     /**
//      * ----------------------------------
//      * إدارة الموظفين Employees Management
//      * ----------------------------------
//      */

//     // GET: /api/admin/employees
//     public function listEmployees()
//     {
//         return response()->json(
//             User::whereHas('roles', fn($q) => $q->where('name', 'employee'))
//                 ->with('governmentAgency')
//                 ->get()
//         );
//     }

//     // POST: /api/admin/employees
//     public function createEmployee(Request $request)
//     {
//         $v = Validator::make($request->all(), [
//             'first_name'           => 'required|string',
//             'last_name'            => 'required|string',
//             'email'                => 'required|email|unique:users,email',
//             'password'             => 'required|min:6',
//             'government_agency'    => 'required|string|exists:government_agencies,agency_name'
//         ]);

//         if ($v->fails())
//             return response()->json(['errors' => $v->errors()], 422);

//         // Get agency by name
//         $agency = GovernmentAgency::where('agency_name', $request->government_agency)->first();

//         $user = User::create([
//             'first_name'          => $request->first_name,
//             'last_name'           => $request->last_name,
//             'email'               => $request->email,
//             'password'            => Hash::make($request->password),
//             'government_agency_id'=> $agency->id,
//             'is_active'           => true
//         ]);

//         $user->assignRole('employee');

//         return response()->json(['message' => 'Employee created', 'employee' => $user], 201);
//     }

//     // DELETE: /api/admin/employees/{id}
//     public function deleteEmployee($id)
//     {
//         $user = User::find($id);
//         if (!$user) return response()->json(['message' => 'Not found'], 404);

//         if ($user->hasRole('admin'))
//             return response()->json(['message' => 'Cannot delete admin'], 403);

//         $user->delete();

//         return response()->json(['message' => 'Employee deleted']);
//     }


//     /**
//      * -------------------------------------
//      * إدارة أنواع الشكاوى Complaint Types
//      * -------------------------------------
//      */

//     // GET: /api/admin/complaint-types?agency=XYZ
//     public function listComplaintTypes(Request $request)
//     {
//         $agencyName = $request->get('agency');

//         if (!$agencyName)
//             return response()->json(['message' => 'agency parameter required'], 422);

//         $agency = GovernmentAgency::where('agency_name', $agencyName)->first();
//         if (!$agency) return response()->json(['message'=>'Agency not found'],404);

//         return response()->json(
//             ComplaintType::where('government_agency_id', $agency->id)->get()
//         );
//     }

//     // POST: /api/admin/complaint-types
//     public function createComplaintType(Request $request)
//     {
//         $v = Validator::make($request->all(), [
//             'agency_name' => 'required|string|exists:government_agencies,agency_name',
//             'name'        => 'required|string',
//             'description' => 'nullable|string'
//         ]);

//         if ($v->fails())
//             return response()->json(['errors' => $v->errors()], 422);

//         $agency = GovernmentAgency::where('agency_name', $request->agency_name)->first();

//         $type = ComplaintType::create([
//             'government_agency_id' => $agency->id,
//             'name'                 => $request->name,
//             'description'          => $request->description
//         ]);

//         return response()->json(['message' => 'Complaint type created', 'type' => $type], 201);
//     }

//     // DELETE: /api/admin/complaint-types/{id}
//     public function deleteComplaintType($id)
//     {
//         $type = ComplaintType::find($id);
//         if (!$type) return response()->json(['message' => 'Not found'], 404);

//         $type->delete();

//         return response()->json(['message' => 'Deleted']);
//     }


//     /**
//      * ------------------------------
//      * التقارير Reports (v1 simplified)
//      * ------------------------------
//      */

//     // GET: /api/admin/reports/complaints?agency=X&period=2025-01
//     public function complaintsReport(Request $request)
//     {
//         $agencyName = $request->get('agency');

//         $agency = GovernmentAgency::where('agency_name', $agencyName)->first();
//         if (!$agency) return response()->json(['message'=>'Agency not found'],404);

//         $month = $request->get('period');

//         // تقرير بسيط - عدد الشكاوى لهذه الجهة في فترة محددة
//         $count = \App\Models\Complaint::where('government_agency_id', $agency->id)
//             ->when($month, fn($q) => $q->whereMonth('created_at', substr($month, 5)))
//             ->count();

//         return response()->json([
//             'agency' => $agencyName,
//             'period' => $month ?? 'all',
//             'count'  => $count
//         ]);
//     }
// }

class AdminController extends Controller
{
    protected $agencyRepo;
    protected $userRepo;

    public function __construct(AgencyRepositoryInterface $agencyRepo, UserRepositoryInterface $userRepo)
    {
        $this->agencyRepo = $agencyRepo;
        $this->userRepo = $userRepo;
    }

    // list agencies (public for admin)
    public function listAgencies()
    {
        return response()->json($this->agencyRepo->all());
    }

    // create employee (existing)
    public function createEmployee(Request $request)
    {
        $v = Validator::make($request->all(), [
            'first_name'=>'required',
            'last_name'=>'required',
            'email'=>'required|email|unique:users,email',
            'password'=>'required|min:6',
            'government_agency_id'=>'required|exists:government_agencies,id'
        ]);
        if ($v->fails()) return response()->json(['errors'=>$v->errors()],422);

        $data = $v->validated();
        $data['password'] = bcrypt($data['password']);
        $data['is_active'] = true;
        $user = $this->userRepo->create($data);
        $user->assignRole('employee');

        return response()->json(['message'=>'Employee created','user'=>$user],201);
    }

    // Create agency
    // public function createAgency(Request $request)
    // {
    //     $v = Validator::make($request->all(), [
    //         'agency_name' => 'required|string',
    //         'email' => 'nullable|email',
    //         'phone' => 'nullable|string',
    //         'description' => 'nullable|string'
    //     ]);
    //     if ($v->fails()) return response()->json(['errors'=>$v->errors()],422);

    //     $agency = GovernmentAgency::create($v->validated());
    //     return response()->json(['message'=>'Agency created','agency'=>$agency],201);
    // }

    public function createAgency(Request $request)
{
    $validated = $request->validate([
        'agency_name' => 'required|string',
        'description' => 'nullable|string',
        'complaint_types' => 'nullable|array',
        'complaint_types.*.name' => 'required_with:complaint_types|string',
    ]);

    // إنشاء الجهة
    $agency = GovernmentAgency::create([
        'agency_name' => $validated['agency_name'],
        'description' => $validated['description'] ?? null,
    ]);

    // إنشاء أنواع الشكاوى إن وُجدت
    if (!empty($validated['complaint_types'])) {
        foreach ($validated['complaint_types'] as $type) {
            ComplaintType::create([
                'government_agency_id' => $agency->id,   // إلزامي
                'name' => $type['name']
            ]);
        }
    } else {
        // إنشاء نوع افتراضي إذا لم يرسل المشرف أي أنواع
        ComplaintType::create([
            'government_agency_id' => $agency->id,
            'name' => 'General Complaint'
        ]);
    }

    return response()->json([
        'message' => 'Agency created successfully',
        'agency' => $agency
    ]);
}


    // عرض جميع الموظفين
    public function listEmployees()
    {
    // إحضار كل المستخدمين الذين لديهم دور employee
    $employees = \App\Models\User::role('employee')->get();

    return response()->json([
        'status' => true,
        'employees' => $employees
    ]);
    }

    // public function listEmployees()
    // {
    //     $employees = \App\Models\User::whereHas('roles', function($q){
    //     $q->where('name', 'employee');
    // })
    // ->with('governmentAgency')
    // ->orderBy('created_at', 'DESC')
    // ->get();

    // return response()->json([
    //     'message' => 'Employees loaded',
    //     'data' => $employees
    // ]);
    // }


    // Update agency
    public function updateAgency(Request $request, $id)
    {
        $agency = GovernmentAgency::find($id);
        if (!$agency) return response()->json(['message'=>'Not found'],404);

        $v = Validator::make($request->all(), [
            'agency_name' => 'sometimes|string',
            'email' => 'nullable|email',
            'phone' => 'nullable|string',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean'
        ]);
        if ($v->fails()) return response()->json(['errors'=>$v->errors()],422);

        $agency->update($v->validated());
        return response()->json(['message'=>'Agency updated','agency'=>$agency]);
    }

    // Delete agency
    public function deleteAgency($id)
    {
        $agency = GovernmentAgency::find($id);
        if (!$agency) return response()->json(['message'=>'Not found'],404);

        $agency->delete();
        return response()->json(['message'=>'Agency deleted']);
    }

    // Update employee (admin)
    public function updateEmployee(Request $request, $id)
    {
        $v = Validator::make($request->all(), [
            'first_name' => 'sometimes|string',
            'last_name' => 'sometimes|string',
            'email' => 'sometimes|email|unique:users,email,'.$id,
            'phone' => 'sometimes|string|unique:users,phone,'.$id,
            'government_agency_id' => 'nullable|exists:government_agencies,id',
            'is_active' => 'nullable|boolean',
            'role' => 'nullable|string'

        ]);
        if ($v->fails()) return response()->json(['errors'=>$v->errors()],422);

        $user = User::find($id);
        if (!$user) return response()->json(['message'=>'Not found'],404);

        $user->fill($v->validated());
        $user->save();

        // إذا أرسل role -> نغيره (نزيل كل الأدوار القديمة ونعطي الدور المرسل)
        if ($request->filled('role')) {
        $role = $request->input('role');
        // تحقق أن الدور موجود (أو أن المشرف سمح بإنشائه)
        if (\Spatie\Permission\Models\Role::where('name',$role)->exists()) {
            $user->syncRoles([$role]);
        } else {
            return response()->json(['message'=>'Role does not exist'],422);
        }
        }
        return response()->json(['message'=>'Employee updated','user'=>$user]);
    }

    // Delete employee
    public function deleteEmployee($id)
    {
        $user = User::find($id);
        if (!$user) return response()->json(['message'=>'Not found'],404);
        $user->delete();
        return response()->json(['message'=>'Employee deleted']);
    }

    // Activate / Deactivate user
    public function toggleUserActive(Request $request, $id)
    {
        $v = Validator::make($request->all(), [
            'is_active' => 'required|boolean'
        ]);
        if ($v->fails()) return response()->json(['errors'=>$v->errors()],422);

        $user = User::find($id);
        if (!$user) return response()->json(['message'=>'Not found'],404);
        $user->is_active = $request->input('is_active');
        $user->save();
        return response()->json(['message'=>'User updated','user'=>$user]);
    }

    // Basic reports example
    public function reportOverview(Request $request)
    {
    $from = $request->query('from');
    $to = $request->query('to');

    $query = \App\Models\Complaint::query();

    if ($from) $query->whereDate('created_at', '>=', $from);
    if ($to) $query->whereDate('created_at', '<=', $to);

    $total = $query->count();
    $by_status = \App\Models\Complaint::select('status', \DB::raw('count(*) as cnt'))
        ->groupBy('status')->pluck('cnt','status');

    $total_employees = \App\Models\User::role('employee')->count();
    $active_employees = \App\Models\User::role('employee')->where('is_active', true)->count();

    return response()->json([
        'total_complaints' => $total,
        'by_status' => $by_status,
        'total_employees' => $total_employees,
        'active_employees' => $active_employees
    ]);
    }

    public function exportCsv(Request $request)
    {
    $filename = 'complaints_export_'.date('Ymd_His').'.csv';
    $columns = ['id','reference_code','title','status','created_at','government_agency_id','user_id'];

    $callback = function() use ($columns) {
        $handle = fopen('php://output', 'w');
        fputcsv($handle, $columns);

        \App\Models\Complaint::orderBy('id')->chunk(200, function($rows) use ($handle) {
            foreach ($rows as $row) {
                fputcsv($handle, [
                    $row->id,
                    $row->reference_code,
                    $row->title,
                    $row->status,
                    $row->created_at,
                    $row->government_agency_id,
                    $row->user_id
                ]);
            }
        });

        fclose($handle);
    };

    return response()->stream($callback, 200, [
        "Content-Type" => "text/csv",
        "Content-Disposition" => "attachment; filename={$filename}"
    ]);
    }

    public function exportPdf(Request $request)
    {
    $complaints = \App\Models\Complaint::with(['user','type','governmentAgency'])->limit(500)->get();
    $pdf = PDF::loadView('exports.complaints_pdf', compact('complaints'));
    return $pdf->download('complaints_'.date('Ymd_His').'.pdf');
    }

}

