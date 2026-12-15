@extends('layouts.app')

@section('title', 'Edit Badge')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-1">Edit Badge Peserta</h4>
    <p class="text-muted mb-0">Perbarui informasi badge peserta.</p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('badge.update', $badge->id) }}"
              method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Peserta</label>
                <select name="peserta_id" class="form-select" required>
                    @foreach ($pesertas as $peserta)
                        <option value="{{ $peserta->id }}"
                            {{ old('peserta_id', $badge->peserta_id) == $peserta->id ? 'selected' : '' }}>
                            {{ $peserta->nama_peserta }}
                        </option>
                    @endforeach
                </select>
                @error('peserta_id')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Kode Badge</label>
                <input type="text" name="kode_badge"
                       class="form-control"
                       value="{{ old('kode_badge', $badge->kode_badge) }}" required>
                @error('kode_badge')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Kategori Tiket</label>
                <select name="kategori_tiket" class="form-select" required>
                    @foreach (['Regular', 'VIP', 'VVIP'] as $kategori)
                        <option value="{{ $kategori }}"
                            {{ old('kategori_tiket', $badge->kategori_tiket) == $kategori ? 'selected' : '' }}>
                            {{ $kategori }}
                        </option>
                    @endforeach
                </select>
                @error('kategori_tiket')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Foto Identitas</label>

                @if ($badge->foto_id)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $badge->foto_id) }}"
                             width="100" class="rounded" alt="Foto identitas">
                    </div>
                @endif

                <input type="file" name="foto_id" class="form-control" accept="image/*">
                <small class="text-muted">Kosongkan jika tidak ingin mengganti foto.</small>

                @error('foto_id')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan Perubahan
                </button>
                <a href="{{ route('badge.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection