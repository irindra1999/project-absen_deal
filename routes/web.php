<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SubmissionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\IpWhitelistController;
use App\Http\Controllers\TimeManagementController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ReportController;
// ========================
// AUTH ROUTES (Laravel Breeze/Auth assumed)
// ========================

// require __DIR__.'/auth.php'; // Commented out - auth routes not needed for testing

// ========================
// AUTH ROUTES (Basic)
// ========================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Password Reset Routes
Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

// Remove public registration routes - only admin can register users now
// Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
// Route::post('/register', [AuthController::class, 'register'])->name('register.post');

// ========================
// ROOT ROUTE
// ========================
Route::get('/', function () {
    return view('welcome');
})->name('home');

// ========================
// DASHBOARD
// ========================
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return auth()->user()->role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('user.dashboard');
    })->name('dashboard');

    Route::get('/admin/dashboard', [DashboardController::class, 'adminDashboard'])->name('admin.dashboard');
    Route::get('/user/dashboard', [DashboardController::class, 'userDashboard'])->name('user.dashboard');

    // ========================
    // ATTENDANCE ROUTES
    // ========================
    Route::get('/absensi', [AttendanceController::class, 'index'])->name('absensi.index');
    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index'); // Alias for compatibility
    Route::post('/absensi/check-in', [AttendanceController::class, 'checkIn'])->name('attendance.checkin');
    Route::post('/absensi/check-out', [AttendanceController::class, 'checkOut'])->name('attendance.checkout');
    Route::get('/riwayat', [AttendanceController::class, 'riwayat'])->name('absensi.riwayat');
    Route::get('/attendance/riwayat', [AttendanceController::class, 'riwayat'])->name('attendance.riwayat'); // Alias for compatibility

    // ========================
    // ADMIN ATTENDANCE PANEL
    // ========================
    Route::prefix('admin')->middleware('can:is_admin')->group(function () {
        Route::get('/absensi', [AttendanceController::class, 'adminIndex'])->name('admin.absensi.index');
        Route::get('/attendance', [AttendanceController::class, 'adminIndex'])->name('admin.attendance.index'); // Alias for compatibility
        Route::get('/absensi/user/{id}', [AttendanceController::class, 'showUserAttendance'])->name('admin.absensi.user');
        Route::get('/attendance/user/{id}', [AttendanceController::class, 'showUserAttendance'])->name('admin.attendance.user'); // Alias for compatibility
        Route::delete('/absensi/{id}', [AttendanceController::class, 'destroy'])->name('admin.absensi.delete');
        Route::delete('/attendance/{id}', [AttendanceController::class, 'destroy'])->name('admin.attendance.delete'); // Alias for compatibility
        
    });

    // ========================
    // LOCATION ROUTES (Admin)
    // ========================
    Route::prefix('admin/location')->middleware('can:is_admin')->group(function () {
        Route::get('/', [LocationController::class, 'index'])->name('admin.location.index');
        Route::get('/edit', [LocationController::class, 'edit'])->name('admin.location.edit');
        Route::put('/update', [LocationController::class, 'update'])->name('admin.location.update');
    });

    // ========================
    // USERS (Admin Management)
    // ========================
    Route::prefix('admin/users')->middleware('can:is_admin')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('admin.users.index');
        Route::get('/create', [UserController::class, 'create'])->name('admin.users.create');
        Route::post('/', [UserController::class, 'store'])->name('admin.users.store');
        Route::get('/{id}/edit', [UserController::class, 'edit'])->name('admin.users.edit');
        Route::put('/{id}', [UserController::class, 'update'])->name('admin.users.update');
        Route::delete('/{id}', [UserController::class, 'destroy'])->name('admin.users.destroy');
    });

    // ========================
    // IP WHITELIST (Admin Management)
    // ========================
    Route::prefix('admin/ip-whitelist')->middleware('can:is_admin')->group(function () {
        Route::get('/', [IpWhitelistController::class, 'index'])->name('admin.ip-whitelist.index');
        Route::get('/create', [IpWhitelistController::class, 'create'])->name('admin.ip-whitelist.create');
        Route::post('/', [IpWhitelistController::class, 'store'])->name('admin.ip-whitelist.store');
        Route::get('/{id}/edit', [IpWhitelistController::class, 'edit'])->name('admin.ip-whitelist.edit');
        Route::put('/{id}', [IpWhitelistController::class, 'update'])->name('admin.ip-whitelist.update');
        Route::delete('/{id}', [IpWhitelistController::class, 'destroy'])->name('admin.ip-whitelist.destroy');
        Route::get('/check-current-ip', [IpWhitelistController::class, 'checkCurrentIp'])->name('admin.ip-whitelist.check-current');
    });

    // ========================
    // SUBMISSIONS (Izin/Sakit/Cuti)
    // ========================
    Route::get('/pengajuan', [SubmissionController::class, 'index'])->name('submission.index');
    Route::get('/pengajuan/create', [SubmissionController::class, 'create'])->name('submission.create');
    Route::post('/pengajuan/store', [SubmissionController::class, 'store'])->name('submission.store');
    Route::get('/pengajuan/{id}', [SubmissionController::class, 'show'])->name('submission.show');
    Route::get('/pengajuan/{id}/edit', [SubmissionController::class, 'edit'])->name('submission.edit');
    Route::put('/pengajuan/{id}', [SubmissionController::class, 'update'])->name('submission.update');
    Route::delete('/pengajuan/{id}', [SubmissionController::class, 'destroy'])->name('submission.destroy');
    
    // User Submission History
    Route::get('/riwayat-pengajuan', [SubmissionController::class, 'userHistory'])->name('user.submissions.index');
    
    // Alternative route names for absensi.izin
    Route::get('/absensi/izin', [SubmissionController::class, 'index'])->name('absensi.izin');
    Route::get('/absensi/izin/create', [SubmissionController::class, 'create'])->name('absensi.izin.create');
    Route::post('/absensi/izin/store', [SubmissionController::class, 'store'])->name('absensi.izin.store');
    Route::post('/absensi/izin/submit', [SubmissionController::class, 'store'])->name('absensi.izin.submit'); // Alias for compatibility

    Route::prefix('admin/submissions')->middleware('can:is_admin')->group(function () {
        Route::get('/', [SubmissionController::class, 'adminIndex'])->name('admin.submissions.index');
        Route::get('/{id}/download', [SubmissionController::class, 'downloadFile'])->name('admin.submissions.download');
        Route::put('/{submission}/status', [SubmissionController::class, 'updateStatus'])->name('admin.submissions.updateStatus');
    });

    // ========================
    // ADMIN REPORTS (Laporan)
    // ========================
    Route::prefix('admin/laporan')->middleware('can:is_admin')->group(function () {
        Route::get('/', [ReportController::class, 'attendanceReport'])->name('admin.laporan.index');
        Route::get('/export', [ReportController::class, 'exportAttendanceReport'])->name('admin.laporan.export');
    });

    // ========================
    // MONTHLY REPORTS (Rekap Bulanan)
    // ========================
    Route::prefix('admin/reports')->middleware('can:is_admin')->group(function () {
        // Attendance Reports
        Route::get('/attendance', [ReportController::class, 'attendanceReport'])->name('admin.reports.attendance');
        Route::post('/attendance/generate', [ReportController::class, 'generateAttendanceReport'])->name('admin.reports.attendance.generate');
        Route::get('/attendance/export', [ReportController::class, 'exportAttendanceReport'])->name('admin.reports.attendance.export');
        
        // Submission Reports
        Route::get('/submission', [ReportController::class, 'submissionReport'])->name('admin.reports.submission');
        Route::post('/submission/generate', [ReportController::class, 'generateSubmissionReport'])->name('admin.reports.submission.generate');
        Route::get('/submission/export', [ReportController::class, 'exportSubmissionReport'])->name('admin.reports.submission.export');
        //DELETE USER NYA DI ABSEN BULANAN//
        Route::delete('/submission/{id}', [UserController::class, 'destroy'])->name('users.destroy');
        //DELETE USER DI REKAP PENGAJUAN//
        // Admin hapus
Route::delete('/admin/submissions/{id}', [SubmissionController::class, 'adminDestroy'])
    ->name('admin.submissions.destroy');


    });

    // ========================
    // USER PROFILE
    // ========================
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'editOwn'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'updateOwn'])->name('profile.update');

    // ========================
    // PROFILE (Data Guru/Staff Detail)
    // ========================
    Route::prefix('admin/profile')->middleware('can:is_admin')->group(function () {
        Route::get('/{id}', [ProfileController::class, 'edit'])->name('admin.profile.edit');
        Route::put('/{id}', [ProfileController::class, 'update'])->name('admin.profile.update');
    });
    
// ========================
// KELOLA WAKTU
// ========================
Route::prefix('admin/time-management')->middleware('can:is_admin')->group(function () {
    Route::get('/', [TimeManagementController::class, 'index'])->name('admin.time-management.index');
    Route::get('/create', [TimeManagementController::class, 'create'])->name('admin.time-management.create');
    Route::post('/', [TimeManagementController::class, 'store'])->name('admin.time-management.store');
    Route::get('/{id}/edit', [TimeManagementController::class, 'edit'])->name('admin.time-management.edit');
    Route::put('/{id}', [TimeManagementController::class, 'update'])->name('admin.time-management.update');
    Route::delete('delete/{id}', [TimeManagementController::class, 'destroy'])->name('admin.time-management.destroy');
});
});