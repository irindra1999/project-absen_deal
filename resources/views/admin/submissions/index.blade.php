@extends('layouts.app')

@section('styles')
<style>
    /* Responsive table styles */
    .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    
    /* Make sure the table takes full width on mobile */
    .table {
        width: 100%;
        min-width: 800px; /* Ensures horizontal scrolling on small screens */
    }
    
    /* Ensure text doesn't wrap in table headers and cells */
    .text-nowrap {
        white-space: nowrap;
    }
    
    /* Improve table cell padding on mobile */
    @media (max-width: 767.98px) {
        .table th, .table td {
            padding: 0.5rem;
        }
    }
</style>
@endsection

@section('content')
<div class="container">
    <!-- Header Section -->
    <div class="page-header mb-5">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="page-title">🏢 Kelola Pengajuan</h1>
                <p class="lead text-muted">Kelola dan proses pengajuan izin, sakit, dan cuti karyawan</p>
            </div>
            <div class="col-md-4 text-md-end">
                <div class="d-flex gap-2 justify-content-md-end">
                    <button class="btn btn-outline-primary" onclick="exportData()">
                        <i class="fas fa-download"></i> Export
                    </button>
                    <button class="btn btn-info" onclick="refreshData()">
                        <i class="fas fa-sync-alt"></i> Refresh
                    </button>
                </div>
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
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card-stat">
                <div class="card-stat-icon bg-primary">
                    <i class="fas fa-file-alt"></i>
                </div>
                <div class="card-stat-content">
                    <h3>{{ $submissions->total() }}</h3>
                    <p>Total Pengajuan</p>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
    <div class="card-stat">
        <div class="card-stat-icon bg-warning">
            <i class="fas fa-clock"></i>
        </div>
        <div class="card-stat-content">
            <h3>{{ $submissions->where('status', 'pending')->count() }}</h3>
            <p>Menunggu Persetujuan</p>
        </div>
    </div>
</div>

<div class="col-lg-3 col-md-6 mb-3">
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

<div class="col-lg-3 col-md-6 mb-3">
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

    <!-- Filter Form -->
    <div class="card shadow-modern mb-4">
        <div class="card-header bg-gradient text-white">
            <h5 class="mb-0">🔍 Filter & Pencarian</h5>
        </div>
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <label for="status" class="form-label">📊 Filter Status:</label>
                    <select name="status" id="status" class="form-control">
                        <option value="">-- Semua Status --</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>⏳ Menunggu</option>
                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>✅ Disetujui</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>❌ Ditolak</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="type" class="form-label">🏷️ Filter Jenis:</label>
                    <select name="type" id="type" class="form-control">
                        <option value="">-- Semua Jenis --</option>
                        <option value="izin" {{ request('type') == 'izin' ? 'selected' : '' }}>🏃‍♂️ Izin</option>
                        <option value="sakit" {{ request('type') == 'sakit' ? 'selected' : '' }}>🤒 Sakit</option>
                        <option value="cuti" {{ request('type') == 'cuti' ? 'selected' : '' }}>🏖️ Cuti</option>
                    </select>
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <div class="btn-group w-100" role="group">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i> Filter
                        </button>
                        <a href="{{ route('admin.submissions.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-undo"></i> Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

<!-- Submissions Table -->
<div class="card shadow-modern">
    <div class="card-header bg-gradient text-white">
        <h5 class="mb-0">📋 Daftar Pengajuan</h5>
    </div>
    <div class="card-body p-0">
        @if($submissions->count() > 0)

            <!-- TABLE (RESPONSIVE) -->
            <div class="table-responsive">
                <table class="table table-hover mb-0">

                    <thead class="table-light text-nowrap">
                        <tr>
                            <th>👤 Nama Pengaju</th>
                            <th>🏷️ Jenis</th>
                            <th>📅 Periode</th>
                            <th>📝 Alasan</th>
                            <th>📊 Status</th>
                            <th>🕒 Tanggal Pengajuan</th>
                            <th>⚡ Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($submissions as $submission)
                        <tr data-submission-id="{{ $submission->id }}">
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="user-avatar me-2">
                                        {{ strtoupper(substr($submission->user->name, 0, 2)) }}
                                    </div>
                                    <div class="user-details">
                                        <strong>{{ $submission->user->name }}</strong>
                                        <small class="text-muted d-block">{{ $submission->user->email }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($submission->type == 'izin')
                                    <span class="badge bg-info">🏃‍♂️ Izin</span>
                                @elseif($submission->type == 'sakit')
                                    <span class="badge bg-warning">🤒 Sakit</span>
                                @else
                                    <span class="badge bg-primary">🏖️ Cuti</span>
                                @endif
                            </td>
                            <td>
                                <div class="date-range">
                                    <strong>{{ $submission->start_date ? $submission->start_date->format('d M Y') : '-' }}</strong>
                                    @if($submission->end_date && $submission->start_date != $submission->end_date)
                                        <small class="text-muted d-block">sampai</small>
                                        <strong>{{ $submission->end_date->format('d M Y') }}</strong>
                                    @endif
                                    @if($submission->start_date && $submission->end_date)
                                        <small class="text-muted d-block">({{ $submission->duration }} hari)</small>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div class="reason-text text-truncate" style="max-width: 200px;">
                                    {{ Str::limit($submission->reason ?? $submission->description, 50) }}
                                </div>
                            </td>
                            <td class="status-cell">
                                @if($submission->status == 'pending')
                                    <span class="badge bg-warning">⏳ Menunggu</span>
                                @elseif($submission->status == 'disetujui' || $submission->status == 'approved')
                                    <div class="alert alert-success py-1 px-2 mb-0">
                                        <i class="fas fa-check-circle"></i> <strong>Disetujui</strong><br>
                                        <small>{{ $submission->processed_at ? $submission->processed_at->format('d/m/Y H:i') : '-' }}</small>
                                    </div>
                                @elseif($submission->status == 'ditolak' || $submission->status == 'rejected')
                                    <div class="alert alert-danger py-1 px-2 mb-0">
                                        <i class="fas fa-times-circle"></i> <strong>Ditolak</strong><br>
                                        <small>{{ $submission->processed_at ? $submission->processed_at->format('d/m/Y H:i') : '-' }}</small>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div class="date-info">
                                    <strong>{{ $submission->created_at->format('d M Y') }}</strong>
                                    <small class="text-muted d-block">{{ $submission->created_at->format('H:i') }}</small>
                                </div>
                            </td>
                            <td class="action-cell">
                                <div class="btn-group-vertical btn-group-sm" role="group">
                                    <button class="btn btn-sm btn-outline-primary" onclick="viewSubmissionDetail({{ $submission->id }})">
                                        <i class="fas fa-eye"></i> Detail
                                    </button>
                                    @if($submission->file_path)
                                        <a href="{{ route('admin.submissions.download', $submission->id) }}" class="btn btn-outline-info btn-sm" title="Download Lampiran">
                                            <i class="fas fa-download"></i> Lampiran
                                        </a>
                                    @endif
                                    <form method="POST" action="{{ route('admin.submissions.destroy', $submission->id) }}" style="display:inline-block; margin-top:2px;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Yakin ingin menghapus pengajuan ini?')">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </form>
<!-------------------------------------------------------------------------------------------------------->

                                        @if($submission->status == 'pending')
                                            <form method="POST" action="{{ route('admin.submissions.updateStatus', $submission->id) }}" style="display: inline-block; margin-bottom: 2px;">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="status" value="disetujui">
                                                <button type="submit" class="btn btn-success btn-sm" 
                                                        onclick="return confirm('Apakah Anda yakin ingin menyetujui pengajuan ini?')">
                                                    <i class="fas fa-check"></i> Setujui
                                                </button>
                                            </form>
                                            </form>
                                            <button type="button" class="btn btn-danger btn-sm" 
                                                    onclick="showRejectModal({{ $submission->id }})">
                                                <i class="fas fa-times"></i> Tolak
                                            </button>
                                        @else
                                        @endif
                                    </div>
                                </td>
                            </tr>
                    @endforeach
                </tbody>
            </table>
                </div>
                <!-- End of Table -->
            @else
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="fas fa-inbox"></i>
                    </div>
                    <h5>Belum Ada Pengajuan</h5>
                    <p class="text-muted">Belum ada pengajuan izin, sakit, atau cuti yang masuk.</p>
                </div>
            @endif
        </div>
    </div>
        
    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-4">
        {{ $submissions->appends(request()->query())->links() }}
    </div>
</div>
@endsection

<!-- Detail Modal -->
<div class="modal fade" id="detailModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">📄 Detail Pengajuan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="modalContent">
                <!-- Content will be loaded here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
/* Loading state for buttons */
.btn.loading {
    pointer-events: none;
    opacity: 0.65;
}

/* Form styling */
.action-cell form {
    margin-bottom: 2px;
}

.submission-actions form {
    margin-bottom: 5px;
}
</style>
@endpush

@push('scripts')
<script>
function exportData() {
    // Get current month in YYYY-MM format
    const date = new Date();
    const month = date.getFullYear() + '-' + String(date.getMonth() + 1).padStart(2, '0');
    
    // Redirect to export route
    window.location.href = "{{ route('admin.reports.submission.export') }}?month=" + month;
}

function refreshData() {
    // Add loading state
    const btn = event.target;
    btn.classList.add('loading');
    
    // Refresh page after short delay
    setTimeout(() => {
        window.location.reload();
    }, 1000);
}

// Simple form handling
document.addEventListener('DOMContentLoaded', function() {
    // Add smooth scrolling for mobile cards
    const cards = document.querySelectorAll('.submission-card');
    cards.forEach(card => {
        card.addEventListener('click', function(e) {
            if (!e.target.closest('.btn') && !e.target.closest('.badge')) {
                // Add click effect
                this.style.transform = 'scale(0.98)';
                setTimeout(() => {
                    this.style.transform = '';
                }, 150);
            }
        });
    });
    
    // Enhanced button interactions
    const actionButtons = document.querySelectorAll('.btn-success, .btn-danger');
    actionButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            this.classList.add('loading');
        });
    });
});

// View submission detail function
function viewSubmissionDetail(id) {
    // Show loading state
    document.getElementById('modalContent').innerHTML = `
        <div class="text-center py-4">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2">Memuat data...</p>
        </div>
    `;
    
    // Show modal immediately with loading state
    new bootstrap.Modal(document.getElementById('detailModal')).show();
    
    // Fetch actual data from server
    fetch(`/pengajuan/${id}`, {
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            const statusBadge = data.status === 'approved' ? 'bg-success' : 
                               data.status === 'rejected' ? 'bg-danger' : 'bg-warning';
            
            const statusText = data.status === 'approved' ? 'Disetujui' : 
                              data.status === 'rejected' ? 'Ditolak' : 'Menunggu';
            
            const typeText = data.type === 'izin' ? '🏃‍♂️ Izin' :
                            data.type === 'sakit' ? '🤒 Sakit' : '🏖️ Cuti';
            
            const content = `
    <div class="row g-3">
        <!-- Informasi Pengajuan -->
        <div class="col-12">
            <div class="p-3 border rounded bg-white shadow-sm">
                <h6 class="mb-3 d-flex align-items-center">
                    📋 <span class="ms-2">Informasi Pengajuan</span>
                </h6>
                <div class="small">
                    <p class="mb-2"><strong>ID:</strong> #${data.id}</p>
                    <p class="mb-2"><strong>Jenis:</strong> ${typeText}</p>
                    <p class="mb-2"><strong>Tanggal Mulai:</strong> ${data.start_date}</p>
                    <p class="mb-2"><strong>Tanggal Selesai:</strong> ${data.end_date}</p>
                    <p class="mb-0"><strong>Diajukan:</strong> ${data.created_at}</p>
                </div>
            </div>
        </div>

        <!-- Status & Catatan -->
        <div class="col-12">
            <div class="p-3 border rounded bg-white shadow-sm">
                <h6 class="mb-3 d-flex align-items-center">
                    📝 <span class="ms-2">Status & Catatan</span>
                </h6>
                <div class="small">
                    <p class="mb-2">
                        <strong>Status:</strong> 
                        <span class="badge ${statusBadge}">${statusText}</span>
                    </p>
                    <p class="mb-0"><strong>Catatan Admin:</strong> ${data.admin_note || '-'}</p>
                    ${data.status === 'rejected' && data.rejection_reason ? `
                    <p class="mb-0 mt-2"><strong>Alasan Penolakan:</strong> <span class="text-danger">${data.rejection_reason}</span></p>
                    ` : ''}
                </div>
            </div>
        </div>

        <!-- Keterangan -->
        <div class="col-12">
            <div class="p-3 border rounded bg-white shadow-sm">
                <h6 class="mb-3 d-flex align-items-center">
                    📄 <span class="ms-2">Keterangan</span>
                </h6>
                <div class="alert alert-light small mb-0">
                    ${data.reason || data.description || '-'}
                </div>
            </div>
        </div>
    </div>
`;

document.getElementById('modalContent').innerHTML = content;

        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('modalContent').innerHTML = `
                <div class="alert alert-danger">
                    <h6>❌ Error</h6>
                    <p>Gagal memuat data pengajuan. Silakan coba lagi.</p>
                </div>
            `;
        });
}

// Function to show reject modal
function showRejectModal(submissionId) {
    document.getElementById('rejectSubmissionId').value = submissionId;
    document.getElementById('rejectionReason').value = '';
    var rejectModal = new bootstrap.Modal(document.getElementById('rejectModal'));
    rejectModal.show();
}

// Function to submit rejection
function submitRejection() {
    const submissionId = document.getElementById('rejectSubmissionId').value;
    const rejectionReason = document.getElementById('rejectionReason').value.trim();
    
    if (!rejectionReason) {
        alert('Alasan penolakan harus diisi!');
        return;
    }
    
    // Create form and submit
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = `/admin/submissions/${submissionId}/status`;
    
    // Add CSRF token
    const csrfToken = document.createElement('input');
    csrfToken.type = 'hidden';
    csrfToken.name = '_token';
    csrfToken.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    form.appendChild(csrfToken);
    
    // Add method
    const methodInput = document.createElement('input');
    methodInput.type = 'hidden';
    methodInput.name = '_method';
    methodInput.value = 'PUT';
    form.appendChild(methodInput);
    
    // Add status
    const statusInput = document.createElement('input');
    statusInput.type = 'hidden';
    statusInput.name = 'status';
    statusInput.value = 'ditolak';
    form.appendChild(statusInput);
    
    // Add rejection reason
    const reasonInput = document.createElement('input');
    reasonInput.type = 'hidden';
    reasonInput.name = 'rejection_reason';
    reasonInput.value = rejectionReason;
    form.appendChild(reasonInput);
    
    document.body.appendChild(form);
    form.submit();
}
</script>

<!-- Rejection Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="rejectModalLabel">
                    <i class="fas fa-times text-danger"></i> Tolak Pengajuan
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle"></i>
                    <strong>Perhatian!</strong> Anda akan menolak pengajuan ini. Pastikan untuk memberikan alasan yang jelas.
                </div>
                <div class="mb-3">
                    <label for="rejectionReason" class="form-label">
                        <strong>Alasan Penolakan <span class="text-danger">*</span></strong>
                    </label>
                    <textarea class="form-control" id="rejectionReason" rows="4" 
                              placeholder="Masukkan alasan mengapa pengajuan ini ditolak..." required></textarea>
                    <div class="form-text">Alasan ini akan dilihat oleh pengaju untuk memahami mengapa pengajuan ditolak.</div>
                </div>
                <input type="hidden" id="rejectSubmissionId" value="">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times"></i> Batal
                </button>
                <button type="button" class="btn btn-danger" onclick="submitRejection()">
                    <i class="fas fa-check"></i> Tolak Pengajuan
                </button>
            </div>
        </div>
    </div>
</div>

@endpush