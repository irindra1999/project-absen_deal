@extends('layouts.app')

@section('title', 'Edit IP Whitelist')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Edit IP Whitelist</h5>
                        <a href="{{ route('admin.ip-whitelist.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('admin.ip-whitelist.update', $ipWhitelist->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label for="ip_address" class="form-label">IP Address <span class="text-danger">*</span></label>
                            <input type="text" 
                                   class="form-control @error('ip_address') is-invalid @enderror" 
                                   id="ip_address" 
                                   name="ip_address" 
                                   value="{{ old('ip_address', $ipWhitelist->ip_address) }}"
                                   placeholder="Contoh: 192.168.1.1 atau 192.168.1.0/24"
                                   required>
                            <div class="form-text">
                                Format yang didukung:
                                <ul class="mb-0 mt-1">
                                    <li><code>192.168.1.1</code> - IP tunggal</li>
                                    <li><code>192.168.1.0/24</code> - Subnet (CIDR notation)</li>
                                </ul>
                            </div>
                            @error('ip_address')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="keterangan" class="form-label">Keterangan</label>
                            <input type="text" 
                                   class="form-control @error('keterangan') is-invalid @enderror" 
                                   id="keterangan" 
                                   name="keterangan" 
                                   value="{{ old('keterangan', $ipWhitelist->keterangan) }}"
                                   placeholder="Contoh: Jaringan Sekolah, Lab Komputer, Ruang Guru">
                            <div class="form-text">
                                Opsional. Deskripsi untuk memudahkan identifikasi IP ini.
                            </div>
                            @error('keterangan')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Informasi</label>
                            <div class="row">
                                <div class="col-md-6">
                                    <small class="text-muted">
                                        <strong>Dibuat:</strong> {{ $ipWhitelist->created_at->format('d/m/Y H:i') }}
                                    </small>
                                </div>
                                <div class="col-md-6">
                                    <small class="text-muted">
                                        <strong>Diperbarui:</strong> {{ $ipWhitelist->updated_at->format('d/m/Y H:i') }}
                                    </small>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('admin.ip-whitelist.index') }}" class="btn btn-secondary me-md-2">
                                <i class="fas fa-times"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Perbarui IP
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Helper Card -->
            <div class="card mt-4">
                <div class="card-header bg-light">
                    <h6 class="mb-0"><i class="fas fa-lightbulb"></i> Tips Penggunaan</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6>IP Tunggal:</h6>
                            <p class="small text-muted">
                                Gunakan format <code>192.168.1.1</code> untuk mengizinkan satu IP address tertentu.
                            </p>
                        </div>
                        <div class="col-md-6">
                            <h6>Subnet/Range:</h6>
                            <p class="small text-muted">
                                Gunakan format <code>192.168.1.0/24</code> untuk mengizinkan seluruh jaringan (192.168.1.1 - 192.168.1.254).
                            </p>
                        </div>
                    </div>
                    
                    <div class="mt-3">
                        <button type="button" class="btn btn-outline-info btn-sm" onclick="getCurrentIp()">
                            <i class="fas fa-search"></i> Lihat IP Saya Saat Ini
                        </button>
                        <span id="my-ip-result" class="ms-2"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function getCurrentIp() {
    fetch('{{ route('admin.ip-whitelist.check-current') }}')
        .then(response => response.json())
        .then(data => {
            const resultSpan = document.getElementById('my-ip-result');
            const statusClass = data.is_allowed ? 'text-success' : 'text-warning';
            const statusIcon = data.is_allowed ? 'fa-check-circle' : 'fa-exclamation-triangle';
            const statusText = data.is_allowed ? '(Sudah terdaftar)' : '(Belum terdaftar)';
            
            resultSpan.innerHTML = `
                <span class="${statusClass}">
                    <i class="fas ${statusIcon}"></i> 
                    IP Anda saat ini: <code>${data.current_ip}</code> ${statusText}
                </span>
            `;
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('my-ip-result').innerHTML = 
                '<span class="text-warning"><i class="fas fa-exclamation-triangle"></i> Gagal mendapatkan IP</span>';
        });
}
</script>
@endsection