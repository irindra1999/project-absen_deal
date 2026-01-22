@extends('layouts.app')

@section('title', 'Kelola Data Guru & Staff')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="page-title">👥 Data Guru & Staff</h2>
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah User Baru
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Password</th>
                            <th>Role</th>
                            <th>NIP</th>
                            <th>NUPTK</th>
                            <th>Status</th>
                            <th>Tanggal Daftar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $index => $u)
                        <tr>
                            <td>{{ $users->firstItem() + $index }}</td>
                            <td>
                                <strong>{{ $u->name }}</strong>
                            </td>
                            <td>{{ $u->email ?: '-' }}</td>
                            <td>
                                @if($u->plain_password)
                                    <span class="badge bg-info">{{ $u->plain_password }}</span>
                                @else
                                    <span class="badge bg-secondary">
                                        {{ $u->role == 'guru' ? 'guru123' : 'staff123' }}
                                    </span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-{{ $u->role == 'guru' ? 'primary' : 'info' }}">
                                    {{ ucfirst($u->role) }}
                                </span>
                            </td>
                            <td>{{ $u->nip ?: '-' }}</td>
                            <td>{{ $u->nuptk ?: '-' }}</td>
                            <td>
                                <span class="badge bg-{{ $u->status == 'aktif' ? 'success' : 'warning' }}">
                                    {{ ucfirst(str_replace('_', ' ', $u->status)) }}
                                </span>
                            </td>
                            <td>{{ $u->created_at->format('d M Y') }}</td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.users.edit', $u->id) }}" 
                                       class="btn btn-sm btn-outline-primary" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.users.destroy', $u->id) }}" 
                                          method="POST" style="display:inline" 
                                          onsubmit="return confirmDelete('Yakin hapus user {{ $u->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="text-center py-4">
                                <div class="text-muted">
                                    <i class="fas fa-users fa-3x mb-3"></i>
                                    <p>Belum ada data guru atau staff</p>
                                    <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
                                        <i class="fas fa-plus"></i> Tambah User Pertama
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

    <div class="d-flex justify-content-center mt-4">
        {{ $users->links() }}
    </div>
</div>
@endsection
