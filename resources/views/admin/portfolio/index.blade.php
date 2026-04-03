@extends('layouts.admin')

@section('content')
<h1 class="mt-4">Portofolio Proyek</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item active">Portofolio</li>
</ol>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div><i class="fas fa-briefcase me-1"></i> Daftar Proyek</div>
        <a href="{{ route('admin.portfolio.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus me-1"></i> Tambah Proyek
        </a>
    </div>
    <div class="card-body">
        <table id="datatablesSimple" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Foto</th>
                    <th>Nama Proyek</th>
                    <th>Deskripsi</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($portfolios as $i => $item)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>
                        @if($item->foto)
                            <img src="{{ asset('storage/' . $item->foto) }}" alt="foto" width="80" height="60" style="object-fit:cover; border-radius:4px;">
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>{{ $item->nama_proyek }}</td>
                    <td>{{ Str::limit($item->deskripsi, 80) }}</td>
                    <td>
                        @if($item->status == 'Selesai')
                            <span class="badge bg-success">{{ $item->status }}</span>
                        @elseif($item->status == 'Sedang Berjalan')
                            <span class="badge bg-primary">{{ $item->status }}</span>
                        @else
                            <span class="badge bg-danger">{{ $item->status }}</span>
                        @endif
                    </td>
                    <td>{{ $item->tanggal ? \Carbon\Carbon::parse($item->tanggal)->format('d M Y') : '-' }}</td>
                    <td>
                        <a href="{{ route('admin.portfolio.edit', $item) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('admin.portfolio.destroy', $item) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Yakin ingin menghapus proyek ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted">Belum ada data proyek.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
    window.addEventListener('DOMContentLoaded', event => {
        const dataTable = new simpleDatatables.DataTable("#datatablesSimple");
    });
</script>
@endsection

