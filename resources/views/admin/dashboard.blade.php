@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container">
    <!-- Admin Header -->
    <div class="text-center mb-5">
        <h1 class="page-title">👨‍💼 Dashboard Admin</h1>
        <p class="lead text-muted">Selamat datang, <strong>{{ auth()->user()->name }}</strong>!</p>
        <div class="badge bg-success">{{ date('l, d F Y') }} - <span id="currentTimeHeader">{{ now()->format('H:i') }}</span> WIB</div>
    </div>

    <!-- Quick Stats -->
    <div class="row mb-5">
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card-stat">
                <i class="fas fa-users"></i>
                <div class="label">Total Staff & Guru</div>
                <div class="value">{{ $totalTeachers }}</div>
                <div class="description">Pengguna Terdaftar</div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card-stat" style="background: linear-gradient(135deg, #10b981, #059669);">
                <i class="fas fa-user-check"></i>
                <div class="label">Hadir Hari Ini</div>
                <div class="value">{{ $presentToday }}</div>
                <div class="description">Staff Masuk</div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card-stat" style="background: linear-gradient(135deg, #8b5cf6, #7c3aed);">
                <i class="fas fa-chart-line"></i>
                <div class="label">Tingkat Kehadiran</div>
                <div class="value">{{ $attendanceRate }}%</div>
                <div class="description">Persentase Hari Ini</div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card-stat" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                <i class="fas fa-clock"></i>
                <div class="label">Waktu Saat Ini</div>
                <div class="value" id="currentTimeStat">{{ now()->format('H:i') }}</div>
                <div class="description">WIB</div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-5">
        <div class="col-md-12">
            <div class="dashboard-section">
                <div class="d-flex align-items-center mb-4">
                    <h4 class="text-gradient mb-0">⚡ Aksi Cepat</h4>
                </div>
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('admin.absensi.index') }}" class="quick-action-card">
                            <div class="quick-action-icon">📊</div>
                            <div class="quick-action-title">Kelola Absensi</div>
                            <div class="quick-action-desc">Lihat & kelola data absensi</div>
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('admin.users.index') }}" class="quick-action-card">
                            <div class="quick-action-icon">👥</div>
                            <div class="quick-action-title">Kelola Pengguna</div>
                            <div class="quick-action-desc">Tambah & edit pengguna</div>
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('admin.submissions.index') }}" class="quick-action-card">
                            <div class="quick-action-icon">📝</div>
                            <div class="quick-action-title">Pengajuan</div>
                            <div class="quick-action-desc">Kelola izin & cuti</div>
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('admin.reports.attendance') }}" class="quick-action-card">
                            <div class="quick-action-icon">📈</div>
                            <div class="quick-action-title">Rekap Absen Bulanan</div>
                            <div class="quick-action-desc">Generate laporan</div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Today's Attendance -->
    <div class="dashboard-section">
        <div class="d-flex align-items-center mb-4">
            <h4 class="text-gradient mb-0">📋 Absensi Hari Ini</h4>
            <div class="ms-auto">
                <div class="d-flex gap-2">
                    <span class="badge bg-success">{{ $presentToday }} Hadir</span>
                    <span class="badge bg-warning">{{ $totalTeachers - $presentToday }} Belum Hadir</span>
                </div>
            </div>
        </div>
        
        @if($todayAttendances->count() > 0)
            <div class="table-responsive">
                <table class="table-dashboard">
                    <thead>
                        <tr>
                            <th>👤 Nama Staff/Guru</th>
                            <th>🕐 Check-in</th>
                            <th>🕐 Check-out</th>
                            <th>📊 Status</th>
                            <th>📍 Lokasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($todayAttendances as $a)
                            <tr>
                                <td>
                                    <div class="user-info">
                                        <strong>{{ $a->user->name }}</strong><br>
                                        <small class="text-muted">{{ $a->user->email }}</small>
                                    </div>
                                </td>
                                <td>
                                    @if($a->check_in)
                                        <span class="time-badge">{{ \Carbon\Carbon::parse($a->check_in)->format('H:i') }}</span><br>
                                        <small class="text-muted">{{ \Carbon\Carbon::parse($a->check_in)->format('d/m/Y') }}</small>
                                    @else
                                        <span class="text-muted">--:--</span>
                                    @endif
                                </td>
                                <td>
                                    @if($a->check_out)
                                        <span class="time-badge">{{ \Carbon\Carbon::parse($a->check_out)->format('H:i') }}</span><br>
                                        <small class="text-muted">{{ \Carbon\Carbon::parse($a->check_out)->format('d/m/Y') }}</small>
                                    @else
                                        <span class="text-muted">--:--</span>
                                    @endif
                                </td>
                                <td>
                                    @if($a->status == 'ontime')
                                        <span class="status-complete">✅ Tepat Waktu</span>
                                    @elseif($a->status == 'late')
                                        <span class="status-partial">⏰ Terlambat</span>
                                    @elseif($a->status == 'early_leave')
                                        <span class="status-warning">🏃 Pulang Awal</span>
                                    @elseif($a->status == 'late_early_leave')
                                        <span class="status-partial">⚠️ Terlambat & Pulang Awal</span>
                                    @elseif($a->status == 'absent')
                                        <span class="status-missing">❌ Tidak Hadir</span>
                                    @else
                                        <span class="status-missing">❓ Belum Diketahui</span>
                                    @endif
                                </td>
                                <td>
                                    @if($a->check_in && $a->check_out)
                                        @php
                                            $checkIn = \Carbon\Carbon::parse($a->check_in);
                                            $checkOut = \Carbon\Carbon::parse($a->check_out);
                                            $duration = $checkIn->diff($checkOut);
                                        @endphp
                             
                                    @else
                                        <span class="text-muted">--:--</span>
                                    @endif
                              
                                    @if($a->latitude && $a->longitude)
                                        <button class="btn btn-sm btn-outline-primary" onclick="showLocation({{ $a->latitude }}, {{ $a->longitude }})">
                                            📍 Lihat Lokasi
                                        </button>
                                    @else
                                        <span class="text-muted">Tidak ada data</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-5">
                <div class="empty-state">
                    <div class="empty-icon">📅</div>
                    <h5>Belum Ada Absensi Hari Ini</h5>
                    <p class="text-muted">Data absensi staff akan muncul di sini</p>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
function showLocation(lat, lng) {
    const url = `https://www.google.com/maps?q=${lat},${lng}`;
    window.open(url, '_blank');
}

// Update current time every second
function updateTime() {
    const now = new Date();
    const timeString = now.toLocaleTimeString('id-ID', {
        timeZone: 'Asia/Jakarta',
        hour12: false,
        hour: '2-digit',
        minute: '2-digit'
    });
    
    const headerTimeElement = document.getElementById('currentTimeHeader');
    const statTimeElement = document.getElementById('currentTimeStat');
    
    if (headerTimeElement) {
        headerTimeElement.textContent = timeString;
    }
    if (statTimeElement) {
        statTimeElement.textContent = timeString;
    }
}

// Update time immediately and then every second
updateTime();
setInterval(updateTime, 1000);
</script>
@endpush
