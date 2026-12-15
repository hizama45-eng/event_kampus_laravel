
@extends('layouts.app')

@section('title', 'Detail Peserta')
@section('page-title', 'Detail Peserta')

@section('content')

<div class="content-card">

    <div class="d-flex justify-content-between mb-4">
        <h5 class="fw-bold">Informasi Peserta</h5>

        <a href="{{ route('peserta.edit', $peserta) }}"
           class="btn btn-warning btn-sm">
            <i class="bi bi-pencil me-1"></i>Edit
        </a>
    </div>

    <table class="table">
        <tr>
            <th width="180">Nama</th>
            <td>{{ $peserta->nama_peserta }}</td>
        </tr>

        <tr>
            <th>Email</th>
            <td>{{ $peserta->email }}</td>
        </tr>

        <tr>
            <th>Instansi</th>
            <td>{{ $peserta->instansi }}</td>
        </tr>

        <tr>
            <th>WhatsApp</th>
            <td>{{ $peserta->no_wa }}</td>
        </tr>

        <tr>
            <th>Kode Badge</th>
            <td>{{ $peserta->badge?->kode_badge ?? 'Belum memiliki badge' }}</td>
        </tr>
    </table>

    <h5 class="fw-bold mt-4 mb-3">Riwayat Workshop</h5>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Workshop</th>
                    <th>Tanggal Daftar</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($peserta->registrasi as $registrasi)
                    <tr>
                        <td>{{ $registrasi->workshop->judul_workshop }}</td>
                        <td>{{ $registrasi->tanggal_daftar }}</td>
                        <td>{{ $registrasi->status_hadir }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center text-secondary">
                            Belum mengikuti workshop.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <a href="{{ route('peserta.index') }}" class="btn btn-light mt-3">
        Kembali
    </a>

</div>

@endsection
