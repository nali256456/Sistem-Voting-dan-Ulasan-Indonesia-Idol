@extends('layouts.admin')
@section('title', 'Manajemen Ulasan')
@section('page-title', 'Manajemen Ulasan Pemirsa')

@section('content')
<div class="card card-admin">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-idol mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Pemirsa</th>
                        <th>Kontestan</th>
                        <th class="text-center">Rating</th>
                        <th>Komentar</th>
                        <th class="text-center">Status</th>
                        <th>Waktu</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reviews as $i => $review)
                    <tr>
                        <td style="color:#5b6e9a;">{{ $reviews->firstItem() + $i }}</td>
                        <td style="font-weight:600;font-size:0.85rem;">{{ $review->user->name }}</td>
                        <td style="font-size:0.85rem;color:#5b6e9a;">{{ $review->contestant->name }}</td>
                        <td class="text-center" style="color:var(--gold);">{{ str_repeat('⭐', $review->rating) }}</td>
                        <td style="font-size:0.8rem;max-width:200px;">
                            <span title="{{ $review->comment }}">{{ Str::limit($review->comment, 60) }}</span>
                        </td>
                        <td class="text-center">
                            <span class="badge rounded-pill badge-{{ $review->status }}"
                                  style="font-size:0.75rem;padding:0.35rem 0.75rem;">
                                {{ ucfirst($review->status) }}
                            </span>
                        </td>
                        <td style="font-size:0.78rem;color:#5b6e9a;">{{ $review->created_at->diffForHumans() }}</td>
                        <td class="text-center">
                            <div class="d-flex gap-1 justify-content-center">
                                @if($review->status !== 'approved')
                                <form action="{{ route('admin.reviews.approve', $review) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-outline-success" title="Setujui">
                                        <i class="bi bi-check-lg"></i>
                                    </button>
                                </form>
                                @endif
                                @if($review->status !== 'rejected')
                                <form action="{{ route('admin.reviews.reject', $review) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-outline-warning" title="Tolak">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                </form>
                                @endif
                                <form action="{{ route('admin.reviews.delete', $review) }}" method="POST"
                                      onsubmit="return confirm('Hapus ulasan ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-3">{{ $reviews->links() }}</div>
@endsection
