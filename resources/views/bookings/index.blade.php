@extends('layouts.app')
@section('title', 'Peminjaman Saya')

@section('content')
<div class="container py-4">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-800 mb-1">Peminjaman Saya</h4>
            <p class="text-muted mb-0">Riwayat dan status peminjaman ruangan Anda</p>
        </div>
        <a href="{{ route('bookings.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-2"></i>Ajukan Baru
        </a>
    </div>

    @if($bookings->isEmpty())
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="bi bi-clipboard-x" style="font-size:3.5rem;color:var(--border);"></i>
                <h5 class="mt-3 fw-700">Belum Ada Peminjaman</h5>
                <p class="text-muted">Mulai ajukan peminjaman ruangan sekarang.</p>
                <a href="{{ route('bookings.create') }}" class="btn btn-primary">
                    <i class="bi bi-calendar-plus me-2"></i>Ajukan Peminjaman
                </a>
            </div>
        </div>
    @else
        <div class="row g-3">
            @foreach($bookings as $booking)
            <div class="col-12">
                <div class="card">
                    <div class="card-body p-4">
                        <div class="row align-items-center g-3">
                            <div class="col-md-1 text-center">
                                <div style="width:48px;height:48px;background:var(--primary-light);border-radius:10px;display:flex;align-items:center;justify-content:center;margin:0 auto;">
                                    <i class="bi bi-building" style="color:var(--primary);font-size:1.2rem;"></i>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="fw-700">{{ $booking->room->name }}</div>
                                <small class="text-muted">{{ $booking->room->location }}</small>
                                <div style="font-size:0.78rem;color:var(--primary);font-family:monospace;" class="mt-1">
                                    {{ $booking->booking_code }}
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="fw-600" style="font-size:0.875rem;">{{ $booking->purpose }}</div>
                                <div class="text-muted" style="font-size:0.8rem;">
                                    <i class="bi bi-calendar3 me-1"></i>{{ $booking->booking_date->format('d M Y') }}
                                </div>
                                <div class="text-muted" style="font-size:0.8rem;">
                                    <i class="bi bi-clock me-1"></i>{{ substr($booking->start_time,0,5) }} – {{ substr($booking->end_time,0,5) }}
                                </div>
                            </div>
                            <div class="col-md-2 text-md-center">
                                {!! $booking->getStatusBadge() !!}
                                <div class="text-muted mt-1" style="font-size:0.75rem;">{{ $booking->created_at->diffForHumans() }}</div>
                            </div>
                            <div class="col-md-2 d-flex gap-2 justify-content-md-end">
                                <a href="{{ route('bookings.show', $booking) }}" class="btn btn-light border btn-sm">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @if(in_array($booking->status, ['pending', 'approved']))
                                    <form action="{{ route('bookings.cancel', $booking) }}" method="POST"
                                          onsubmit="return confirm('Batalkan peminjaman ini?')">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">
                                            <i class="bi bi-x-circle"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $bookings->links() }}
        </div>
    @endif
</div>
@endsection
