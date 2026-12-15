@extends('layouts.app')

@section('title', 'Data Badge Peserta')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Badge Peserta</h4>
        <p class="text-muted mb-0">Kelola badge identitas peserta event.</p>
    </div>

    <a href="{{ route('badge.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Badge
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Badge</th>
                        <th>Nama Peserta</th>
                        <th>Kategori Tiket</th>
                        <th>Foto Identitas</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($badges as $badge)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <span class="badge bg-primary">
                                {{ $badge->kode_badge }}
                            </span>
                        </td>
                        <td>{{ $badge->peserta->nama_peserta }}</td>
                        <td>{{ $badge->kategori_tiket }}</td>
                        <td>
                            @if ($badge->foto_id)
                                <img src="{{ asset('storage/' . $badge->foto_id) }}"
                                     width="45" height="45"
                                     class="rounded object-fit-cover"
                                     alt="Foto identitas">
                            @else
                                <span class="text-muted">Tidak ada foto</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('badge.show', $badge->id) }}"
                                   class="btn btn-sm btn-info text-white">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <a href="{{ route('badge.edit', $badge->id) }}"
                                   class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="{{ route('badge.destroy', $badge->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus badge ini?')">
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
                        <td colspan="6" class="text-center text-muted py-4">
                            Belum ada data badge peserta.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $badges->links() }}
    </div>
</div>
@endsection