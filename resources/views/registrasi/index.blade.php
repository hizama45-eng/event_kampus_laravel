
@extends('layouts.app')

@section('title', 'Data Registrasi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Registrasi Workshop</h4>
        <p class="text-muted mb-0">Kelola pendaftaran peserta workshop.</p>
    </div>

    <a href="{{ route('registrasi.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Registrasi
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Peserta</th>
                        <th>Workshop</th>
                        <th>Tanggal Daftar</th>
                        <th>Status Kehadiran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($registrasis as $registrasi)
                    <tr>
                        <td>{{ $registrasis->firstItem() + $loop->index }}</td>
                        <td>
                            <strong>{{ $registrasi->peserta->nama_peserta }}</strong>
                            <br>
                            <small class="text-muted">
                                {{ $registrasi->peserta->email }}
                            </small>
                        </td>
                        <td>{{ $registrasi->workshop->judul_workshop }}</td>
                        <td>
                            {{ \Carbon\Carbon::parse($registrasi->tanggal_daftar)->format('d-m-Y') }}
                        </td>
                        <td>
                            @if ($registrasi->status_hadir == 'Hadir')
                                <span class="badge bg-success">Hadir</span>
                            @elseif ($registrasi->status_hadir == 'Tidak Hadir')
                                <span class="badge bg-danger">Tidak Hadir</span>
                            @else
                                <span class="badge bg-warning text-dark">Terdaftar</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('registrasi.show', $registrasi->id) }}"
                                   class="btn btn-sm btn-info text-white">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <a href="{{ route('registrasi.edit', $registrasi->id) }}"
                                   class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="{{ route('registrasi.destroy', $registrasi->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus registrasi ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            Belum ada data registrasi.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $registrasis->links() }}
    </div>
</div>
@endsection
