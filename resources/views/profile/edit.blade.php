@extends('layouts.app')

@section('title', 'Edit Profil')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">✏️ Edit Profil</h4>
                    <a href="{{ route('profile.show') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Foto Profil -->
                        <div class="row mb-4">
                            <div class="col-md-4 text-center">
                                <div class="profile-photo-container mb-3">
                                    @if($user->foto)
                                        <img src="{{ asset('storage/' . $user->foto) }}" alt="Foto Profil" class="profile-photo" id="preview-photo">
                                    @else
                                        <div class="profile-photo-placeholder" id="preview-placeholder">
                                            <i class="fas fa-user fa-4x text-muted"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="mb-3">
                                    <label for="foto" class="form-label">Foto Profil</label>
                                    <input type="file" class="form-control" id="foto" name="foto" accept="image/*" onchange="previewImage(this)">
                                    <small class="text-muted">Format: JPG, PNG. Maksimal 2MB</small>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <!-- Data Dasar -->
                                <div class="row">
                                    <div class="col-sm-6 mb-3">
                                        <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                                    </div>
                                    <div class="col-sm-6 mb-3">
                                        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                                    </div>
                                    <div class="col-sm-6 mb-3">
                                        <label for="tmp_lahir" class="form-label">Tanggal Lahir</label>
                                        <input type="date" class="form-control" id="tmp_lahir" name="tmp_lahir" value="{{ old('tmp_lahir', $user->tmp_lahir) }}">
                                    </div>
                                    <div class="col-sm-6 mb-3">
                                        <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                                        <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir" value="{{ old('tempat_lahir', $user->tempat_lahir) }}">
                                    </div>
                                    <div class="col-sm-6 mb-3">
                                        <label for="gender" class="form-label">Jenis Kelamin</label>
                                        <select class="form-control" id="gender" name="gender">
                                            <option value="">Pilih Jenis Kelamin</option>
                                            <option value="Laki-laki" {{ old('gender', $user->gender) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                            <option value="Perempuan" {{ old('gender', $user->gender) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                        </select>
                                    </div>
                                    <div class="col-sm-6 mb-3">
                                        <label for="agama" class="form-label">Agama</label>
                                        <input type="text" class="form-control" id="agama" name="agama" value="{{ old('agama', $user->agama) }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Data Pekerjaan -->
                        <div class="row mb-3">
                            <div class="col-sm-6 mb-3">
                                <label for="nuptk" class="form-label">NUPTK</label>
                                <input type="text" class="form-control" id="nuptk" name="nuptk" value="{{ old('nuptk', $user->nuptk) }}">
                            </div>
                            <div class="col-sm-6 mb-3">
                                <label for="nip" class="form-label">NIP</label>
                                <input type="text" class="form-control" id="nip" name="nip" value="{{ old('nip', $user->nip) }}">
                            </div>
                            <div class="col-sm-6 mb-3">
                                <label for="status_jabatan" class="form-label">Status Jabatan</label>
                                <input type="text" class="form-control" id="status_jabatan" name="status_jabatan" value="{{ old('status_jabatan', $user->status_jabatan) }}" placeholder="PNS, Honorer, dll">
                            </div>
                        </div>

                        <!-- Kontak -->
                        <div class="row mb-3">
                            <div class="col-sm-6 mb-3">
                                <label for="no_tlp" class="form-label">No. Telepon</label>
                                <input type="text" class="form-control" id="no_tlp" name="no_tlp" value="{{ old('no_tlp', $user->no_tlp) }}">
                            </div>
                            <div class="col-sm-6 mb-3">
                                <label for="alamat" class="form-label">Alamat</label>
                                <textarea class="form-control" id="alamat" name="alamat" rows="3">{{ old('alamat', $user->alamat) }}</textarea>
                            </div>
                        </div>

                        <!-- Ubah Password -->
                        <hr>
                        <h6 class="mb-3">🔒 Ubah Password (Opsional)</h6>
                        <div class="row mb-3">
                            <div class="col-sm-6 mb-3">
                                <label for="password" class="form-label">Password Baru</label>
                                <input type="password" class="form-control" id="password" name="password">
                                <small class="text-muted">Kosongkan jika tidak ingin mengubah password</small>
                            </div>
                            <div class="col-sm-6 mb-3">
                                <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation">
                            </div>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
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

.card {
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    border: 1px solid rgba(0, 0, 0, 0.125);
}

.card-header {
    background-color: #f8f9fa;
    border-bottom: 1px solid rgba(0, 0, 0, 0.125);
}
</style>

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            const preview = document.getElementById('preview-photo');
            const placeholder = document.getElementById('preview-placeholder');
            
            if (preview) {
                preview.src = e.target.result;
            } else if (placeholder) {
                placeholder.innerHTML = `<img src="${e.target.result}" alt="Preview" class="profile-photo" id="preview-photo">`;
            }
        }
        
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection