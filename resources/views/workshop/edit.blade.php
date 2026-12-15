
@extends('layouts.app')

@section('title', 'Edit Workshop')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-1">Edit Workshop</h4>
    <p class="text-muted mb-0">Perbarui informasi workshop.</p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('workshop.update', $workshop->id) }}"
              method="POST"
              enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Kode Sesi</label>
                <input type="text"
                       name="kode_sesi"
                       class="form-control"
                       value="{{ old('kode_sesi', $workshop->kode_sesi) }}"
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
                       value="{{ old('judul_workshop', $workshop->judul_workshop) }}"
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
                       value="{{ old('pembicara', $workshop->pembicara) }}"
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
                       value="{{ old('kuota', $workshop->kuota) }}"
                       min="1"
                       required>

                @error('kuota')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label">Poster Workshop</label>

                @if ($workshop->poster)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $workshop->poster) }}"
                             width="150"
                             class="rounded"
                             alt="Poster workshop">
                    </div>
                @endif

                <input type="file"
                       name="poster"
                       class="form-control"
                       accept="image/*">

                <small class="text-muted">
                    Kosongkan jika tidak ingin mengganti poster.
                </small>

                @error('poster')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan Perubahan
                </button>

                <a href="{{ route('workshop.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
