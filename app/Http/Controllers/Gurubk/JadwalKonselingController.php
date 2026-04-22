<?php

namespace App\Http\Controllers\Gurubk;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Konseling;
use App\Models\Siswa;

class JadwalKonselingController extends Controller
{
    public function index()
    {
        $gurubk = auth()->user()->gurubk;

        if (!$gurubk) {
            return redirect()->back()->with('error', 'Data guru BK tidak ditemukan');
        }

        $jadwal = Konseling::with('siswa')
            ->where('gurubk_id', $gurubk->id)
            ->orderBy('tanggal_pengajuan', 'asc')
            ->get();

        $siswa = Siswa::all();

        return view('guru-bk.konseling.jadwal', compact('jadwal', 'siswa'));
    }

    public function create()
    {
        $gurubk = auth()->user()->gurubk;

        $jadwal = \App\Models\Konseling::with('siswa')
            ->where('gurubk_id', $gurubk->id)
            ->orderBy('tanggal_pengajuan', 'asc')
            ->get();

        $siswa = \App\Models\Siswa::all();

        return view('guru-bk.konseling.jadwal', compact('jadwal', 'siswa'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required',
            'kategori_masalah' => 'required',
            'tanggal_pengajuan' => 'required|date',
            'metode_konseling' => 'required',
        ]);

        $gurubk = auth()->user()->gurubk;

        if (!$gurubk) {
            return response()->json(['error' => 'Data guru BK tidak ditemukan'], 404);
        }

        Konseling::create([
            'gurubk_id' => $gurubk->id,
            'siswa_id' => $request->siswa_id,
            'kategori_masalah' => $request->kategori_masalah,
            'tanggal_pengajuan' => $request->tanggal_pengajuan,
            'metode_konseling' => $request->metode_konseling,
            'status_pengajuan' => 'belum'
        ]);

        return response()->json(['success' => true]);
    }
}