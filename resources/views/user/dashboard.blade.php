@extends('layouts.app')

@section('title', 'Dashboard Pengguna')

@section('content')
<div class="container">
    <!-- Welcome Header -->
    <div class="text-center mb-5">
        <h1 class="page-title">🏠 Dashboard</h1>
        <p class="lead text-muted">Selamat datang kembali, <strong>{{ auth()->user()->name }}</strong>!</p>
        <div class="badge bg-primary">{{ date('l, d F Y') }}</div>
    </div>

    <!-- Quick Stats -->
    <div class="row mb-5">
        <div class="col-md-4 mb-4 d-flex">
            <div class="card-stat w-100">
                <i class="fas fa-clock"></i>
                <div class="label">Check-in Hari Ini</div>
                <div class="value">{{ $todayAttendance && $todayAttendance->check_in 
                                    ? \Carbon\Carbon::parse($todayAttendance->check_in)->format('H:i:s') 
                                    : '--:--:--' }}</div>

            </div>
        </div>
        <div class="col-md-4 mb-4 d-flex">
            <div class="card-stat w-100">
                <i class="fas fa-sign-out-alt"></i>
                <div class="label">Check-out Hari Ini</div>
                <div class="value">{{ $todayAttendance && $todayAttendance->check_out 
                                     ? \Carbon\Carbon::parse($todayAttendance->check_out)->format('H:i:s') 
                                    : '--:--:--' }}
            </div>
            </div>
        </div>
        <div class="col-md-4 mb-4 d-flex">
            <div class="card-stat w-100">
                <i class="fas fa-user-check"></i>
                <div class="label">Status Hari Ini</div>

@if(!$todayAttendance)
    <span class="status-missing">Belum Absen</span>
@elseif($todayAttendance->check_in && !$todayAttendance->check_out)
    <span class="status-partial">Sedang Absen</span>
@elseif($todayAttendance->check_in && $todayAttendance->check_out)
    <span class="status-complete">Selesai Absen</span>
@else
    <span class="status-missing">Belum Absen</span>
@endif

<div class="value">
    @if($todayAttendance && $todayAttendance->check_in && $todayAttendance->check_out)
        @php
            $checkIn = \Carbon\Carbon::parse($todayAttendance->check_in);
            $checkOut = \Carbon\Carbon::parse($todayAttendance->check_out);
            $duration = $checkIn->diff($checkOut);
        @endphp
        {{ $duration->format('%h:%I') }}
    @elseif($todayAttendance && $todayAttendance->check_in && !$todayAttendance->check_out)
        ⏳
    @else
        --:--
    @endif
</div>

            </div>
        </div>
    </div>

    <!-- Today's Status Card -->
    <div class="dashboard-section mb-5">
        <div class="d-flex align-items-center mb-4">
            <h4 class="text-gradient mb-0">📊 Status Absensi Hari Ini</h4>
            <div class="ms-auto">
                <a href="{{ route('absensi.index') }}" class="btn btn-primary btn-sm">
                    ✅ Buka Form Absensi
                </a>
            </div>
        </div>
        
        @if($todayAttendance)
            <div class="row">
                <div class="col-md-6">
                    <div class="attendance-summary-card">
                        <div class="attendance-time">
                            <span class="time-label">Waktu Masuk</span>
                            <span class="time-value"> {{ $todayAttendance->check_in ? \Carbon\Carbon::parse($todayAttendance->check_in)->format('H:i:s') : '--:--:--' }}
                        </div>
                        <div class="attendance-status">
                            @if($todayAttendance->check_in)
                                <span class="badge bg-success">✅ Sudah Check-in</span>
                            @else
                                <span class="badge bg-warning">⏰ Belum Check-in</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="attendance-summary-card">
                        <div class="attendance-time">
                            <span class="time-label">Waktu Pulang</span>
                            <span class="time-value"> {{ $todayAttendance->check_out ? \Carbon\Carbon::parse($todayAttendance->check_out)->format('H:i:s') : '--:--:--' }}
                        </div>
                        <div class="attendance-status">
                            @if($todayAttendance->check_out)
                                <span class="badge bg-success">✅ Sudah Check-out</span>
                            @else
                                <span class="badge bg-warning">⏰ Belum Check-out</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="text-center py-5">
                <div class="empty-state">
                    <div class="empty-icon">📅</div>
                    <h5>Belum Ada Data Absensi</h5>
                    <p class="text-muted">Anda belum melakukan absensi hari ini</p>
                    <a href="{{ route('absensi.index') }}" class="btn btn-primary">
                        ✅ Mulai Absensi Sekarang
                    </a>
                </div>
            </div>
        @endif
    </div>

   <!-- Recent History -->
<div class="dashboard-section">
    <div class="d-flex align-items-center mb-4">
        <h4 class="text-gradient mb-0">📋 Riwayat Absensi Terbaru</h4>
        <div class="ms-auto">
            <a href="{{ route('absensi.riwayat') }}" class="btn btn-outline-primary btn-sm">
                📊 Lihat Semua Riwayat
            </a>
        </div>
    </div>
    
    @if($recentAttendances->count() > 0)
        <div class="table-responsive">
<table class="table-dashboard">
    <thead>
        <tr>
            <th>📅 Tanggal</th>
            <th>🕐 Check-in</th>
            <th>🕐 Check-out</th>
            <th>📊 Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach($recentAttendances as $a)
            <tr>
                <td>
                    <strong>{{ \Carbon\Carbon::parse($a->date)->format('d M Y') }}</strong><br>
                    <small class="text-muted">{{ \Carbon\Carbon::parse($a->date)->format('l') }}</small>
                </td>
                <td>
                    @if($a->check_in)
                        <span class="time-badge">{{ \Carbon\Carbon::parse($a->check_in)->format('H:i:s') }}</span>
                    @else
                        <span class="text-muted">--:--:--</span>
                    @endif
                </td>
                <td>
                    @if($a->check_out)
                        <span class="time-badge">{{ \Carbon\Carbon::parse($a->check_out)->format('H:i:s') }}</span>
                    @else
                        <span class="text-muted">--:--:--</span>
                    @endif
                </td>
                <td>
                    @if($a->status == 'ontime')
                        <span class="status-complete">Tepat Waktu</span>
                    @elseif($a->status == 'late')
                        <span class="status-partial">Terlambat</span>
                    @elseif($a->status == 'early_leave')
                        <span class="status-warning">Pulang Awal</span>
                    @elseif($a->status == 'absent')
                        <span class="status-missing">Tidak Hadir</span>
                    @else
                        @if($a->check_in || $a->check_out)
                            <span class="status-complete">Hadir</span>
                        @else
                            <span class="status-missing">Tidak Hadir</span>
                        @endif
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
                <div class="empty-icon">📊</div>
                <h5>Belum Ada Riwayat</h5>
                <p class="text-muted">Riwayat absensi Anda akan muncul di sini</p>
            </div>
        </div>
    @endif
</div>

    </div>
</div>
@endsection
