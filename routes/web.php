<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/admin/login', [AuthController::class, 'showAdminLoginForm'])->name('superadmin.login');
Route::post('/admin/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Authenticated User Routes (Karyawan)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\DashboardUserController::class, 'index'])->name('dashboard');

    // Profile routes
    Route::get('/profile', [\App\Http\Controllers\UserProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [\App\Http\Controllers\UserProfileController::class, 'update'])->name('profile.update');

    // Pengajuan routes
    Route::get('/pengajuan', [\App\Http\Controllers\PengajuanController::class, 'index'])->name('pengajuan.index');
    Route::get('/pengajuan/create', [\App\Http\Controllers\PengajuanController::class, 'create'])->name('pengajuan.create');
    Route::post('/pengajuan', [\App\Http\Controllers\PengajuanController::class, 'store'])->name('pengajuan.store');

    // Attendance routes (User) - GPS based
    Route::post('/attendance/clock-in', [\App\Http\Controllers\AttendanceController::class, 'clockIn'])->name('attendance.clock-in');
    Route::post('/attendance/clock-out', [\App\Http\Controllers\AttendanceController::class, 'clockOut'])->name('attendance.clock-out');

    // Notification routes
    Route::get('/notifications', [\App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [\App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [\App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
});

// Authenticated Superadmin Routes
Route::middleware(['auth', 'role:superadmin'])->group(function () {
    Route::get('/admin/dashboard', [\App\Http\Controllers\DashboardAdminController::class, 'index'])->name('superadmin.dashboard');

    // Manajemen Karyawan
    Route::get('/admin/karyawan', [\App\Http\Controllers\EmployeeController::class, 'index'])->name('superadmin.karyawan.index');
    Route::get('/admin/karyawan/create', [\App\Http\Controllers\EmployeeController::class, 'create'])->name('superadmin.karyawan.create');
    Route::post('/admin/karyawan', [\App\Http\Controllers\EmployeeController::class, 'store'])->name('superadmin.karyawan.store');
    Route::delete('/admin/karyawan/{id}', [\App\Http\Controllers\EmployeeController::class, 'destroy'])->name('superadmin.karyawan.destroy');

    // Manajemen Pengajuan
    Route::get('/admin/pengajuan', [\App\Http\Controllers\AdminPengajuanController::class, 'index'])->name('superadmin.pengajuan.index');
    Route::patch('/admin/pengajuan/{id}', [\App\Http\Controllers\AdminPengajuanController::class, 'updateStatus'])->name('superadmin.pengajuan.update');

    // Manajemen Absensi
    Route::get('/admin/absensi', [\App\Http\Controllers\AdminAttendanceController::class, 'index'])->name('superadmin.absensi.index');
    Route::post('/admin/absensi/manual', [\App\Http\Controllers\AdminAttendanceController::class, 'storeManual'])->name('superadmin.absensi.manual');

    // Setting (Lokasi + Jam Kerja)
    Route::get('/admin/setting', [\App\Http\Controllers\SettingController::class, 'index'])->name('superadmin.setting');
    Route::post('/admin/setting', [\App\Http\Controllers\SettingController::class, 'store'])->name('superadmin.setting.store');
});
