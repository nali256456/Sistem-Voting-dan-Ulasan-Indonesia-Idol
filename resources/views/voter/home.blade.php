@extends('layouts.app')

@section('title', 'Beranda — Indonesia Idol Voting')

@section('styles')
<style>
    .hero-section {
        background: linear-gradient(135deg, var(--blue-deep) 0%, var(--blue-mid) 60%, #1a4080 100%);
        padding: 4rem 0 3rem;
        position: relative; overflow: hidden;
    }
    .hero-section::before {
        content: '🎤'; font-size: 18rem; opacity: 0.04;
        position: absolute; right: -3rem; top: -3rem; line-height: 1;
    }
    .hero-title {
        font-family: 'Playfair Display', serif;
        font-weight: 800;
        font-size: 2.8rem;
        color:  #1a4080;
        text-shadow: 0 2px 10px rgba(0,0,0,0.4);
        line-height: 1.15;
    }
    .hero-title span { color: var(--gold); }

    .hero-desc {
        color: rgba(58, 52, 52, 0.99);
        font-size: 1rem;
        max-width: 520px;
    }

    .hero-stat {
        border: 1px solid rgba(255,255,255,0.15);
        border-radius: 12px;
        padding: 0.75rem 1.25rem;
        color: white;
        display: inline-block;
    }

    .hero-stat-num {
        font-family: 'Playfair Display', serif;
        font-size: 1.5rem;
        font-weight: 800;
        color: var(--gold);
    }

    .hero-stat-label {
        font-size: 0.75rem;
        color: rgba(0, 0, 0, 0.7);
    }

    /* TOP LEADERBOARD */
    .top-section {
        background: linear-gradient(135deg, #faf7ee 0%, #fff8e1 100%);
        padding: 3rem 0;
        border-bottom: 2px solid #f4c430;
    }

    .top-card {
        background: white;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(244,196,48,0.15);
        transition: transform 0.25s, box-shadow 0.25s;
        height: 100%;
        border: 2px solid transparent;
    }

    .top-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(244,196,48,0.25);
        border-color: var(--gold);
    }

    .top-card.rank-1 { border-color: #f4c430; }
    .top-card.rank-2 { border-color: #c0c0c0; }
    .top-card.rank-3 { border-color: #cd7f32; }

    .top-photo {
        width: 100%;
        height: 180px;
        object-fit: cover;
    }

    .top-photo-placeholder {
        width: 100%;
        height: 180px;
        background: linear-gradient(135deg, var(--blue-pale) 0%, #c7d9ff 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 4rem;
    }

    .rank-badge-top {
        position: absolute;
        top: 10px;
        left: 10px;
        font-weight: 800;
        font-size: 0.75rem;
        padding: 0.3rem 0.7rem;
        border-radius: 20px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.2);
    }

    .rank-1 .rank-badge-top { background: linear-gradient(135deg, #f4c430, #e5a800); color: #1a2040; }
    .rank-2 .rank-badge-top { background: linear-gradient(135deg, #c0c0c0, #909090); color: white; }
    .rank-3 .rank-badge-top { background: linear-gradient(135deg, #cd7f32, #a05a20); color: white; }

    /* CONTESTANT CARDS */
    .contestant-card {
        background: white;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(30,86,176,0.08);
        transition: transform 0.25s, box-shadow 0.25s;
        height: 100%;
    }

    .contestant-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 15px 35px rgba(30,86,176,0.15);
    }

    .contestant-photo {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }

    .contestant-photo-placeholder {
        width: 100%;
        height: 200px;
        background: linear-gradient(135deg, var(--blue-pale) 0%, #c7d9ff 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 5rem;
    }

    .rank-badge {
        position: absolute;
        top: 12px;
        left: 12px;
        background: linear-gradient(135deg, var(--gold), #e5a800);
        color: var(--blue-deep);
        font-weight: 800;
        font-size: 0.75rem;
        padding: 0.3rem 0.7rem;
        border-radius: 20px;
        box-shadow: 0 3px 10px rgba(244,196,48,0.5);
    }

    .vote-progress {
        height: 8px;
        border-radius: 20px;
        background: var(--gray-200);
    }

    .vote-progress-bar {
        background: linear-gradient(90deg, var(--blue-primary), var(--blue-light));
        border-radius: 20px;
        height: 100%;
        transition: width 0.6s ease;
    }

    /* CTA Banner */
    .cta-banner {
        background: linear-gradient(135deg, var(--blue-deep) 0%, #2979d8 100%);
        border-radius: 18px;
        padding: 2rem 2.5rem;
        color: white;
        margin-bottom: 2rem;
    }
</style>
@endsection

@section('content')

<!-- HERO -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <div class="mb-3">
                    <span style="background:var(--gold);color:var(--blue-deep);font-size:0.75rem;font-weight:700;padding:0.35rem 0.85rem;border-radius:20px;letter-spacing:1px;">
                        ⭐ SEASON 2024
                    </span>
                </div>

                <h1 class="hero-title">
                    Vote Idola<br>Favoritmu di <span>Indonesia Idol</span>
                </h1>

                <p class="hero-desc mt-3 mb-4">
                    Berikan suaramu untuk mendukung kontestan pilihanmu. Satu suara per hari, setiap suara berarti!
                </p>

                <div class="d-flex gap-3 flex-wrap mb-4">
                    <div class="hero-stat">
                        <div class="hero-stat-num">{{ $totalVotes }}</div>
                        <div class="hero-stat-label">Total Vote Hari Ini</div>
                    </div>

                    <div class="hero-stat">
                        <div class="hero-stat-num">{{ number_format($totalVotesAll) }}</div>
                        <div class="hero-stat-label">Total Vote Keseluruhan</div>
                    </div>

                    <div class="hero-stat">
                        <div class="hero-stat-num">{{ $contestants->count() }}</div>
                        <div class="hero-stat-label">Kontestan Aktif</div>
                    </div>
                </div>

                @guest
                <div class="d-flex gap-2 flex-wrap">
                    <a href="{{ route('voter.contestants') }}" class="btn btn-warning fw-700 rounded-pill px-4"
                       style="font-weight:700;color:var(--blue-deep);">
                        <i class="bi bi-people-fill me-1"></i> Lihat Semua Kontestan
                    </a>
                    <a href="{{ route('voter.results') }}" class="btn btn-outline-light rounded-pill px-4"
                       style="font-weight:600;">
                        <i class="bi bi-bar-chart-fill me-1"></i> Hasil Voting
                    </a>
                </div>
                @endguest
            </div>
        </div>
    </div>
</section>

<!-- TOP 5 LEADERBOARD -->
<section class="top-section">
    <div class="container">
        <div class="text-center mb-4">
            <span style="background:linear-gradient(135deg,#f4c430,#e5a800);color:#1a2040;font-size:0.75rem;font-weight:700;padding:0.35rem 0.85rem;border-radius:20px;letter-spacing:1px;">
                🏆 LEADERBOARD
            </span>
            <h2 class="mt-3" style="font-family:'Playfair Display',serif;font-weight:800;color:var(--blue-deep);font-size:2rem;">
                Top 5 Kontestan Terpopuler
            </h2>
            <p style="color:#5b6e9a;font-size:0.9rem;">Peringkat terkini berdasarkan total suara yang masuk</p>
        </div>

        @php $maxTop = $topContestants->max('vote_count') ?: 1; $topRank = 1; @endphp

        <div class="row g-3 justify-content-center">
            @foreach($topContestants as $top)
            <div class="col-6 col-md-4 col-lg-2-4" style="max-width:220px;">
                <div class="top-card rank-{{ $topRank }}">
                    <div class="position-relative">
                        @if($top->photo)
                            <img src="{{ asset('storage/' . $top->photo) }}" class="top-photo" alt="{{ $top->name }}">
                        @else
                            <div class="top-photo-placeholder">🎤</div>
                        @endif
                        <span class="rank-badge-top">
                            @if($topRank === 1) 🥇 #1
                            @elseif($topRank === 2) 🥈 #2
                            @elseif($topRank === 3) 🥉 #3
                            @else #{{ $topRank }}
                            @endif
                        </span>
                    </div>
                    <div class="p-3 text-center">
                        <h6 style="font-weight:700;color:var(--blue-deep);margin-bottom:0.25rem;font-size:0.9rem;">
                            {{ $top->name }}
                        </h6>
                        <p style="color:#5b6e9a;font-size:0.75rem;margin-bottom:0.5rem;">{{ $top->origin }}</p>

                        <div class="vote-progress mb-1">
                            <div class="vote-progress-bar"
                                 style="width:{{ $maxTop > 0 ? ($top->vote_count / $maxTop * 100) : 0 }}%">
                            </div>
                        </div>

                        <p style="font-weight:800;color:var(--blue-primary);font-size:0.85rem;margin-bottom:0.75rem;">
                            {{ number_format($top->vote_count) }} Vote
                        </p>

                        <a href="{{ route('voter.contestant.detail', $top) }}"
                           class="btn btn-sm w-100"
                           style="background:linear-gradient(135deg,#1e56b0,#2979d8);color:white;border:none;border-radius:8px;font-weight:600;font-size:0.78rem;">
                            <i class="bi bi-person-lines-fill me-1"></i> Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
            @php $topRank++; @endphp
            @endforeach
        </div>

        <div class="text-center mt-4">
            <a href="{{ route('voter.results') }}" class="btn btn-outline-warning rounded-pill px-4 fw-600"
               style="font-weight:600;color:var(--blue-deep);border-color:var(--gold);">
                <i class="bi bi-bar-chart-fill me-1"></i> Lihat Semua Hasil Voting
            </a>
        </div>
    </div>
</section>

<!-- CTA LOGIN (hanya tampil jika belum login) -->
@guest
<section class="py-4" style="background:#f0f4ff;">
    <div class="container">
        <div class="cta-banner d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div>
                <h4 style="font-family:'Playfair Display',serif;font-weight:800;margin-bottom:0.25rem;">
                    🎤 Dukung Idola Favoritmu!
                </h4>
                <p style="opacity:0.85;margin:0;font-size:0.9rem;">
                    Login atau daftar untuk bisa voting dan memberikan ulasan kontestan.
                </p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('login') }}" class="btn btn-warning fw-700 rounded-pill px-4"
                   style="font-weight:700;color:var(--blue-deep);">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Login
                </a>
                <a href="{{ route('register') }}" class="btn btn-outline-light rounded-pill px-4"
                   style="font-weight:600;">
                    Daftar Gratis
                </a>
            </div>
        </div>
    </div>
</section>
@endguest


@endsection
