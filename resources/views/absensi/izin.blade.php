@extends('layouts.app')

@section('title', 'Form Izin / Sakit')

@section('content')
<div class="container">
    <h2>Form Izin / Sakit / Cuti</h2>

    <form action="{{ route('absensi.izin.submit') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="reason">Jenis Pengajuan</label>
            <select name="reason" id="reason" class="form-control" required>
                <option value="">Pilih</option>
                <option value="izin">Izin</option>
                <option value="sakit">Sakit</option>
                <option value="cuti">Cuti</option>
            </select>
        </div>

        <div class="form-group mt-3">
            <label for="reason_description">Keterangan</label>
            <textarea name="reason_description" id="reason_description" class="form-control" rows="3" required></textarea>
        </div>

        <button type="submit" class="btn btn-primary mt-3">Kirim</button>
    </form>
</div>
@endsection
