<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Konseling;
use App\Models\Siswa;
use App\Models\Pelanggaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KonselingController extends Controller
{
    public function create()
    {
        $user = Auth::user();
        $siswa = $user->siswa;

        $konseling  = Konseling::where('siswa_id', $siswa->id)->count();

        $totalPelanggaran = Pelanggaran::where('siswas_id', $siswa->id)
            ->sum('point_pelanggaran');

        $sisaPoint = max(0, 100 - $totalPelanggaran);

        return view('siswa.konseling.create', compact(
            'konseling',
            'sisaPoint',
            'totalPelanggaran'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kategori_masalah' => 'required',
            'keluhan' => 'required',
            'metode_konseling' => 'required|in:online,offline' 
        ]);

        $siswa = Siswa::where('user_id', Auth::id())->firstOrFail();

        Konseling::create([
            'siswa_id' => $siswa->id,
            'tanggal_pengajuan' => now(),
            'kategori_masalah' => $request->kategori_masalah,
            'keluhan' => $request->keluhan,
            'metode_konseling' => $request->metode_konseling, 
            'status_pengajuan' => 'pending'
        ]);

        return redirect()->route('siswa.dashboard')
            ->with('konseling_success','Pengajuan berhasil dikirim!');
    }

    public function riwayat()
    {
        $user = auth()->user();
        $siswa = Siswa::where('user_id', $user->id)->first();

        $riwayat = Konseling::where('siswa_id', $siswa->id)
            ->latest()
            ->paginate(10);

        return view('siswa.konseling.riwayat', compact('riwayat'));
    }
}