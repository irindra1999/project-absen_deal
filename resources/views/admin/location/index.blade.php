@extends('layouts.app')


@section('content')
<div class="container">
    <h2 class="page-title">Lokasi Sekolah</h2>
    <div class="card p-3">
        <p><strong>Latitude:</strong> {{ $location->latitude }}</p>
        <p><strong>Longitude:</strong> {{ $location->longitude }}</p>
        <p><strong>Radius Validasi:</strong> {{ number_format($location->radius, 0) }} meter</p>


        <a href="{{ route('admin.location.edit') }}" class="btn btn-primary">Edit Lokasi</a>
    </div>
</div>
@endsection
