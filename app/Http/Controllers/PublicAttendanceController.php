<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Attendance;
use Illuminate\Support\Carbon;

class PublicAttendanceController extends Controller
{
    public function showForm()
    {
        return view('public.scan');
    }

    public function handle(Request $request)
    {
        $request->validate([
            'code' => 'required|string'
        ]);

        $now = Carbon::now();
        $startTime = Carbon::createFromTime(7, 0, 0);
        $endTime = Carbon::createFromTime(18, 0, 0);

        if ($now->lt($startTime) || $now->gt($endTime)) {
            return response()->json([
                'message' => 'Absensi ditutup.',
                'type' => 'error'
            ], 403);
        }

        $user = User::where('unique_key', $request->code)->first();

        if (!$user) {
            return response()->json([
                'message' => 'QR Code tidak valid.',
                'type' => 'error'
            ], 404);
        }

        $today = Carbon::today();
        $attendance = Attendance::where('user_id', $user->id)
            ->whereDate('attendance_date', $today)
            ->first();

        if (!$attendance) {
            $status = $now->lt(Carbon::createFromTime(8, 0, 0)) ? 'present' : 'late';

            Attendance::create([
                'user_id' => $user->id,
                'attendance_date' => $today,
                'check_in' => $now->format('H:i:s'),
                'status' => $status,
            ]);

            return response()->json([
                'message' => "Selamat Datang, {$user->name}! Absen masuk berhasil dicatat.",
                'type' => 'success'
            ]);
        }

        if (is_null($attendance->check_out)) {
            $attendance->update([
                'check_out' => $now->format('H:i:s'),
            ]);

            return response()->json([
                'message' => "Sampai Jumpa, {$user->name}! Absen pulang berhasil dicatat.",
                'type' => 'success'
            ]);
        }

        return response()->json([
            'message' => "{$user->name}, Anda sudah melakukan absensi datang dan pulang hari ini.",
            'type' => 'info'
        ]);
    }
}
