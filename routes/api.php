<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\RegistrationController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ComplaintController;
use App\Http\Controllers\Api\EmployeeController;
use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\MediaController;


/*
// USER (DEFAULT)
*/
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


/*
// PUBLIC ROUTES
*/

// Step 1: Send OTP
Route::post('auth/send-otp', [RegistrationController::class, 'sendOtp']);

// Step 2: Verify & Register
Route::post('auth/verify-register', [RegistrationController::class, 'verifyOtpAndRegister']);

// Login + Rate Limiter
Route::post('auth/login', [AuthController::class, 'login'])
    ->middleware('throttle:login');


// 
// CITIZEN ROUTES
// 
Route::middleware(['auth:sanctum', 'ensure.active'])->group(function () {

    Route::post('auth/logout', [AuthController::class, 'logout']);

    // Complaints
    Route::get('my-complaints', [ComplaintController::class, 'index']);
    Route::post('complaints', [ComplaintController::class, 'store']);
    Route::get('complaints/{uuid}', [ComplaintController::class, 'show']);
    Route::post('complaints/{uuid}/additional-info', [ComplaintController::class, 'submitAdditionalInfo']);

    // Media
    Route::post('complaints/{uuid}/media', [MediaController::class, 'upload']);

    // Notifications
    Route::get('notifications', [NotificationController::class, 'index']);
    Route::post('notifications/{id}/read', [NotificationController::class, 'markRead']);
});


// 
// EMPLOYEE ROUTES
// 
Route::middleware(['auth:sanctum', 'ensure.active', 'role:employee'])
    ->prefix('dashboard')
    ->group(function () {

        Route::get('complaints', [EmployeeController::class, 'listForAgency']);

        Route::post('complaints/{uuid}/lock', [EmployeeController::class, 'lockComplaint'])
            ->middleware('prevent.concurrent');

        Route::put('complaints/{uuid}/status', [EmployeeController::class, 'updateStatus'])
            ->middleware('prevent.concurrent');

        Route::post('complaints/{uuid}/request-info', [EmployeeController::class, 'requestInfo']);
    });


// 
// ADMIN ROUTES
// 
Route::middleware(['auth:sanctum', 'role:admin'])
    ->prefix('admin')
    ->group(function () {

        Route::post('employees', [AdminController::class, 'createEmployee']);

        Route::get('agencies', [AdminController::class, 'listAgencies']);
    });
