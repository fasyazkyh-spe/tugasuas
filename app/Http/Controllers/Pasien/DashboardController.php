<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPendaftaran = Pendaftaran::where('user_id', auth()->id())->count();

        $pendaftaranTerakhir = Pendaftaran::where('user_id', auth()->id())
            ->latest()
            ->first();

        return view('pasien.dashboard', compact(
            'totalPendaftaran',
            'pendaftaranTerakhir'
        ));
    }
}