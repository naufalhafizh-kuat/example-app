@extends('admin.layout')

@section('title', 'Tambah Project')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <h3 class="fw-bold mb-4">Tambah Data Project</h3>

        <form action="{{ route('admin.projects.store') }}" method="POST">
            @csrf
            @include('admin.projects._form')
            <button type="submit" class="btn btn-warning fw-semibold">Simpan</button>
            <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection