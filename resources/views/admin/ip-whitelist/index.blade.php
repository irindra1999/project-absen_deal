@extends('layouts.app')

@section('title', 'Kelola IP Whitelist')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Kelola IP Whitelist</h2>
        <a href="{{ route('admin.ip-whitelist.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah IP
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Daftar IP Address yang Diizinkan</h5>
        </div>
        <div class="card-body">
            @if($ipWhitelists->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>IP Address</th>
                                <th>Keterangan</th>
                                <th>Ditambahkan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($ipWhitelists as $index => $ip)
                            <tr>
                                <td>{{ $ipWhitelists->firstItem() + $index }}</td>
                                <td>
                                    <code>{{ $ip->ip_address }}</code>
                                </td>
                                <td>{{ $ip->keterangan ?? '-' }}</td>
                                <td>{{ $ip->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.ip-whitelist.edit', $ip->id) }}" 
                                           class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <form action="{{ route('admin.ip-whitelist.destroy', $ip->id) }}" 
                                              method="POST" 
                                              class="d-inline"
                                              onsubmit="return confirmDelete('Yakin ingin menghapus IP {{ $ip->ip_address }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-center">
                    {{ $ipWhitelists->links() }}
                </div>
            @else
                <div class="text-center py-4">
                    <i class="fas fa-network-wired fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Belum ada IP yang terdaftar</h5>
                    <p class="text-muted">Tambahkan IP address sekolah untuk membatasi akses absensi</p>
                    <a href="{{ route('admin.ip-whitelist.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Tambah IP Pertama
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Info Card -->
    <div class="card mt-4">
        <div class="card-header bg-info text-white">
            <h6 class="mb-0"><i class="fas fa-info-circle"></i> Informasi IP Whitelist</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h6>Format IP yang Didukung:</h6>
                    <ul class="list-unstyled">
                        <li><code>192.168.1.1</code> - IP tunggal</li>
                        <li><code>192.168.1.0/24</code> - Subnet (CIDR notation)</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h6>Cara Kerja:</h6>
                    <ul class="list-unstyled">
                        <li>• Hanya IP yang terdaftar dapat melakukan absensi</li>
                        <li>• Sistem akan memblokir akses dari IP tidak dikenal</li>
                        <li>• Mendukung subnet untuk jaringan sekolah</li>
                    </ul>
                </div>
            </div>
            
            <div class="mt-3">
                <button type="button" class="btn btn-outline-info btn-sm" onclick="checkCurrentIp()">
                    <i class="fas fa-search"></i> Cek IP Saat Ini
                </button>
                <span id="current-ip-result" class="ms-2"></span>
            </div>
        </div>
    </div>
</div>

<script>
function checkCurrentIp() {
    fetch('{{ route('admin.ip-whitelist.check-current') }}')
        .then(response => response.json())
        .then(data => {
            const resultSpan = document.getElementById('current-ip-result');
            const statusClass = data.is_allowed ? 'text-success' : 'text-danger';
            const statusIcon = data.is_allowed ? 'fa-check-circle' : 'fa-times-circle';
            
            resultSpan.innerHTML = `
                <span class="${statusClass}">
                    <i class="fas ${statusIcon}"></i> 
                    IP Anda: <code>${data.current_ip}</code> - ${data.message}
                </span>
            `;
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('current-ip-result').innerHTML = 
                '<span class="text-warning"><i class="fas fa-exclamation-triangle"></i> Gagal mengecek IP</span>';
        });
}
</script>
@endsection