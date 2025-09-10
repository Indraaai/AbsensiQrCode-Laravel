<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;

class AttendanceMonitorController extends Controller
{
    // Halaman utama absensi
    public function index()
    {
        return view('admin.attendance.today');
    }

    // Data JSON untuk AJAX polling
    public function liveData()
    {
        // Gunakan startOfDay() dan endOfDay() untuk akurasi
        $todayStart = Carbon::now()->startOfDay();
        $todayEnd = Carbon::now()->endOfDay();

        $attendances = Attendance::with('user')
            ->whereBetween('attendance_date', [$todayStart, $todayEnd])
            ->orderBy('check_in')
            ->get();

        return response()->json($attendances);
    }
}
