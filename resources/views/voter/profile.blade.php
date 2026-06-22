@extends('layouts.app')
@section('title', 'Profil Saya — Indonesia Idol')

@section('content')
<div class="container py-5">
    <div class="row g-4">

        <!-- KIRI: Info profil -->
        <div class="col-lg-4">
            <div class="card border-0 rounded-4 shadow-sm text-center p-4 mb-4">
                <div style="width:80px;height:80px;border-radius:50%;background:linear-gradient(135deg,var(--blue-primary),var(--blue-light));display:flex;align-items:center;justify-content:center;font-size:2rem;font-weight:800;color:white;margin:0 auto 1rem;">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <h4 style="font-weight:800;color:var(--blue-deep);">{{ $user->name }}</h4>
                <p style="color:#5b6e9a;font-size:0.875rem;">{{ $user->email }}</p>
                @if($user->phone)
                <p style="color:#5b6e9a;font-size:0.875rem;"><i class="bi bi-telephone-fill me-1"></i>{{ $user->phone }}</p>
                @endif
                <hr>
                <div class="row text-center">
                    <div class="col-6">
                        <div style="font-family:'Playfair Display',serif;font-size:1.75rem;font-weight:800;color:var(--blue-primary);">{{ $myVotes->count() }}</div>
                        <div style="font-size:0.75rem;color:#5b6e9a;">Total Vote</div>
                    </div>
                    <div class="col-6">
                        <div style="font-family:'Playfair Display',serif;font-size:1.75rem;font-weight:800;color:var(--gold);">{{ $myReviews->count() }}</div>
                        <div style="font-size:0.75rem;color:#5b6e9a;">Ulasan</div>
                    </div>
                </div>
                <div class="mt-3 p-2 rounded-3" style="background:var(--blue-pale);">
                    <span style="font-size:0.8rem;color:var(--blue-primary);font-weight:600;">
                        <i class="bi bi-calendar3 me-1"></i>Bergabung {{ $user->created_at->format('d M Y') }}
                    </span>
                </div>
            </div>

            <!-- FORM EDIT PROFIL -->
            <div class="card border-0 rounded-4 shadow-sm p-4 mb-4">
                <h5 style="font-weight:700;color:var(--blue-deep);margin-bottom:1.25rem;">
                    <i class="bi bi-pencil-square me-2" style="color:var(--blue-primary);"></i>Edit Profil
                </h5>

                @if(session('success'))
                <div class="alert alert-success rounded-3 py-2" style="font-size:0.85rem;">
                    <i class="bi bi-check-circle-fill me-1"></i>{{ session('success') }}
                </div>
                @endif

                <form action="{{ route('voter.profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label style="font-weight:600;font-size:0.85rem;color:var(--blue-deep);" class="mb-1">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}"
                               class="form-control rounded-3 @error('name') is-invalid @enderror"
                               style="border:2px solid #e2eaf8;font-size:0.9rem;">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label style="font-weight:600;font-size:0.85rem;color:var(--blue-deep);" class="mb-1">Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}"
                               class="form-control rounded-3 @error('email') is-invalid @enderror"
                               style="border:2px solid #e2eaf8;font-size:0.9rem;">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label style="font-weight:600;font-size:0.85rem;color:var(--blue-deep);" class="mb-1">Nomor HP</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                               class="form-control rounded-3"
                               style="border:2px solid #e2eaf8;font-size:0.9rem;"
                               placeholder="08xxxxxxxxxx">
                    </div>

                    <button type="submit" class="btn w-100"
                        style="background:linear-gradient(135deg,var(--blue-primary),var(--blue-bright));color:white;border:none;border-radius:10px;padding:0.65rem;font-weight:700;">
                        <i class="bi bi-save me-1"></i> Simpan Perubahan
                    </button>
                </form>
            </div>

            <!-- FORM GANTI / BUAT PASSWORD -->
            <div class="card border-0 rounded-4 shadow-sm p-4">
                <h5 style="font-weight:700;color:var(--blue-deep);margin-bottom:1.25rem;">
                    <i class="bi bi-lock-fill me-2" style="color:var(--blue-primary);"></i>
                    {{ is_null(auth()->user()->password) ? 'Buat Password' : 'Ganti Password' }}
                </h5>

                @if(session('success_password'))
                <div class="alert alert-success rounded-3 py-2" style="font-size:0.85rem;">
                    <i class="bi bi-check-circle-fill me-1"></i>{{ session('success_password') }}
                </div>
                @endif

                @if(session('error_password'))
                <div class="alert alert-danger rounded-3 py-2" style="font-size:0.85rem;">
                    <i class="bi bi-exclamation-circle-fill me-1"></i>{{ session('error_password') }}
                </div>
                @endif

                <form action="{{ route('voter.profile.password') }}" method="POST">
                    @csrf
                    @method('PUT')

                    @if(!is_null(auth()->user()->password))
                    <div class="mb-3">
                        <label style="font-weight:600;font-size:0.85rem;color:var(--blue-deep);" class="mb-1">Password Lama</label>
                        <input type="password" name="current_password"
                               class="form-control rounded-3 @error('current_password') is-invalid @enderror"
                               style="border:2px solid #e2eaf8;font-size:0.9rem;"
                               placeholder="Masukkan password lama">
                        @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    @else
                    <div class="alert rounded-3 py-2 mb-3" style="background:var(--blue-pale);border:none;font-size:0.85rem;color:var(--blue-primary);">
                        <i class="bi bi-google me-1"></i> Akun kamu terhubung via Google. Buat password agar bisa login manual juga.
                    </div>
                    @endif

                    <div class="mb-3">
                        <label style="font-weight:600;font-size:0.85rem;color:var(--blue-deep);" class="mb-1">
                            {{ is_null(auth()->user()->password) ? 'Buat Password Baru' : 'Password Baru' }}
                        </label>
                        <input type="password" name="password"
                               class="form-control rounded-3 @error('password') is-invalid @enderror"
                               style="border:2px solid #e2eaf8;font-size:0.9rem;"
                               placeholder="Minimal 6 karakter">
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label style="font-weight:600;font-size:0.85rem;color:var(--blue-deep);" class="mb-1">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation"
                               class="form-control rounded-3"
                               style="border:2px solid #e2eaf8;font-size:0.9rem;"
                               placeholder="Ulangi password">
                    </div>

                    <button type="submit" class="btn w-100"
                        style="background:linear-gradient(135deg,#dc3545,#c82333);color:white;border:none;border-radius:10px;padding:0.65rem;font-weight:700;">
                        <i class="bi bi-shield-lock me-1"></i>
                        {{ is_null(auth()->user()->password) ? 'Buat Password' : 'Ganti Password' }}
                    </button>
                </form>
            </div>
        </div>

        <!-- KANAN: Riwayat vote & ulasan -->
        <div class="col-lg-8">
            <!-- Riwayat Vote -->
            <div class="card border-0 rounded-4 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h5 style="font-weight:700;color:var(--blue-deep);margin-bottom:1.25rem;">
                        <i class="bi bi-hand-thumbs-up-fill me-2" style="color:var(--blue-primary);"></i>Riwayat Voting
                    </h5>
                    @forelse($myVotes as $vote)
                    <div class="d-flex align-items-center gap-3 py-2 border-bottom" style="border-color:var(--gray-200)!important;">
                        <div style="font-size:1.5rem;">🎤</div>
                        <div class="flex-grow-1">
                            <div style="font-weight:600;color:var(--blue-deep);font-size:0.9rem;">{{ $vote->contestant->name }}</div>
                            <div style="font-size:0.75rem;color:#5b6e9a;">{{ $vote->vote_date->format('d M Y') }}</div>
                        </div>
                        <span style="background:var(--blue-pale);color:var(--blue-primary);font-size:0.75rem;font-weight:600;padding:0.25rem 0.75rem;border-radius:20px;">
                            ✓ Vote Terkirim
                        </span>
                    </div>
                    @empty
                    <p style="color:#5b6e9a;text-align:center;padding:2rem 0;">Belum ada riwayat voting.</p>
                    @endforelse
                </div>
            </div>

            <!-- Ulasan Saya -->
            <div class="card border-0 rounded-4 shadow-sm">
                <div class="card-body p-4">
                    <h5 style="font-weight:700;color:var(--blue-deep);margin-bottom:1.25rem;">
                        <i class="bi bi-chat-square-text-fill me-2" style="color:var(--blue-primary);"></i>Ulasan Saya
                    </h5>
                    @forelse($myReviews as $review)
                    <div class="p-3 rounded-3 mb-3" style="background:var(--gray-100);">
                        <div class="d-flex justify-content-between align-items-start mb-1">
                            <div>
                                <span style="font-weight:700;color:var(--blue-deep);font-size:0.9rem;">{{ $review->contestant->name }}</span>
                                <span style="margin-left:0.5rem;color:var(--gold);font-size:0.85rem;">{{ str_repeat('⭐', $review->rating) }}</span>
                            </div>
                            <span style="font-size:0.75rem;padding:0.2rem 0.6rem;border-radius:20px;
                                @if($review->status === 'approved') background:#d1e7dd;color:#0f5132;
                                @elseif($review->status === 'rejected') background:#f8d7da;color:#842029;
                                @else background:#fff3cd;color:#856404; @endif">
                                {{ ucfirst($review->status) }}
                            </span>
                        </div>
                        <p style="font-size:0.875rem;color:#374151;margin-bottom:0.25rem;">{{ $review->comment }}</p>
                        <span style="font-size:0.75rem;color:#9ba8c0;">{{ $review->created_at->diffForHumans() }}</span>
                    </div>
                    @empty
                    <p style="color:#5b6e9a;text-align:center;padding:2rem 0;">Belum ada ulasan yang dikirim.</p>
                    @endforelse
                </div>
            </div>
        </div>

    </div>
</div>
@endsection