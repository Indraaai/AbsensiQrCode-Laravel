<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\QrController;
use App\Http\Controllers\Admin\AttendanceMonitorController;
use App\Http\Controllers\Admin\AttendanceReportController;
use App\Http\Controllers\Member\ProfileController as MemberProfileController;
use App\Http\Controllers\Api\AbsensiController;
use App\Http\Controllers\PublicAttendanceController;

/*
|--------------------------------------------------------------------------
| Public Route
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('public/scan');
});

/*
|--------------------------------------------------------------------------
| QR Scan View (tanpa otentikasi)
|--------------------------------------------------------------------------
*/
Route::get('/scan-absen', [PublicAttendanceController::class, 'showForm'])->name('absensi.scan');
Route::post('/scan-absen', [PublicAttendanceController::class, 'handle'])->name('absensi.submit');

/*
|--------------------------------------------------------------------------
| Dashboard Redirect Berdasarkan Role
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    $user = Auth::user();

    return match ($user->role) {
        'admin' => redirect()->route('admin.dashboard'),
        default => redirect()->route('member.dashboard'),
    };
})->middleware(['auth', 'verified'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Default Profile Routes (Laravel default)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/qr-codes/{id}/download', [QrController::class, 'download'])->name('qr.download');
});

/*
|--------------------------------------------------------------------------
| Admin Routes (prefix: admin, middleware: auth + admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', fn() => view('admin.dashboard'))->name('dashboard');

    Route::resource('users', UserController::class);

    Route::get('/qr-codes', [QrController::class, 'index'])->name('qr.index');

    Route::get('/attendance/today', [AttendanceMonitorController::class, 'index'])->name('attendance.today');
    Route::get('/attendance/live', [AttendanceMonitorController::class, 'liveData'])->name('attendance.live');

    Route::get('/attendance/report', [AttendanceReportController::class, 'index'])->name('attendance.report');
    Route::get('/attendance/report/export/csv', [AttendanceReportController::class, 'exportCsv'])->name('attendance.report.export.csv');
});

/*
|--------------------------------------------------------------------------
| Member Routes (prefix: member, middleware: auth + verified + profile.complete)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified', 'profile.complete'])->prefix('member')->name('member.')->group(function () {
    Route::get('/dashboard', fn() => view('member.dashboard'))->name('dashboard');

    Route::get('/profile', [MemberProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [MemberProfileController::class, 'update'])->name('profile.update');
});

/*
|--------------------------------------------------------------------------
| Lengkapi Profil Pertama Kali
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/member/complete-profile', [MemberProfileController::class, 'completeForm'])->name('member.profile.complete');
    Route::post('/member/complete-profile', [MemberProfileController::class, 'completeSubmit'])->name('member.profile.submit');
});

/*
|--------------------------------------------------------------------------
| Auth (Laravel Breeze/Fortify/etc.)
|--------------------------------------------------------------------------
*/
require __DIR__ . '/auth.php';
