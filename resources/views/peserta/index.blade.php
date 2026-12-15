
@extends('layouts.app')

@section('title', 'Data Peserta')
@section('page-title', 'Data Peserta')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Data Peserta</h4>
        <p class="text-secondary mb-0">
            Kelola seluruh data peserta EventKampus.
        </p>
    </div>

    <a href="{{ route('peserta.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-2"></i>Tambah Peserta
    </a>
</div>

<div class="content-card">

    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Peserta</th>
                    <th>Email</th>
                    <th>Instansi</th>
                    <th>No. WhatsApp</th>
                    <th>Badge</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($pesertas as $peserta)
                    <tr>
                        <td>{{ $pesertas->firstItem() + $loop->index }}</td>
                        <td class="fw-semibold">
                            {{ $peserta->nama_peserta }}
                        </td>
                        <td>{{ $peserta->email }}</td>
                        <td>{{ $peserta->instansi }}</td>
                        <td>{{ $peserta->no_wa }}</td>
                        <td>
                            @if($peserta->badge)
                                <span class="badge bg-success">Sudah Ada</span>
                            @else
                                <span class="badge bg-secondary">Belum Ada</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('peserta.show', $peserta) }}"
                                   class="btn btn-sm btn-info text-white">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <a href="{{ route('peserta.edit', $peserta) }}"
                                   class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="{{ route('peserta.destroy', $peserta) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus peserta ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-secondary">
                            <i class="bi bi-people fs-1 d-block mb-2"></i>
                            Belum ada data peserta.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $pesertas->links() }}
    </div>

</div>

@endsection
