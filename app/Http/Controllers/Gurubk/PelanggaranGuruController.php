<?php

namespace App\Http\Controllers\Gurubk;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pelanggaran;
use App\Models\Siswa;
use Illuminate\Support\Facades\Auth;

class PelanggaranGuruController extends Controller
{
public function index()
{
    $siswas = \App\Models\Siswa::all();
    $kelasList = \App\Models\Siswa::select('kelas')->distinct()->pluck('kelas');
    $siswas = Siswa::withCount('pelanggarans')
        ->withSum('pelanggarans', 'point_pelanggaran')
        ->get();

    $gurubk = Auth::user()->gurubk;


    return view('guru-bk.pelanggaran.index', compact('siswas', 'kelasList','gurubk'));
}

public function store(Request $request)
{
    $request->validate([
        'siswas_id' => 'required|exists:siswas,id',
        'jenis_pelanggaran' => 'required',
        'point_pelanggaran' => 'required'
    ]);

    // Ambil data siswa
    $siswa = Siswa::findOrFail($request->siswas_id);

    // 🔥 ambil data gurubk dari user login
    $gurubk = Auth::user()->gurubk;

    // ❗ kalau belum ada relasi
    if (!$gurubk) {
        return back()->with('error', 'Data Guru BK tidak ditemukan');
    }

    // Simpan pelanggaran 
    Pelanggaran::create([
        'gurubks_id'        => $gurubk->id, // ✅ FIX DI SINI
        'siswas_id'         => $siswa->id,
        'walikelas_id'      => $siswa->walikelas_id,
        'nama_siswa'        => $siswa->nama_siswa,
        'kelas'             => $siswa->kelas,
        'jurusan'           => $siswa->jurusan,
        'jk'                => $siswa->jk,
        'no_hp_siswa'       => $siswa->no_hp,
        'jenis_pelanggaran' => $request->jenis_pelanggaran,
        'point_pelanggaran' => $request->point_pelanggaran,
        'no_hp_ortu'        => $siswa->no_hp_ortu ?? '-',
    ]);

    // Kurangi total_point 
    $siswa->point -= (int) $request->point_pelanggaran;
    $siswa->save();

    return back()->with('success', 'Pelanggaran berhasil ditambahkan dan total point siswa diperbarui');
}
}