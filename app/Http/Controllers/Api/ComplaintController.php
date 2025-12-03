<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\GovernmentAgency;
use App\Models\ComplaintType;
use App\Services\ComplaintService;
use App\Services\MediaService;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use App\Models\Complaint;
use App\Models\ComplaintExtraInfo;
use Illuminate\Support\Str;
class ComplaintController extends Controller
{
    protected $complaintService;
    protected $mediaService;

    public function __construct(ComplaintService $complaintService, MediaService $mediaService)
    {
        $this->complaintService = $complaintService;
        $this->mediaService = $mediaService;
    }

    public function index(Request $request)
    {
        return response()->json(
            $this->complaintService->getMyComplaints($request->user()->id)
        );
    }

    public function store(Request $request)
    {
        $v = Validator::make($request->all(), [
            'agency_id'            => 'required|integer|exists:government_agencies,id',
            'complaint_type'       => 'required|string',
            'other_complaint_type' => 'nullable|string',
            'description'          => 'required|string',
            'latitude'             => 'required|string',
            'longitude'            => 'required|string',
            'files.*'              => 'nullable|file|max:10240'
        ]);

        if ($v->fails()) {
            return response()->json(['errors' => $v->errors()], 422);
        }

        $data = $v->validated();

        // 1) جلب الجهة
        $agency = GovernmentAgency::find($data['agency_id']);

        if (!$agency) {
            return response()->json(['message' => 'Agency not found'], 404);
        }

        // 2) تحديد نوع الشكوى
        if ($data['complaint_type'] !== 'other') {

            $complaintType = ComplaintType::where('government_agency_id', $agency->id)
                                           ->where('name', $data['complaint_type'])
                                           ->first();

            if (!$complaintType) {
                return response()->json(['message' => 'Complaint type invalid'], 422);
            }

        } else {

            if (!$data['other_complaint_type']) {
                return response()->json(['message' => 'other_complaint_type is required'], 422);
            }

            $complaintType = ComplaintType::create([
                'government_agency_id' => $agency->id,
                'name'                 => $data['other_complaint_type'],
                'is_other_option'      => true
            ]);
        }

        // 3) بيانات الشكوى الأساسية
        $payload = [
            'user_id'             => $request->user()->id,
            'government_agency_id'=> $agency->id,
            'complaint_type_id'   => $complaintType->id,
            'description'         => $data['description'],
            'latitude'            => $data['latitude'],
            'longitude'           => $data['longitude'],
            'reference_code'      => strtoupper(uniqid()),
            'status'              => 'new'
        ];

        // 4) إنشاء الشكوى
        $complaint = $this->complaintService->create($payload);

        // 5) رفع الملفات
        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $this->mediaService->upload(
                    $complaint->id,
                    $file,
                    $request->user()->id
                );
            }
        }

        return response()->json([
            'message'   => 'Complaint created successfully',
            'complaint' => $complaint
        ], 201);
    }

    public function show($id)
    {
        $complaint = $this->complaintService->findById($id);
        return $complaint 
            ? response()->json($complaint)
            : response()->json(['message' => 'Not found'], 404);
    }

    public function submitAdditionalInfo(Request $request, $id)
    {
    $user = $request->user();

    $complaint = Complaint::find($id);
    if (!$complaint) return response()->json(['message'=>'Not found'], 404);

    // Validate
    $v = Validator::make($request->all(), [
        'text' => 'nullable|string',
        'files.*' => 'file|max:10240' // max 10MB each
    ]);
    if ($v->fails()) return response()->json(['errors'=>$v->errors()], 422);

    $filesMeta = [];
    if ($request->hasFile('files')) {
        foreach ($request->file('files') as $file) {
            $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs("complaints/{$complaint->id}/extra", $filename, 'public');
            $filesMeta[] = [
                'path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'mime' => $file->getMimeType(),
                'size' => $file->getSize(),
            ];
        }
    }

    $extra = ComplaintExtraInfo::create([
        'complaint_id' => $complaint->id,
        'sender_id' => $user->id,
        'sender_type' => 'citizen',
        'text' => $request->input('text'),
        'files' => $filesMeta
    ]);

    // Optionally notify employees of this agency:
    // dispatch notification insert or event

    return response()->json(['message'=>'Additional info submitted','extra'=>$extra],201);
    }
    // public function submitAdditionalInfo(Request $request, $id)
    // {
    //     $v = Validator::make($request->all(), [
    //         'message' => 'required|string',
    //         'files.*' => 'nullable|file|max:10240'
    //     ]);

    //     if ($v->fails()) {
    //         return response()->json(['errors'=>$v->errors()],422);
    //     }

    //     $complaint = $this->complaintService->findById($id);
    //     if (!$complaint) return response()->json(['message'=>'Not found'],404);

    //     DB::table('complaint_histories')->insert([
    //         'complaint_id' => $complaint->id,
    //         'action'       => 'citizen_additional_info',
    //         'new_value'    => $request->message,
    //         'performed_by' => $request->user()->id,
    //         'created_at'   => now()
    //     ]);

    //     if ($request->hasFile('files')) {
    //         foreach ($request->file('files') as $file) {
    //             $this->mediaService->upload($complaint->id, $file, $request->user()->id);
    //         }
    //     }

    //     return response()->json(['message'=>'Additional info submitted']);
    // }

    public function listComplaintTypes($agencyId)
    {
        $types = ComplaintType::where('government_agency_id', $agencyId)->get();

        return response()->json([
            'message' => 'Types loaded',
            'data'    => $types
        ]);
    }
}

// namespace App\Http\Controllers\Api;

// use App\Http\Controllers\Controller;
// use Illuminate\Http\Request;
// use App\Models\GovernmentAgency;
// use App\Models\ComplaintType;
// use App\Services\ComplaintService;
// use App\Services\MediaService;
// use Illuminate\Support\Facades\Validator;
// use Illuminate\Support\Facades\DB;

// class ComplaintController extends Controller
// {
//     protected $complaintService;
//     protected $mediaService;

//     public function __construct(ComplaintService $complaintService, MediaService $mediaService)
//     {
//         $this->complaintService = $complaintService;
//         $this->mediaService = $mediaService;
//     }
    
//     /**
//      * المواطن يشاهد قائمة شكاويه
//      */
//     public function index(Request $request)
//     {
//         $user = $request->user();
//         return response()->json(
//             $this->complaintService->getMyComplaints($user->id)
//         );
//     }

//     /**
//      * إنشاء شكوى جديدة (فلو المواطن)
//      */
//     public function store(Request $request)
//     {
//         $v = Validator::make($request->all(), [
//             'agency_id'            => 'required|integer|exists:government_agencies,id',
//             'complaint_type'       => 'required|string',
//             'other_complaint_type' => 'nullable|string',
//             'description'          => 'required|string',
//             'latitude'             => 'required|string',
//             'longitude'            => 'required|string',
//             'files.*'              => 'nullable|file|max:10240'
//         ]);

//         if ($v->fails()) {
//             return response()->json(['errors' => $v->errors()], 422);
//         }

//         $data = $v->validated();

//         // 1) نحصل على الجهة عبر الاسم
//         $agency = GovernmentAgency::find($request->agency_id);//GovernmentAgency::where('name', $data['agency_name'])->first();

//         if (!$agency) {
//             return response()->json(['message' => 'Agency not found'], 404);
//         }

//         // 2) تحديد نوع الشكوى
        
//         $complaintType = null;

//         if ($data['complaint_type'] !== 'other') {
//             // تحقق من النوع داخل قاعدة البيانات
//             $complaintType = ComplaintType::where('government_agency_id', $agency->id)
//                                            ->where('name', $data['complaint_type'])
//                                            ->first();

//             if (!$complaintType) {
//                 return response()->json(['message' => 'Complaint type invalid'], 422);
//             }

//         } else {
//             // إنشاء نوع جديد لأن المواطن اختار أخرى 
//             if (!$data['other_complaint_type']) {
//                 return response()->json(['message' => 'other_complaint_type is required'], 422);
//             }

//             $complaintType = ComplaintType::create([
//                 'government_agency_id' => $agency->id,
//                 'name'                 => $data['other_complaint_type'],
//                 'is_other_option'      => true
//             ]);
//         }

//         // 3) بناء بيانات الشكوى الأساسية
//         $payload = [
//             'user_id'             => $request->user()->id,
//             'government_agency_id'=> $agency->id,
//             'complaint_type_id'   => $complaintType->id,
//             'description'         => $data['description'],
//             'latitude'            => $data['latitude'],
//             'longitude'           => $data['longitude'],
//             'reference_code'      => strtoupper(uniqid()),
//             'status'              => 'new'
//         ];

//         // 4) إنشاء الشكوى
//         $complaint = $this->complaintService->create($payload);

//         // 5) رفع الملفات
//         if ($request->hasFile('files')) {
//             foreach ($request->file('files') as $file) {
//                 $this->mediaService->upload(
//                     $complaint->id,
//                     $file,
//                     $request->user()->id
//                 );
//             }
//         }

//         return response()->json([
//             'message'   => 'Complaint created successfully',
//             'complaint' => $complaint
//         ], 201);
//     }

//     /**
//      * عرض شكوى واحدة عبر UUID
//      */
//     public function show($uuid)
//     {
//         $complaint = $this->complaintService->findByUuid($uuid);

//         if (!$complaint) {
//             return response()->json(['message' => 'Not found'], 404);
//         }

//         return response()->json($complaint);
//     }

//     /**
//      * المواطن يرسل معلومات إضافية
//      */
//     public function submitAdditionalInfo(Request $request, $uuid)
//     {
//         $v = Validator::make($request->all(), [
//             'message' => 'required|string',
//             'files.*' => 'nullable|file|max:10240'
//         ]);

//         if ($v->fails()) {
//             return response()->json(['errors'=>$v->errors()],422);
//         }

//         $complaint = $this->complaintService->findByUuid($uuid);
//         if (!$complaint) return response()->json(['message'=>'Not found'],404);

//         DB::table('complaint_histories')->insert([
//             'complaint_id' => $complaint->id,
//             'action'       => 'citizen_additional_info',
//             'new_value'    => $request->message,
//             'performed_by' => $request->user()->id,
//             'created_at'   => now()
//         ]);

//         if ($request->hasFile('files')) {
//             foreach ($request->file('files') as $file) {
//                 $this->mediaService->upload($complaint->id, $file, $request->user()->id);
//             }
//         }

//         return response()->json(['message'=>'Additional info submitted']);
//     }
    
//     public function listComplaintTypes($agencyId)
//     {
//     $types = ComplaintType::where('agency_id', $agencyId)->get();

//     return ApiResponse::success('Types loaded', $types);
//     }

// }
