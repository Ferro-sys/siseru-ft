@extends('layouts.app')
@section('title', 'Daftar Ruangan')

@section('content')
<div class="container py-4">

    {{-- Header --}}
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <h4 class="fw-800 mb-1">Daftar Ruangan</h4>
            <p class="text-muted mb-0">Temukan dan pinjam ruangan yang sesuai kebutuhan Anda</p>
        </div>
        @auth
            <a href="{{ route('bookings.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-2"></i>Ajukan Peminjaman
            </a>
        @else
            <a href="{{ route('login') }}" class="btn btn-primary">
                <i class="bi bi-box-arrow-in-right me-2"></i>Masuk untuk Meminjam
            </a>
        @endauth
    </div>

    {{-- Search & Filter --}}
    <div class="card mb-4" style="border-radius:12px;">
        <div class="card-body p-3">
            <form action="{{ route('rooms.index') }}" method="GET">
                <div class="row g-2">
                    <div class="col-12 col-md-5">
                        <div class="input-group">
                            <span class="input-group-text border-end-0" style="background:#f8f9fa;">
                                <i class="bi bi-search text-muted"></i>
                            </span>
                            <input type="text" name="search" class="form-control border-start-0"
                                   placeholder="Cari nama, kode, atau lokasi..." value="{{ request('search') }}">
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <select name="type" class="form-select">
                            <option value="">Semua Tipe</option>
                            <option value="classroom"    {{ request('type') == 'classroom'    ? 'selected' : '' }}>Kelas</option>
                            <option value="meeting_room" {{ request('type') == 'meeting_room' ? 'selected' : '' }}>Ruang Rapat</option>
                            <option value="lab"          {{ request('type') == 'lab'          ? 'selected' : '' }}>Laboratorium</option>
                            <option value="auditorium"   {{ request('type') == 'auditorium'   ? 'selected' : '' }}>Auditorium</option>
                        </select>
                    </div>
                    <div class="col-6 col-md-2">
                        <select name="capacity" class="form-select">
                            <option value="">Semua Kapasitas</option>
                            <option value="10"  {{ request('capacity') == '10'  ? 'selected' : '' }}>&ge; 10 orang</option>
                            <option value="20"  {{ request('capacity') == '20'  ? 'selected' : '' }}>&ge; 20 orang</option>
                            <option value="30"  {{ request('capacity') == '30'  ? 'selected' : '' }}>&ge; 30 orang</option>
                            <option value="50"  {{ request('capacity') == '50'  ? 'selected' : '' }}>&ge; 50 orang</option>
                            <option value="100" {{ request('capacity') == '100' ? 'selected' : '' }}>&ge; 100 orang</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1">Filter</button>
                        @if(request()->anyFilled(['search','type','capacity']))
                            <a href="{{ route('rooms.index') }}" class="btn btn-light border">Reset</a>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Results --}}
    @if($rooms->isEmpty())
        <div class="text-center py-5">
            <i class="bi bi-building-x" style="font-size:3rem;color:var(--border);"></i>
            <p class="mt-3 text-muted">Tidak ada ruangan ditemukan.</p>
            <a href="{{ route('rooms.index') }}" class="btn btn-outline-primary btn-sm">Reset Filter</a>
        </div>
    @else
        <div class="row g-3">
            @foreach($rooms as $room)
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card room-card h-100">
                    <div class="room-icon-placeholder room-type-{{ $room->type }}">
                        @switch($room->type)
                            @case('classroom')    <i class="bi bi-mortarboard" style="color:#2563EB;"></i> @break
                            @case('lab')          <i class="bi bi-pc-display" style="color:#059669;"></i> @break
                            @case('meeting_room') <i class="bi bi-people" style="color:#D97706;"></i> @break
                            @case('auditorium')   <i class="bi bi-camera-video" style="color:#DB2777;"></i> @break
                        @endswitch
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <span class="badge mb-1" style="background:var(--primary-light);color:var(--primary);">{{ $room->getTypeLabel() }}</span>
                                <h6 class="fw-700 mb-0">{{ $room->name }}</h6>
                                <small class="text-muted">{{ $room->code }}</small>
                            </div>
                            {!! $room->getStatusBadge() !!}
                        </div>

                        <div class="d-flex gap-3 mb-3 text-muted" style="font-size:0.8rem;">
                            <span><i class="bi bi-geo-alt me-1"></i>{{ $room->location }}</span>
                            <span><i class="bi bi-people me-1"></i>{{ $room->capacity }} orang</span>
                        </div>

                        @if($room->facilities)
                        <div class="mb-3">
                            @foreach(array_slice($room->facilities, 0, 3) as $facility)
                                <span class="badge me-1 mb-1" style="background:#f1f5f9;color:#475569;font-weight:500;">{{ $facility }}</span>
                            @endforeach
                            @if(count($room->facilities) > 3)
                                <span class="badge" style="background:#f1f5f9;color:#94a3b8;">+{{ count($room->facilities) - 3 }}</span>
                            @endif
                        </div>
                        @endif
                    </div>
                    <div class="card-footer bg-transparent border-top d-flex gap-2">
                        <a href="{{ route('rooms.show', $room) }}" class="btn btn-light border btn-sm flex-grow-1">
                            <i class="bi bi-eye me-1"></i>Detail
                        </a>
                        @auth
                            <a href="{{ route('bookings.create', ['room_id' => $room->id]) }}" class="btn btn-primary btn-sm flex-grow-1">
                                <i class="bi bi-calendar-plus me-1"></i>Pinjam
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-primary btn-sm flex-grow-1">
                                <i class="bi bi-calendar-plus me-1"></i>Pinjam
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $rooms->links() }}
        </div>
    @endif
</div>
@endsection
