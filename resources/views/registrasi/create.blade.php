
@extends('layouts.app')

@section('title', 'Tambah Registrasi')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-1">Tambah Registrasi</h4>
    <p class="text-muted mb-0">Daftarkan peserta ke workshop.</p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('registrasi.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Pilih Peserta</label>
                <select name="peserta_id" class="form-select" required>
                    <option value="">-- Pilih Peserta --</option>

                    @foreach ($pesertas as $peserta)
                        <option value="{{ $peserta->id }}"
                            {{ old('peserta_id') == $peserta->id ? 'selected' : '' }}>
                            {{ $peserta->nama_peserta }} - {{ $peserta->email }}
                        </option>
                    @endforeach
                </select>

                @error('peserta_id')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Pilih Workshop</label>
                <select name="workshop_id" class="form-select" required>
                    <option value="">-- Pilih Workshop --</option>

                    @foreach ($workshops as $workshop)
                        <option value="{{ $workshop->id }}"
                            {{ old('workshop_id') == $workshop->id ? 'selected' : '' }}>
                            {{ $workshop->judul_workshop }}
                            ({{ $workshop->registrasi_count }}/{{ $workshop->kuota }} peserta)
                        </option>
                    @endforeach
                </select>

                @error('workshop_id')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Daftar</label>
                <input type="date"
                       name="tanggal_daftar"
                       class="form-control"
                       value="{{ old('tanggal_daftar', date('Y-m-d')) }}"
                       required>

                @error('tanggal_daftar')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label">Status Kehadiran</label>
                <select name="status_hadir" class="form-select" required>
                    <option value="Terdaftar"
                        {{ old('status_hadir', 'Terdaftar') == 'Terdaftar' ? 'selected' : '' }}>
                        Terdaftar
                    </option>
                    <option value="Hadir"
                        {{ old('status_hadir') == 'Hadir' ? 'selected' : '' }}>
                        Hadir
                    </option>
                    <option value="Tidak Hadir"
                        {{ old('status_hadir') == 'Tidak Hadir' ? 'selected' : '' }}>
                        Tidak Hadir
                    </option>
                </select>

                @error('status_hadir')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan Registrasi
                </button>

                <a href="{{ route('registrasi.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
