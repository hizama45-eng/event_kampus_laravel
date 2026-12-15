
@extends('layouts.app')

@section('title', 'Detail Workshop')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Detail Workshop</h4>
        <p class="text-muted mb-0">Informasi lengkap workshop.</p>
    </div>

    <a href="{{ route('workshop.index') }}" class="btn btn-secondary">
        Kembali
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <div class="row">
            <div class="col-md-4 mb-4">
                @if ($workshop->poster)
                    <img src="{{ asset('storage/' . $workshop->poster) }}"
                         class="img-fluid rounded"
                         alt="Poster workshop">
                @else
                    <div class="bg-light rounded p-5 text-center text-muted">
                        <i class="bi bi-image fs-1"></i>
                        <p class="mb-0 mt-2">Belum ada poster</p>
                    </div>
                @endif
            </div>

            <div class="col-md-8">
                <h4 class="fw-bold">{{ $workshop->judul_workshop }}</h4>

                <table class="table mt-3">
                    <tr>
                        <th width="35%">Kode Sesi</th>
                        <td>{{ $workshop->kode_sesi }}</td>
                    </tr>
                    <tr>
                        <th>Judul Workshop</th>
                        <td>{{ $workshop->judul_workshop }}</td>
                    </tr>
                    <tr>
                        <th>Pembicara</th>
                        <td>{{ $workshop->pembicara }}</td>
                    </tr>
                    <tr>
                        <th>Kuota</th>
                        <td>{{ $workshop->kuota }} peserta</td>
                    </tr>
                    <tr>
                        <th>Sudah Terdaftar</th>
                        <td>{{ $workshop->registrasi_count }} peserta</td>
                    </tr>
                    <tr>
                        <th>Sisa Kuota</th>
                        <td>
                            {{ max(0, $workshop->kuota - $workshop->registrasi_count) }}
                            peserta
                        </td>
                    </tr>
                </table>

                <a href="{{ route('workshop.edit', $workshop->id) }}"
                   class="btn btn-warning">
                    <i class="bi bi-pencil"></i> Edit Workshop
                </a>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mt-4">
    <div class="card-body">
        <h5 class="fw-bold mb-3">Peserta Terdaftar</h5>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Peserta</th>
                        <th>Email</th>
                        <th>Tanggal Daftar</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($workshop->registrasi as $registrasi)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $registrasi->peserta->nama_peserta }}</td>
                        <td>{{ $registrasi->peserta->email }}</td>
                        <td>
                            {{ \Carbon\Carbon::parse($registrasi->tanggal_daftar)->format('d-m-Y') }}
                        </td>
                        <td>{{ $registrasi->status_hadir }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-3">
                            Belum ada peserta yang mendaftar.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
