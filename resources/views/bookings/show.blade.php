@extends('layouts.app')
@section('title', 'Detail Peminjaman')

@section('content')
<div class="container py-4">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            @if(Auth::user()->isAdmin())
                <li class="breadcrumb-item"><a href="{{ route('admin.bookings.index') }}">Peminjaman (Admin)</a></li>
            @else
                <li class="breadcrumb-item"><a href="{{ route('bookings.index') }}">Peminjaman Saya</a></li>
            @endif
            <li class="breadcrumb-item active">{{ $booking->booking_code }}</li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <span class="fw-700">Detail Peminjaman</span>
                        <span class="ms-2 font-monospace" style="color:var(--primary);font-size:0.875rem;">{{ $booking->booking_code }}</span>
                    </div>
                    {!! $booking->getStatusBadge() !!}
                </div>
                <div class="card-body p-4">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <h6 class="text-muted mb-3 text-uppercase" style="font-size:0.75rem;letter-spacing:1px;">Informasi Ruangan</h6>
                            <div class="p-3" style="background:#f8fafc;border-radius:10px;">
                                <div class="fw-700">{{ $booking->room->name }}</div>
                                <div class="text-muted" style="font-size:0.875rem;">{{ $booking->room->code }}</div>
                                <div class="text-muted mt-1" style="font-size:0.875rem;">
                                    <i class="bi bi-geo-alt me-1"></i>{{ $booking->room->location }}
                                </div>
                                <div class="text-muted" style="font-size:0.875rem;">
                                    <i class="bi bi-people me-1"></i>Kapasitas {{ $booking->room->capacity }} orang
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted mb-3 text-uppercase" style="font-size:0.75rem;letter-spacing:1px;">Waktu Peminjaman</h6>
                            <div class="p-3" style="background:#f8fafc;border-radius:10px;">
                                <div class="fw-700">{{ $booking->booking_date->format('l, d F Y') }}</div>
                                <div class="text-muted mt-1" style="font-size:0.875rem;">
                                    <i class="bi bi-clock me-1"></i>
                                    {{ substr($booking->start_time,0,5) }} – {{ substr($booking->end_time,0,5) }}
                                    ({{ number_format($booking->getDurationInHours(), 1) }} jam)
                                </div>
                                <div class="text-muted" style="font-size:0.875rem;">
                                    <i class="bi bi-people me-1"></i>{{ $booking->attendees }} peserta
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <h6 class="text-muted mb-3 text-uppercase" style="font-size:0.75rem;letter-spacing:1px;">Detail Kegiatan</h6>
                        <div class="p-3" style="background:#f8fafc;border-radius:10px;">
                            <div class="fw-700 mb-1">{{ $booking->purpose }}</div>
                            @if($booking->description)
                                <p class="text-muted mb-0" style="font-size:0.875rem;">{{ $booking->description }}</p>
                            @else
                                <p class="text-muted mb-0" style="font-size:0.875rem;font-style:italic;">Tidak ada deskripsi.</p>
                            @endif
                        </div>
                    </div>

                    @if($booking->admin_notes)
                    <div class="mt-4">
                        <h6 class="text-muted mb-3 text-uppercase" style="font-size:0.75rem;letter-spacing:1px;">Catatan Admin</h6>
                        <div class="p-3 {{ $booking->status === 'rejected' ? 'border-danger' : 'border-success' }}"
                             style="background:#f8fafc;border-radius:10px;border-left:3px solid;">
                            <p class="mb-0" style="font-size:0.875rem;">{{ $booking->admin_notes }}</p>
                        </div>
                    </div>
                    @endif
                </div>

                @if(!Auth::user()->isAdmin() && in_array($booking->status, ['pending', 'approved']))
                <div class="card-footer bg-transparent border-top">
                    <form action="{{ route('bookings.cancel', $booking) }}" method="POST"
                          onsubmit="return confirm('Yakin ingin membatalkan peminjaman ini?')">
                        @csrf @method('PATCH')
                        <button type="submit" class="btn btn-outline-danger btn-sm">
                            <i class="bi bi-x-circle me-1"></i>Batalkan Peminjaman
                        </button>
                    </form>
                </div>
                @endif
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-3">
                <div class="card-header">Informasi Pemohon</div>
                <div class="card-body p-3">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div style="width:44px;height:44px;background:var(--primary);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:800;">
                            {{ substr($booking->user->name, 0, 1) }}
                        </div>
                        <div>
                            <div class="fw-700">{{ $booking->user->name }}</div>
                            <small class="text-muted">{{ $booking->user->email }}</small>
                        </div>
                    </div>
                    @if($booking->user->nim_nip)
                        <div class="text-muted" style="font-size:0.875rem;"><i class="bi bi-card-text me-2"></i>{{ $booking->user->nim_nip }}</div>
                    @endif
                    @if($booking->user->department)
                        <div class="text-muted" style="font-size:0.875rem;"><i class="bi bi-building me-2"></i>{{ $booking->user->department }}</div>
                    @endif
                    @if($booking->user->phone)
                        <div class="text-muted" style="font-size:0.875rem;"><i class="bi bi-telephone me-2"></i>{{ $booking->user->phone }}</div>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-header">Riwayat Status</div>
                <div class="card-body p-3">
                    <div class="d-flex gap-2 mb-2">
                        <i class="bi bi-circle-fill" style="color:var(--secondary);font-size:0.6rem;margin-top:4px;"></i>
                        <div>
                            <div style="font-size:0.8rem;font-weight:600;">Diajukan</div>
                            <div style="font-size:0.75rem;color:var(--text-muted);">{{ $booking->created_at->format('d M Y, H:i') }}</div>
                        </div>
                    </div>
                    @if(in_array($booking->status, ['approved','rejected']))
                    <div class="d-flex gap-2">
                        <i class="bi bi-circle-fill" style="color:{{ $booking->status === 'approved' ? 'var(--secondary)' : 'var(--danger)' }};font-size:0.6rem;margin-top:4px;"></i>
                        <div>
                            <div style="font-size:0.8rem;font-weight:600;">{{ $booking->status === 'approved' ? 'Disetujui' : 'Ditolak' }}</div>
                            <div style="font-size:0.75rem;color:var(--text-muted);">{{ $booking->updated_at->format('d M Y, H:i') }}</div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
