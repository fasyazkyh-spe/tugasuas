<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dokter;
use App\Models\Jadwal;
use App\Models\Pendaftaran;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $dokter = Dokter::count();
        $jadwal = Jadwal::count();
        $pendaftaran = Pendaftaran::count();
        $pasien = User::where('role', 'pasien')->count();

        $pendaftaranTerbaru = Pendaftaran::with([
        'user',
        'jadwal.dokter'
    ])
    ->latest()
    ->take(5)
    ->get();

        return view('admin.dashboard', compact(
            'dokter',
            'jadwal',
            'pendaftaran',
            'pasien',
            'pendaftaranTerbaru'
        ));
    }
}