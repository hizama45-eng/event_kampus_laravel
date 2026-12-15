<?php

namespace App\Http\Controllers;

use App\Models\Peserta;
use App\Models\Workshop;
use App\Models\Registrasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class RegistrasiController extends Controller
{
    public function index()
    {
        $registrasis = Registrasi::with([
            'peserta',
            'workshop'
        ])
        ->latest()
        ->paginate(10);

        return view('registrasi.index', compact('registrasis'));
    }

    public function create()
    {
        $pesertas = Peserta::all();
        $workshops = Workshop::withCount('registrasi')->get();

        return view('registrasi.create', compact(
            'pesertas',
            'workshops'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'peserta_id' => 'required|exists:peserta,id',
            'workshop_id' => 'required|exists:workshop,id',
            'tanggal_daftar' => 'required|date',
            'status_hadir' => 'required|in:Terdaftar,Hadir,Tidak Hadir',
        ]);

        DB::transaction(function () use ($validated) {

            $workshop = Workshop::whereKey(
                $validated['workshop_id']
            )->lockForUpdate()->firstOrFail();

            $sudahTerdaftar = Registrasi::where(
                'peserta_id',
                $validated['peserta_id']
            )->where(
                'workshop_id',
                $validated['workshop_id']
            )->exists();

            if ($sudahTerdaftar) {
                throw ValidationException::withMessages([
                    'peserta_id' => 'Peserta sudah terdaftar di workshop ini.',
                ]);
            }

            $jumlahPeserta = Registrasi::where(
                'workshop_id',
                $workshop->id
            )->count();

            if ($jumlahPeserta >= $workshop->kuota) {
                throw ValidationException::withMessages([
                    'workshop_id' => 'Maaf, kuota workshop sudah penuh.',
                ]);
            }

            Registrasi::create($validated);
        });

        return redirect()
            ->route('registrasi.index')
            ->with('success', 'Peserta berhasil didaftarkan!');
    }

    public function show(Registrasi $registrasi)
    {
        $registrasi->load(['peserta', 'workshop']);

        return view('registrasi.show', compact('registrasi'));
    }

    public function edit(Registrasi $registrasi)
    {
        $pesertas = Peserta::all();
        $workshops = Workshop::withCount('registrasi')->get();

        return view('registrasi.edit', compact(
            'registrasi',
            'pesertas',
            'workshops'
        ));
    }

    public function update(Request $request, Registrasi $registrasi)
    {
        $validated = $request->validate([
            'peserta_id' => 'required|exists:peserta,id',
            'workshop_id' => 'required|exists:workshop,id',
            'tanggal_daftar' => 'required|date',
            'status_hadir' => 'required|in:Terdaftar,Hadir,Tidak Hadir',
        ]);

        DB::transaction(function () use ($validated, $registrasi) {

            $workshop = Workshop::whereKey(
                $validated['workshop_id']
            )->lockForUpdate()->firstOrFail();

            $duplikat = Registrasi::where(
                'peserta_id',
                $validated['peserta_id']
            )
            ->where('workshop_id', $validated['workshop_id'])
            ->where('id', '!=', $registrasi->id)
            ->exists();

            if ($duplikat) {
                throw ValidationException::withMessages([
                    'peserta_id' => 'Peserta sudah terdaftar di workshop ini.',
                ]);
            }

            $jumlahPeserta = Registrasi::where(
                'workshop_id',
                $workshop->id
            )
            ->where('id', '!=', $registrasi->id)
            ->count();

            if ($jumlahPeserta >= $workshop->kuota) {
                throw ValidationException::withMessages([
                    'workshop_id' => 'Kuota workshop sudah penuh.',
                ]);
            }

            $registrasi->update($validated);
        });

        return redirect()
            ->route('registrasi.index')
            ->with('success', 'Registrasi berhasil diperbarui!');
    }

    public function destroy(Registrasi $registrasi)
    {
        $registrasi->delete();

        return redirect()
            ->route('registrasi.index')
            ->with('success', 'Registrasi berhasil dihapus!');
    }
}
