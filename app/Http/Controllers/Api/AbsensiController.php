<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\User;
use App\Models\Attendance;

class AbsensiController extends Controller
{
    public function scan(Request $request)
    {
        $request->validate([
            'unique_key' => 'required|string',
        ]);

        $now = Carbon::now('Asia/Jakarta');
        $today = $now->toDateString();

        $startTime = Carbon::createFromTimeString('07:00', 'Asia/Jakarta');
        $endTime = Carbon::createFromTimeString('18:00', 'Asia/Jakarta');
        $lateLimit = Carbon::createFromTimeString('08:00', 'Asia/Jakarta'); // batas datang on-time

        if (!$now->between($startTime, $endTime)) {
            return response()->json([
                'success' => false,
                'message' => 'Absensi ditutup. Silakan datang antara jam 07:00 - 18:00.',
            ], 403);
        }

        $user = User::where('unique_key', $request->unique_key)->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'QR Code tidak valid.',
            ], 404);
        }

        $attendance = Attendance::where('user_id', $user->id)
            ->where('attendance_date', $today)
            ->first();

        if (!$attendance) {
            // Absen pertama → check-in
            $status = $now->gt($lateLimit) ? 'late' : 'present';

            Attendance::create([
                'user_id' => $user->id,
                'attendance_date' => $today,
                'check_in' => $now->toTimeString(),
                'status' => $status,
            ]);

            return response()->json([
                'success' => true,
                'message' => "Absensi Datang dicatat. Status: " . ucfirst($status),
                'check_in' => $now->format('H:i'),
                'check_out' => null,
                'status' => $status,
            ]);
        }

        if (!$attendance->check_out) {
            // Absen kedua → check-out
            $attendance->update([
                'check_out' => $now->toTimeString(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Absensi Pulang dicatat.',
                'check_in' => $attendance->check_in,
                'check_out' => $now->format('H:i'),
                'status' => $attendance->status,
            ]);
        }

        // Sudah absen dua kali
        return response()->json([
            'success' => false,
            'message' => 'Absensi hari ini telah selesai.',
            'check_in' => $attendance->check_in,
            'check_out' => $attendance->check_out,
            'status' => $attendance->status,
        ], 403);
    }
}
