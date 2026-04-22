<?php

namespace App\Http\Controllers\Gurubk;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Gurubk;
use App\Models\Siswa;
use App\Models\WaliKelas;
use App\Models\Konseling;

class DashboardGuruController extends Controller
{
    public function index()
    {
        $totalGuru = Gurubk::count();
        $totalSiswa = Siswa::count();
        $totalWali = WaliKelas::count();
        $totalKonseling = Konseling::count();

        $konselingPending = Konseling::where('status_pengajuan', 'pending')->count();
        $konselingDiproses = Konseling::where('status_pengajuan', 'diproses')->count();
        $konselingSelesai = Konseling::where('status_pengajuan', 'selesai')->count();

        return view('guru-bk.dashboard', compact(
            'totalGuru',
            'totalSiswa',
            'totalWali',
            'totalKonseling',
            'konselingPending',
            'konselingDiproses',
            'konselingSelesai'
        ));
    }

    public function dataGuru()
    {
        return view('guru-bk.data-guru.index');
    }

    public function dataSiswa()
    {
        return view('guru-bk.data-siswa.index');
    }

    public function dataWali()
    {
        return view('guru-bk.data-wali-kelas.index');
    }

        public function riwayat()
    {
        return view('guru-bk.pelanggaran.riwayat');
    }

    public function daftar()
    {
        return view('guru-bk.pelanggaran.daftar');
    }

    public function suratpanggilan()
    {
        return view('guru-bk.pelanggaran.suratpanggilan');
    }
}