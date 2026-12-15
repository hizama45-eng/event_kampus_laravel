
@extends('layouts.app')

@section('title', 'Detail Registrasi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Detail Registrasi</h4>
        <p class="text-muted mb-0">Informasi pendaftaran workshop.</p>
    </div>

    <a href="{{ route('registrasi.index') }}" class="btn btn-secondary">
        Kembali
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <table class="table">
            <tr>
                <th width="30%">Nama Peserta</th>
                <td>{{ $registrasi->peserta->nama_peserta }}</td>
            </tr>
            <tr>
                <th>Email Peserta</th>
                <td>{{ $registrasi->peserta->email }}</td>
            </tr>
            <tr>
                <th>Instansi</th>
                <td>{{ $registrasi->peserta->instansi }}</td>
            </tr>
            <tr>
                <th>Workshop</th>
                <td>{{ $registrasi->workshop->judul_workshop }}</td>
            </tr>
            <tr>
                <th>Pembicara</th>
                <td>{{ $registrasi->workshop->pembicara }}</td>
            </tr>
            <tr>
                <th>Tanggal Daftar</th>
                <td>{{ \Carbon\Carbon::parse($registrasi->tanggal_daftar)->format('d-m-Y') }}</td>
            </tr>
            <tr>
                <th>Status Kehadiran</th>
                <td>
                    <span class="badge bg-primary">
                        {{ $registrasi->status_hadir }}
                    </span>
                </td>
            </tr>
        </table>

        <a href="{{ route('registrasi.edit', $registrasi->id) }}"
           class="btn btn-warning">
            <i class="bi bi-pencil"></i> Edit Registrasi
        </a>
    </div>
</div>
@endsection
