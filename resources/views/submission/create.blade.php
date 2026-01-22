@extends('layouts.app')

@section('content')
<div class="container">
    <!-- Header -->
    <div class="text-center mb-5">
        <h1 class="page-title">📝 Buat Pengajuan Baru</h1>
        <p class="lead text-muted">Ajukan izin, sakit, atau cuti dengan mudah</p>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center">
                <li class="breadcrumb-item"><a href="{{ route('submission.index') }}">Pengajuan</a></li>
                <li class="breadcrumb-item active">Buat Baru</li>
            </ol>
        </nav>
    </div>

    @if($errors->any())
        <div class="alert alert-danger shadow-modern">
            <div class="d-flex align-items-center">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <div>
                    <strong>Terdapat kesalahan:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-modern">
                <div class="card-header bg-gradient text-white text-center">
                    <h5 class="mb-0">📋 Form Pengajuan</h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('submission.store') }}" method="POST" enctype="multipart/form-data" id="submissionForm">
                        @csrf
                        
                        <!-- Jenis Pengajuan -->
                        <div class="form-section mb-4">
                            <div class="form-section-header">
                                <h6 class="text-gradient mb-3">🏷️ Jenis Pengajuan</h6>
                            </div>
                            <div class="form-group">
                                <label for="type" class="form-label">Pilih Jenis <span class="text-danger">*</span></label>
                                <select name="type" id="type" class="form-control modern-select" required>
                                    <option value="">-- Pilih Jenis Pengajuan --</option>
                                    <option value="izin" {{ old('type') == 'izin' ? 'selected' : '' }}>🏃‍♂️ Izin</option>
                                    <option value="sakit" {{ old('type') == 'sakit' ? 'selected' : '' }}>🤒 Sakit</option>
                                    <option value="cuti" {{ old('type') == 'cuti' ? 'selected' : '' }}>🏖️ Cuti</option>
                                </select>
                                <div class="form-help-text">Pilih jenis pengajuan yang sesuai dengan kebutuhan Anda</div>
                            </div>
                        </div>

                        <!-- Periode Waktu -->
                        <div class="form-section mb-4">
                            <div class="form-section-header">
                                <h6 class="text-gradient mb-3">📅 Periode Waktu</h6>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="start_date" class="form-label">Tanggal Mulai <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text">📅</span>
                                            <input type="date" name="start_date" id="start_date" class="form-control" value="{{ old('start_date') }}" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="end_date" class="form-label">Tanggal Selesai <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text">📅</span>
                                            <input type="date" name="end_date" id="end_date" class="form-control" value="{{ old('end_date') }}" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="duration-info mt-2">
                                <small class="text-muted">💡 Durasi: <span id="duration-display">-</span> hari</small>
                            </div>
                        </div>

                        <!-- Alasan -->
                        <div class="form-section mb-4">
                            <div class="form-section-header">
                                <h6 class="text-gradient mb-3">📝 Alasan & Keterangan</h6>
                            </div>
                            <div class="form-group">
                                <label for="reason" class="form-label">Alasan Pengajuan <span class="text-danger">*</span></label>
                                <textarea name="reason" id="reason" class="form-control" rows="5" placeholder="Jelaskan alasan pengajuan Anda dengan detail..." required>{{ old('reason') }}</textarea>
                                <div class="form-help-text">Berikan penjelasan yang jelas dan detail mengenai alasan pengajuan</div>
                            </div>
                        </div>

                        <!-- Lampiran -->
                        <div class="form-section mb-4">
                            <div class="form-section-header">
                                <h6 class="text-gradient mb-3">📎 Lampiran Dokumen</h6>
                            </div>
                            <div class="form-group">
                                <label for="file" class="form-label">Upload File (Opsional)</label>
                                <div class="file-upload-area">
                                    <input type="file" name="file" id="file" class="form-control-file" accept=".pdf,.jpg,.jpeg,.png">
                                    <div class="file-upload-info">
                                        <i class="fas fa-cloud-upload-alt"></i>
                                        <p>Klik untuk memilih file atau drag & drop</p>
                                        <small>Format: PDF, JPG, JPEG, PNG (Max: 2MB)</small>
                                    </div>
                                </div>
                                <div id="file-preview" class="mt-2" style="display: none;">
                                    <div class="selected-file">
                                        <i class="fas fa-file"></i>
                                        <span id="file-name"></span>
                                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeFile()">✕</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="form-actions text-center">
                            <button type="submit" class="btn btn-primary btn-lg me-3" id="submitBtn">
                                <i class="fas fa-paper-plane"></i> Kirim Pengajuan
                            </button>
                            <a href="{{ route('submission.index') }}" class="btn btn-outline-secondary btn-lg">
                                <i class="fas fa-times"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const startDateInput = document.getElementById('start_date');
    const endDateInput = document.getElementById('end_date');
    const durationDisplay = document.getElementById('duration-display');
    const fileInput = document.getElementById('file');
    const filePreview = document.getElementById('file-preview');
    const fileName = document.getElementById('file-name');
    const submitBtn = document.getElementById('submitBtn');
    const form = document.getElementById('submissionForm');

    // Set minimum date to today
    const today = new Date().toISOString().split('T')[0];
    startDateInput.min = today;
    endDateInput.min = today;

    // Calculate duration
    function calculateDuration() {
        if (startDateInput.value && endDateInput.value) {
            const startDate = new Date(startDateInput.value);
            const endDate = new Date(endDateInput.value);
            const timeDiff = endDate.getTime() - startDate.getTime();
            const dayDiff = Math.ceil(timeDiff / (1000 * 3600 * 24)) + 1;
            
            if (dayDiff > 0) {
                durationDisplay.textContent = dayDiff;
                durationDisplay.parentElement.style.color = '#28a745';
            } else {
                durationDisplay.textContent = 'Invalid';
                durationDisplay.parentElement.style.color = '#dc3545';
            }
        } else {
            durationDisplay.textContent = '-';
            durationDisplay.parentElement.style.color = '#6c757d';
        }
    }

    // Date change handlers
    startDateInput.addEventListener('change', function() {
        endDateInput.min = this.value;
        calculateDuration();
    });

    endDateInput.addEventListener('change', calculateDuration);

    // File upload handler
    fileInput.addEventListener('change', function() {
        if (this.files && this.files[0]) {
            const file = this.files[0];
            const maxSize = 2 * 1024 * 1024; // 2MB
            
            if (file.size > maxSize) {
                alert('File terlalu besar! Maksimal 2MB.');
                this.value = '';
                return;
            }
            
            fileName.textContent = file.name;
            filePreview.style.display = 'block';
        }
    });

    // Remove file function
    window.removeFile = function() {
        fileInput.value = '';
        filePreview.style.display = 'none';
    };

    // Form submission with loading state
    form.addEventListener('submit', function() {
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengirim...';
        submitBtn.disabled = true;
    });

    // Form validation enhancement
    const requiredFields = form.querySelectorAll('[required]');
    requiredFields.forEach(field => {
        field.addEventListener('blur', function() {
            if (!this.value.trim()) {
                this.style.borderColor = '#dc3545';
            } else {
                this.style.borderColor = '#28a745';
            }
        });
    });
});
</script>
@endpush