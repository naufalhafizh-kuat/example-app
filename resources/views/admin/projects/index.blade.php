@extends('admin.layout')

@section('title', 'Data Project')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="fw-bold mb-0">Data Project</h3>
            <div>
                <a href="{{ route('admin.projects.pdf') }}" class="btn btn-danger fw-semibold me-2">Export PDF</a>
                <a href="{{ route('admin.projects.create') }}" class="btn btn-warning fw-semibold">+ Tambah Data</a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="50">No</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Teknologi</th>
                        <th>Image</th>
                        <th>Status</th>
                        <th width="160">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($projects as $p)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $p->title }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($p->description, 70) }}</td>
                            <td>{{ $p->teknologi }}</td>
                            <td>{{ $p->image }}</td>
                            <td><span class="badge bg-secondary">{{ $p->status }}</span></td>
                            <td>
                                <a href="{{ route('admin.projects.edit', $p) }}" class="btn btn-sm btn-primary">Ubah</a>
                                <form action="{{ route('admin.projects.destroy', $p) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin hapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">Belum ada data project.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection