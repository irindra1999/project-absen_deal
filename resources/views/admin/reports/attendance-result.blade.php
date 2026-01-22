@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-0">📊 Rekap Absensi - {{ $monthName }}</h4>
                        <small class="text-muted">Total Hari Kerja: {{ $totalWorkingDays }} hari</small>
                    </div>
                    <div>
                        <a href="{{ route('admin.reports.attendance') }}" class="btn btn-secondary me-2">
                            ← Kembali
                        </a>
                        <a href="{{ route('admin.reports.attendance.export', ['month' => $month]) }}" class="btn btn-success">
                            📥 Export CSV
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if(count($attendanceData) > 0)
                        <!-- Summary Statistics -->
                        <div class="row mb-4">
                            <div class="col-md-2">
                                <div class="card bg-primary text-white">
                                    <div class="card-body text-center">
                                        <h5>{{ count($attendanceData) }}</h5>
                                        <small>Total Karyawan</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="card bg-success text-white">
                                    <div class="card-body text-center">
                                        <h5>{{ collect($attendanceData)->sum('present_days') }}</h5>
                                        <small>Total Hadir</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="card bg-info text-white">
                                    <div class="card-body text-center">
                                        <h5>{{ collect($attendanceData)->sum('ontime_days') }}</h5>
                                        <small>Tepat Waktu</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="card bg-warning text-dark">
                                    <div class="card-body text-center">
                                        <h5>{{ collect($attendanceData)->sum('late_days') }}</h5>
                                        <small>Terlambat</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="card bg-secondary text-white">
                                    <div class="card-body text-center">
                                        <h5>{{ collect($attendanceData)->sum('early_leave_days') }}</h5>
                                        <small>Pulang Awal</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                       <!-- Attendance Table -->
<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Nama Karyawan</th>
                <th>Email</th>
                <th class="text-center">Total Hadir</th>
                <th class="text-center">Tepat Waktu</th>
                <th class="text-center">Terlambat</th>
                <th class="text-center">Pulang Awal</th>
                <th class="text-center">Status Check-in</th>
                <th class="text-center">Status Check-out</th>
                <th class="text-center">Persentase</th>
             
            </tr>
        </thead>
        <tbody>
            @foreach($attendanceData as $index => $data)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td><strong>{{ $data['name'] }}</strong></td>
                <td>{{ $data['email'] }}</td>
                <td class="text-center">
                    <span class="badge bg-success">{{ $data['present_days'] }}</span>
                </td>
                <td class="text-center">
                    <span class="badge bg-info">{{ $data['ontime_days'] }}</span>
                </td>
                <td class="text-center">
                    <span class="badge bg-warning">{{ $data['late_days'] }}</span>
                </td>
                <td class="text-center">
                    <span class="badge bg-secondary">{{ $data['early_leave_days'] }}</span>
                </td>
                <td class="text-center">
                    @foreach($data['attendances'] as $attendance)
                        @if($loop->first)
                            @if($attendance->check_in)
                                @php
                                    $checkInTime = \Carbon\Carbon::parse($attendance->check_in)->format('H:i');
                                    // Ambil pengaturan waktu dari TimeManagement
                                    $timeSetting = \App\Models\TimeManagement::latest()->first();
                                    $workStartTime = $timeSetting ? \Carbon\Carbon::parse($timeSetting->waktu_mulai)->format('H:i') : "08:00";
                                @endphp
                                
                                @if($checkInTime <= $workStartTime)
                                    <span class="badge bg-success">Tepat Waktu</span>
                                @else
                                    <span class="badge bg-warning">Terlambat</span>
                                @endif
                            @else
                                <span class="badge bg-secondary">-</span>
                            @endif
                            @break
                        @endif
                    @endforeach
                </td>
                <td class="text-center">
                    @foreach($data['attendances'] as $attendance)
                        @if($loop->first)
                            @if($attendance->check_out)
                                @php
                                    $checkOutTime = \Carbon\Carbon::parse($attendance->check_out)->format('H:i');
                                    // Ambil pengaturan waktu dari TimeManagement
                                    $timeSetting = \App\Models\TimeManagement::latest()->first();
                                    $workEndTime = $timeSetting ? \Carbon\Carbon::parse($timeSetting->waktu_selesai)->format('H:i') : "15:00";
                                @endphp
                                
                                @if($checkOutTime < $workEndTime)
                                    <span class="badge bg-warning">Pulang Awal</span>
                                @else
                                    <span class="badge bg-success">Pulang Akhir</span>
                                @endif
                            @else
                                <span class="badge bg-secondary">-</span>
                            @endif
                            @break
                        @endif
                    @endforeach
                </td>
                <td class="text-center">
                    <div class="progress" style="height: 20px;">
                        @php
                            // Jika tepat waktu (ontime_days sama dengan present_days), maka persentase 100%
                            $displayPercentage = ($data['ontime_days'] == $data['present_days'] && $data['present_days'] > 0) ? 100 : $data['attendance_percentage'];
                        @endphp
                        <div class="progress-bar 
                            @if($displayPercentage >= 90) bg-success
                            @elseif($displayPercentage >= 75) bg-warning
                            @else bg-danger
                            @endif
                        " 
                        role="progressbar" 
                        style="width: {{ $displayPercentage }}%"
                        aria-valuenow="{{ $displayPercentage }}" 
                        aria-valuemin="0" 
                        aria-valuemax="100">
                            {{ $displayPercentage }}%
                        </div>
                    </div>
                </td>

            </tr>
            @endforeach
        </tbody>
    </table>
</div>


                        <!-- Legend -->
                        <div class="mt-4">
                            <div class="row">
                                <div class="col-md-12">
                                    <h6>📋 Keterangan Status Absensi:</h6>
                                    <ul class="list-unstyled">
                                        <li><span class="badge bg-success me-2">Total Hadir</span> Semua hari masuk kerja</li>
                                        <li><span class="badge bg-info me-2">Tepat Waktu</span> Masuk dan pulang sesuai jadwal</li>
                                        <li><span class="badge bg-warning me-2">Terlambat</span> Masuk lewat jam kerja</li>
                                        <li><span class="badge bg-secondary me-2">Pulang Awal</span> Pulang sebelum jam kerja selesai</li>
                                    </ul>
                                    <h6 class="mt-3">📋 Keterangan Status Check-in/Check-out:</h6>
                                    @php
                                        // Ambil pengaturan waktu dari TimeManagement
                                        $timeSetting = \App\Models\TimeManagement::latest()->first();
                                        $workStartTime = $timeSetting ? \Carbon\Carbon::parse($timeSetting->waktu_mulai)->format('H:i') : "08:00";
                                        $workEndTime = $timeSetting ? \Carbon\Carbon::parse($timeSetting->waktu_selesai)->format('H:i') : "15:00";
                                    @endphp
                                    <ul class="list-unstyled">
                                        <li><span class="badge bg-success me-2">Tepat Waktu</span> Check-in sebelum jam {{ $workStartTime }}</li>
                                        <li><span class="badge bg-warning me-2">Terlambat</span> Check-in setelah jam {{ $workStartTime }}</li>
                                        <li><span class="badge bg-success me-2">Pulang Akhir</span> Check-out setelah jam {{ $workEndTime }}</li>
                                        <li><span class="badge bg-warning me-2">Pulang Awal</span> Check-out sebelum jam {{ $workEndTime }}</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <div class="mb-3">
                                <i class="fas fa-calendar-times fa-3x text-muted"></i>
                            </div>
                            <h5 class="text-muted">Tidak ada data absensi</h5>
                            <p class="text-muted">Belum ada data absensi untuk bulan {{ $monthName }}</p>
                            <a href="{{ route('admin.reports.attendance') }}" class="btn btn-primary">
                                Pilih Bulan Lain
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.progress {
    font-size: 12px;
    font-weight: bold;
}

.table th {
    border-top: none;
}

.card {
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    border: 1px solid rgba(0, 0, 0, 0.125);
}

.badge {
    font-size: 0.75em;
}
</style>
@endpush