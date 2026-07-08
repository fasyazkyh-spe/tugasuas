<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;

class PendaftaranController extends Controller
{
    public function index()
    {
        $pendaftarans = Pendaftaran::with([
            'user',
            'jadwal.dokter'
        ])->latest()->get();

        return view('admin.pendaftaran.index', compact('pendaftarans'));
    }

    public function edit(Pendaftaran $pendaftaran)
    {
        return view('admin.pendaftaran.edit', compact('pendaftaran'));
    }

    public function update(Request $request, Pendaftaran $pendaftaran)
    {
        $request->validate([
            'status' => 'required'
        ]);

        $pendaftaran->update([
            'status' => $request->status
        ]);

        return redirect()
            ->route('admin.pendaftaran.index')
            ->with('success', 'Status berhasil diperbarui.');
    }
}