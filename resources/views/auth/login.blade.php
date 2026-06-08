@extends('layouts.app')
@section('title', 'Masuk')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="text-center mb-4">
                <div style="width:56px;height:56px;background:var(--primary);border-radius:14px;display:inline-flex;align-items:center;justify-content:center;color:#fff;font-size:1.6rem;margin-bottom:1rem;">
                    <i class="bi bi-building"></i>
                </div>
                <h4 class="fw-800">Masuk ke Siseru FT</h4>
                <p class="text-muted">Sistem Peminjaman Ruangan &amp; Kelas</p>
            </div>

            <div class="card border-0 shadow-sm" style="border-radius:16px;">
                <div class="card-body p-4">
                    <form action="{{ route('login') }}" method="POST" id="loginForm" novalidate>
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <div class="input-group">
                                <span class="input-group-text border-end-0" style="border-radius:8px 0 0 8px;background:#f8f9fa;">
                                    <i class="bi bi-envelope text-muted"></i>
                                </span>
                                <input type="email" name="email" id="email"
                                       class="form-control border-start-0 @error('email') is-invalid @enderror"
                                       style="border-radius:0 8px 8px 0;"
                                       value="{{ old('email') }}" placeholder="nama@email.com" required autofocus>
                            </div>
                            @error('email')
                                <div class="text-danger mt-1" style="font-size:0.8rem;">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <div class="input-group">
                                <span class="input-group-text border-end-0" style="border-radius:8px 0 0 8px;background:#f8f9fa;">
                                    <i class="bi bi-lock text-muted"></i>
                                </span>
                                <input type="password" name="password" id="password"
                                       class="form-control border-start-0 @error('password') is-invalid @enderror"
                                       style="border-radius:0 8px 8px 0;"
                                       placeholder="Masukkan password" required>
                                <button type="button" class="btn btn-light border border-start-0"
                                        onclick="togglePwd()" style="border-radius:0 8px 8px 0;">
                                    <i class="bi bi-eye" id="eyeIcon"></i>
                                </button>
                            </div>
                            @error('password')
                                <div class="text-danger mt-1" style="font-size:0.8rem;">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4 d-flex justify-content-between align-items-center">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                <label class="form-check-label text-muted" for="remember" style="font-size:0.875rem;">Ingat saya</label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
                        </button>
                    </form>

                    <hr class="my-3">
                    <p class="text-center text-muted mb-0" style="font-size:0.875rem;">
                        Belum punya akun?
                        <a href="{{ route('register') }}" class="fw-600" style="color:var(--primary);">Daftar sekarang</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function togglePwd() {
    const pwd = document.getElementById('password');
    const icon = document.getElementById('eyeIcon');
    if (pwd.type === 'password') {
        pwd.type = 'text';
        icon.className = 'bi bi-eye-slash';
    } else {
        pwd.type = 'password';
        icon.className = 'bi bi-eye';
    }
}
</script>
@endpush
