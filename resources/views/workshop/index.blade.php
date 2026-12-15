
@extends('layouts.app')

@section('title', 'Data Workshop')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Data Workshop</h4>
        <p class="text-muted mb-0">Kelola jadwal dan informasi workshop.</p>
    </div>

    <a href="{{ route('workshop.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Workshop
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Sesi</th>
                        <th>Judul Workshop</th>
                        <th>Pembicara</th>
                        <th>Kuota</th>
                        <th>Poster</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($workshops as $workshop)
                    <tr>
                        <td>{{ $workshops->firstItem() + $loop->index }}</td>
                        <td>
                            <span class="badge bg-primary">
                                {{ $workshop->kode_sesi }}
                            </span>
                        </td>
                        <td class="fw-semibold">
                            {{ $workshop->judul_workshop }}
                        </td>
                        <td>{{ $workshop->pembicara }}</td>
                        <td>
                            <span class="badge bg-info text-dark">
                                {{ $workshop->registrasi_count }}/{{ $workshop->kuota }}
                            </span>
                        </td>
                        <td>
                            @if ($workshop->poster)
                                <img src="{{ asset('storage/' . $workshop->poster) }}"
                                     width="55" height="55"
                                     class="rounded object-fit-cover"
                                     alt="Poster workshop">
                            @else
                                <span class="text-muted">Belum ada</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('workshop.show', $workshop->id) }}"
                                   class="btn btn-sm btn-info text-white">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <a href="{{ route('workshop.edit', $workshop->id) }}"
                                   class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="{{ route('workshop.destroy', $workshop->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus workshop ini?')">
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
                        <td colspan="7" class="text-center text-muted py-4">
                            Belum ada data workshop.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $workshops->links() }}
    </div>
</div>
@endsection
