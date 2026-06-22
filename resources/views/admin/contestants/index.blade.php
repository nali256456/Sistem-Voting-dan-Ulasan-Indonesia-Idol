@extends('layouts.admin')
@section('title', 'Manajemen Kontestan')
@section('page-title', 'Manajemen Kontestan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <p style="color:#5b6e9a;margin:0;">{{ $contestants->count() }} total kontestan terdaftar</p>
    <a href="{{ route('admin.contestants.create') }}" class="btn btn-primary-idol">
        <i class="bi bi-plus-circle-fill me-1"></i> Tambah Kontestan
    </a>
</div>

<div class="card card-admin">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-idol mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Foto</th>
                        <th>Nama & Asal</th>
                        <th>Umur</th>
                        <th class="text-center">Vote</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($contestants as $i => $c)
                    <tr>
                        <td style="color:#5b6e9a;">{{ $i + 1 }}</td>
                        <td>
                            @if($c->photo)
                                <img src="{{ asset('storage/' . $c->photo) }}" style="width:44px;height:44px;border-radius:50%;object-fit:cover;">
                            @else
                                <div style="width:44px;height:44px;border-radius:50%;background:linear-gradient(135deg,var(--blue-pale),#c7d9ff);display:flex;align-items:center;justify-content:center;font-size:1.3rem;">🎤</div>
                            @endif
                        </td>
                        <td>
                            <div style="font-weight:700;color:var(--blue-deep);">{{ $c->name }}</div>
                            <div style="font-size:0.78rem;color:#5b6e9a;">{{ $c->origin }}</div>
                        </td>
                        <td>{{ $c->age }} thn</td>
                        <td class="text-center">
                            <span style="font-weight:700;color:var(--blue-primary);">{{ number_format($c->vote_count) }}</span>
                        </td>
                        <td class="text-center">
                            @if($c->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Nonaktif</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="d-flex gap-1 justify-content-center">
                                <a href="{{ route('admin.contestants.edit', $c) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                                <form action="{{ route('admin.contestants.toggle', $c) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn btn-sm {{ $c->is_active ? 'btn-outline-warning' : 'btn-outline-success' }}"
                                            title="{{ $c->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                        <i class="bi bi-{{ $c->is_active ? 'pause-fill' : 'play-fill' }}"></i>
                                    </button>
                                </form>
                                <form action="{{ route('admin.contestants.delete', $c) }}" method="POST"
                                      onsubmit="return confirm('Hapus kontestan {{ $c->name }}?')">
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
@endsection
