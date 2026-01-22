@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="page-title">Riwayat Absensi</h2>
    <div class="card">
        <div class="card-body">
            <table class="styled-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Waktu Check-In</th>
                        <th>Waktu Check-Out</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attendances as $attendance)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($attendance->date)->format('d-m-Y') }}</td>
                            <td>{{ $attendance->check_in ?? '-' }}</td>
                            <td>{{ $attendance->check_out ?? '-' }}</td>
                            <td>
                                @if($attendance->status == 'ontime')
                                    <span class="status-complete">Tepat Waktu</span>
                                @elseif($attendance->status == 'late')
                                    <span class="status-partial">Terlambat</span>
                                @elseif($attendance->status == 'early_leave')
                                    <span class="status-warning">Pulang Awal</span>
                                @elseif($attendance->status == 'late_early_leave')
                                    <span class="status-warning">Terlambat & Pulang Awal</span>
                                @elseif($attendance->status == 'absent')
                                    <span class="status-missing">Tidak Hadir</span>
                                @else
                                    <span class="status-missing">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">Belum ada data absensi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection