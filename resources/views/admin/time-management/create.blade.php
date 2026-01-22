@extends('layouts.app')

@section('title', 'Tambah Waktu')

@section('content')
<div class="container">
    <h1 class="mb-4">Tambah Waktu</h1>

    <form action="{{ route('admin.time-management.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Judul</label>
            <input type="text" name="judul" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Waktu Mulai</label>
            <input type="time" name="waktu_mulai" class="form-control" step="1" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Waktu Selesai</label>
            <input type="time" name="waktu_selesai" class="form-control" step="1" required>
        </div>
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('admin.time-management.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
