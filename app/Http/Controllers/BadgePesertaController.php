<?php

namespace App\Http\Controllers;

use App\Models\BadgePeserta;
use App\Models\Peserta;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class BadgePesertaController extends Controller
{
    public function index()
    {
        $badges = BadgePeserta::with('peserta')
            ->latest()
            ->paginate(10);

        return view('badge.index', compact('badges'));
    }

    public function create()
    {
        $pesertas = Peserta::whereDoesntHave('badge')->get();

        return view('badge.create', compact('pesertas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'peserta_id' => 'required|exists:peserta,id|unique:badge_peserta,peserta_id',
            'kode_badge' => 'required|string|max:30|unique:badge_peserta,kode_badge',
            'kategori_tiket' => 'required|string|max:30',
            'foto_id' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('foto_id')) {
            $validated['foto_id'] = $request->file('foto_id')
                ->store('badge', 'public');
        }

        BadgePeserta::create($validated);

        return redirect()
            ->route('badge.index')
            ->with('success', 'Badge peserta berhasil dibuat!');
    }

    public function show(BadgePeserta $badge)
    {
        $badge->load('peserta');

        return view('badge.show', compact('badge'));
    }

    public function edit(BadgePeserta $badge)
    {
        $pesertas = Peserta::whereDoesntHave('badge')
            ->orWhere('id', $badge->peserta_id)
            ->get();

        return view('badge.edit', compact('badge', 'pesertas'));
    }

    public function update(Request $request, BadgePeserta $badge)
    {
        $validated = $request->validate([
            'peserta_id' => [
                'required',
                'exists:peserta,id',
                Rule::unique('badge_peserta', 'peserta_id')
                    ->ignore($badge->id),
            ],
            'kode_badge' => [
                'required',
                'string',
                'max:30',
                Rule::unique('badge_peserta', 'kode_badge')
                    ->ignore($badge->id),
            ],
            'kategori_tiket' => 'required|string|max:30',
            'foto_id' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('foto_id')) {
            if ($badge->foto_id) {
                Storage::disk('public')->delete($badge->foto_id);
            }

            $validated['foto_id'] = $request->file('foto_id')
                ->store('badge', 'public');
        }

        $badge->update($validated);

        return redirect()
            ->route('badge.index')
            ->with('success', 'Badge berhasil diperbarui!');
    }

    public function destroy(BadgePeserta $badge)
    {
        if ($badge->foto_id) {
            Storage::disk('public')->delete($badge->foto_id);
        }

        $badge->delete();

        return redirect()
            ->route('badge.index')
            ->with('success', 'Badge berhasil dihapus!');
    }
}
