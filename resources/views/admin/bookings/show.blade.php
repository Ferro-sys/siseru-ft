@extends('layouts.admin')
@section('title', 'Detail Peminjaman')
@section('page-title', 'Detail Peminjaman')
@section('page-subtitle', 'Kode: ' . $booking->booking_code)

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.bookings.index') }}" class="btn btn-light border btn-sm">
        <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-700"><i class="bi bi-info-circle me-2"></i>Informasi Peminjaman</h6>
                {!! $booking->getStatusBadge() !!}
            </div>
            <div class="card-body p-4">
                <div class="row mb-4">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <small class="text-muted d-block text-uppercase mb-1" style="letter-spacing:1px;font-size:0.75rem;">Kegiatan / Tujuan</small>
                        <div class="fw-700 fs-5">{{ $booking->purpose }}</div>
                        <div class="text-muted mt-1">{{ $booking->description ?? 'Tidak ada deskripsi tambahan.' }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded text-center">
                            <i class="bi bi-calendar-check text-primary fs-3 d-block mb-2"></i>
                            <span class="fw-700 d-block">{{ $booking->booking_date->format('l, d F Y') }}</span>
                            <span class="text-muted">{{ substr($booking->start_time,0,5) }} - {{ substr($booking->end_time,0,5) }}</span>
                        </div>
                    </div>
                </div>
                
                <div class="row border-top pt-4">
                    <div class="col-md-6">
                        <h6 class="fw-700 mb-3"><i class="bi bi-person me-2"></i>Pemohon</h6>
                        <div class="d-flex align-items-center gap-3">
                            <div style="width:48px;height:48px;background:var(--primary);color:#fff;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;">
                                {{ substr($booking->user->name, 0, 1) }}
                            </div>
                            <div>
                                <div class="fw-700">{{ $booking->user->name }}</div>
                                <div class="text-muted" style="font-size:0.875rem;">{{ $booking->user->email }}</div>
                                <div class="text-muted" style="font-size:0.875rem;">{{ $booking->user->department ?? '-' }} • {{ $booking->user->nim_nip ?? '-' }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mt-4 mt-md-0">
                        <h6 class="fw-700 mb-3"><i class="bi bi-building me-2"></i>Ruangan</h6>
                        <div class="d-flex align-items-center gap-3">
                            <div style="width:48px;height:48px;background:var(--primary-light);color:var(--primary);border-radius:12px;display:flex;align-items:center;justify-content:center;">
                                <i class="bi bi-door-open fs-4"></i>
                            </div>
                            <div>
                                <a href="{{ route('admin.rooms.show', $booking->room) }}" class="fw-700 text-decoration-none">{{ $booking->room->name }}</a>
                                <div class="text-muted" style="font-size:0.875rem;">{{ $booking->room->location }}</div>
                                <div class="text-muted" style="font-size:0.875rem;">Kapasitas: {{ $booking->room->capacity }} Orang (Peserta: {{ $booking->attendees }})</div>
                            </div>
                        </div>
                    </div>
                </div>
                
                @if($booking->admin_notes)
                <div class="mt-4 p-3 rounded" style="background-color: {{ $booking->status === 'rejected' ? '#fef2f2' : '#f0fdf4' }}; border-left: 4px solid {{ $booking->status === 'rejected' ? '#ef4444' : '#22c55e' }};">
                    <h6 class="fw-700 text-dark mb-1">Catatan Admin:</h6>
                    <p class="mb-0 text-dark" style="font-size:0.875rem;">{{ $booking->admin_notes }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        @if($booking->status === 'pending')
        <div class="card border-0 shadow-sm mb-4 border-warning" style="border-width: 2px !important;">
            <div class="card-header bg-white border-bottom py-3">
                <h6 class="mb-0 fw-700 text-warning"><i class="bi bi-exclamation-triangle me-2"></i>Tindakan Admin</h6>
            </div>
            <div class="card-body p-4">
                <p class="text-muted" style="font-size:0.875rem;">Peminjaman ini menunggu persetujuan Anda. Pastikan tidak ada bentrok jadwal dengan kegiatan lain.</p>
                
                <form action="{{ route('admin.bookings.approve', $booking) }}" method="POST" class="mb-3">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn btn-success w-100 py-2 fw-600" onclick="return confirm('Setujui peminjaman ini?')">
                        <i class="bi bi-check-circle me-2"></i>Setujui Peminjaman
                    </button>
                </form>
                
                <button type="button" class="btn btn-outline-danger w-100 py-2 fw-600" data-bs-toggle="modal" data-bs-target="#rejectModal">
                    <i class="bi bi-x-circle me-2"></i>Tolak Peminjaman
                </button>
            </div>
        </div>
        
        {{-- Reject Modal --}}
        <div class="modal fade" id="rejectModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content border-0 shadow">
                    <form action="{{ route('admin.bookings.reject', $booking) }}" method="POST">
                        @csrf @method('PATCH')
                        <div class="modal-header border-bottom-0 pt-4 px-4">
                            <h5 class="modal-title fw-800">Tolak Peminjaman</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body px-4 py-3">
                            <div class="mb-3">
                                <label class="form-label fw-600">Alasan Penolakan <span class="text-danger">*</span></label>
                                <textarea name="admin_notes" class="form-control" rows="4" placeholder="Berikan alasan mengapa peminjaman ditolak (misal: jadwal bentrok, ruangan sedang direnovasi)..." required></textarea>
                                <small class="text-muted mt-2 d-block">Catatan ini akan dilihat oleh pemohon di dashboard mereka.</small>
                            </div>
                        </div>
                        <div class="modal-footer border-top-0 pb-4 px-4">
                            <button type="button" class="btn btn-light border px-4" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-danger px-4">Tolak Peminjaman</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @endif
        
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom py-3">
                <h6 class="mb-0 fw-700"><i class="bi bi-clock me-2"></i>Waktu Pengajuan</h6>
            </div>
            <div class="card-body p-4 text-center">
                <h3 class="fw-800 text-dark mb-0">{{ $booking->created_at->format('H:i') }}</h3>
                <p class="text-muted mb-0">{{ $booking->created_at->format('d M Y') }}</p>
                <hr class="my-3">
                <small class="text-muted d-block">Diajukan: {{ $booking->created_at->diffForHumans() }}</small>
                <small class="text-muted d-block mt-1">Kode: <span class="font-monospace fw-bold">{{ $booking->booking_code }}</span></small>
            </div>
        </div>
    </div>
</div>
@endsection