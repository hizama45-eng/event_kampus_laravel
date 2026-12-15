@extends('layouts.app')

@section('title', 'Detail Badge')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Detail Badge</h4>
        <p class="text-muted mb-0">Informasi lengkap badge peserta.</p>
    </div>

    <a href="{{ route('badge.index') }}" class="btn btn-secondary">
        Kembali
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <div class="row">
            <div class="col-md-4 text-center mb-4">
                @if ($badge->foto_id)
                    <img src="{{ asset('storage/' . $badge->foto_id) }}"
                         class="img-fluid rounded"
                         style="max-height: 250px;"
                         alt="Foto identitas">
                @else
                    <div class="bg-light rounded p-5 text-muted">
                        <i class="bi bi-person-badge fs-1"></i>
                        <p class="mb-0 mt-2">Tidak ada foto</p>
                    </div>
                @endif
            </div>

            <div class="col-md-8">
                <table class="table">
                    <tr>
                        <th width="35%">Kode Badge</th>
                        <td>{{ $badge->kode_badge }}</td>
                    </tr>
                    <tr>
                        <th>Nama Peserta</th>
                        <td>{{ $badge->peserta->nama_peserta }}</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>{{ $badge->peserta->email }}</td>
                    </tr>
                    <tr>
                        <th>Instansi</th>
                        <td>{{ $badge->peserta->instansi }}</td>
                    </tr>
                    <tr>
                        <th>Kategori Tiket</th>
                        <td>{{ $badge->kategori_tiket }}</td>
                    </tr>
                    <tr>
                        <th>Dibuat</th>
                        <td>{{ $badge->created_at->format('d-m-Y H:i') }}</td>
                    </tr>
                </table>

                <a href="{{ route('badge.edit', $badge->id) }}"
                   class="btn btn-warning">
                    <i class="bi bi-pencil"></i> Edit Badge
                </a>
            </div>
        </div>
    </div>
</div>
@endsection