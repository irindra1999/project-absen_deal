<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\Location;
use App\Models\IpWhitelist;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\TimeManagement;

class AttendanceController extends Controller
{
public function index()
{
    $location = Location::first();
    $timeSetting = TimeManagement::latest()->first(); // ambil settingan terbaru

    return view('absensi.index', compact('location', 'timeSetting'));
}

    public function checkIn(Request $request)
    {
        $user = Auth::user();
        $latitude = $request->latitude;
        $longitude = $request->longitude;

        // Validasi IP Address Cek apakah IP termasuk whitelist
        $clientIp = $this->getClientIp($request);
        if (!IpWhitelist::isInAllowedRange($clientIp)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Akses ditolak. IP Address Anda (' . $clientIp . ') tidak terdaftar dalam whitelist sekolah.',
                    'error_code' => 'IP_NOT_ALLOWED'
                ], 403);
            }
            return back()->with('error', 'Akses ditolak. IP Address Anda (' . $clientIp . ') tidak terdaftar dalam whitelist sekolah. Pastikan Anda terhubung ke jaringan sekolah.');
        }

        $school = Location::first();
        $distance = $this->haversineDistance($latitude, $longitude, $school->latitude, $school->longitude);

        //dd([
            //'user_lat' => $latitude,
            //'user_lng' => $longitude,
            //'school_lat' => $school->latitude,
            //'school_lng' => $school->longitude,
            //'distance_km' => $distance,
        //]);

        if ($distance > $school->radius) { // Menggunakan radius yang dapat dikonfigurasi
            return back()->with('error', 'Terlalu jauh dari lokasi sekolah! Jarak Anda: ' . round($distance, 2) . ' km, maksimal: ' . $school->radius . ' km');
        }

        $today = Carbon::today()->toDateString();

        $attendance = Attendance::firstOrCreate(
            ['user_id' => $user->id, 'date' => $today],
            ['latitude' => $latitude, 'longitude' => $longitude]
        );

        if ($attendance->check_in) {
            return back()->with('info', 'Anda sudah check-in hari ini.');
        }

        // Tentukan status berdasarkan waktu check-in
        // ✅ Ambil pengaturan waktu terbaru
        $timeSetting = TimeManagement::latest()->first();
        if (!$timeSetting) {
            return back()->with('error', 'Pengaturan jam masuk/pulang belum diset.');
        }

        $startTime = Carbon::parse($timeSetting->waktu_mulai); // jam masuk
        $endTime   = Carbon::parse($timeSetting->waktu_selesai); // jam pulang
        $currentTime = now();

        // ✅ Tentukan status berdasarkan waktu check-in
        $status = 'ontime'; // default
        if ($currentTime->gt($startTime)) {
            $status = 'late'; // terlambat jika lewat jam masuk
        }

        // ✅ Validasi rentang waktu kerja (masih bisa absen sampai jam pulang)
        if ($currentTime->gt($endTime)) {
            return back()->with('error', 'Anda tidak bisa absen. Jam kerja sudah berakhir pukul ' . $endTime->format('H:i'));
        }

        // ✅ Simpan absensi dengan status yang tepat
        $attendance->update([
            'check_in' => $currentTime,
            'distance' => $distance,
            'status' => $status,
        ]);

        return back()->with('success', 'Check-in berhasil!');
    }

    //Checkout / Pulang
    public function checkOut(Request $request)
    {
        $user = Auth::user();
        $today = Carbon::today()->toDateString();

        $attendance = Attendance::where('user_id', $user->id)->where('date', $today)->first();

        if (!$attendance) {
            return back()->with('error', 'Belum check-in!');
        }

        if ($attendance->check_out) {
            return back()->with('info', 'Sudah check-out.');
        }

        // Tentukan status berdasarkan waktu check-out
        // ✅ Ambil pengaturan waktu terbaru
        $timeSetting = TimeManagement::latest()->first();
        if (!$timeSetting) {
            return back()->with('error', 'Pengaturan jam masuk/pulang belum diset.');
        }

        $endTime = Carbon::parse($timeSetting->waktu_selesai); // jam pulang
        $currentTime = now();

        // ✅ Tentukan status checkout berdasarkan waktu
        $checkoutStatus = $attendance->status; // mulai dengan status check-in
        
        if ($currentTime->lt($endTime)) {
            // Jika checkout sebelum jam pulang, tandai sebagai pulang awal
            if ($checkoutStatus == 'ontime') {
                $checkoutStatus = 'early_leave';
            } elseif ($checkoutStatus == 'late') {
                $checkoutStatus = 'late_early_leave'; // terlambat masuk dan pulang awal
            }
        }
        // Jika checkout setelah atau tepat jam pulang, status tetap seperti semula

        // ✅ Update absensi
        $attendance->update([
            'check_out' => $currentTime,
            'status' => $checkoutStatus,
        ]);



        return back()->with('success', 'Check-out berhasil!');
    }

    private function haversineDistance($lat1, $lon1, $lat2, $lon2)
{
    $earthRadius = 6371000; // dalam meter

    $dLat = deg2rad($lat2 - $lat1);
    $dLon = deg2rad($lon2 - $lon1);

    $a = sin($dLat / 2) ** 2 +
        cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
        sin($dLon / 2) ** 2;

    $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

    return $earthRadius * $c; // hasil dalam meter
}

    /**
     * Mendapatkan IP address client lokal (prioritas IP private/lokal)
     */
    private function getClientIp(Request $request)
    {
        // Prioritaskan REMOTE_ADDR untuk mendapatkan IP lokal langsung
        $ip = $_SERVER['REMOTE_ADDR'] ?? $request->ip();
        
        // Jika IP adalah loopback (127.0.0.1), coba cari IP lokal yang sebenarnya
        if ($ip === '127.0.0.1' || $ip === '::1') {
            // Coba dapatkan IP lokal dari network interface
            $localIp = $this->getLocalNetworkIp();
            if ($localIp) {
                return $localIp;
            }
        }
        
        // Validasi IP dan pastikan bisa menerima IP private range
        if (filter_var($ip, FILTER_VALIDATE_IP)) {
            return $ip;
        }
        
        // Fallback ke Laravel's request IP
        return $request->ip();
    }

    /**
     * Mendapatkan IP lokal dari network interface
     */
    private function getLocalNetworkIp()
    {
        // Untuk Windows, gunakan ipconfig
        if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
            $output = shell_exec('ipconfig | findstr /i "IPv4"');
            if ($output) {
                preg_match('/(\d+\.\d+\.\d+\.\d+)/', $output, $matches);
                if (isset($matches[1]) && $matches[1] !== '127.0.0.1') {
                    return $matches[1];
                }
            }
        } else {
            // Untuk Linux/Unix
            $output = shell_exec("hostname -I | awk '{print $1}'");
            if ($output) {
                $ip = trim($output);
                if (filter_var($ip, FILTER_VALIDATE_IP) && $ip !== '127.0.0.1') {
                    return $ip;
                }
            }
        }
        
        return null;
    }

    public function riwayat()
    {
        $user = auth()->user();
        $attendances = $user->attendances()->latest()->get();

        return view('attendance.riwayat', compact('attendances'));
    }

    // ========== ADMIN AREA ==========

    // Menampilkan daftar absensi semua user
    public function adminIndex(Request $request)
    {
        $query = Attendance::with('user')->orderByDesc('date');

        // Filter tanggal jika dikirim
        if ($request->has('tanggal')) {
            $query->whereDate('date', $request->tanggal);
        }

        $attendances = $query->paginate(15);

        return view('admin.attendance.index', compact('attendances'));
    }

    // Menampilkan detail absensi per user
    public function showUserAttendance($user_id)
    {
        $user = User::findOrFail($user_id);
        $attendances = Attendance::where('user_id', $user_id)
            ->orderByDesc('date')
            ->paginate(15);

        return view('admin.attendance.show', compact('user', 'attendances'));
    }

    public function reportIndex()
    {
        return view('report'); // atau logic lain
    }

    // Menghapus satu data absensi
    public function destroy($id)
    {
        $attendance = Attendance::findOrFail($id);
        $attendance->delete();

        return back()->with('success', 'Data absensi berhasil dihapus.');
    }

    //pengaturan waktu// baru tambahan

    public function store(Request $request)
{
    $userId = auth()->id();
    $currentTime = Carbon::now()->format('H:i');

    // Ambil pengaturan waktu terbaru
    $timeSetting = TimeManagement::latest()->first();

    if (!$timeSetting) {
        return back()->with('error', 'Pengaturan waktu belum diset.');
    }

    $start = $timeSetting->waktu_mulai;
    $end   = $timeSetting->waktu_selesai;

    // Tentukan status
    if ($currentTime < $start) {
        $status = 'Terlalu Awal';
    } elseif ($currentTime > $end) {
        $status = 'Diluar Jam';
    } elseif ($currentTime > $start && $currentTime <= $end) {
        $status = 'Hadir';
    }

    // Simpan absensi
    Attendance::create([
        'user_id' => $userId,
        'tanggal' => Carbon::today()->toDateString(),
        'jam' => $currentTime,
        'status' => $status
    ]);

    return redirect()->back()->with('success', 'Absensi berhasil disimpan.');
}

}
