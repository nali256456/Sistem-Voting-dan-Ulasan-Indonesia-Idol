@extends('layouts.admin')
@section('title', 'Data Voting')
@section('page-title', 'Data Semua Voting')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <p style="color:#5b6e9a;margin:0;">Total {{ $votes->total() }} data voting</p>
    <form action="{{ route('admin.votes.reset') }}" method="POST"
          onsubmit="return confirm('PERINGATAN: Semua data voting akan dihapus permanen! Lanjutkan?')">
        @csrf
        <button type="submit" class="btn btn-danger btn-sm px-4">
            <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Semua Vote
        </button>
    </form>
</div>

<div class="card card-admin">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-idol mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Pemirsa</th>
                        <th>Email</th>
                        <th>Kontestan</th>
                        <th>Tanggal Vote</th>
                        <th>IP Address</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($votes as $i => $vote)
                    <tr>
                        <td style="color:#5b6e9a;">{{ $votes->firstItem() + $i }}</td>
                        <td style="font-weight:600;">{{ $vote->user->name }}</td>
                        <td style="font-size:0.8rem;color:#5b6e9a;">{{ $vote->user->email }}</td>
                        <td>
                            <span style="background:var(--blue-pale);color:var(--blue-primary);font-size:0.8rem;font-weight:600;padding:0.25rem 0.7rem;border-radius:20px;">
                                🎤 {{ $vote->contestant->name }}
                            </span>
                        </td>
                        <td style="font-size:0.85rem;">{{ $vote->vote_date->format('d M Y') }}</td>
                        <td style="font-size:0.8rem;color:#5b6e9a;font-family:monospace;">{{ $vote->ip_address ?? '—' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="mt-3">{{ $votes->links() }}</div>
@endsection
