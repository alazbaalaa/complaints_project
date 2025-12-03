<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\ComplaintController;
use App\Http\Controllers\Api\EmployeeController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\MediaController;
use App\Http\Controllers\Api\RegistrationController;
use App\Http\Controllers\Api\ComplaintTypeController;

/*
|--------------------------------------------------------------------------
| AUTH (OTP + LOGIN)
|--------------------------------------------------------------------------
*/
Route::get('alaa', function () {
    return view('welcome');
});

Route::prefix('auth')->group(function () {

    // إرسال رمز OTP
    Route::post('/send-otp', [RegistrationController::class, 'sendOtp']);

    // التحقق من OTP + إكمال التسجيل
    Route::post('/verify-otp', [RegistrationController::class, 'verifyOtpAndRegister']);

    // تسجيل الدخول
    Route::post('/login', [AuthController::class, 'login']);
    
    // تسجيل الخروج
    Route::post('/logout', [AuthController::class, 'logout']);

});

// authenticated routes
Route::middleware(['auth:sanctum', 'ensure.active'])->group(function () {

    // citizen routes
    Route::middleware(['role:citizen'])->group(function () {

        // انشاء شكوى
        Route::post('/complaints', [ComplaintController::class, 'store']);

        //عرض شكاويي 
        Route::get('/my/complaints', [ComplaintController::class, 'index']);

        //عرض الشكاوي لجهة معينة
        Route::get('/complaints/{id}', [ComplaintController::class, 'show']);

        //اضافة معلومات حسب الجهة 
        Route::post('/complaints/{id}/additional-info', [ComplaintController::class, 'submitAdditionalInfo']);

        //ارسال فايل 
        Route::post('/complaints/{id}/media', [MediaController::class, 'upload']);

        //
        Route::get('/notifications', [NotificationController::class, 'index']);
        //
        Route::post('/notifications/{id}/read', [NotificationController::class, 'markRead']);
        // اختيار جهة ما 
        Route::get('/agencies', [AdminController::class, 'listAgencies']);
        // اختيار نوع شكوى 
        Route::get('/agencies/{id}/complaint-types', [ComplaintTypeController::class, 'forAgency']);
    });

    // employee
    Route::middleware(['role:employee'])->prefix('dashboard')->group(function () {

        // عرض ليستة الشكاوي 
        Route::get('/complaints', [EmployeeController::class, 'listForAgency']);

        Route::get('/complaints/{id}', [EmployeeController::class, 'show']);

        //فقل الشكوى 
        Route::post('/complaints/{id}/lock', [EmployeeController::class, 'lockComplaint']);

        //تحديث الحالة من نوع لنوع حسب الحالي 
        Route::put('/complaints/{id}/status', [EmployeeController::class, 'updateStatus']);

        Route::post('/complaints/{id}/notes', [EmployeeController::class, 'addInternalNote']);

        //طلب معلومات من المواطن 
        Route::post('/complaints/{id}/request-info', [EmployeeController::class, 'requestInfo']);

        //رفع ميديا لجهة اعلى 
        Route::post('/complaints/{id}/media', [MediaController::class, 'upload']);

        // تسليم الشكوى لموظف ثاني 
        Route::post('/complaints/{id}/assign', [EmployeeController::class, 'assignComplaint']);

        Route::get('/complaints/{id}/extra-info', [EmployeeController::class, 'viewExtraInfo']);// new

    });

    // admin (supervisor)
    Route::middleware(['role:super_admin'])->prefix('super_admin')->group(function () {
        // admin CRUD agencies
        //عرض الوكالات (الجهات)
        Route::get('/agencies', [AdminController::class, 'listAgencies']);

        // عرض انواع الشكاوي لجهة معينة
        Route::get('/agencies/{id}/complaint-types', [ComplaintTypeController::class, 'forAgency']);

        //انشاء موظف
        Route::post('/employees', [AdminController::class, 'createEmployee']);

        //انشاؤ جهة جديدة 
        Route::post('/agencies', [AdminController::class, 'createAgency']);

        //تعديل جهة ما 
        Route::put('/agencies/{id}', [AdminController::class, 'updateAgency']);

        //حذف جهة 
        Route::delete('/agencies/{id}', [AdminController::class, 'deleteAgency']);

        // manage employees
        // عرض جميع الموظفين
        Route::get('/employees', [AdminController::class, 'listEmployees']);

        // تعديل ملف موظف 
        Route::put('/employees/{id}', [AdminController::class, 'updateEmployee']);

        //حذف الموظف
        Route::delete('/employees/{id}', [AdminController::class, 'deleteEmployee']);

        //توقيف موظف
        Route::put('/users/{id}/active', [AdminController::class, 'toggleUserActive']);

        // complaint types CRUD for super admin
        Route::post('/complaint-types', [ComplaintTypeController::class, 'store']);
        Route::put('/complaint-types/{id}', [ComplaintTypeController::class, 'update']);
        Route::delete('/complaint-types/{id}', [ComplaintTypeController::class, 'destroy']);

        // الاحصائيات والتقارير 
        Route::get('/reports/overview', [AdminController::class, 'reportOverview']);// need for input (from=2025-01-01&to=2025-12-31)

        Route::get('/reports/export/csv', [AdminController::class, 'exportCsv']);
        Route::get('/reports/export/pdf', [AdminController::class, 'exportPdf']);

    });

});
