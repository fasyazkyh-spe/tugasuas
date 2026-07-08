<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;

class PendaftaranController extends Controller
{
    public function index()
    {
        $jadwals = Jadwal::with('dokter')->get();

        return view('pasien.pendaftaran.index', compact('jadwals'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'jadwal_id' => 'required|exists:jadwals,id',
        ]);
        

        $nomor = 'A' . str_pad(
            Pendaftaran::count() + 1,
            3,
            '0',
            STR_PAD_LEFT
        );

        Pendaftaran::create([
    'user_id' => auth()->id(),
    'jadwal_id' => $request->jadwal_id,
    'nomor_antrean' => $nomor,
    'tanggal_kunjungan' => now()->toDateString(),
    'status' => 'Menunggu',
]);

        return redirect()->back()
            ->with('success', 'Pendaftaran berhasil. Nomor antrean Anda: ' . $nomor);
    }
    public function riwayat()
{
    $pendaftarans = Pendaftaran::with('jadwal.dokter')
        ->where('user_id', auth()->id())
        ->latest()
        ->get();

    return view('pasien.pendaftaran.riwayat', compact('pendaftarans'));
}
}

