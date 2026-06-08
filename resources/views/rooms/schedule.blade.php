@extends('layouts.app')
@section('title', 'Jadwal Ruangan')

@section('content')
<div class="container py-4">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-800 mb-1">Jadwal Ruangan</h4>
            <p class="text-muted mb-0">Lihat jadwal peminjaman yang telah disetujui</p>
        </div>
    </div>

    {{-- Date picker --}}
    <div class="card mb-4">
        <div class="card-body p-3">
            <form action="{{ route('rooms.schedule') }}" method="GET" class="d-flex gap-2 align-items-end flex-wrap">
                <div>
                    <label class="form-label mb-1" style="font-size:0.8rem;font-weight:600;">Pilih Tanggal</label>
                    <input type="date" name="date" class="form-control" value="{{ $selectedDate }}"
                           style="max-width:200px;">
                </div>
                <button type="submit" class="btn btn-primary">Lihat Jadwal</button>

                <div class="d-flex gap-2 ms-auto">
                    <a href="{{ route('rooms.schedule', ['date' => now()->subDay()->format('Y-m-d')]) }}"
                       class="btn btn-light border btn-sm px-3">
                        <i class="bi bi-chevron-left"></i>
                    </a>
                    <a href="{{ route('rooms.schedule', ['date' => now()->format('Y-m-d')]) }}"
                       class="btn btn-light border btn-sm">Hari Ini</a>
                    <a href="{{ route('rooms.schedule', ['date' => now()->addDay()->format('Y-m-d')]) }}"
                       class="btn btn-light border btn-sm px-3">
                        <i class="bi bi-chevron-right"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Date display --}}
    <div class="d-flex align-items-center gap-2 mb-3">
        <div style="width:44px;height:44px;background:var(--primary);border-radius:10px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.3rem;font-weight:800;">
            {{ \Carbon\Carbon::parse($selectedDate)->format('d') }}
        </div>
        <div>
            <div class="fw-700">{{ \Carbon\Carbon::parse($selectedDate)->translatedFormat('l') }}</div>
            <small class="text-muted">{{ \Carbon\Carbon::parse($selectedDate)->format('d F Y') }}</small>
        </div>
        <span class="ms-2 badge {{ $bookings->count() > 0 ? 'bg-primary' : 'bg-secondary' }}">
            {{ $bookings->count() }} peminjaman
        </span>
    </div>

    @if($bookings->isEmpty())
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="bi bi-calendar-x" style="font-size:3rem;color:var(--border);"></i>
                <p class="mt-3 text-muted mb-1">Tidak ada peminjaman pada tanggal ini.</p>
                <small class="text-muted">Semua ruangan tersedia!</small>
            </div>
        </div>
    @else
        {{-- Per-room schedule --}}
        @php $byRoom = $bookings->groupBy('room_id'); @endphp
        <div class="row g-3">
            @foreach($byRoom as $roomId => $roomBookings)
            @php $room = $roomBookings->first()->room; @endphp
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex align-items-center gap-2">
                        <div style="width:32px;height:32px;background:var(--primary-light);border-radius:8px;display:flex;align-items:center;justify-content:center;">
                            <i class="bi bi-building" style="color:var(--primary);"></i>
                        </div>
                        <div>
                            <span class="fw-700">{{ $room->name }}</span>
                            <small class="text-muted ms-2">{{ $room->code }} · {{ $room->location }}</small>
                        </div>
                        <span class="ms-auto badge bg-primary">{{ $roomBookings->count() }} jadwal</span>
                    </div>
                    <div class="card-body p-3">
                        <div class="row g-3">
                            @foreach($roomBookings->sortBy('start_time') as $booking)
                            <div class="col-md-6 col-lg-4">
                                <div class="schedule-time-slot p-2" style="background:#f8fafc;border-radius:0 8px 8px 0;">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <div class="fw-700" style="font-size:0.875rem;">{{ $booking->purpose }}</div>
                                            <div class="text-muted" style="font-size:0.8rem;">
                                                <i class="bi bi-clock me-1"></i>
                                                {{ substr($booking->start_time,0,5) }} – {{ substr($booking->end_time,0,5) }}
                                            </div>
                                            <div class="text-muted" style="font-size:0.8rem;">
                                                <i class="bi bi-person me-1"></i>{{ $booking->user->name }}
                                            </div>
                                            <div class="text-muted" style="font-size:0.8rem;">
                                                <i class="bi bi-people me-1"></i>{{ $booking->attendees }} peserta
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
