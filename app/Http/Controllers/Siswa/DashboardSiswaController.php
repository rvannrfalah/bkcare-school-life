<?php

namespace App\Http\Controllers\Siswa;
use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\Konseling;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class DashboardSiswaController extends Controller
{

    public function index()
            {
                $siswa = Siswa::where('user_id', Auth::id())->first();

                $konseling = null;
                $riwayat = collect();
                $jumlahPengajuan = 0;

                if ($siswa) {

                    // konseling yang masih aktif (BELUM selesai)
                    $konseling = Konseling::where('siswa_id', $siswa->id)
                                    ->where('status_pengajuan', '!=', 'selesai')
                                    ->latest()
                                    ->first();

                    // riwayat (5 terakhir)
                    $riwayat = Konseling::where('siswa_id', $siswa->id)
                                    ->latest()
                                    ->take(5)
                                    ->get();

                     $jumlahPengajuan = Konseling::where('siswa_id', $siswa->id)->count();   
                }

                return view('siswa.dashboard', compact('siswa','konseling','riwayat','jumlahPengajuan'));
            }

}
