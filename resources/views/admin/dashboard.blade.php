@extends('layouts.admin')
@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard')

@section('content')
<!-- STATS GRID -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="stat-card stat-card-blue">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-number">{{ number_format($stats['total_votes']) }}</div>
                    <div class="stat-label">Total Vote</div>
                </div>
                <i class="bi bi-hand-thumbs-up-fill stat-icon"></i>
            </div>
            <div style="font-size:0.75rem;margin-top:0.5rem;opacity:0.8;">
                +{{ $stats['votes_today'] }} hari ini
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card stat-card-navy">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-number">{{ $stats['total_voters'] }}</div>
                    <div class="stat-label">Total Pemirsa</div>
                </div>
                <i class="bi bi-people-fill stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card stat-card-gold">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-number">{{ $stats['total_contestants'] }}</div>
                    <div class="stat-label">Kontestan Aktif</div>
                </div>
                <i class="bi bi-person-badge-fill stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card stat-card-teal">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-number">{{ $stats['pending_reviews'] }}</div>
                    <div class="stat-label">Ulasan Pending</div>
                </div>
                <i class="bi bi-chat-square-text-fill stat-icon"></i>
            </div>
            @if($stats['pending_reviews'] > 0)
            <div style="font-size:0.75rem;margin-top:0.5rem;opacity:0.9;">
                <a href="{{ route('admin.reviews') }}" style="color:white;">Tinjau sekarang →</a>
            </div>
            @endif
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- TOP CONTESTANTS -->
    <div class="col-lg-7">
        <div class="card card-admin">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-trophy-fill me-2" style="color:var(--gold);"></i>Peringkat Kontestan</span>
                <a href="{{ route('admin.contestants') }}" style="font-size:0.8rem;color:var(--blue-primary);font-weight:600;text-decoration:none;">Kelola →</a>
            </div>
            <div class="card-body p-0">
                <table class="table table-idol mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama</th>
                            <th>Asal</th>
                            <th class="text-end">Vote</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $rank = 1; @endphp
                        @foreach($topContestants as $c)
                        <tr>
                            <td>
                                @if($rank === 1) 🥇
                                @elseif($rank === 2) 🥈
                                @elseif($rank === 3) 🥉
                                @else <span style="color:#5b6e9a;">#{{ $rank }}</span>
                                @endif
                            </td>
                            <td style="font-weight:600;">{{ $c->name }}</td>
                            <td style="color:#5b6e9a;font-size:0.85rem;">{{ Str::limit($c->origin, 20) }}</td>
                            <td class="text-end">
                                <span style="font-weight:700;color:var(--blue-primary);">{{ number_format($c->vote_count) }}</span>
                            </td>
                        </tr>
                        @php $rank++; @endphp
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- RECENT VOTES -->
    <div class="col-lg-5">
        <div class="card card-admin">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-clock-history me-2" style="color:var(--blue-primary);"></i>Vote Terbaru</span>
                <a href="{{ route('admin.votes') }}" style="font-size:0.8rem;color:var(--blue-primary);font-weight:600;text-decoration:none;">Lihat semua →</a>
            </div>
            <div class="card-body p-3">
                @foreach($recentVotes as $vote)
                <div class="d-flex align-items-center gap-2 py-2" style="border-bottom:1px solid var(--gray-200);">
                    <div style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,var(--blue-primary),var(--blue-light));display:flex;align-items:center;justify-content:center;color:white;font-size:0.75rem;font-weight:700;flex-shrink:0;">
                        {{ strtoupper(substr($vote->user->name, 0, 1)) }}
                    </div>
                    <div class="flex-grow-1" style="min-width:0;">
                        <div style="font-size:0.8rem;font-weight:600;color:var(--blue-deep);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                            {{ Str::limit($vote->user->name, 14) }}
                        </div>
                        <div style="font-size:0.72rem;color:#5b6e9a;">→ {{ Str::limit($vote->contestant->name, 14) }}</div>
                    </div>
                    <span style="font-size:0.7rem;color:#9ba8c0;flex-shrink:0;">
                        {{ $vote->created_at ? $vote->created_at->diffForHumans() : $vote->vote_date->format('d M Y') }}
                    </span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

@endsection