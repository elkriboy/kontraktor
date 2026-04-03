@extends('layouts.admin')

@section('content')
<h1 class="mt-4">Tambah Proyek</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="{{ route('admin.portfolio.index') }}">Portofolio</a></li>
    <li class="breadcrumb-item active">Tambah</li>
</ol>

<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-plus me-1"></i> Form Tambah Proyek
    </div>
    <div class="card-body">
        <form action="{{ route('admin.portfolio.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="nama_proyek" class="form-label fw-semibold">Nama Proyek <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('nama_proyek') is-invalid @enderror"
                       id="nama_proyek" name="nama_proyek" value="{{ old('nama_proyek') }}"
                       placeholder="Masukkan nama proyek...">
                @error('nama_proyek')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="deskripsi" class="form-label fw-semibold">Deskripsi <span class="text-danger">*</span></label>
                <textarea class="form-control @error('deskripsi') is-invalid @enderror"
                          id="deskripsi" name="deskripsi" rows="4"
                          placeholder="Masukkan deskripsi proyek...">{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="tanggal" class="form-label fw-semibold">Tanggal Proyek</label>
                    <input type="date" class="form-control @error('tanggal') is-invalid @enderror"
                           id="tanggal" name="tanggal" value="{{ old('tanggal') }}">
                    @error('tanggal')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mt-3 mt-md-0">
                    <label for="status" class="form-label fw-semibold">Status Proyek <span class="text-danger">*</span></label>
                    <select class="form-select @error('status') is-invalid @enderror" id="status" name="status">
                        <option value="Selesai" {{ old('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="Sedang Berjalan" {{ old('status') == 'Sedang Berjalan' ? 'selected' : '' }}>Sedang Berjalan</option>
                        <option value="Dibatalkan" {{ old('status') == 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-4">
                <label for="foto" class="form-label fw-semibold">Foto Proyek</label>
                <input type="file" class="form-control @error('foto') is-invalid @enderror"
                       id="foto" name="foto" accept="image/*"
                       onchange="previewFoto(event)">
                <div class="form-text">Format: JPG, JPEG, PNG, WEBP. Maks 5MB.</div>
                @error('foto')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <div class="mt-2" id="preview-container" style="display:none;">
                    <img id="foto-preview" src="#" alt="Preview" width="200" style="border-radius:6px; border:1px solid #dee2e6;">
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> Simpan
                </button>
                <a href="{{ route('admin.portfolio.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    function previewFoto(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('foto-preview').src = e.target.result;
                document.getElementById('preview-container').style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
    }
</script>
@endsection

