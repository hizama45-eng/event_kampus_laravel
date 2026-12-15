<?php

namespace App\Http\Controllers;

use App\Models\Peserta;
use App\Models\BadgePeserta;
use App\Models\Workshop;
use App\Models\Registrasi;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPeserta = Peserta::count();

        $totalBadge = BadgePeserta::count();

        $totalWorkshop = Workshop::count();

        $totalRegistrasi = Registrasi::count();

        $registrasiTerbaru = Registrasi::with([
            'peserta',
            'workshop'
        ])
        ->latest()
        ->take(5)
        ->get();

        return view('dashboard', compact(
            'totalPeserta',
            'totalBadge',
            'totalWorkshop',
            'totalRegistrasi',
            'registrasiTerbaru'
        ));
    }
}
