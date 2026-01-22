<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    /**
     * Display attendance report page
     */
    public function attendanceReport()
    {
        return view('admin.reports.attendance');
    }

    /**
     * Generate monthly attendance report
     */
    public function generateAttendanceReport(Request $request)
    {
        $request->validate([
            'month' => 'required|date_format:Y-m',
        ]);

        $month = $request->month;
        $startDate = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
        $endDate = Carbon::createFromFormat('Y-m', $month)->endOfMonth();

        // Get all users with their attendance data for the month
        $users = User::with(['attendances' => function($query) use ($startDate, $endDate) {
            $query->whereBetween('date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')]);
        }])->get();

        // Calculate attendance statistics
        $attendanceData = [];
        $totalWorkingDays = $this->getWorkingDaysInMonth($startDate, $endDate);

        foreach ($users as $user) {
            $attendances = $user->attendances;
            
            // Hitung berdasarkan status yang benar
            $presentDays = $attendances->whereIn('status', ['ontime', 'late', 'early_leave', 'late_early_leave'])->count();
            $lateDays = $attendances->whereIn('status', ['late', 'late_early_leave'])->count();
            $earlyLeaveDays = $attendances->whereIn('status', ['early_leave', 'late_early_leave'])->count();
            $ontimeDays = $attendances->where('status', 'ontime')->count();
            $absentDays = $attendances->where('status', 'absent')->count();
            
            // Hitung total hari tidak hadir (absent + tidak ada data absensi)
            $totalAbsentDays = $absentDays + ($totalWorkingDays - $attendances->count());
            
            $attendancePercentage = $totalWorkingDays > 0 ? round($presentDays / $totalWorkingDays * 100, 2) : 0;

            $attendanceData[] = [
                'id' => $user->id, // 🔥 tambahkan ini
                'name' => $user->name,
                'email' => $user->email,
                'present_days' => $presentDays,
                'ontime_days' => $ontimeDays,
                'late_days' => $lateDays,
                'early_leave_days' => $earlyLeaveDays,
                'absent_days' => $totalAbsentDays,
                'total_working_days' => $totalWorkingDays,
                'attendance_percentage' => $attendancePercentage,
                'attendances' => $attendances
            ];
        }

        return view('admin.reports.attendance-result', [
            'attendanceData' => $attendanceData,
            'month' => $month,
            'monthName' => $startDate->format('F Y'),
            'totalWorkingDays' => $totalWorkingDays
        ]);
    }

    /**
     * Display submission report page
     */
    public function submissionReport()
    {
        return view('admin.reports.submission');
    }

    /**
     * Generate monthly submission report
     */
    public function generateSubmissionReport(Request $request)
    {
        $request->validate([
            'month' => 'required|date_format:Y-m',
        ]);

        $month = $request->month;
        $startDate = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
        $endDate = Carbon::createFromFormat('Y-m', $month)->endOfMonth();

        // Get submissions for the month with user data
        $submissions = Submission::with('user')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->orderBy('created_at', 'desc')
            ->get();

        // Group submissions by status
        $submissionStats = [
            'total' => $submissions->count(),
            'pending' => $submissions->where('status', 'pending')->count(),
            'approved' => $submissions->where('status', 'approved')->count(),
            'rejected' => $submissions->where('status', 'rejected')->count(),
        ];

        // Group submissions by type
        $submissionByType = $submissions->groupBy('type')->map(function($group) {
            return $group->count();
        });

        // Group submissions by user
        $submissionByUser = $submissions->groupBy('user.name')->map(function($group) {
            return [
                'count' => $group->count(),
                'user' => $group->first()->user,
                'submissions' => $group
            ];
        });

        return view('admin.reports.submission-result', [
            'submissions' => $submissions,
            'submissionStats' => $submissionStats,
            'submissionByType' => $submissionByType,
            'submissionByUser' => $submissionByUser,
            'month' => $month,
            'monthName' => $startDate->format('F Y')
        ]);
    }

    /**
     * Export attendance report to Excel/CSV
     */
    public function exportAttendanceReport(Request $request)
    {
        $month = $request->month;
        $startDate = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
        $endDate = Carbon::createFromFormat('Y-m', $month)->endOfMonth();

        $users = User::with(['attendances' => function($query) use ($startDate, $endDate) {
            $query->whereBetween('date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')]);
        }])->get();

        $filename = 'rekap-absensi-' . $month . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($users, $startDate, $endDate) {
            $file = fopen('php://output', 'w');
            
            // Add BOM for UTF-8
            fwrite($file, "\xEF\xBB\xBF");
            
            // Header
            fputcsv($file, ['Nama', 'Email', 'Total Hadir', 'Tepat Waktu', 'Terlambat', 'Pulang Awal', 'Total Hari Kerja', 'Persentase Kehadiran']);
            
            $totalWorkingDays = $this->getWorkingDaysInMonth($startDate, $endDate);
            
            foreach ($users as $user) {
                $attendances = $user->attendances;
                
                // Hitung berdasarkan status yang benar
                $presentDays = $attendances->whereIn('status', ['ontime', 'late', 'early_leave', 'late_early_leave'])->count();
                $ontimeDays = $attendances->where('status', 'ontime')->count();
                $lateDays = $attendances->whereIn('status', ['late', 'late_early_leave'])->count();
                $earlyLeaveDays = $attendances->whereIn('status', ['early_leave', 'late_early_leave'])->count();
                $absentDays = $attendances->where('status', 'absent')->count();
                
                // Hitung total hari tidak hadir (absent + tidak ada data absensi)
                $totalAbsentDays = $absentDays + ($totalWorkingDays - $attendances->count());
                
                $attendancePercentage = $totalWorkingDays > 0 ? round($presentDays / $totalWorkingDays * 100, 2) : 0;
                
                fputcsv($file, [
                    $user->name,
                    $user->email,
                    $presentDays,
                    $ontimeDays,
                    $lateDays,
                    $earlyLeaveDays,
                    $presentDays, // Mengubah total hari kerja menjadi sama dengan total hadir
                    $attendancePercentage . '%'
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export submission report to Excel/CSV
     */
    public function exportSubmissionReport(Request $request)
    {
        $month = $request->month;
        $startDate = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
        $endDate = Carbon::createFromFormat('Y-m', $month)->endOfMonth();

        $submissions = Submission::with('user')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->orderBy('created_at', 'desc')
            ->get();

        $filename = 'rekap-pengajuan-' . $month . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($submissions) {
            $file = fopen('php://output', 'w');
            
            // Add BOM for UTF-8
            fwrite($file, "\xEF\xBB\xBF");
            
            // Header
            fputcsv($file, ['Nama', 'Email', 'Jenis Pengajuan', 'Tanggal Mulai', 'Tanggal Selesai', 'Alasan', 'Status', 'Tanggal Diajukan']);
            
            foreach ($submissions as $submission) {
                // Mapping status dari bahasa Inggris ke bahasa Indonesia
                $statusMapping = [
                    'pending' => 'menunggu',
                    'approved' => 'disetujui',
                    'rejected' => 'ditolak'
                ];
                
                fputcsv($file, [
                    $submission->user->name,
                    $submission->user->email,
                    ucfirst($submission->type),
                    $submission->start_date,
                    $submission->end_date,
                    $submission->reason,
                    ucfirst($statusMapping[$submission->status] ?? $submission->status),
                    $submission->created_at->format('Y-m-d H:i:s')
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Calculate working days in a month (excluding weekends)
     */
    private function getWorkingDaysInMonth($startDate, $endDate)
    {
        $workingDays = 0;
        $currentDate = $startDate->copy();
        
        while ($currentDate->lte($endDate)) {
            // Skip weekends (Saturday = 6, Sunday = 0)
            if (!in_array($currentDate->dayOfWeek, [0, 6])) {
                $workingDays++;
            }
            $currentDate->addDay();
        }
        
        return $workingDays;
    }
}