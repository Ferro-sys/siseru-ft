@extends('layouts.admin')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Ringkasan sistem peminjaman ruangan')

@section('content')

{{-- Stat Cards --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="d-flex align-items-start justify-content-between">
                <div>
                    <div class="text-muted mb-1" style="font-size:0.8rem;">Total Ruangan</div>
                    <div class="fw-800" style="font-size:1.75rem;">{{ $stats['total_rooms'] }}</div>
                    <small class="text-success"><i class="bi bi-check-circle me-1"></i>{{ $stats['available_rooms'] }} tersedia</small>
                </div>
                <div class="stat-icon" style="background:#eff6ff;">
                    <i class="bi bi-building" style="color:#2563EB;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="d-flex align-items-start justify-content-between">
                <div>
                    <div class="text-muted mb-1" style="font-size:0.8rem;">Total Peminjaman</div>
                    <div class="fw-800" style="font-size:1.75rem;">{{ $stats['total_bookings'] }}</div>
                    <small style="color:#F59E0B;"><i class="bi bi-clock me-1"></i>{{ $stats['pending_bookings'] }} pending</small>
                </div>
                <div class="stat-icon" style="background:#fffbeb;">
                    <i class="bi bi-clipboard-check" style="color:#D97706;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="d-flex align-items-start justify-content-between">
                <div>
                    <div class="text-muted mb-1" style="font-size:0.8rem;">Disetujui</div>
                    <div class="fw-800" style="font-size:1.75rem;">{{ $stats['approved_bookings'] }}</div>
                    <small class="text-success"><i class="bi bi-calendar-check me-1"></i>{{ $stats['today_bookings'] }} hari ini</small>
                </div>
                <div class="stat-icon" style="background:#ecfdf5;">
                    <i class="bi bi-check-circle" style="color:#059669;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="d-flex align-items-start justify-content-between">
                <div>
                    <div class="text-muted mb-1" style="font-size:0.8rem;">Total Pengguna</div>
                    <div class="fw-800" style="font-size:1.75rem;">{{ $stats['total_users'] }}</div>
                    <small class="text-muted"><i class="bi bi-person-check me-1"></i>Pengguna terdaftar</small>
                </div>
                <div class="stat-icon" style="background:#fdf2f8;">
                    <i class="bi bi-people" style="color:#DB2777;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Pending alert --}}
@if($stats['pending_bookings'] > 0)
<div class="alert d-flex align-items-center mb-4" style="background:#fffbeb;border:1px solid #fbbf24;border-radius:10px;">
    <i class="bi bi-exclamation-triangle-fill me-3" style="color:#D97706;font-size:1.25rem;"></i>
    <div>
        <strong>{{ $stats['pending_bookings'] }} peminjaman menunggu persetujuan.</strong>
        <span class="text-muted"> Segera tinjau dan proses.</span>
    </div>
    <a href="{{ route('admin.bookings.index') }}?status=pending" class="btn btn-sm ms-auto" style="background:#F59E0B;color:#fff;">Tinjau Sekarang</a>
</div>
@endif

<div class="row g-4">
    {{-- Monthly chart --}}
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-bar-chart-line me-2"></i>Peminjaman Bulanan {{ now()->year }}</span>
            </div>
            <div class="card-body p-4">
                <canvas id="monthlyChart" height="100"></canvas>
            </div>
        </div>
    </div>

    {{-- Top rooms --}}
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><i class="bi bi-trophy me-2"></i>Ruangan Terpopuler</div>
            <div class="card-body p-3">
                @forelse($roomUsage as $i => $usage)
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div style="width:28px;height:28px;border-radius:50%;background:{{ ['#eff6ff','#ecfdf5','#fffbeb','#fdf2f8','#f1f5f9'][$i] }};display:flex;align-items:center;justify-content:center;font-weight:800;font-size:0.75rem;color:{{ ['#2563EB','#059669','#D97706','#DB2777','#475569'][$i] }};">
                        {{ $i + 1 }}
                    </div>
                    <div class="flex-grow-1">
                        <div class="fw-600" style="font-size:0.875rem;">{{ $usage->room->name }}</div>
                        <div class="progress mt-1" style="height:4px;">
                            <div class="progress-bar" style="width:{{ ($usage->count / ($roomUsage->first()->count ?: 1)) * 100 }}%;background:{{ ['#2563EB','#059669','#D97706','#DB2777','#475569'][$i] }};border-radius:2px;"></div>
                        </div>
                    </div>
                    <span class="badge" style="background:#f1f5f9;color:#475569;">{{ $usage->count }}x</span>
                </div>
                @empty
                    <p class="text-muted text-center py-3 mb-0">Belum ada data peminjaman.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Recent bookings --}}
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-clock-history me-2"></i>Peminjaman Terbaru</span>
                <a href="{{ route('admin.bookings.index') }}" class="btn btn-light border btn-sm">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th class="px-4">Kode</th>
                            <th>Pemohon</th>
                            <th>Ruangan</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th class="px-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentBookings as $booking)
                        <tr>
                            <td class="px-4">
                                <code style="font-size:0.8rem;color:var(--primary);">{{ $booking->booking_code }}</code>
                            </td>
                            <td>
                                <div class="fw-600" style="font-size:0.875rem;">{{ $booking->user->name }}</div>
                                <small class="text-muted">{{ $booking->user->department ?? '-' }}</small>
                            </td>
                            <td>
                                <div style="font-size:0.875rem;">{{ $booking->room->name }}</div>
                                <small class="text-muted">{{ $booking->purpose }}</small>
                            </td>
                            <td style="font-size:0.875rem;">
                                {{ $booking->booking_date->format('d M Y') }}<br>
                                <small class="text-muted">{{ substr($booking->start_time,0,5) }} – {{ substr($booking->end_time,0,5) }}</small>
                            </td>
                            <td>{!! $booking->getStatusBadge() !!}</td>
                            <td class="px-4">
                                <a href="{{ route('admin.bookings.show', $booking) }}" class="btn btn-light border btn-sm">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const months = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
const monthlyData = @json($monthlyData);
const counts = months.map((_, i) => monthlyData[i+1] ? monthlyData[i+1].count : 0);

new Chart(document.getElementById('monthlyChart'), {
    type: 'bar',
    data: {
        labels: months,
        datasets: [{
            label: 'Jumlah Peminjaman',
            data: counts,
            backgroundColor: 'rgba(37,99,235,0.15)',
            borderColor: '#2563EB',
            borderWidth: 2,
            borderRadius: 8,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: '#f1f5f9' } },
            x: { grid: { display: false } }
        }
    }
});
</script>
@endpush
