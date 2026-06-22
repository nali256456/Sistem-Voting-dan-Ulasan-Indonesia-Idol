@extends('layouts.admin')
@section('title', 'Tambah Kontestan')
@section('page-title', 'Tambah Kontestan Baru')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card card-admin">
            <div class="card-header">
                <i class="bi bi-person-plus-fill me-2" style="color:var(--blue-primary);"></i>
                Form Tambah Kontestan
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.contestants.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @include('admin.contestants._form')
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary-idol px-4">
                            <i class="bi bi-save-fill me-1"></i> Simpan Kontestan
                        </button>
                        <a href="{{ route('admin.contestants') }}" class="btn btn-outline-secondary px-4">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
