@extends('layouts.app')

@section('title', 'Kelola Waktu')

@section('content')
<div class="container">
    <h1 class="mb-4">Kelola Waktu</h1>
    <a href="{{ route('admin.time-management.create') }}" class="btn btn-primary mb-3">+ Tambah Waktu</a>


    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

<div class="table-responsive">
    <table class="table table-striped align-middle text-center">
        <thead class="table-primary">
            <tr>
                <th>ID</th>
                <th>Judul</th>
                <th>Waktu Masuk</th>
                <th>Waktu Pulang</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($times as $time)
            <tr>
                <td>{{ $time->id }}</td>
                <td>{{ $time->judul }}</td>
                <td>{{ $time->waktu_mulai }}</td>
                <td>{{ $time->waktu_selesai }}</td>
                <td>
                    <a href="{{ route('admin.time-management.edit', $time->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('admin.time-management.destroy', $time->id) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button type="submit" onclick="return confirmDelete('Yakin hapus data waktu ini?')" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
