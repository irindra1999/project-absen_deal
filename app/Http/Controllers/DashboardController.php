<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Attendance;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function adminDashboard()
    {
        $totalTeachers = User::where('role', '!=', 'admin')->count();

        $today = now()->toDateString();

        // Hitung jumlah hadir berdasarkan check_in yang tidak null
        $presentToday = Attendance::whereDate('date', $today)
            ->whereNotNull('check_in')
            ->count();

        $attendanceRate = $totalTeachers > 0 ? round(($presentToday / $totalTeachers) * 100) : 0;

        // Ambil data absensi hari ini untuk ditampilkan di tabel
        $todayAttendances = Attendance::with('user')
            ->whereDate('date', $today)
            ->get();

        return view('admin.dashboard', [
            'totalTeachers' => $totalTeachers,
            'presentToday' => $presentToday,
            'attendanceRate' => $attendanceRate,
            'todayAttendances' => $todayAttendances,
        ]);
    }

    public function userDashboard()
    {
        $user = Auth::user();

        $today = now()->toDateString();

        $todayAttendance = Attendance::where('user_id', $user->id)
            ->whereDate('date', $today)
            ->first();

        $recentAttendances = Attendance::where('user_id', $user->id)
            ->orderByDesc('date')
            ->take(5)
            ->get();

        return view('user.dashboard', [
            'todayAttendance' => $todayAttendance,
            'recentAttendances' => $recentAttendances,
        ]);
    }
}
