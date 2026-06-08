@extends('layouts.admin')
@section('title', 'Manajemen Ruangan')
@section('page-title', 'Manajemen Ruangan')
@section('page-subtitle', 'Kelola data ruangan dan kelas')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div></div>
    <a href="{{ route('admin.rooms.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-2"></i>Tambah Ruangan
    </a>
</div>

{{-- Filter --}}
<div class="card mb-4">
    <div class="card-body p-3">
        <form action="{{ route('admin.rooms.index') }}" method="GET">
            <div class="row g-2">
                <div class="col-md-5">
                    <input type="text" name="search" class="form-control" placeholder="Cari nama atau kode..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <select name="type" class="form-select">
                        <option value="">Semua Tipe</option>
                        <option value="classroom"    {{ request('type')=='classroom'    ?'selected':'' }}>Kelas</option>
                        <option value="meeting_room" {{ request('type')=='meeting_room' ?'selected':'' }}>Ruang Rapat</option>
                        <option value="lab"          {{ request('type')=='lab'          ?'selected':'' }}>Laboratorium</option>
                        <option value="auditorium"   {{ request('type')=='auditorium'   ?'selected':'' }}>Auditorium</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="available"   {{ request('status')=='available'   ?'selected':'' }}>Tersedia</option>
                        <option value="maintenance" {{ request('status')=='maintenance' ?'selected':'' }}>Maintenance</option>
                        <option value="inactive"    {{ request('status')=='inactive'    ?'selected':'' }}>Tidak Aktif</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">Filter</button>
                    @if(request()->anyFilled(['search','type','status']))
                        <a href="{{ route('admin.rooms.index') }}" class="btn btn-light border">Reset</a>
                    @endif
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th class="px-4">#</th>
                    <th>Ruangan</th>
                    <th>Tipe</th>
                    <th>Kapasitas</th>
                    <th>Lokasi</th>
                    <th>Status</th>
                    <th>Peminjaman</th>
                    <th class="px-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rooms as $room)
                <tr>
                    <td class="px-4 text-muted">{{ $loop->iteration }}</td>
                    <td>
                        <div class="fw-700">{{ $room->name }}</div>
                        <small class="text-muted font-monospace">{{ $room->code }}</small>
                    </td>
                    <td><span class="badge" style="background:#f1f5f9;color:#475569;">{{ $room->getTypeLabel() }}</span></td>
                    <td><i class="bi bi-people text-muted me-1"></i>{{ $room->capacity }}</td>
                    <td style="font-size:0.875rem;">{{ $room->location }}</td>
                    <td>{!! $room->getStatusBadge() !!}</td>
                    <td><span class="badge bg-primary">{{ $room->bookings_count }}</span></td>
                    <td class="px-4">
                        <div class="d-flex gap-1">
                            <a href="{{ route('admin.rooms.show', $room) }}" class="btn btn-light border btn-sm" title="Detail">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('admin.rooms.edit', $room) }}" class="btn btn-warning btn-sm" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.rooms.destroy', $room) }}" method="POST"
                                  onsubmit="return confirm('Hapus ruangan {{ $room->name }}? Tindakan ini tidak dapat dibatalkan.')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-5 text-muted">
                        <i class="bi bi-building-x d-block mb-2" style="font-size:2rem;"></i>
                        Tidak ada ruangan ditemukan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($rooms->hasPages())
    <div class="p-3 border-top">
        {{ $rooms->links() }}
    </div>
    @endif
</div>
@endsection
