@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">📋 Rekap Pengajuan Bulanan</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p class="text-muted">Generate laporan pengajuan karyawan berdasarkan bulan yang dipilih.</p>
                            
                            <form method="POST" action="{{ route('admin.reports.submission.generate') }}" class="mb-4">
                                @csrf
                                <div class="form-group mb-3">
                                    <label class="form-label">📅 Pilih Bulan dan Tahun</label>
                                    <input type="month" name="month" class="form-control" value="{{ date('Y-m') }}" required>
                                    <small class="form-text text-muted">Pilih bulan untuk generate laporan pengajuan</small>
                                </div>
                                
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        📈 Generate Laporan
                                    </button>
                                </div>
                            </form>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="alert alert-info">
                                <h6><strong>ℹ️ Informasi Laporan</strong></h6>
                                <ul class="mb-0">
                                    <li>Laporan menampilkan semua pengajuan dalam bulan terpilih</li>
                                    <li>Jenis pengajuan: Cuti, Izin, Sakit, dll</li>
                                    <li>Status: Pending, Approved, Rejected</li>
                                    <li>Statistik pengajuan berdasarkan jenis dan status</li>
                                    <li>Data dapat diekspor ke format CSV</li>
                                </ul>
                            </div>
                            
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h6 class="card-title">📊 Contoh Statistik</h6>
                                    <p class="card-text small text-muted">
                                        Laporan akan menampilkan jumlah pengajuan per karyawan, 
                                        distribusi jenis pengajuan, dan status persetujuan.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection