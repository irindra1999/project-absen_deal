@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="page-title">Edit Pengajuan</h2>
        <a href="{{ route('submission.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <form action="{{ route('submission.update', $submission->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="form-group">
                    <label for="type">Jenis Pengajuan <span class="text-danger">*</span></label>
                    <select name="type" id="type" class="form-control" required>
                        <option value="">Pilih jenis pengajuan</option>
                        <option value="izin" {{ old('type', $submission->type) == 'izin' ? 'selected' : '' }}>Izin</option>
                        <option value="sakit" {{ old('type', $submission->type) == 'sakit' ? 'selected' : '' }}>Sakit</option>
                        <option value="cuti" {{ old('type', $submission->type) == 'cuti' ? 'selected' : '' }}>Cuti</option>
                    </select>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="start_date">Tanggal Mulai <span class="text-danger">*</span></label>
                            <input type="date" name="start_date" id="start_date" class="form-control" 
                                   value="{{ old('start_date', $submission->start_date ? $submission->start_date->format('Y-m-d') : '') }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="end_date">Tanggal Selesai <span class="text-danger">*</span></label>
                            <input type="date" name="end_date" id="end_date" class="form-control" 
                                   value="{{ old('end_date', $submission->end_date ? $submission->end_date->format('Y-m-d') : '') }}" required>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="reason">Alasan <span class="text-danger">*</span></label>
                    <textarea name="reason" id="reason" class="form-control" rows="4" placeholder="Jelaskan alasan pengajuan Anda..." required>{{ old('reason', $submission->reason ?? $submission->description) }}</textarea>
                </div>

                <div class="form-group">
                    <label for="file">Lampiran</label>
                    @if($submission->file_path)
                        <div class="mb-2">
                            <small class="text-muted">Lampiran saat ini: </small>
                            <a href="{{ Storage::url($submission->file_path) }}" target="_blank" class="text-primary">
                                <i class="fas fa-file"></i> Lihat lampiran
                            </a>
                        </div>
                    @endif
                    <input type="file" name="file" id="file" class="form-control-file" accept=".pdf,.jpg,.jpeg,.png">
                    <small class="form-text text-muted">
                        Format yang diizinkan: PDF, JPG, JPEG, PNG. Maksimal 2MB.
                        @if($submission->file_path)
                            <br><strong>Catatan:</strong> Jika Anda upload file baru, file lama akan diganti.
                        @endif
                    </small>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary">Update Pengajuan</button>
                    <a href="{{ route('submission.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Set minimum date to today
document.addEventListener('DOMContentLoaded', function() {
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('start_date').setAttribute('min', today);
    document.getElementById('end_date').setAttribute('min', today);
    
    // Update end_date minimum when start_date changes
    document.getElementById('start_date').addEventListener('change', function() {
        document.getElementById('end_date').setAttribute('min', this.value);
        if (document.getElementById('end_date').value < this.value) {
            document.getElementById('end_date').value = this.value;
        }
    });
    
    // Set initial minimum for end_date based on current start_date
    const startDate = document.getElementById('start_date').value;
    if (startDate) {
        document.getElementById('end_date').setAttribute('min', startDate);
    }
});
</script>
@endpush