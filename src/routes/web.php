<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\StampController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminAttendanceController;
use App\Http\Controllers\AdminStaffController;

Route::middleware('auth')->group(function () {
    Route::get('/attendance', [AttendanceController::class, 'add']);
    Route::get('/attendance/list', [AttendanceController::class, 'list']);
    Route::get('/attendance/detail/{id}', [AttendanceController::class, 'detail']);
    Route::get('/stamp/list', [StampController::class, 'list']);
});

// Route::group(function () {
    Route::get('/admin/login', [AdminAuthController::class, 'login']);
    Route::get('/admin/attendance/list', [AdminAttendanceController::class, 'list']);
    Route::get('/admin/attendance/{id}', [AdminAttendanceController::class, 'show']);
    Route::get('/admin/staff/list', [AdminStaffController::class, 'list']);
    Route::get('/admin/staff/{id}', [AdminStaffController::class, 'show']);
// });
