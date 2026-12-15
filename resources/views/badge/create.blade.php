@extends('layouts.app')

@section('title', 'Tambah Badge')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-1">Tambah Badge Peserta</h4>
    <p class="text-muted mb-0">Masukkan informasi badge peserta.</p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('badge.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label">Peserta</label>
                <select name="peserta_id" class="form-select" required>
                    <option value="">-- Pilih Peserta --</option>
                    @foreach ($pesertas as $peserta)
                        <option value="{{ $peserta->id }}"
                            {{ old('peserta_id') == $peserta->id ? 'selected' : '' }}>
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
                       value="{{ old('kode_badge') }}"
                       placeholder="Contoh: BDG001" required>
                @error('kode_badge')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Kategori Tiket</label>
                <select name="kategori_tiket" class="form-select" required>
                    <option value="">-- Pilih Kategori --</option>
                    <option value="Regular" {{ old('kategori_tiket') == 'Regular' ? 'selected' : '' }}>Regular</option>
                    <option value="VIP" {{ old('kategori_tiket') == 'VIP' ? 'selected' : '' }}>VIP</option>
                    <option value="VVIP" {{ old('kategori_tiket') == 'VVIP' ? 'selected' : '' }}>VVIP</option>
                </select>
                @error('kategori_tiket')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label">Foto Identitas (Opsional)</label>
                <input type="file" name="foto_id" class="form-control" accept="image/*">
                @error('foto_id')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan
                </button>
                <a href="{{ route('badge.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection