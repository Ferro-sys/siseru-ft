@extends('layouts.admin')
@section('title', 'Edit Ruangan')
@section('page-title', 'Edit Ruangan')
@section('page-subtitle', 'Perbarui data ruangan yang sudah ada')

@section('content')
<div class="card border-0 shadow-sm" style="border-radius:12px;">
    <div class="card-body p-4">
        <form action="{{ route('admin.rooms.update', $room) }}" method="POST">
            @csrf @method('PUT')
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label">Nama Ruangan <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $room->name) }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Kode Ruangan <span class="text-danger">*</span></label>
                    <input type="text" name="code" class="form-control @error('code') is-invalid @enderror" value="{{ old('code', $room->code) }}" required>
                    @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                
                <div class="col-md-4">
                    <label class="form-label">Tipe Ruangan <span class="text-danger">*</span></label>
                    <select name="type" class="form-select @error('type') is-invalid @enderror" required>
                        <option value="classroom" {{ old('type', $room->type) == 'classroom' ? 'selected' : '' }}>Kelas</option>
                        <option value="meeting_room" {{ old('type', $room->type) == 'meeting_room' ? 'selected' : '' }}>Ruang Rapat</option>
                        <option value="lab" {{ old('type', $room->type) == 'lab' ? 'selected' : '' }}>Laboratorium</option>
                        <option value="auditorium" {{ old('type', $room->type) == 'auditorium' ? 'selected' : '' }}>Auditorium</option>
                    </select>
                    @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Kapasitas (Orang) <span class="text-danger">*</span></label>
                    <input type="number" name="capacity" class="form-control @error('capacity') is-invalid @enderror" value="{{ old('capacity', $room->capacity) }}" required min="1">
                    @error('capacity')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Status <span class="text-danger">*</span></label>
                    <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                        <option value="available" {{ old('status', $room->status) == 'available' ? 'selected' : '' }}>Tersedia</option>
                        <option value="maintenance" {{ old('status', $room->status) == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                        <option value="inactive" {{ old('status', $room->status) == 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>
                    @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                
                <div class="col-12">
                    <label class="form-label">Lokasi <span class="text-danger">*</span></label>
                    <input type="text" name="location" class="form-control @error('location') is-invalid @enderror" value="{{ old('location', $room->location) }}" required>
                    @error('location')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                
                <div class="col-12">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="3">{{ old('description', $room->description) }}</textarea>
                    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                
                <div class="col-12">
                    <label class="form-label mb-2">Fasilitas</label>
                    <div class="d-flex flex-wrap gap-3">
                        @php $facs = ['Proyektor', 'AC', 'Papan Tulis', 'WiFi', 'Sound System', 'TV Conference', 'PC/Komputer']; 
                             $roomFacs = $room->facilities ?? [];
                        @endphp
                        @foreach($facs as $fac)
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="facilities[]" value="{{ $fac }}" id="fac_{{ $loop->index }}" {{ in_array($fac, old('facilities', $roomFacs)) ? 'checked' : '' }}>
                            <label class="form-check-label" for="fac_{{ $loop->index }}">{{ $fac }}</label>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            
            <hr class="my-4">
            
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4 fw-600"><i class="bi bi-save me-2"></i>Perbarui Ruangan</button>
                <a href="{{ route('admin.rooms.index') }}" class="btn btn-light border fw-600">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection