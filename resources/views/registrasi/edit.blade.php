
@extends('layouts.app')

@section('title', 'Edit Registrasi')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-1">Edit Registrasi</h4>
    <p class="text-muted mb-0">Perbarui informasi pendaftaran peserta.</p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('registrasi.update', $registrasi->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Peserta</label>
                <select name="peserta_id" class="form-select" required>
                    @foreach ($pesertas as $peserta)
                        <option value="{{ $peserta->id }}"
                            {{ old('peserta_id', $registrasi->peserta_id) == $peserta->id ? 'selected' : '' }}>
                            {{ $peserta->nama_peserta }}
                        </option>
                    @endforeach
                </select>

                @error('peserta_id')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Workshop</label>
                <select name="workshop_id" class="form-select" required>
                    @foreach ($workshops as $workshop)
                        <option value="{{ $workshop->id }}"
                            {{ old('workshop_id', $registrasi->workshop_id) == $workshop->id ? 'selected' : '' }}>
                            {{ $workshop->judul_workshop }}
                            ({{ $workshop->registrasi_count }}/{{ $workshop->kuota }})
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
                       value="{{ old('tanggal_daftar', $registrasi->tanggal_daftar) }}"
                       required>

                @error('tanggal_daftar')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label">Status Kehadiran</label>
                <select name="status_hadir" class="form-select" required>
                    @foreach (['Terdaftar', 'Hadir', 'Tidak Hadir'] as $status)
                        <option value="{{ $status }}"
                            {{ old('status_hadir', $registrasi->status_hadir) == $status ? 'selected' : '' }}>
                            {{ $status }}
                        </option>
                    @endforeach
                </select>

                @error('status_hadir')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan Perubahan
                </button>

                <a href="{{ route('registrasi.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
