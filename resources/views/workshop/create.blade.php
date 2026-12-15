
@extends('layouts.app')

@section('title', 'Tambah Workshop')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-1">Tambah Workshop</h4>
    <p class="text-muted mb-0">Masukkan informasi workshop baru.</p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('workshop.store') }}"
              method="POST"
              enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label">Kode Sesi</label>
                <input type="text"
                       name="kode_sesi"
                       class="form-control"
                       value="{{ old('kode_sesi') }}"
                       placeholder="Contoh: WS001"
                       required>

                @error('kode_sesi')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Judul Workshop</label>
                <input type="text"
                       name="judul_workshop"
                       class="form-control"
                       value="{{ old('judul_workshop') }}"
                       placeholder="Masukkan judul workshop"
                       required>

                @error('judul_workshop')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Pembicara</label>
                <input type="text"
                       name="pembicara"
                       class="form-control"
                       value="{{ old('pembicara') }}"
                       placeholder="Masukkan nama pembicara"
                       required>

                @error('pembicara')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Kuota Peserta</label>
                <input type="number"
                       name="kuota"
                       class="form-control"
                       value="{{ old('kuota') }}"
                       min="1"
                       placeholder="Contoh: 50"
                       required>

                @error('kuota')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label">Poster Workshop (Opsional)</label>
                <input type="file"
                       name="poster"
                       class="form-control"
                       accept="image/*">

                @error('poster')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan Workshop
                </button>

                <a href="{{ route('workshop.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
