@extends('layouts.app')
@section('title', 'Buat Password — Indonesia Idol')

@section('content')
<div class="min-vh-100 d-flex align-items-center justify-content-center" style="background:linear-gradient(135deg,var(--blue-deep) 0%,var(--blue-mid) 100%);">
    <div class="card border-0 rounded-4 shadow-lg p-4" style="width:100%;max-width:420px;">

        <div class="text-center mb-4">
            <div style="font-size:2.5rem;">🔐</div>
            <h4 style="font-weight:800;color:var(--blue-deep);">Buat Password</h4>
            <p style="color:#5b6e9a;font-size:0.875rem;">
                Halo <strong>{{ Auth::user()->name }}</strong>! Buat password untuk akunmu agar bisa login manual juga.
            </p>
        </div>

        @if(session('info'))
        <div class="alert alert-info rounded-3 py-2 mb-3" style="font-size:0.85rem;">
            <i class="bi bi-info-circle-fill me-1"></i>{{ session('info') }}
        </div>
        @endif

        @if($errors->any())
        <div class="alert alert-danger rounded-3 py-2 mb-3" style="font-size:0.85rem;">
            <i class="bi bi-exclamation-circle-fill me-1"></i>{{ $errors->first() }}
        </div>
        @endif

        <form action="{{ route('voter.set.password.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label style="font-weight:600;font-size:0.85rem;color:var(--blue-deep);" class="mb-1">Password Baru</label>
                <input type="password" name="password"
                       class="form-control rounded-3 @error('password') is-invalid @enderror"
                       style="border:2px solid #e2eaf8;font-size:0.9rem;"
                       placeholder="Minimal 6 karakter"
                       autofocus>
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-4">
                <label style="font-weight:600;font-size:0.85rem;color:var(--blue-deep);" class="mb-1">Konfirmasi Password</label>
                <input type="password" name="password_confirmation"
                       class="form-control rounded-3"
                       style="border:2px solid #e2eaf8;font-size:0.9rem;"
                       placeholder="Ulangi password">
            </div>

            <button type="submit" class="btn w-100"
                style="background:linear-gradient(135deg,var(--blue-primary),var(--blue-bright));color:white;border:none;border-radius:10px;padding:0.75rem;font-weight:700;font-size:1rem;">
                <i class="bi bi-shield-check me-1"></i> Buat Password & Masuk
            </button>
        </form>

        <div class="text-center mt-3">
            <a href="{{ route('voter.contestants') }}" style="font-size:0.8rem;color:#5b6e9a;">
                Lewati, buat nanti
            </a>
        </div>
    </div>
</div>
@endsection