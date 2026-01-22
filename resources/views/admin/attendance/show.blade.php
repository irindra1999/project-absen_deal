@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="page-title">Riwayat Absensi: {{ $user->name }}</h2>

    <table class="table">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Check In</th>
                <th>Check Out</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($attendances as $a)
            <tr>
                <td>{{ $a->date }}</td>
                <td>{{ $a->check_in ?? '-' }}</td>
                <td>{{ $a->check_out ?? '-' }}</td>
                <td>
                    @if($a->status == 'ontime')
                        <span class="badge bg-success">Tepat Waktu</span>
                    @elseif($a->status == 'late')
                        <span class="badge bg-warning">Terlambat</span>
                    @elseif($a->status == 'early_leave')
                        <span class="badge bg-info">Pulang Awal</span>
                    @elseif($a->status == 'late_early_leave')
                        <span class="badge bg-danger">Terlambat & Pulang Awal</span>
                    @elseif($a->status == 'absent')
                        <span class="badge bg-danger">Tidak Hadir</span>
                    @else
                        <span class="badge bg-secondary">Tidak Diketahui</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $attendances->links() }}
</div>
@endsection
