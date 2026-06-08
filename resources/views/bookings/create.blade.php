@extends('layouts.app')
@section('title', 'Ajukan Peminjaman')

@section('content')
<div class="container py-4">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('bookings.index') }}">Peminjaman Saya</a></li>
            <li class="breadcrumb-item active">Ajukan Baru</li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-calendar-plus me-2"></i>Form Peminjaman Ruangan</h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('bookings.store') }}" method="POST" id="bookingForm" novalidate>
                        @csrf

                        {{-- Room selection --}}
                        <div class="mb-4">
                            <label class="form-label">Pilih Ruangan <span class="text-danger">*</span></label>
                            <select name="room_id" id="roomSelect"
                                    class="form-select @error('room_id') is-invalid @enderror" required>
                                <option value="">— Pilih Ruangan —</option>
                                @foreach($rooms as $room)
                                    <option value="{{ $room->id }}"
                                            data-capacity="{{ $room->capacity }}"
                                            {{ (old('room_id', $selectedRoom?->id) == $room->id) ? 'selected' : '' }}>
                                        {{ $room->name }} ({{ $room->code }}) - Kap. {{ $room->capacity }} orang - {{ $room->location }}
                                    </option>
                                @endforeach
                            </select>
                            @error('room_id') <div class="invalid-feedback">{{ $message }}</div> @enderror

                            {{-- Room info preview --}}
                            <div id="roomPreview" class="mt-2 p-2" style="background:#f8fafc;border-radius:8px;display:none;">
                                <small><i class="bi bi-info-circle me-1 text-primary"></i>
                                    Kapasitas: <strong id="prevCapacity"></strong> orang
                                </small>
                            </div>
                        </div>

                        {{-- Purpose --}}
                        <div class="mb-3">
                            <label class="form-label">Tujuan / Keperluan <span class="text-danger">*</span></label>
                            <input type="text" name="purpose"
                                   class="form-control @error('purpose') is-invalid @enderror"
                                   value="{{ old('purpose') }}"
                                   placeholder="Contoh: Kuliah Pengganti, Rapat Organisasi, Seminar..."
                                   required maxlength="255">
                            @error('purpose') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        {{-- Description --}}
                        <div class="mb-3">
                            <label class="form-label">Deskripsi Kegiatan</label>
                            <textarea name="description" class="form-control" rows="3"
                                      placeholder="Uraian singkat kegiatan (opsional)..."
                                      maxlength="1000">{{ old('description') }}</textarea>
                        </div>

                        {{-- Date & Time --}}
                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                                <input type="date" name="booking_date" id="bookingDate"
                                       class="form-control @error('booking_date') is-invalid @enderror"
                                       value="{{ old('booking_date', today()->format('Y-m-d')) }}"
                                       min="{{ today()->format('Y-m-d') }}" required>
                                @error('booking_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Jam Mulai <span class="text-danger">*</span></label>
                                <input type="time" name="start_time" id="startTime"
                                       class="form-control @error('start_time') is-invalid @enderror"
                                       value="{{ old('start_time', '08:00') }}" required>
                                @error('start_time') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Jam Selesai <span class="text-danger">*</span></label>
                                <input type="time" name="end_time" id="endTime"
                                       class="form-control @error('end_time') is-invalid @enderror"
                                       value="{{ old('end_time', '10:00') }}" required>
                                @error('end_time') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        {{-- Attendees --}}
                        <div class="mb-4">
                            <label class="form-label">Jumlah Peserta <span class="text-danger">*</span></label>
                            <input type="number" name="attendees"
                                   class="form-control @error('attendees') is-invalid @enderror"
                                   value="{{ old('attendees', 1) }}" min="1" required
                                   style="max-width:160px;"
                                   placeholder="Jumlah orang">
                            <div class="form-text" id="attendeesHint">Maksimal sesuai kapasitas ruangan.</div>
                            @error('attendees') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        {{-- Availability check --}}
                        <div id="availCheck" class="mb-4 p-3" style="background:var(--primary-light);border-radius:10px;display:none;">
                            <div class="d-flex justify-content-between align-items-center">
                                <span style="font-size:0.875rem;font-weight:600;">
                                    <i class="bi bi-calendar-check me-1"></i>Ketersediaan Ruangan
                                </span>
                                <button type="button" onclick="checkAvail()" class="btn btn-primary btn-sm">Cek Sekarang</button>
                            </div>
                            <div id="availResult" class="mt-2"></div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="bi bi-send me-2"></i>Ajukan Peminjaman
                            </button>
                            <a href="{{ route('bookings.index') }}" class="btn btn-light border">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Tips sidebar --}}
        <div class="col-lg-4">
            <div class="card mb-3" style="background:#ecfdf5;border-color:#6ee7b7;">
                <div class="card-body p-4">
                    <h6 class="fw-700 mb-3" style="color:#065f46;"><i class="bi bi-lightbulb me-2"></i>Panduan Peminjaman</h6>
                    <ul class="mb-0" style="color:#047857;font-size:0.875rem;padding-left:1.2rem;">
                        <li class="mb-2">Peminjaman harus diajukan minimal 1 hari sebelumnya</li>
                        <li class="mb-2">Pastikan jumlah peserta tidak melebihi kapasitas ruangan</li>
                        <li class="mb-2">Peminjaman akan dikonfirmasi oleh admin</li>
                        <li class="mb-2">Anda dapat membatalkan peminjaman sebelum disetujui</li>
                    </ul>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><i class="bi bi-clock-history me-2"></i>Jam Operasional</div>
                <div class="card-body p-3" style="font-size:0.875rem;">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Senin – Jumat</span>
                        <span class="fw-600">07:00 – 21:00</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Sabtu</span>
                        <span class="fw-600">08:00 – 17:00</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Minggu</span>
                        <span class="fw-600">Tutup</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const roomSelect = document.getElementById('roomSelect');
const bookingDate = document.getElementById('bookingDate');
const startTime = document.getElementById('startTime');
const endTime = document.getElementById('endTime');

roomSelect.addEventListener('change', function() {
    const opt = this.options[this.selectedIndex];
    const cap = opt.dataset.capacity;
    if (cap) {
        document.getElementById('prevCapacity').textContent = cap;
        document.getElementById('roomPreview').style.display = 'block';
        document.getElementById('attendeesHint').textContent = `Maksimal ${cap} orang.`;
        document.querySelector('[name=attendees]').max = cap;
        document.getElementById('availCheck').style.display = 'block';
    } else {
        document.getElementById('roomPreview').style.display = 'none';
        document.getElementById('availCheck').style.display = 'none';
    }
    document.getElementById('availResult').innerHTML = '';
});

// Trigger on load if room pre-selected
if (roomSelect.value) roomSelect.dispatchEvent(new Event('change'));

function checkAvail() {
    const roomId = roomSelect.value;
    const date = bookingDate.value;
    const start = startTime.value;
    const end = endTime.value;
    const el = document.getElementById('availResult');

    if (!roomId || !date || !start || !end) {
        el.innerHTML = '<div class="alert alert-warning py-2 mb-0">Lengkapi data ruangan, tanggal, dan waktu.</div>';
        return;
    }

    el.innerHTML = '<small class="text-muted">Mengecek ketersediaan...</small>';

    fetch('{{ route("rooms.check-availability") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
        body: JSON.stringify({ room_id: roomId, date, start_time: start, end_time: end })
    })
    .then(r => r.json())
    .then(data => {
        el.innerHTML = data.available
            ? `<div class="alert alert-success py-2 mb-0"><i class="bi bi-check-circle-fill me-1"></i>${data.message}</div>`
            : `<div class="alert alert-danger py-2 mb-0"><i class="bi bi-x-circle-fill me-1"></i>${data.message}</div>`;
    });
}

// Auto check on time change
[bookingDate, startTime, endTime].forEach(el => {
    el.addEventListener('change', () => {
        if (roomSelect.value) checkAvail();
    });
});
</script>
@endpush
