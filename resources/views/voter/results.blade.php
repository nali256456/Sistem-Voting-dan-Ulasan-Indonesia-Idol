@extends('layouts.app')
@section('title', 'Hasil Voting — Indonesia Idol')

@section('content')
<div class="container py-5">
    <div class="text-center mb-5">
        <h2 class="section-title" style="font-family:'Playfair Display',serif;font-weight:800;font-size:2.2rem;color:var(--blue-deep);">
            📊 Hasil Voting Indonesia Idol
        </h2>
        <p style="color:#5b6e9a;">Total <strong>{{ number_format($totalVotes) }}</strong> suara telah masuk</p>
    </div>

    @php $rank = 1; $maxVotes = $contestants->max('vote_count') ?: 1; @endphp
    @foreach($contestants as $contestant)
    <div class="card border-0 rounded-4 mb-3 shadow-sm" style="overflow:hidden;">
        <div class="card-body p-3 p-md-4">
            <div class="row align-items-center g-3">
                <div class="col-auto">
                    @if($rank === 1)
                        <div style="width:52px;height:52px;background:linear-gradient(135deg,#f4c430,#e5a800);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.4rem;font-weight:800;color:var(--blue-deep);box-shadow:0 4px 12px rgba(244,196,48,0.4);">🥇</div>
                    @elseif($rank === 2)
                        <div style="width:52px;height:52px;background:linear-gradient(135deg,#b0b0b0,#808080);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.4rem;font-weight:800;color:white;">🥈</div>
                    @elseif($rank === 3)
                        <div style="width:52px;height:52px;background:linear-gradient(135deg,#cd7f32,#a0522d);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.4rem;font-weight:800;color:white;">🥉</div>
                    @else
                        <div style="width:52px;height:52px;background:var(--gray-200);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.1rem;font-weight:800;color:#5b6e9a;">#{{ $rank }}</div>
                    @endif
                </div>
                <div class="col-auto">
                    @if($contestant->photo)
                        <img src="{{ asset('storage/' . $contestant->photo) }}" style="width:55px;height:55px;border-radius:50%;object-fit:cover;border:3px solid var(--blue-pale);">
                    @else
                        <div style="width:55px;height:55px;border-radius:50%;background:linear-gradient(135deg,var(--blue-pale),#c7d9ff);display:flex;align-items:center;justify-content:center;font-size:1.5rem;">🎤</div>
                    @endif
                </div>
                <div class="col">
                    <h5 style="font-weight:700;color:var(--blue-deep);margin-bottom:0.15rem;">{{ $contestant->name }}</h5>
                    <p style="color:#5b6e9a;font-size:0.8rem;margin:0;"><i class="bi bi-geo-alt-fill me-1"></i>{{ $contestant->origin }}</p>
                </div>
                <div class="col-md-5">
                    <div class="d-flex justify-content-between mb-1">
                        <span style="font-size:0.8rem;color:#5b6e9a;">
                            {{ $totalVotes > 0 ? number_format(($contestant->vote_count / $totalVotes) * 100, 1) : 0 }}% suara
                        </span>
                        <span style="font-weight:700;color:var(--blue-primary);">
                            {{ number_format($contestant->vote_count) }} vote
                        </span>
                    </div>
                    <div style="height:10px;border-radius:20px;background:var(--gray-200);overflow:hidden;">
                        <div style="height:100%;width:{{ $maxVotes > 0 ? ($contestant->vote_count/$maxVotes*100) : 0 }}%;background:linear-gradient(90deg,var(--blue-primary),var(--blue-light));border-radius:20px;transition:width 0.8s;"></div>
                    </div>
                </div>
                <div class="col-auto">
                    <a href="{{ route('voter.contestant.detail', $contestant) }}"
                       class="btn btn-sm rounded-3 px-3" style="background:var(--blue-pale);color:var(--blue-primary);font-weight:600;font-size:0.8rem;">
                       Detail
                    </a>
                </div>
            </div>
        </div>
    </div>
    @php $rank++; @endphp
    @endforeach
</div>
@endsection
