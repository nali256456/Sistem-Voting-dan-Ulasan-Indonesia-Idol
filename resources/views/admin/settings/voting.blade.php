@extends('layouts.admin')
@section('title', 'Pengaturan Voting')
@section('page-title', 'Pengaturan Tenggat Voting')

@section('content')

{{-- STATUS CARD --}}
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card border-0 rounded-4 shadow-sm p-4" style="background:{{ $isOpen ? 'linear-gradient(135deg,#d1e7dd,#a3cfbb)' : 'linear-gradient(135deg,#f8d7da,#f1aeb5)' }};">
            <div class="d-flex align-items-center gap-3">
                <div style="font-size:2.5rem;">{{ $isOpen ? '🟢' : '🔴' }}</div>
                <div>
                    <div style="font-size:0.8rem;font-weight:600;color:{{ $isOpen ? '#0f5132' : '#842029' }};text-transform:uppercase;letter-spacing:1px;">Status Voting Saat Ini</div>
                    <div style="font-size:1.25rem;font-weight:800;color:{{ $isOpen ? '#0f5132' : '#842029' }};">{{ $statusLabel }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 rounded-4 shadow-sm p-4" style="background:linear-gradient(135deg,#f0f4ff,#e8eeff);">
            <div style="font-size:0.8rem;font-weight:600;color:#5b6e9a;text-transform:uppercase;letter-spacing:1px;margin-bottom:0.5rem;">Info</div>
            <p style="font-size:0.875rem;color:#374151;margin:0;line-height:1.6;">
                Atur tanggal mulai dan berakhir voting. Jika tidak diisi, voting aktif tanpa batas waktu.
                Kamu juga bisa menutup voting secara manual kapan saja.
            </p>
        </div>
    </div>
</div>

{{-- FORM --}}
<div class="card card-admin">
    <div class="card-header">
        <i class="bi bi-calendar-range-fill me-2" style="color:var(--gold);"></i> Atur Tenggat Voting
    </div>
    <div class="card-body p-4">

        @if(session('success'))
        <div class="alert border-0 rounded-3 mb-4" style="background:#d1e7dd;color:#0f5132;">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        </div>
        @endif

        @if($errors->any())
        <div class="alert border-0 rounded-3 mb-4" style="background:#f8d7da;color:#842029;">
            <i class="bi bi-exclamation-circle-fill me-2"></i>{{ $errors->first() }}
        </div>
        @endif

        <form action="{{ route('admin.voting.settings.update') }}" method="POST">
            @csrf

            {{-- STATUS TOGGLE --}}
            <div class="mb-4">
                <label style="font-weight:700;color:var(--blue-deep);font-size:0.9rem;" class="mb-2 d-block">
                    Status Voting
                </label>
                <div class="d-flex gap-3">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="voting_open" id="open_yes" value="1"
                               {{ $settings['voting_open'] == '1' ? 'checked' : '' }}>
                        <label class="form-check-label fw-600" for="open_yes" style="color:#0f5132;font-weight:600;">
                            🟢 Buka Voting
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="voting_open" id="open_no" value="0"
                               {{ $settings['voting_open'] == '0' ? 'checked' : '' }}>
                        <label class="form-check-label fw-600" for="open_no" style="color:#842029;font-weight:600;">
                            🔴 Tutup Voting (Manual)
                        </label>
                    </div>
                </div>
                <p style="font-size:0.8rem;color:#5b6e9a;margin-top:0.4rem;">
                    Menutup manual akan langsung menghentikan voting meskipun belum tenggat.
                </p>
            </div>

            <div class="row g-3 mb-4">
                {{-- TANGGAL MULAI --}}
                <div class="col-md-6">
                    <label style="font-weight:700;color:var(--blue-deep);font-size:0.9rem;" class="mb-1">
                        <i class="bi bi-calendar-check me-1" style="color:var(--blue-primary);"></i>
                        Tanggal & Waktu Mulai
                    </label>
                    <input type="datetime-local" name="voting_start"
                           class="form-control rounded-3" style="border:2px solid #e2eaf8;font-size:0.9rem;"
                           value="{{ $settings['voting_start'] ? \Carbon\Carbon::parse($settings['voting_start'])->format('Y-m-d\TH:i') : '' }}">
                    <p style="font-size:0.78rem;color:#5b6e9a;margin-top:0.3rem;">Kosongkan jika langsung aktif.</p>
                </div>

                {{-- TANGGAL BERAKHIR --}}
                <div class="col-md-6">
                    <label style="font-weight:700;color:var(--blue-deep);font-size:0.9rem;" class="mb-1">
                        <i class="bi bi-calendar-x me-1" style="color:#842029;"></i>
                        Tanggal & Waktu Berakhir (Tenggat)
                    </label>
                    <input type="datetime-local" name="voting_end"
                           class="form-control rounded-3" style="border:2px solid #e2eaf8;font-size:0.9rem;"
                           value="{{ $settings['voting_end'] ? \Carbon\Carbon::parse($settings['voting_end'])->format('Y-m-d\TH:i') : '' }}">
                    <p style="font-size:0.78rem;color:#5b6e9a;margin-top:0.3rem;">Kosongkan jika voting tanpa batas waktu.</p>
                </div>
            </div>

            {{-- CATATAN --}}
            <div class="mb-4">
                <label style="font-weight:700;color:var(--blue-deep);font-size:0.9rem;" class="mb-1">
                    <i class="bi bi-chat-left-text me-1" style="color:var(--blue-primary);"></i>
                    Pesan untuk User (opsional)
                </label>
                <input type="text" name="voting_note"
                       class="form-control rounded-3" style="border:2px solid #e2eaf8;font-size:0.9rem;"
                       value="{{ $settings['voting_note'] }}"
                       placeholder="Contoh: Voting Season 2 akan segera dibuka. Pantau terus!">
                <p style="font-size:0.78rem;color:#5b6e9a;margin-top:0.3rem;">
                    Pesan ini ditampilkan kepada user saat voting ditutup atau tenggat berakhir.
                </p>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary-idol px-5">
                    <i class="bi bi-save-fill me-1"></i> Simpan Pengaturan
                </button>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary px-4">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
