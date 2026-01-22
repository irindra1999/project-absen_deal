@extends('layouts.app')

@section('title', 'Riwayat Pengajuan')

@section('content')
<div class="container">
    <!-- Header -->
    <div class="text-center mb-5">
        <h1 class="page-title">📄 Riwayat Pengajuan</h1>
        <p class="lead text-muted">Lihat status pengajuan izin, sakit, dan cuti Anda</p>
    </div>

    <!-- Filter Section -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-3">
                    <label class="form-label">Filter Status</label>
                    <select class="form-select" id="statusFilter">
                        <option value="">Semua Status</option>
                        <option value="pending">Menunggu</option>
                        <option value="approved">Disetujui</option>
                        <option value="rejected">Ditolak</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Filter Jenis</label>
                    <select class="form-select" id="typeFilter">
                        <option value="">Semua Jenis</option>
                        <option value="izin">Izin</option>
                        <option value="sakit">Sakit</option>
                        <option value="cuti">Cuti</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Cari</label>
                    <input type="text" class="form-control" id="searchInput" placeholder="Cari berdasarkan keterangan...">
                </div>
                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <button class="btn btn-primary d-block w-100" onclick="filterSubmissions()">🔍 Filter</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Submissions Table -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">📋 Daftar Pengajuan</h5>
            <a href="{{ route('absensi.izin') }}" class="btn btn-success btn-sm">
                <i class="fas fa-plus"></i> Buat Pengajuan Baru
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover" id="submissionsTable">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Tanggal Pengajuan</th>
                            <th>Jenis</th>
                            <th>Tanggal Mulai</th>
                            <th>Tanggal Selesai</th>
                            <th>Alasan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($submissions as $key => $submission)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $submission->created_at->format('d M Y') }}</td>
                                <td>
                                    <span class="badge 
                                        @if($submission->type == 'izin') bg-info 
                                        @elseif($submission->type == 'sakit') bg-warning 
                                        @else bg-primary @endif">
                                        @if($submission->type == 'izin') 🏃‍♂️ Izin
                                        @elseif($submission->type == 'sakit') 🤒 Sakit
                                        @else 🏖️ Cuti @endif
                                    </span>
                                </td>
                                <td>{{ $submission->start_date ? \Carbon\Carbon::parse($submission->start_date)->format('d M Y') : '-' }}</td>
                                <td>{{ $submission->end_date ? \Carbon\Carbon::parse($submission->end_date)->format('d M Y') : '-' }}</td>
                                <td>
                                    <span class="text-truncate d-inline-block" style="max-width: 200px;" title="{{ $submission->reason ?? $submission->description ?? '-' }}">
                                        {{ Str::limit($submission->reason ?? $submission->description ?? '-', 50) }}
                                    </span>
                                </td>
                                <td>
                                    @if($submission->status == 'pending')
                                        <span class="badge bg-warning">⏳ Menunggu</span>
                                    @elseif($submission->status == 'approved')
                                        <span class="badge bg-success">✅ Disetujui</span>
                                    @elseif($submission->status == 'rejected')
                                        <span class="badge bg-danger">❌ Ditolak</span>
                                    @else
                                        <span class="badge bg-secondary">{{ ucfirst($submission->status) }}</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <button class="btn btn-sm btn-outline-primary" onclick="viewSubmission({{ $submission->id }})">
                                            <i class="fas fa-eye"></i> Detail
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteSubmission({{ $submission->id }})" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                        @if($submission->status == 'pending')
                                            <a href="{{ route('submission.edit', $submission->id) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        @endif
                                    </div>
                                    <form id="delete-form-{{ $submission->id }}" action="{{ route('submission.destroy', $submission->id) }}" method="POST" style="display: none;">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    <div class="empty-state">
                                        <div class="empty-icon mb-3">📄</div>
                                        <h5>Belum Ada Pengajuan</h5>
                                        <p class="text-muted">Anda belum membuat pengajuan apapun</p>
                                        <a href="{{ route('absensi.izin') }}" class="btn btn-primary">
                                            <i class="fas fa-plus"></i> Buat Pengajuan Pertama
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mt-4">
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title text-warning">⏳ Menunggu</h5>
                    <h2 class="text-warning">{{ $submissions->where('status', 'pending')->count() }}</h2>
                    <p class="text-muted">Pengajuan</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title text-success">✅ Disetujui</h5>
                    <h2 class="text-success">{{ $submissions->where('status', 'approved')->count() }}</h2>
                    <p class="text-muted">Pengajuan</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title text-danger">❌ Ditolak</h5>
                    <h2 class="text-danger">{{ $submissions->where('status', 'rejected')->count() }}</h2>
                    <p class="text-muted">Pengajuan</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title text-primary">📊 Total</h5>
                    <h2 class="text-primary">{{ $submissions->count() }}</h2>
                    <p class="text-muted">Pengajuan</p>
                </div>
            </div>
        </div>
    </div>
</div>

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
@endsection

@push('scripts')
<script>
function filterSubmissions() {
    const statusFilter = document.getElementById('statusFilter').value;
    const typeFilter = document.getElementById('typeFilter').value;
    const searchInput = document.getElementById('searchInput').value.toLowerCase();
    const table = document.getElementById('submissionsTable');
    const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');

    for (let i = 0; i < rows.length; i++) {
        const row = rows[i];
        const status = row.cells[6].textContent.toLowerCase();
        const type = row.cells[2].textContent.toLowerCase();
        const description = row.cells[5].textContent.toLowerCase();
        
        let showRow = true;
        
        if (statusFilter && !status.includes(statusFilter)) {
            showRow = false;
        }
        
        if (typeFilter && !type.includes(typeFilter)) {
            showRow = false;
        }
        
        if (searchInput && !description.includes(searchInput)) {
            showRow = false;
        }
        
        row.style.display = showRow ? '' : 'none';
    }
}

function viewSubmission(id) {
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
<div class="container-fluid">
    <div class="row g-3">
        <!-- Informasi Pengajuan -->
        <div class="col-12 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">📋 Informasi Pengajuan</h6>
                    <div class="table-responsive">
                        <table class="table table-sm table-borderless mb-0">
                            <tbody>
                                <tr><td><strong>ID:</strong></td><td>#${data.id}</td></tr>
                                <tr><td><strong>Jenis:</strong></td><td>${typeText}</td></tr>
                                <tr><td><strong>Tanggal Mulai:</strong></td><td>${data.start_date}</td></tr>
                                <tr><td><strong>Tanggal Selesai:</strong></td><td>${data.end_date}</td></tr>
                                <tr><td><strong>Diajukan:</strong></td><td>${data.created_at}</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Status & Catatan -->
        <div class="col-12 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">📝 Status & Catatan</h6>
                    <div class="table-responsive">
                        <table class="table table-sm table-borderless mb-0">
                            <tbody>
                                <tr>
                                    <td><strong>Status:</strong></td>
                                    <td><span class="badge ${statusBadge}">${statusText}</span></td>
                                </tr>
                                <tr>
                                    <td><strong>Keterangan:</strong></td>
                                    <td>${
                                        data.status === 'approved'
                                            ? 'Pengajuan Anda telah disetujui'
                                            : data.status === 'rejected'
                                            ? 'Pengajuan Anda ditolak'
                                            : 'Pengajuan Anda sedang menunggu persetujuan'
                                    }</td>
                                </tr>
                                <tr>
                                    <td><strong>Catatan Admin:</strong></td>
                                    <td>${data.admin_note || '-'}</td>
                                </tr>
                                ${data.status === 'rejected' && data.rejection_reason ? `
                                <tr>
                                    <td><strong>Alasan Penolakan:</strong></td>
                                    <td><span class="text-danger">${data.rejection_reason}</span></td>
                                </tr>
                                ` : ''}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Keterangan -->
    <div class="row mt-3">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="fw-bold mb-2">📄 Keterangan</h6>
                    <div class="alert alert-light mb-0">
                        ${data.reason || data.description || '-'}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
`;


document.getElementById('modalContent').innerHTML = content;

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

// Initialize filters
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('searchInput').addEventListener('keyup', function(e) {
        if (e.key === 'Enter') {
            filterSubmissions();
        }
    });
});

// Delete submission function
function deleteSubmission(id) {
    if (confirm('Apakah Anda yakin ingin menghapus pengajuan ini?')) {
        document.getElementById('delete-form-' + id).submit();
    }
}
</script>
@endpush