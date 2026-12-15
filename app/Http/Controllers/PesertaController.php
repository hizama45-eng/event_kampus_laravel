<?php

namespace App\Http\Controllers;

use App\Models\Peserta;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PesertaController extends Controller
{
    public function index()
    {
        $pesertas = Peserta::with('badge')
            ->latest()
            ->paginate(10);

        return view('peserta.index', compact('pesertas'));
    }

    public function create()
    {
        return view('peserta.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|max:255|unique:peserta,email',
            'nama_peserta' => 'required|string|max:255',
            'instansi' => 'required|string|max:150',
            'no_wa' => 'required|string|max:20',
        ]);

        Peserta::create($validated);

        return redirect()
            ->route('peserta.index')
            ->with('success', 'Peserta berhasil ditambahkan!');
    }

    public function show(Peserta $peserta)
    {
        $peserta->load(['badge', 'registrasi.workshop']);

        return view('peserta.show', compact('peserta'));
    }

    public function edit(Peserta $peserta)
    {
        return view('peserta.edit', compact('peserta'));
    }

    public function update(Request $request, Peserta $peserta)
    {
        $validated = $request->validate([
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('peserta', 'email')
                    ->ignore($peserta->id),
            ],
            'nama_peserta' => 'required|string|max:255',
            'instansi' => 'required|string|max:150',
            'no_wa' => 'required|string|max:20',
        ]);

        $peserta->update($validated);

        return redirect()
            ->route('peserta.index')
            ->with('success', 'Data peserta berhasil diperbarui!');
    }

    public function destroy(Peserta $peserta)
    {
        $peserta->delete();

        return redirect()
            ->route('peserta.index')
            ->with('success', 'Peserta berhasil dihapus!');
    }
}
