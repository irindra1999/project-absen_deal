@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">👤 Profil Saya</h4>
                    <a href="{{ route('profile.edit') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-edit"></i> Edit Profil
                    </a>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="row">
                        <!-- Foto Profil -->
                        <div class="col-md-4 text-center mb-4">
                            <div class="profile-photo-container">
                               @if($user->foto)
   <img src="{{ asset('storage/'.$user->foto) }}" alt="Foto Profil" class="profile-photo">

                                @else
                                    <div class="profile-photo-placeholder">
                                        <i class="fas fa-user fa-4x text-muted"></i>
                                    </div>
                                @endif
                            </div>
                            <h5 class="mt-3">{{ $user->name }}</h5>
                            <span class="badge bg-{{ $user->role === 'admin' ? 'danger' : ($user->role === 'guru' ? 'success' : 'info') }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </div>

                        <!-- Data Profil -->
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-sm-6 mb-3">
                                    <label class="form-label fw-bold">Nama Lengkap</label>
                                    <p class="form-control-plaintext">{{ $user->name ?: '-' }}</p>
                                </div>
                                <div class="col-sm-6 mb-3">
                                    <label class="form-label fw-bold">Email</label>
                                    <p class="form-control-plaintext">{{ $user->email ?: '-' }}</p>
                                </div>
                                <div class="col-sm-6 mb-3">
                                    <label class="form-label fw-bold">Tanggal Lahir</label>
                                    <p class="form-control-plaintext">{{ $user->tmp_lahir ? date('d M Y', strtotime($user->tmp_lahir)) : '-' }}</p>
                                </div>
                                <div class="col-sm-6 mb-3">
                                    <label class="form-label fw-bold">Tempat Lahir</label>
                                    <p class="form-control-plaintext">{{ $user->tempat_lahir ?: '-' }}</p>
                                </div>
                                <div class="col-sm-6 mb-3">
                                    <label class="form-label fw-bold">Jenis Kelamin</label>
                                    <p class="form-control-plaintext">{{ $user->gender ?: '-' }}</p>
                                </div>
                                <div class="col-sm-6 mb-3">
                                    <label class="form-label fw-bold">Agama</label>
                                    <p class="form-control-plaintext">{{ $user->agama ?: '-' }}</p>
                                </div>
                                <div class="col-sm-6 mb-3">
                                    <label class="form-label fw-bold">NUPTK</label>
                                    <p class="form-control-plaintext">{{ $user->nuptk ?: '-' }}</p>
                                </div>
                                <div class="col-sm-6 mb-3">
                                    <label class="form-label fw-bold">NIP</label>
                                    <p class="form-control-plaintext">{{ $user->nip ?: '-' }}</p>
                                </div>
                                <div class="col-sm-6 mb-3">
                                    <label class="form-label fw-bold">Status Jabatan</label>
                                    <p class="form-control-plaintext">{{ $user->status_jabatan ?: '-' }}</p>
                                </div>
                                <div class="col-sm-6 mb-3">
                                    <label class="form-label fw-bold">No. Telepon</label>
                                    <p class="form-control-plaintext">{{ $user->no_tlp ?: '-' }}</p>
                                </div>
                                <div class="col-12 mb-3">
                                    <label class="form-label fw-bold">Alamat</label>
                                    <p class="form-control-plaintext">{{ $user->alamat ?: '-' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.profile-photo-container {
    position: relative;
    display: inline-block;
}

.profile-photo {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid #e9ecef;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.profile-photo-placeholder {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    background-color: #f8f9fa;
    border: 4px solid #e9ecef;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.form-control-plaintext {
    background-color: #f8f9fa;
    border: 1px solid #e9ecef;
    border-radius: 0.375rem;
    padding: 0.375rem 0.75rem;
    margin-bottom: 0;
}

.card {
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    border: 1px solid rgba(0, 0, 0, 0.125);
}

.card-header {
    background-color: #f8f9fa;
    border-bottom: 1px solid rgba(0, 0, 0, 0.125);
}
</style>
@endsection