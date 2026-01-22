@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="page-title">Detail Pengajuan</h2>
        <a href="{{ route('submission.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

 <div class="card">
    <div class="card-body">
        <div class="row">
            {{-- Informasi Pengajuan --}}
            <div class="p-3 border rounded bg-white shadow-sm mb-3">
                <h5 class="mb-3">Informasi Pengajuan</h5>
                <p><strong>Jenis:</strong> <span class="badge bg-info">{{ $submission->type_label }}</span></p>
                <p><strong>Tanggal Mulai:</strong> {{ $submission->start_date ? $submission->start_date->format('d/m/Y') : '-' }}</p>
                <p><strong>Tanggal Selesai:</strong> {{ $submission->end_date ? $submission->end_date->format('d/m/Y') : '-' }}</p>
                <p><strong>Durasi:</strong> {{ $submission->duration }} hari</p>
                <p><strong>Tanggal Pengajuan:</strong> {{ $submission->created_at->format('d/m/Y H:i') }}</p>
            </div>

            {{-- Status Pemrosesan --}}
            <div class="p-3 border rounded bg-white shadow-sm mb-3">
                <h5 class="mb-3">Status Pemrosesan</h5>
                <p>
                    <strong>Status:</strong>
                    @if($submission->status == 'pending')
                        <span class="badge bg-warning">⏳ Menunggu</span>
                    @elseif($submission->status == 'approved')
                        <span class="badge bg-success">✅ Disetujui</span>
                    @elseif($submission->status == 'rejected')
                        <span class="badge bg-danger">❌ Ditolak</span>
                    @endif
                </p>

                <p>
                    <strong>Keterangan:</strong>
                    @if($submission->status == 'pending')
                        Pengajuan Anda sedang menunggu persetujuan
                    @elseif($submission->status == 'approved')
                        Pengajuan Anda telah disetujui
                    @elseif($submission->status == 'rejected')
                        Pengajuan Anda ditolak
                    @endif
                </p>

                @if($submission->processed_at)
                    <p><strong>Diproses pada:</strong> {{ $submission->processed_at->format('d/m/Y H:i') }}</p>
                @endif

                @if($submission->processedBy)
                    <p><strong>Diproses oleh:</strong> {{ $submission->processedBy->name }}</p>
                @endif

                @if($submission->status == 'rejected' && $submission->rejection_reason)
                    <div class="alert alert-danger mt-3">
                        <h6><i class="fas fa-exclamation-triangle"></i> Alasan Penolakan:</h6>
                        <p class="mb-0">{{ $submission->rejection_reason }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

            
            <hr>
            
            {{-- Alasan Pengajuan --}}
            <div class="row">
                <div class="col-12">
                    <h5>Alasan</h5>
                    <p class="border p-3 bg-light">{{ $submission->reason ?? $submission->description }}</p>
                </div>
            </div>
            
            {{-- Catatan Admin --}}
            @if($submission->admin_note)
                <div class="row">
                    <div class="col-12">
                        <h5>Catatan Admin</h5>
                        <p class="border p-3 bg-light">{{ $submission->admin_note }}</p>
                    </div>
                </div>
            @endif

        </div>
    </div>
</div>
@endsection
