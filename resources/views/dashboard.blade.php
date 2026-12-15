
@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

<div class="mb-4">
    <h4 class="fw-bold">Selamat Datang di EventKampus!</h4>
    <p class="text-secondary">
        Pantau aktivitas peserta dan workshop melalui dashboard ini.
    </p>
</div>

<!-- STATISTIK -->
<div class="row g-3 mb-4">

    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between">
                <div>
                    <p class="text-secondary mb-2">Total Peserta</p>
                    <h3 class="fw-bold">{{ $totalPeserta }}</h3>
                </div>
                <div class="stat-icon bg-primary-subtle text-primary">
                    <i class="bi bi-people"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between">
                <div>
                    <p class="text-secondary mb-2">Total Badge</p>
                    <h3 class="fw-bold">{{ $totalBadge }}</h3>
                </div>
                <div class="stat-icon bg-success-subtle text-success">
                    <i class="bi bi-person-badge"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between">
                <div>
                    <p class="text-secondary mb-2">Total Workshop</p>
                    <h3 class="fw-bold">{{ $totalWorkshop }}</h3>
                </div>
                <div class="stat-icon bg-warning-subtle text-warning">
                    <i class="bi bi-easel"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between">
                <div>
                    <p class="text-secondary mb-2">Total Registrasi</p>
                    <h3 class="fw-bold">{{ $totalRegistrasi }}</h3>
                </div>
                <div class="stat-icon bg-info-subtle text-info">
                    <i class="bi bi-card-checklist"></i>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- MENU CEPAT -->
<div class="content-card mb-4">

    <h5 class="fw-bold mb-3">Menu Cepat</h5>

    <div class="row g-3">

        <div class="col-md-4">
            <a href="{{ route('peserta.create') }}"
               class="btn btn-primary w-100 py-3">
                <i class="bi bi-person-plus me-2"></i>
                Tambah Peserta
            </a>
        </div>

        <div class="col-md-4">
            <a href="{{ route('workshop.create') }}"
               class="btn btn-outline-primary w-100 py-3">
                <i class="bi bi-plus-circle me-2"></i>
                Tambah Workshop
            </a>
        </div>

        <div class="col-md-4">
            <a href="{{ route('registrasi.create') }}"
               class="btn btn-outline-primary w-100 py-3">
                <i class="bi bi-clipboard-plus me-2"></i>
                Registrasi Peserta
            </a>
        </div>

    </div>

</div>

<!-- REGISTRASI TERBARU -->
<div class="content-card">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Registrasi Terbaru</h5>

        <a href="{{ route('registrasi.index') }}"
           class="btn btn-sm btn-outline-primary">
            Lihat Semua
        </a>
    </div>

    <div class="table-responsive">

        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Peserta</th>
                    <th>Workshop</th>
                    <th>Tanggal Daftar</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                @forelse($registrasiTerbaru as $registrasi)

                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            {{ $registrasi->peserta->nama_peserta }}
                        </td>

                        <td>
                            {{ $registrasi->workshop->judul_workshop }}
                        </td>

                        <td>
                            {{ \Carbon\Carbon::parse($registrasi->tanggal_daftar)->format('d/m/Y') }}
                        </td>

                        <td>
                            @if($registrasi->status_hadir == 'Hadir')
                                <span class="badge bg-success">Hadir</span>
                            @elseif($registrasi->status_hadir == 'Tidak Hadir')
                                <span class="badge bg-danger">Tidak Hadir</span>
                            @else
                                <span class="badge bg-primary">Terdaftar</span>
                            @endif
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="text-center text-secondary py-4">
                            Belum ada data registrasi.
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>

    </div>

</div>

@endsection
