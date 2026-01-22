@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-0">📋 Rekap Pengajuan - {{ $monthName }}</h4>
                        <small class="text-muted">Total Pengajuan: {{ $submissionStats['total'] }} pengajuan</small>
                    </div>
                    <div>
                        <a href="{{ route('admin.reports.submission') }}" class="btn btn-secondary me-2">
                            ← Kembali
                        </a>
                        <a href="{{ route('admin.reports.submission.export', ['month' => $month]) }}" class="btn btn-success">
                            📥 Export CSV
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if($submissionStats['total'] > 0)
                        <!-- Summary Statistics -->
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="card bg-primary text-white">
                                    <div class="card-body text-center">
                                        <h5>{{ $submissionStats['total'] }}</h5>
                                        <small>Total Pengajuan</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-warning text-dark">
                                    <div class="card-body text-center">
                                        <h5>{{ $submissionStats['pending'] }}</h5>
                                        <small>Menunggu Persetujuan</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-success text-white">
                                    <div class="card-body text-center">
                                        <h5>{{ $submissionStats['approved'] }}</h5>
                                        <small>Disetujui</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-danger text-white">
                                    <div class="card-body text-center">
                                        <h5>{{ $submissionStats['rejected'] }}</h5>
                                        <small>Ditolak</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Charts Row -->
                        <div class="row mb-4">
                            <!-- Submission by Type -->
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="mb-0">📊 Pengajuan Berdasarkan Jenis</h6>
                                    </div>
                                    <div class="card-body">
                                        @if($submissionByType->count() > 0)
                                            @foreach($submissionByType as $type => $count)
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <span class="badge bg-info">{{ ucfirst($type) }}</span>
                                                <div class="flex-grow-1 mx-3">
                                                    <div class="progress" style="height: 20px;">
                                                        <div class="progress-bar bg-info" 
                                                             role="progressbar" 
                                                             style="width: {{ ($count / $submissionStats['total']) * 100 }}%"
                                                             aria-valuenow="{{ $count }}" 
                                                             aria-valuemin="0" 
                                                             aria-valuemax="{{ $submissionStats['total'] }}">
                                                            {{ $count }}
                                                        </div>
                                                    </div>
                                                </div>
                                                <span class="text-muted">{{ number_format(($count / $submissionStats['total']) * 100, 1) }}%</span>
                                            </div>
                                            @endforeach
                                        @else
                                            <p class="text-muted text-center">Tidak ada data jenis pengajuan</p>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Submission by User -->
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="mb-0">👥 Top 5 Pengaju Terbanyak</h6>
                                    </div>
                                    <div class="card-body">
                                        @if($submissionByUser->count() > 0)
                                            @foreach($submissionByUser->sortByDesc('count')->take(5) as $userName => $userData)
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <div>
                                                    <strong>{{ $userName }}</strong><br>
                                                    <small class="text-muted">{{ $userData['user']->email }}</small>
                                                </div>
                                                <span class="badge bg-primary">{{ $userData['count'] }} pengajuan</span>
                                            </div>
                                            @endforeach
                                        @else
                                            <p class="text-muted text-center">Tidak ada data pengaju</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Submissions Table -->
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Karyawan</th>
                                        <th>Jenis</th>
                                        <th>Tanggal</th>
                                        <th>Alasan</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-center">Tanggal Diajukan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($submissions as $index => $submission)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            <strong>{{ $submission->user->name }}</strong><br>
                                            <small class="text-muted">{{ $submission->user->email }}</small>
                                        </td>
                                        <td>
                                            <span class="badge bg-info">{{ ucfirst($submission->type) }}</span>
                                        </td>
                                        <td>
                                            <small>
                                                <strong>Mulai:</strong> {{ $submission->start_date }}<br>
                                                <strong>Selesai:</strong> {{ $submission->end_date }}
                                            </small>
                                        </td>
                                        <td>
                                            <span class="text-truncate d-inline-block" style="max-width: 200px;" title="{{ $submission->reason }}">
                                                {{ $submission->reason }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            @if($submission->status == 'pending')
                                                <span class="badge bg-warning">Menunggu</span>
                                            @elseif($submission->status == 'approved')
                                                <span class="badge bg-success">Disetujui</span>
                                            @elseif($submission->status == 'rejected')
                                                <span class="badge bg-danger">Ditolak</span>
                                            @else
                                                <span class="badge bg-secondary">{{ ucfirst($submission->status) }}</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <small>{{ $submission->created_at->format('d/m/Y H:i') }}</small>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Summary Info -->
                        <div class="mt-4">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6>📈 Statistik Persetujuan:</h6>
                                    <ul class="list-unstyled">
                                        <li>Tingkat Persetujuan: 
                                            <strong>
                                                @if($submissionStats['total'] > 0)
                                                    {{ number_format(($submissionStats['approved'] / $submissionStats['total']) * 100, 1) }}%
                                                @else
                                                    0%
                                                @endif
                                            </strong>
                                        </li>
                                        <li>Tingkat Penolakan: 
                                            <strong>
                                                @if($submissionStats['total'] > 0)
                                                    {{ number_format(($submissionStats['rejected'] / $submissionStats['total']) * 100, 1) }}%
                                                @else
                                                    0%
                                                @endif
                                            </strong>
                                        </li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <h6>📋 Keterangan Status:</h6>
                                    <ul class="list-unstyled">
                                        <li><span class="badge bg-warning me-2">Menunggu</span> Belum diproses admin</li>
                                        <li><span class="badge bg-success me-2">Disetujui</span> Pengajuan diterima</li>
                                        <li><span class="badge bg-danger me-2">Ditolak</span> Pengajuan tidak diterima</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <div class="mb-3">
                                <i class="fas fa-file-alt fa-3x text-muted"></i>
                            </div>
                            <h5 class="text-muted">Tidak ada data pengajuan</h5>
                            <p class="text-muted">Belum ada pengajuan untuk bulan {{ $monthName }}</p>
                            <a href="{{ route('admin.reports.submission') }}" class="btn btn-primary">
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

.text-truncate {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
</style>
@endpush