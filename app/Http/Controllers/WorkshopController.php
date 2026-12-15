<?php

namespace App\Http\Controllers;

use App\Models\Workshop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class WorkshopController extends Controller
{
    public function index()
    {
        $workshops = Workshop::withCount('registrasi')
            ->latest()
            ->paginate(10);

        return view('workshop.index', compact('workshops'));
    }

    public function create()
    {
        return view('workshop.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_sesi' => 'required|string|max:20|unique:workshop,kode_sesi',
            'judul_workshop' => 'required|string|max:255',
            'pembicara' => 'required|string|max:255',
            'kuota' => 'required|integer|min:1',
            'poster' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('poster')) {
            $validated['poster'] = $request->file('poster')
                ->store('poster', 'public');
        }

        Workshop::create($validated);

        return redirect()
            ->route('workshop.index')
            ->with('success', 'Workshop berhasil ditambahkan!');
    }

    public function show(Workshop $workshop)
    {
        $workshop->load('peserta');

        return view('workshop.show', compact('workshop'));
    }

    public function edit(Workshop $workshop)
    {
        return view('workshop.edit', compact('workshop'));
    }

    public function update(Request $request, Workshop $workshop)
    {
        $validated = $request->validate([
            'kode_sesi' => [
                'required',
                'string',
                'max:20',
                Rule::unique('workshop', 'kode_sesi')
                    ->ignore($workshop->id),
            ],
            'judul_workshop' => 'required|string|max:255',
            'pembicara' => 'required|string|max:255',
            'kuota' => 'required|integer|min:1',
            'poster' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('poster')) {
            if ($workshop->poster) {
                Storage::disk('public')->delete($workshop->poster);
            }

            $validated['poster'] = $request->file('poster')
                ->store('poster', 'public');
        }

        $workshop->update($validated);

        return redirect()
            ->route('workshop.index')
            ->with('success', 'Workshop berhasil diperbarui!');
    }

    public function destroy(Workshop $workshop)
    {
        if ($workshop->registrasi()->exists()) {
            return back()->with(
                'error',
                'Workshop masih memiliki peserta terdaftar.'
            );
        }

        if ($workshop->poster) {
            Storage::disk('public')->delete($workshop->poster);
        }

        $workshop->delete();

        return redirect()
            ->route('workshop.index')
            ->with('success', 'Workshop berhasil dihapus!');
    }
}
