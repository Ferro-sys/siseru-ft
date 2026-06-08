@extends('layouts.app')
@section('title', 'Daftar Akun')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="text-center mb-4">
                <div style="width:56px;height:56px;background:var(--primary);border-radius:14px;display:inline-flex;align-items:center;justify-content:center;color:#fff;font-size:1.6rem;margin-bottom:1rem;">
                    <i class="bi bi-person-plus"></i>
                </div>
                <h4 class="fw-800">Buat Akun Baru</h4>
                <p class="text-muted">Daftarkan diri untuk meminjam ruangan</p>
            </div>

            <div class="card border-0 shadow-sm" style="border-radius:16px;">
                <div class="card-body p-4">
                    <form action="{{ route('register') }}" method="POST" novalidate>
                        @csrf
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name') }}" placeholder="Nama lengkap Anda" required>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email') }}" placeholder="nama@email.com" required>
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">NIM / NIP</label>
                                <input type="text" name="nim_nip" class="form-control @error('nim_nip') is-invalid @enderror"
                                       value="{{ old('nim_nip') }}" placeholder="Nomor induk">
                                @error('nim_nip') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">No. Telepon</label>
                                <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                                       value="{{ old('phone') }}" placeholder="08xxxxxxxxxx">
                                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label">Jurusan / Departemen</label>
                                <input type="text" name="department" class="form-control @error('department') is-invalid @enderror"
                                       value="{{ old('department') }}" placeholder="Contoh: Teknik Informatika">
                                @error('department') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label">Password <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="password" name="password" id="password"
                                           class="form-control @error('password') is-invalid @enderror"
                                           placeholder="Minimal 8 karakter" required>
                                    <button type="button" class="btn btn-light border"
                                            onclick="togglePwd('password','eye1')" style="border-radius:0 8px 8px 0;">
                                        <i class="bi bi-eye" id="eye1"></i>
                                    </button>
                                </div>
                                @error('password') <div class="text-danger mt-1" style="font-size:0.8rem;">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label">Konfirmasi Password <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="password" name="password_confirmation" id="password_confirmation"
                                           class="form-control" placeholder="Ulangi password" required>
                                    <button type="button" class="btn btn-light border"
                                            onclick="togglePwd('password_confirmation','eye2')" style="border-radius:0 8px 8px 0;">
                                        <i class="bi bi-eye" id="eye2"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="col-12">
                                <button type="submit" class="btn btn-primary w-100 py-2">
                                    <i class="bi bi-person-check me-2"></i>Daftar Sekarang
                                </button>
                            </div>
                        </div>
                    </form>

                    <hr class="my-3">
                    <p class="text-center text-muted mb-0" style="font-size:0.875rem;">
                        Sudah punya akun?
                        <a href="{{ route('login') }}" class="fw-600" style="color:var(--primary);">Masuk di sini</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function togglePwd(id, iconId) {
    const input = document.getElementById(id);
    const icon = document.getElementById(iconId);
    if (input.type === 'password') {
        input.type = 'text'; icon.className = 'bi bi-eye-slash';
    } else {
        input.type = 'password'; icon.className = 'bi bi-eye';
    }
}
</script>
@endpush
