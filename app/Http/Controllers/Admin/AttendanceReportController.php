<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;
use App\Models\User;
use App\Models\Attendance;
use Illuminate\Support\Carbon;

class AttendanceReportController extends Controller
{
    public function index(Request $request)
    {
        $users = User::where('role', 'member')->get();
        $attendances = collect();

        $selectedUser = $request->input('user_id');
        $selectedMonth = $request->input('month');
        $selectedDate = $request->input('date');

        $reportTitle = 'Laporan Absensi'; // Default title

        if ($selectedDate) {
            // Filter berdasarkan tanggal spesifik
            $attendances = Attendance::with('user')
                ->when($selectedUser, fn($q) => $q->where('user_id', $selectedUser))
                ->whereDate('attendance_date', Carbon::parse($selectedDate))
                ->orderBy('attendance_date')
                ->get();

            $reportTitle = 'Tanggal ' . Carbon::parse($selectedDate)->translatedFormat('d F Y');
        } elseif ($selectedUser && $selectedMonth) {
            // Filter berdasarkan user dan bulan
            $attendances = Attendance::with('user')
                ->where('user_id', $selectedUser)
                ->whereMonth('attendance_date', Carbon::parse($selectedMonth)->month)
                ->whereYear('attendance_date', Carbon::parse($selectedMonth)->year)
                ->orderBy('attendance_date')
                ->get();

            $userName = optional(User::find($selectedUser))->name ?? 'Tidak diketahui';
            $reportTitle = "User: $userName, Bulan " . Carbon::parse($selectedMonth)->translatedFormat('F Y');
        }

        // Hitung total hadir dan telat
        $totalHadir = 0;
        $totalTelat = 0;
        $userRekap = [];

        foreach ($attendances as $a) {
            if ($a->status === 'present') {
                $totalHadir++;
            } elseif ($a->status === 'late') {
                $totalTelat++;
            }

            $uid = $a->user_id;
            if (!isset($userRekap[$uid])) {
                $userRekap[$uid] = [
                    'name' => $a->user->name,
                    'present' => 0,
                    'late' => 0,
                ];
            }

            if ($a->status === 'present') {
                $userRekap[$uid]['present']++;
            } elseif ($a->status === 'late') {
                $userRekap[$uid]['late']++;
            }
        }

        return view('admin.attendance.report', compact(
            'users',
            'attendances',
            'selectedUser',
            'selectedMonth',
            'selectedDate',
            'totalHadir',
            'totalTelat',
            'userRekap',
            'reportTitle'
        ));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $userId = $request->query('user_id');
        $month = $request->query('month');
        $date = $request->query('date');

        $attendances = Attendance::with('user')
            ->when($userId, fn($q) => $q->where('user_id', $userId))
            ->when($date, fn($q) => $q->whereDate('attendance_date', Carbon::parse($date)))
            ->when(!$date && $month, function ($q) use ($month) {
                $q->whereMonth('attendance_date', Carbon::parse($month)->month)
                    ->whereYear('attendance_date', Carbon::parse($month)->year);
            })
            ->orderBy('attendance_date')
            ->get();

        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=laporan-absensi.csv",
        ];

        $callback = function () use ($attendances) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Tanggal', 'Nama', 'Check In', 'Check Out', 'Status']);
            foreach ($attendances as $a) {
                fputcsv($handle, [
                    $a->attendance_date,
                    $a->user->name,
                    $a->check_in,
                    $a->check_out ?? '-',
                    $a->status,
                ]);
            }
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}
