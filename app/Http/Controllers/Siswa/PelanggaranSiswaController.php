<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Siswa;
use App\Models\Pelanggaran;

class PelanggaranSiswaController extends Controller
{
    /**
     * Menampilkan daftar pelanggaran siswa yang sedang login
     */
    public function index()
    {
        // Ambil user yang sedang login
        $user = Auth::user();

        // Ambil data siswa berdasarkan user_id
        $siswa = Siswa::where('user_id', $user->id)->first();

        // Jika tidak ditemukan data siswa
        if (!$siswa) {
            return redirect()->back()->with('error', 'Data siswa tidak ditemukan.');
        }

        // Ambil semua pelanggaran siswa (urut terbaru)
        $pelanggarans = Pelanggaran::where('siswas_id', $siswa->id)
            ->latest()
            ->get();

        // Hitung total point pelanggaran
        $totalPoint = $pelanggarans->sum('point_pelanggaran');

        return view('siswa.pelanggaran', compact('siswa','pelanggarans','totalPoint'
        ));
    }
}