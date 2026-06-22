@extends('layouts.admin')
@section('title', 'Data Pemirsa')
@section('page-title', 'Data Pemirsa Terdaftar')

@section('content')
<div class="card card-admin">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-idol mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>No. HP</th>
                        <th class="text-center">Vote</th>
                        <th class="text-center">Ulasan</th>
                        <th>Daftar</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($voters as $i => $voter)
                    <tr>
                        <td style="color:#5b6e9a;">{{ $voters->firstItem() + $i }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div style="width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,var(--blue-primary),var(--blue-light));display:flex;align-items:center;justify-content:center;color:white;font-size:0.8rem;font-weight:700;flex-shrink:0;">
                                    {{ strtoupper(substr($voter->name, 0, 1)) }}
                                </div>
                                <span style="font-weight:600;">{{ $voter->name }}</span>
                            </div>
                        </td>
                        <td style="font-size:0.85rem;color:#5b6e9a;">{{ $voter->email }}</td>
                        <td style="font-size:0.85rem;color:#5b6e9a;">{{ $voter->phone ?? '—' }}</td>
                        <td class="text-center">
                            <span style="font-weight:700;color:var(--blue-primary);">{{ $voter->votes_count }}</span>
                        </td>
                        <td class="text-center">
                            <span style="font-weight:700;color:var(--gold);">{{ $voter->reviews_count }}</span>
                        </td>
                        <td style="font-size:0.78rem;color:#5b6e9a;">{{ $voter->created_at->format('d M Y') }}</td>
                        <td class="text-center">
                            <form action="{{ route('admin.voters.delete', $voter) }}" method="POST"
                                  onsubmit="return confirm('Hapus akun {{ $voter->name }}? Semua data votingnya juga akan terhapus.')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                    <i class="bi bi-trash-fill"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="mt-3">{{ $voters->links() }}</div>
@endsection
