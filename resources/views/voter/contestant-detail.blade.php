@extends('layouts.app')
@section('title', $contestant->name . ' — Indonesia Idol')

@section('content')
<div class="container py-5">

    {{-- FLASH MESSAGES --}}
    @if(session('success'))
    <div class="alert border-0 rounded-3 mb-4" style="background:#d1e7dd;color:#0f5132;">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="alert border-0 rounded-3 mb-4" style="background:#f8d7da;color:#842029;">
        <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}
    </div>
    @endif

    <div class="row g-4">

        <!-- LEFT: Profil + Vote -->
        <div class="col-lg-4">
            <div class="card border-0 rounded-4 shadow-sm overflow-hidden">
                @if($contestant->photo)
                    <img src="{{ asset('storage/' . $contestant->photo) }}" class="card-img-top"
                         style="height:300px;object-fit:cover;" alt="{{ $contestant->name }}">
                @else
                    <div style="height:300px;background:linear-gradient(135deg,var(--blue-pale),#c7d9ff);display:flex;align-items:center;justify-content:center;font-size:6rem;">🎤</div>
                @endif

                <div class="card-body p-4">
                    <h3 style="font-family:'Playfair Display',serif;font-weight:800;color:var(--blue-deep);">
                        {{ $contestant->name }}
                    </h3>
                    <p style="color:#5b6e9a;font-size:0.875rem;margin-bottom:0.75rem;">
                        <i class="bi bi-geo-alt-fill me-1"></i>{{ $contestant->origin }} &nbsp;·&nbsp; {{ $contestant->age }} tahun
                    </p>
                    @if($contestant->instagram)
                    <p style="font-size:0.875rem;margin-bottom:0.75rem;">
                        <i class="bi bi-instagram me-1" style="color:#e1306c;"></i>
                        <span style="color:#5b6e9a;">{{ $contestant->instagram }}</span>
                    </p>
                    @endif
                    <p style="font-size:0.9rem;color:#374151;line-height:1.75;">{{ $contestant->bio }}</p>

                    <hr>

                    <div class="row text-center g-2 mb-3">
                        <div class="col-6">
                            <div style="font-family:'Playfair Display',serif;font-size:1.5rem;font-weight:800;color:var(--blue-primary);">
                                {{ number_format($contestant->vote_count) }}
                            </div>
                            <div style="font-size:0.75rem;color:#5b6e9a;">Total Vote</div>
                        </div>
                        <div class="col-6">
                            <div style="font-family:'Playfair Display',serif;font-size:1.5rem;font-weight:800;color:var(--gold);">
                                {{ number_format($contestant->averageRating(), 1) }}⭐
                            </div>
                            <div style="font-size:0.75rem;color:#5b6e9a;">Rating</div>
                        </div>
                    </div>

                    {{-- INFO TENGGAT --}}
                    @if($votingEnd)
                    <div class="rounded-3 px-3 py-2 mb-3 d-flex align-items-center gap-2"
                         style="background:#fffbe6;border:1px solid #f4c430;">
                        <i class="bi bi-clock-fill" style="color:var(--gold);flex-shrink:0;"></i>
                        <span style="font-size:0.8rem;color:#856404;font-weight:600;">
                            Tenggat: {{ \Carbon\Carbon::parse($votingEnd)->translatedFormat('d M Y, H:i') }} WIB
                        </span>
                    </div>
                    @endif

                    {{-- TOMBOL VOTE --}}
                    @auth
                        @if(auth()->user()->role === 'admin')
                            <div class="rounded-3 text-center py-2 px-3"
                                 style="background:#f0f4ff;color:#5b6e9a;font-size:0.85rem;">
                                <i class="bi bi-eye-fill me-1"></i> Mode lihat saja
                            </div>
                        @elseif(!$votingOpen)
                            {{-- Voting ditutup --}}
                            <button class="btn w-100" disabled
                                style="background:#f8d7da;color:#842029;border:none;border-radius:12px;padding:0.75rem;font-weight:600;">
                                <i class="bi bi-lock-fill me-1"></i> Voting Ditutup
                            </button>
                            @if($votingNote)
                            <p class="text-center mt-2" style="font-size:0.8rem;color:#842029;">
                                {{ $votingNote }}
                            </p>
                            @endif
                        @elseif(auth()->user()->hasVotedToday())
                            <button class="btn w-100" disabled
                                style="background:#d1e7dd;color:#0f5132;border:none;border-radius:12px;padding:0.75rem;font-weight:600;">
                                <i class="bi bi-check-circle-fill me-1"></i> Sudah Vote Hari Ini
                            </button>
                        @else
                            <form action="{{ route('voter.vote') }}" method="POST">
                                @csrf
                                <input type="hidden" name="contestant_id" value="{{ $contestant->id }}">
                                <button type="submit" class="btn w-100 fw-700"
                                    style="background:linear-gradient(135deg,var(--blue-primary),var(--blue-bright));color:white;border:none;border-radius:12px;padding:0.75rem;font-weight:700;">
                                    <i class="bi bi-hand-thumbs-up-fill me-1"></i> Vote {{ $contestant->name }}
                                </button>
                            </form>
                        @endif
                    @else
                        @if(!$votingOpen)
                            <button class="btn w-100" disabled
                                style="background:#f8d7da;color:#842029;border:none;border-radius:12px;padding:0.75rem;font-weight:600;">
                                <i class="bi bi-lock-fill me-1"></i> Voting Ditutup
                            </button>
                            @if($votingNote)
                            <p class="text-center mt-2" style="font-size:0.8rem;color:#842029;">{{ $votingNote }}</p>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="btn w-100 btn-warning fw-700"
                               style="border-radius:12px;padding:0.75rem;font-weight:700;color:var(--blue-deep);">
                                <i class="bi bi-lock-fill me-1"></i> Login untuk Vote
                            </a>
                            <p class="text-center mt-2" style="font-size:0.8rem;color:#5b6e9a;">
                                Belum punya akun? <a href="{{ route('register') }}" style="color:var(--blue-primary);font-weight:600;">Daftar gratis</a>
                            </p>
                        @endif
                    @endauth

                    <a href="{{ route('voter.contestants') }}" class="btn w-100 btn-outline-secondary mt-2"
                       style="border-radius:12px;font-size:0.85rem;">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
                    </a>
                </div>
            </div>
        </div>

        <!-- RIGHT: Ulasan -->
        <div class="col-lg-8">

            {{-- FORM TULIS ULASAN --}}
            @auth
                @if(auth()->user()->role === 'admin')
                    <div class="alert border-0 rounded-3 mb-4" style="background:#fff3cd;color:#856404;">
                        <i class="bi bi-shield-lock-fill me-2"></i>
                        Admin hanya dapat melihat ulasan, tidak dapat memberikan ulasan.
                    </div>
                @elseif(!$hasReviewed)
                    <div class="card border-0 rounded-4 shadow-sm mb-4">
                        <div class="card-body p-4">
                            <h5 style="font-weight:700;color:var(--blue-deep);margin-bottom:1.25rem;">
                                <i class="bi bi-pencil-square me-2" style="color:var(--blue-primary);"></i>Tulis Ulasan
                            </h5>
                            <form action="{{ route('voter.review.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="contestant_id" value="{{ $contestant->id }}">
                                <div class="row g-3 mb-3">
                                    <div class="col-md-6">
                                        <label style="font-weight:600;font-size:0.85rem;color:var(--blue-deep);" class="mb-1">Rating *</label>
                                        <select name="rating" class="form-select rounded-3"
                                                style="border:2px solid #e2eaf8;font-size:0.9rem;" required>
                                            <option value="">Pilih Rating</option>
                                            <option value="5">⭐⭐⭐⭐⭐ Luar Biasa</option>
                                            <option value="4">⭐⭐⭐⭐ Sangat Bagus</option>
                                            <option value="3">⭐⭐⭐ Bagus</option>
                                            <option value="2">⭐⭐ Biasa</option>
                                            <option value="1">⭐ Kurang</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label style="font-weight:600;font-size:0.85rem;color:var(--blue-deep);" class="mb-1">Judul Lagu</label>
                                        <input type="text" name="episode" value="{{ old('episode') }}"
                                               class="form-control rounded-3" style="border:2px solid #e2eaf8;font-size:0.9rem;"
                                               placeholder="Contoh: Pesona Sederhana">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label style="font-weight:600;font-size:0.85rem;color:var(--blue-deep);" class="mb-1">Komentar *</label>
                                    <textarea name="comment" rows="4" class="form-control rounded-3"
                                              style="border:2px solid #e2eaf8;font-size:0.9rem;"
                                              placeholder="Bagikan pendapatmu tentang penampilan {{ $contestant->name }}..."
                                              required>{{ old('comment') }}</textarea>
                                </div>
                                <button type="submit" class="btn px-4"
                                        style="background:linear-gradient(135deg,var(--blue-primary),var(--blue-bright));color:white;border:none;border-radius:10px;padding:0.65rem 1.5rem;font-weight:600;">
                                    <i class="bi bi-send-fill me-1"></i> Kirim Ulasan
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <div class="alert border-0 rounded-3 mb-4" style="background:var(--blue-pale);color:var(--blue-primary);">
                        <i class="bi bi-info-circle-fill me-2"></i> Anda sudah memberikan ulasan untuk kontestan ini.
                    </div>
                @endif
            @else
                <div class="card border-0 rounded-4 shadow-sm mb-4" style="background:linear-gradient(135deg,#f0f4ff,#e8eeff);">
                    <div class="card-body p-4 text-center">
                        <div style="font-size:2.5rem;margin-bottom:0.5rem;">✍️</div>
                        <h6 style="font-weight:700;color:var(--blue-deep);margin-bottom:0.5rem;">Ingin Memberikan Ulasan?</h6>
                        <p style="color:#5b6e9a;font-size:0.875rem;margin-bottom:1rem;">
                            Login terlebih dahulu untuk bisa memberi ulasan dan vote kontestan favoritmu.
                        </p>
                        <div class="d-flex gap-2 justify-content-center">
                            <a href="{{ route('login') }}" class="btn btn-primary rounded-pill px-4" style="font-weight:600;">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Login
                            </a>
                            <a href="{{ route('register') }}" class="btn btn-outline-primary rounded-pill px-4" style="font-weight:600;">
                                Daftar Gratis
                            </a>
                        </div>
                    </div>
                </div>
            @endauth

            {{-- DAFTAR ULASAN --}}
            <h5 style="font-weight:700;color:var(--blue-deep);margin-bottom:1rem;">
                <i class="bi bi-chat-square-text-fill me-2" style="color:var(--blue-primary);"></i>
                Ulasan Pemirsa ({{ $reviews->total() }})
            </h5>

            @forelse($reviews as $review)
            <div class="card border-0 rounded-4 shadow-sm mb-3">
                <div class="card-body p-3">
                    <div class="d-flex align-items-start gap-3">
                        <div style="width:40px;height:40px;border-radius:50%;background:linear-gradient(135deg,var(--blue-primary),var(--blue-light));display:flex;align-items:center;justify-content:center;color:white;font-weight:700;flex-shrink:0;">
                            {{ strtoupper(substr($review->user->name, 0, 1)) }}
                        </div>
                        <div class="flex-grow-1">
                            <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                <span style="font-weight:700;color:var(--blue-deep);font-size:0.9rem;">{{ $review->user->name }}</span>
                                <span style="color:var(--gold);font-size:0.9rem;">{{ str_repeat('⭐', $review->rating) }}</span>
                                @if($review->episode)
                                    <span style="background:var(--blue-pale);color:var(--blue-primary);font-size:0.7rem;font-weight:600;padding:0.15rem 0.6rem;border-radius:20px;">
                                        {{ $review->episode }}
                                    </span>
                                @endif
                            </div>
                            <p style="color:#374151;font-size:0.875rem;margin-bottom:0.25rem;">{{ $review->comment }}</p>
                            <span style="color:#9ba8c0;font-size:0.75rem;">{{ $review->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="text-center py-5" style="color:#5b6e9a;">
                <div style="font-size:3rem;">💬</div>
                <p>Belum ada ulasan untuk kontestan ini. Jadilah yang pertama!</p>
                @guest
                <a href="{{ route('login') }}" class="btn btn-primary rounded-pill px-4" style="font-weight:600;">
                    Login untuk Berikan Ulasan
                </a>
                @endguest
            </div>
            @endforelse

            {{ $reviews->links() }}
        </div>
    </div>
</div>
@endsection
