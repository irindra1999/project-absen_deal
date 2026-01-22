@extends('layouts.app')

@section('content')
<div class="container">
    <!-- Header Section -->
    <div class="page-header mb-5">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="page-title">📋 Pengajuan Saya</h1>
                <p class="lead text-muted">Kelola pengajuan izin, sakit, dan cuti Anda</p>
            </div>
            <div class="col-md-4 text-md-end">
                <a href="{{ route('submission.create') }}" class="btn btn-primary btn-lg shadow-modern">
                    <i class="fas fa-plus"></i> Buat Pengajuan Baru
                </a>
            </div>
        </div>
    </div>

    <!-- Success Alert -->
    @if(session('success'))
        <div class="alert alert-success shadow-modern">
            <div class="d-flex align-items-center">
                <i class="fas fa-check-circle me-2"></i>
                <div>
                    <strong>Berhasil!</strong> {{ session('success') }}
                </div>
            </div>
        </div>
    @endif

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card-stat">
                <div class="card-stat-icon bg-primary">
                    <i class="fas fa-file-alt"></i>
                </div>
                <div class="card-stat-content">
                    <h3>{{ $submissions->count() }}</h3>
                    <p>Total Pengajuan</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card-stat">
                <div class="card-stat-icon bg-warning">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="card-stat-content">
                    <h3>{{ $submissions->where('status', 'pending')->count() }}</h3>
                    <p>Menunggu</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card-stat">
                <div class="card-stat-icon bg-success">
                    <i class="fas fa-check"></i>
                </div>
                <div class="card-stat-content">
                    <h3>{{ $submissions->where('status', 'approved')->count() }}</h3>
                    <p>Disetujui</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card-stat">
                <div class="card-stat-icon bg-danger">
                    <i class="fas fa-times"></i>
                </div>
                <div class="card-stat-content">
                    <h3>{{ $submissions->where('status', 'rejected')->count() }}</h3>
                    <p>Ditolak</p>
                </div>
            </div>
        </div>
    </div>

    @if($submissions->count() > 0)
        <!-- Desktop Table View -->
        <div class="card shadow-modern d-none d-lg-block">
            <div class="card-header bg-gradient text-white">
                <h5 class="mb-0">📊 Daftar Pengajuan</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="border-0">📅 Tanggal</th>
                                <th class="border-0">🏷️ Jenis</th>
                                <th class="border-0">📆 Periode</th>
                                <th class="border-0">📝 Alasan</th>
                                <th class="border-0">📊 Status</th>
                                <th class="border-0 text-center">⚙️ Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($submissions as $submission)
                            <tr>
                                <td>
                                    <div class="fw-bold">{{ $submission->created_at->format('d/m/Y') }}</div>
                                    <small class="text-muted">{{ $submission->created_at->format('H:i') }}</small>
                                </td>
                                <td>
                                    @if($submission->type == 'izin')
                                        <span class="badge bg-info">🏃‍♂️ Izin</span>
                                    @elseif($submission->type == 'sakit')
                                        <span class="badge bg-warning">🤒 Sakit</span>
                                    @else
                                        <span class="badge bg-success">🏖️ Cuti</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-bold">{{ $submission->start_date ? $submission->start_date->format('d/m/Y') : '-' }}</div>
                                    @if($submission->end_date && $submission->start_date != $submission->end_date)
                                        <small class="text-muted">s/d {{ $submission->end_date->format('d/m/Y') }}</small><br>
                                    @endif
                                    @if($submission->start_date && $submission->end_date)
                                        <small class="badge bg-light text-dark">{{ $submission->duration }} hari</small>
                                    @endif
                                </td>
                                <td>
                                    <div class="reason-text">{{ Str::limit($submission->reason ?? $submission->description, 50) }}</div>
                                </td>
                                <td>
                                    @if($submission->status == 'pending')
                                        <span class="badge bg-warning">⏳ Menunggu</span>
                                    @elseif($submission->status == 'approved')
                                        <span class="badge bg-success">✅ Disetujui</span>
                                    @elseif($submission->status == 'rejected')
                                        <span class="badge bg-danger">❌ Ditolak</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($submission->status == 'pending')
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('submission.edit', $submission->id) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteSubmission({{ $submission->id }})" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                        <form id="delete-form-{{ $submission->id }}" action="{{ route('submission.destroy', $submission->id) }}" method="POST" style="display: none;">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    @else
                                        <a href="{{ route('submission.show', $submission->id) }}" class="btn btn-sm btn-outline-info" title="Detail">
                                            <i class="fas fa-eye"></i> Detail
                                        </a>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Mobile Card View -->
        <div class="d-lg-none">
            @foreach($submissions as $submission)
            <div class="card shadow-modern mb-3">
                <div class="card-body">
                    <div class="row">
                        <div class="col-8">
                            <div class="d-flex align-items-center mb-2">
                                @if($submission->type == 'izin')
                                    <span class="badge bg-info me-2">🏃‍♂️ Izin</span>
                                @elseif($submission->type == 'sakit')
                                    <span class="badge bg-warning me-2">🤒 Sakit</span>
                                @else
                                    <span class="badge bg-success me-2">🏖️ Cuti</span>
                                @endif
                                
                                @if($submission->status == 'pending')
                                    <span class="badge bg-warning">⏳ Menunggu</span>
                                @elseif($submission->status == 'approved')
                                    <span class="badge bg-success">✅ Disetujui</span>
                                @elseif($submission->status == 'rejected')
                                    <span class="badge bg-danger">❌ Ditolak</span>
                                @endif
                            </div>
                            <h6 class="card-title mb-1">{{ $submission->start_date ? $submission->start_date->format('d/m/Y') : '-' }}
                                @if($submission->end_date && $submission->start_date != $submission->end_date)
                                    - {{ $submission->end_date->format('d/m/Y') }}
                                @endif
                            </h6>
                            <p class="card-text text-muted small mb-2">{{ Str::limit($submission->reason ?? $submission->description, 60) }}</p>
                            <small class="text-muted">📅 {{ $submission->created_at->format('d/m/Y H:i') }}</small>
                        </div>
                        <div class="col-4 text-end">
                            @if($submission->status == 'pending')
                                <div class="btn-group-vertical" role="group">
                                    <a href="{{ route('submission.edit', $submission->id) }}" class="btn btn-sm btn-outline-warning mb-1">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteSubmission({{ $submission->id }})">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                                <form id="delete-form-mobile-{{ $submission->id }}" action="{{ route('submission.destroy', $submission->id) }}" method="POST" style="display: none;">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            @else
                                <a href="{{ route('submission.show', $submission->id) }}" class="btn btn-sm btn-outline-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <!-- Empty State -->
        <div class="empty-state text-center py-5">
            <div class="empty-icon mb-4">
                <i class="fas fa-file-alt"></i>
            </div>
            <h3 class="text-muted mb-3">Belum Ada Pengajuan</h3>
            <p class="text-muted mb-4">Anda belum membuat pengajuan izin, sakit, atau cuti.<br>Mulai buat pengajuan pertama Anda sekarang!</p>
            <a href="{{ route('submission.create') }}" class="btn btn-primary btn-lg">
                <i class="fas fa-plus"></i> Buat Pengajuan Pertama
            </a>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
function deleteSubmission(id) {
    if (confirmDelete('Yakin ingin menghapus pengajuan ini?')) {
        // Try mobile form first, then desktop form
        const mobileForm = document.getElementById('delete-form-mobile-' + id);
        const desktopForm = document.getElementById('delete-form-' + id);
        
        if (mobileForm) {
            mobileForm.submit();
        } else if (desktopForm) {
            desktopForm.submit();
        }
    }
}
</script>
@endpush