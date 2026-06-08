@extends('layouts.admin')
@section('title', 'Manajemen Peminjaman')
@section('page-title', 'Manajemen Peminjaman')
@section('page-subtitle', 'Tinjau dan kelola pengajuan peminjaman ruangan')

@section('content')
{{-- Filter --}}
<div class="card mb-4">
    <div class="card-body p-3">
        <form action="{{ route('admin.bookings.index') }}" method="GET">
            <div class="row g-2">
                <div class="col-md-5">
                    <input type="text" name="search" class="form-control" placeholder="Cari kode booking, nama pemohon, atau ruangan..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="pending"   {{ request('status') == 'pending' ? 'selected' : '' }}>Menunggu (Pending)</option>
                        <option value="approved"  {{ request('status') == 'approved' ? 'selected' : '' }}>Disetujui</option>
                        <option value="rejected"  {{ request('status') == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="date" name="date" class="form-control" value="{{ request('date') }}">
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">Filter</button>
                    @if(request()->anyFilled(['search','status','date']))
                        <a href="{{ route('admin.bookings.index') }}" class="btn btn-light border">Reset</a>
                    @endif
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Tabel Data --}}
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th class="px-4">Kode</th>
                    <th>Pemohon</th>
                    <th>Ruangan</th>
                    <th>Waktu Peminjaman</th>
                    <th>Status</th>
                    <th class="px-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $booking)
                <tr>
                    <td class="px-4">
                        <span class="fw-700 text-primary font-monospace">{{ $booking->booking_code }}</span><br>
                        <small class="text-muted">{{ $booking->created_at->format('d M Y, H:i') }}</small>
                    </td>
                    <td>
                        <div class="fw-600">{{ $booking->user->name }}</div>
                        <small class="text-muted">{{ $booking->user->department ?? '-' }}</small>
                    </td>
                    <td>
                        <div class="fw-600">{{ $booking->room->name }}</div>
                        <small class="text-muted">{{ $booking->purpose }}</small>
                    </td>
                    <td>
                        <div style="font-size:0.875rem;">
                            <i class="bi bi-calendar3 me-1"></i>{{ $booking->booking_date->format('d M Y') }}<br>
                            <span class="text-muted"><i class="bi bi-clock me-1"></i>{{ substr($booking->start_time,0,5) }} – {{ substr($booking->end_time,0,5) }}</span>
                        </div>
                    </td>
                    <td>{!! $booking->getStatusBadge() !!}</td>
                    <td class="px-4 text-center">
                        <div class="d-flex gap-1 justify-content-center">
                            {{-- Jika status pending, tampilkan tombol aksi cepat Approve/Reject --}}
                            @if($booking->status === 'pending')
                                <form action="{{ route('admin.bookings.approve', $booking) }}" method="POST" onsubmit="return confirm('Setujui peminjaman ini?')">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn btn-success btn-sm" title="Setujui">
                                        <i class="bi bi-check-lg"></i>
                                    </button>
                                </form>
                                <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $booking->id }}" title="Tolak">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            @endif
                            
                            {{-- Modalnya numpang di bawah tombol --}}
                            @if($booking->status === 'pending')
                            <div class="modal fade" id="rejectModal{{ $booking->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content text-start">
                                        <form action="{{ route('admin.bookings.reject', $booking) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <div class="modal-header">
                                                <h5 class="modal-title">Tolak Peminjaman</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p>Anda menolak peminjaman <strong>{{ $booking->booking_code }}</strong> untuk ruang <strong>{{ $booking->room->name }}</strong>.</p>
                                                <div class="mb-3">
                                                    <label class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                                                    <textarea name="admin_notes" class="form-control" rows="3" required placeholder="Contoh: Ruangan akan digunakan untuk ujian..."></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-danger">Tolak Peminjaman</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5 text-muted">
                        <i class="bi bi-inbox d-block mb-2" style="font-size:2rem;"></i>
                        Belum ada data peminjaman ruangan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($bookings->hasPages())
    <div class="p-3 border-top">
        {{ $bookings->links() }}
    </div>
    @endif
</div>
@endsection