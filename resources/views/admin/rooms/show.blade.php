@extends('layouts.admin')
@section('title', 'Detail Ruangan')
@section('page-title', 'Detail Ruangan')
@section('page-subtitle', $room->name)

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.rooms.index') }}" class="btn btn-light border btn-sm">
        <i class="bi bi-arrow-left me-2"></i>Kembali
    </a>
    <a href="{{ route('admin.rooms.edit', $room) }}" class="btn btn-warning btn-sm ms-2">
        <i class="bi bi-pencil me-2"></i>Edit Ruangan
    </a>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4 text-center">
                <div style="width:80px;height:80px;background:var(--primary-light);border-radius:20px;display:inline-flex;align-items:center;justify-content:center;margin-bottom:1rem;">
                    <i class="bi bi-building" style="font-size:2.5rem;color:var(--primary);"></i>
                </div>
                <h5 class="fw-800 mb-1">{{ $room->name }}</h5>
                <p class="text-muted mb-3 font-monospace">{{ $room->code }}</p>
                <div class="mb-3">{!! $room->getStatusBadge() !!}</div>
                
                <hr>
                
                <div class="text-start mt-3" style="font-size: 0.9rem;">
                    <div class="mb-3">
                        <small class="text-muted d-block text-uppercase" style="letter-spacing: 0.5px;">Tipe Ruangan</small>
                        <span class="fw-600">{{ $room->getTypeLabel() }}</span>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block text-uppercase" style="letter-spacing: 0.5px;">Kapasitas</small>
                        <span class="fw-600">{{ $room->capacity }} Orang</span>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block text-uppercase" style="letter-spacing: 0.5px;">Lokasi</small>
                        <span class="fw-600">{{ $room->location }}</span>
                    </div>
                    <div class="mb-2">
                        <small class="text-muted d-block text-uppercase mb-1" style="letter-spacing: 0.5px;">Fasilitas</small>
                        @if($room->facilities)
                            @foreach($room->facilities as $fac)
                                <span class="badge bg-light text-dark border me-1 mb-1">{{ $fac }}</span>
                            @endforeach
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-700"><i class="bi bi-clock-history me-2"></i>Riwayat Peminjaman</h6>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4">Tanggal</th>
                            <th>Pemohon</th>
                            <th>Waktu</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bookings as $booking)
                        <tr>
                            <td class="px-4">
                                <a href="{{ route('admin.bookings.show', $booking) }}" class="fw-600 text-primary text-decoration-none">{{ $booking->booking_date->format('d M Y') }}</a>
                            </td>
                            <td>
                                <div class="fw-600">{{ $booking->user->name }}</div>
                                <small class="text-muted">{{ $booking->purpose }}</small>
                            </td>
                            <td><span class="text-muted"><i class="bi bi-clock me-1"></i>{{ substr($booking->start_time,0,5) }} - {{ substr($booking->end_time,0,5) }}</span></td>
                            <td>{!! $booking->getStatusBadge() !!}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">
                                <i class="bi bi-calendar-x d-block mb-2 fs-2"></i>
                                Belum ada riwayat peminjaman untuk ruangan ini.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($bookings->hasPages())
            <div class="card-footer bg-white border-top p-3">
                {{ $bookings->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection