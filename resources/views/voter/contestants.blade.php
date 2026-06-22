@extends('layouts.app')
@section('title', 'Kontestan — Indonesia Idol')

@section('styles')
<style>
    .contestant-card {
        background: white;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(30,86,176,0.08);
        transition: transform 0.25s, box-shadow 0.25s;
        height: 100%;
        cursor: pointer;
    }
    .contestant-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 15px 35px rgba(30,86,176,0.18);
    }
    .vote-progress {
        height: 8px; border-radius: 20px; background: #e9ecef;
    }
    .vote-progress-bar {
        background: linear-gradient(90deg, var(--blue-primary), var(--blue-light));
        border-radius: 20px; height: 100%; transition: width 0.6s ease;
    }
    .rank-badge {
        position: absolute; top: 12px; left: 12px;
        background: linear-gradient(135deg, var(--gold), #e5a800);
        color: var(--blue-deep); font-weight: 800; font-size: 0.75rem;
        padding: 0.3rem 0.7rem; border-radius: 20px;
        box-shadow: 0 3px 10px rgba(244,196,48,0.5);
    }
</style>
@endsection

@section('content')
<div class="container py-5">

    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
        <div>
            <h2 style="font-family:'Playfair Display',serif;font-weight:800;font-size:2rem;color:var(--blue-deep);margin-bottom:0.25rem;">
                🎤 Kontestan Indonesia Idol
            </h2>
            <p style="color:#5b6e9a;margin:0;">{{ $contestants->count() }} kontestan aktif · klik untuk lihat profil, vote & ulasan</p>
        </div>
        <a href="{{ route('voter.results') }}" class="btn btn-outline-primary rounded-pill px-4"
           style="font-weight:600;font-size:0.875rem;">
            <i class="bi bi-bar-chart-fill me-1"></i> Hasil Voting
        </a>
    </div>

    @guest
    <div class="alert border-0 rounded-3 mb-4 d-flex align-items-center gap-3"
         style="background:#fffbe6;border-left:4px solid var(--gold) !important;">
        <i class="bi bi-info-circle-fill" style="color:var(--gold);font-size:1.25rem;flex-shrink:0;"></i>
        <span style="color:#856404;font-size:0.9rem;">
            <a href="{{ route('login') }}" style="color:var(--blue-primary);font-weight:700;">Login</a>
            atau <a href="{{ route('register') }}" style="color:var(--blue-primary);font-weight:700;">daftar</a>
            untuk bisa voting dan memberi ulasan.
        </span>
    </div>
    @endguest

    <div class="row g-4">
        @php $maxVotes = $contestants->max('vote_count') ?: 1; $rank = 1; @endphp

        @foreach($contestants as $contestant)
        <div class="col-md-6 col-lg-4">
            <a href="{{ route('voter.contestant.detail', $contestant) }}" style="text-decoration:none;">
                <div class="contestant-card">
                    <div class="position-relative">
                        @if($contestant->photo)
                            <img src="{{ asset('storage/' . $contestant->photo) }}"
                                 alt="{{ $contestant->name }}"
                                 style="width:100%;height:220px;object-fit:cover;">
                        @else
                            <div style="height:220px;background:linear-gradient(135deg,var(--blue-pale),#c7d9ff);display:flex;align-items:center;justify-content:center;font-size:5rem;">🎤</div>
                        @endif
                        <span class="rank-badge">#{{ $rank++ }}</span>
                    </div>

                    <div class="p-4">
                        <h5 style="font-weight:800;color:var(--blue-deep);margin-bottom:0.2rem;">{{ $contestant->name }}</h5>
                        <p style="color:#5b6e9a;font-size:0.8rem;margin-bottom:0.6rem;">
                            <i class="bi bi-geo-alt-fill me-1"></i>{{ $contestant->origin }} · {{ $contestant->age }} thn
                        </p>
                        <p style="font-size:0.85rem;color:#374151;line-height:1.6;margin-bottom:0.75rem;">
                            {{ Str::limit($contestant->bio, 90) }}
                        </p>

                        <div class="row text-center mb-2 g-0">
                            <div class="col-6">
                                <div style="font-weight:800;font-size:1.1rem;color:var(--blue-primary);">{{ number_format($contestant->vote_count) }}</div>
                                <div style="font-size:0.7rem;color:#5b6e9a;">Vote</div>
                            </div>
                            <div class="col-6">
                                <div style="font-weight:800;font-size:1.1rem;color:var(--gold);">{{ number_format($contestant->averageRating(), 1) }}⭐</div>
                                <div style="font-size:0.7rem;color:#5b6e9a;">Rating ({{ $contestant->approved_reviews_count }})</div>
                            </div>
                        </div>

                        <div class="vote-progress mb-3">
                            <div class="vote-progress-bar"
                                 style="width:{{ $maxVotes > 0 ? ($contestant->vote_count / $maxVotes * 100) : 0 }}%"></div>
                        </div>

                        <div class="btn w-100"
                             style="background:linear-gradient(135deg,var(--blue-primary),var(--blue-bright));color:white;border:none;border-radius:10px;padding:0.6rem;font-weight:700;font-size:0.875rem;">
                            <i class="bi bi-person-lines-fill me-1"></i> Lihat Detail
                        </div>
                    </div>
                </div>
            </a>
        </div>
        @endforeach
    </div>
</div>
@endsection
