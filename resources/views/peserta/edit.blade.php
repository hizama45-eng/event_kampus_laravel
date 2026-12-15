
@extends('layouts.app')

@section('title', 'Edit Peserta')
@section('page-title', 'Edit Peserta')

@section('content')

<div class="content-card">

    <h5 class="fw-bold mb-4">Edit Data Peserta</h5>

    <form action="{{ route('peserta.update', $peserta) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nama Peserta</label>
            <input type="text" name="nama_peserta"
                   class="form-control"
                   value="{{ old('nama_peserta', $peserta->nama_peserta) }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email"
                   class="form-control"
                   value="{{ old('email', $peserta->email) }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Instansi</label>
            <input type="text" name="instansi"
                   class="form-control"
                   value="{{ old('instansi', $peserta->instansi) }}"
                   required>
        </div>

        <div class="mb-4">
            <label class="form-label">Nomor WhatsApp</label>
            <input type="text" name="no_wa"
                   class="form-control"
                   value="{{ old('no_wa', $peserta->no_wa) }}"
                   required>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-save me-2"></i>Update Peserta
        </button>

        <a href="{{ route('peserta.index') }}"
           class="btn btn-light">
            Kembali
        </a>

    </form>

</div>

@endsection
