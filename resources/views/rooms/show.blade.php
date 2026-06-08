@extends('layouts.app')
@section('title', $room->name)

@section('content')
<div class="container py-4">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('rooms.index') }}">Ruangan</a></li>
            <li class="breadcrumb-item active">{{ $room->name }}</li>
        </ol>
    </nav>

    <div class="row g-4">
        {{-- Left: Room info --}}
        <div class="col-lg-8">
            <div class="card">
                <div class="room-icon-placeholder room-type-{{ $room->type }}" style="height:220px;border-radius:12px 12px 0 0;">
                    @switch($room->type)
                        @case('classroom')    <i class="bi bi-mortarboard" style="font-size:5rem;color:#2563EB;"></i> @break
                        @case('lab')          <i class="bi bi-pc-display" style="font-size:5rem;color:#059669;"></i> @break
                        @case('meeting_room') <i class="bi bi-people" style="font-size:5rem;color:#D97706;"></i> @break
                        @case('auditorium')   <i class="bi bi-camera-video" style="font-size:5rem;color:#DB2777;"></i> @break
                    @endswitch
                </div>
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <span class="badge mb-2" style="background:var(--primary-light);color:var(--primary);">{{ $room->getTypeLabel() }}</span>
                            <h3 class="fw-800 mb-1">{{ $room->name }}</h3>
                            <span class="text-muted">Kode: <strong>{{ $room->code }}</strong></span>
                        </div>
                        {!! $room->getStatusBadge() !!}
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-6 col-md-3">
                            <div class="text-center p-3" style="background:#f8fafc;border-radius:10px;">
                                <i class="bi bi-people" style="font-size:1.5rem;color:var(--primary);"></i>
                                <div class="fw-700 mt-1">{{ $room->capacity }}</div>
                                <small class="text-muted">Kapasitas</small>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="text-center p-3" style="background:#f8fafc;border-radius:10px;">
                                <i class="bi bi-geo-alt" style="font-size:1.5rem;color:var(--secondary);"></i>
                                <div class="fw-700 mt-1" style="font-size:0.8rem;">{{ $room->location }}</div>
                                <small class="text-muted">Lokasi</small>
                            </div>
                        </div>
                    </div>

                    @if($room->description)
                    <div class="mb-4">
                        <h6 class="fw-700 mb-2">Deskripsi</h6>
                        <p class="text-muted mb-0">{{ $room->description }}</p>
                    </div>
                    @endif

                    @if($room->facilities && count($room->facilities))
                    <div class="mb-4">
                        <h6 class="fw-700 mb-2">Fasilitas</h6>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach($room->facilities as $facility)
                                <span class="badge py-2 px-3" style="background:#f1f5f9;color:#334155;font-weight:500;font-size:0.8rem;">
                                    <i class="bi bi-check-circle-fill me-1" style="color:var(--secondary);"></i>{{ $facility }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    {{-- Check Availability --}}
                    <div class="p-4" style="background:var(--primary-light);border-radius:12px;">
                        <h6 class="fw-700 mb-3"><i class="bi bi-calendar-check me-2"></i>Cek Ketersediaan</h6>
                        <div class="row g-2">
                            <div class="col-md-4">
                                <label class="form-label" style="font-size:0.8rem;">Tanggal</label>
                                <input type="date" id="checkDate" class="form-control form-control-sm"
                                       min="{{ today()->format('Y-m-d') }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label" style="font-size:0.8rem;">Jam Mulai</label>
                                <input type="time" id="checkStart" class="form-control form-control-sm">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label" style="font-size:0.8rem;">Jam Selesai</label>
                                <input type="time" id="checkEnd" class="form-control form-control-sm">
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button onclick="checkAvailability()" class="btn btn-primary btn-sm w-100">Cek</button>
                            </div>
                        </div>
                        <div id="availResult" class="mt-2"></div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right: Booking sidebar --}}
        <div class="col-lg-4">
            @if($room->status === 'available')
            <div class="card mb-3" style="border:2px solid var(--primary);">
                <div class="card-body p-4 text-center">
                    <i class="bi bi-calendar-plus" style="font-size:2.5rem;color:var(--primary);"></i>
                    <h5 class="fw-800 mt-2 mb-1">Pinjam Ruangan Ini</h5>
                    <p class="text-muted mb-3" style="font-size:0.875rem;">Ajukan peminjaman sekarang</p>
                    @auth
                        <a href="{{ route('bookings.create', ['room_id' => $room->id]) }}" class="btn btn-primary w-100">
                            <i class="bi bi-calendar-plus me-2"></i>Ajukan Peminjaman
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary w-100">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Masuk untuk Meminjam
                        </a>
                    @endauth
                </div>
            </div>
            @endif

            {{-- Upcoming bookings --}}
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-calendar3 me-2"></i>Jadwal Terdekat
                </div>
                <div class="card-body p-3">
                    @if($upcomingBookings->isEmpty())
                        <p class="text-muted text-center py-3 mb-0" style="font-size:0.875rem;">
                            <i class="bi bi-check-circle-fill text-success d-block mb-2" style="font-size:1.5rem;"></i>
                            Belum ada jadwal peminjaman
                        </p>
                    @else
                        @foreach($upcomingBookings as $booking)
                        <div class="d-flex gap-3 mb-3 pb-3 border-bottom">
                            <div class="text-center" style="min-width:44px;background:var(--primary-light);border-radius:8px;padding:6px;">
                                <div style="font-size:1rem;font-weight:800;color:var(--primary);">{{ $booking->booking_date->format('d') }}</div>
                                <div style="font-size:0.65rem;color:var(--primary);">{{ $booking->booking_date->format('M') }}</div>
                            </div>
                            <div>
                                <div class="fw-600" style="font-size:0.8rem;">{{ $booking->purpose }}</div>
                                <div class="text-muted" style="font-size:0.75rem;">
                                    {{ substr($booking->start_time, 0, 5) }} – {{ substr($booking->end_time, 0, 5) }}
                                </div>
                            </div>
                        </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function checkAvailability() {
    const date = document.getElementById('checkDate').value;
    const start = document.getElementById('checkStart').value;
    const end = document.getElementById('checkEnd').value;
    const el = document.getElementById('availResult');

    if (!date || !start || !end) {
        el.innerHTML = '<div class="alert alert-warning py-2 mb-0 mt-2">Isi semua kolom terlebih dahulu.</div>';
        return;
    }

    el.innerHTML = '<small class="text-muted">Mengecek...</small>';

    fetch('{{ route("rooms.check-availability") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: JSON.stringify({ room_id: {{ $room->id }}, date, start_time: start, end_time: end })
    })
    .then(r => r.json())
    .then(data => {
        el.innerHTML = data.available
            ? `<div class="alert alert-success py-2 mb-0 mt-2"><i class="bi bi-check-circle-fill me-1"></i>${data.message}</div>`
            : `<div class="alert alert-danger py-2 mb-0 mt-2"><i class="bi bi-x-circle-fill me-1"></i>${data.message}</div>`;
    })
    .catch(() => el.innerHTML = '<div class="alert alert-danger py-2 mb-0 mt-2">Terjadi kesalahan.</div>');
}
</script>
@endpush
