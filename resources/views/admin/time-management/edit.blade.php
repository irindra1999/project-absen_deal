@extends('layouts.app')

@section('title', 'Edit Waktu')

@section('content')
<div class="container">
    <h1 class="mb-4">Edit Waktu</h1>

    <form action="{{ route('admin.time-management.update', $timeManagement->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label">Judul</label>
            <input type="text" name="judul" class="form-control" value="{{ $timeManagement->judul }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Waktu Mulai</label>
            <input type="time" name="waktu_mulai" class="form-control" step="1"
                   value="{{ \Carbon\Carbon::parse($timeManagement->waktu_mulai)->format('H:i:s') }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Waktu Selesai</label>
            <input type="time" name="waktu_selesai" class="form-control" step="1"
                   value="{{ \Carbon\Carbon::parse($timeManagement->waktu_selesai)->format('H:i:s') }}" required>
        </div>
        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('admin.time-management.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
