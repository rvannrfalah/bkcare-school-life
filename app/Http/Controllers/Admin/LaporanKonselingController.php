<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Konseling;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanKonselingController extends Controller
{

public function index()
{
    $konselings = Konseling::with(['siswa', 'gurubk'])
        ->latest()
        ->get();

    // ======================
    // STATISTIK
    // ======================
    $totalKonseling = $konselings->count();
    $konselingSelesai = $konselings->where('status', 'selesai')->count();
    $konselingProses = $konselings->where('status', 'proses')->count();
    $konselingDitolak = $konselings->where('status', 'ditolak')->count();

    // ======================
    // CHART JENIS
    // ======================
    $chartJenisKonseling = [
        'akademik' => $konselings->where('jenis', 'akademik')->count(),
        'pribadi' => $konselings->where('jenis', 'pribadi')->count(),
        'sosial' => $konselings->where('jenis', 'sosial')->count(),
        'karir' => $konselings->where('jenis', 'karir')->count(),
    ];

    // ======================
    // TREN (dummy dulu biar aman)
    // ======================
    $chartTrenKonseling = [];

    // ======================
    // TABLE PER KELAS
    // ======================
    $konselingPerKelas = $konselings->groupBy(function ($item) {
        return $item->siswa->kelas . '|' . $item->siswa->jurusan;
    })->map(function ($group) {
        return (object)[
            'kelas' => $group->first()->siswa->kelas,
            'jurusan' => $group->first()->siswa->jurusan,
            'total' => $group->count(),
            'selesai' => $group->where('status', 'selesai')->count(),
            'proses' => $group->where('status', 'proses')->count(),
        ];
    });

// ======================
// PELANGGARAN (BIAR GA ERROR DULU)
// ======================
$totalPelanggaran = 0;
$pelanggaranBerat = 0;
$pelanggaranSedang = 0;
$pelanggaranRingan = 0;
$pelanggaranPerKelas = [];

$chartPelanggaranKategori = [];
$chartTrenPelanggaran = [];

// ✅ TAMBAHIN DI SINI
$chartJenisKonseling = $chartJenisKonseling ?? [
    'akademik' => 0,
    'pribadi' => 0,
    'sosial' => 0,
    'karir' => 0,
];

$chartPelanggaranKategori = $chartPelanggaranKategori ?? [
    'ringan' => 0,
    'sedang' => 0,
    'berat' => 0,
];

// ⬇️ BARU RETURN
return view('admin.laporan.index', compact(
        'konselings',
        'totalKonseling',
        'konselingSelesai',
        'konselingProses',
        'konselingDitolak',
        'chartJenisKonseling',
        'chartTrenKonseling',
        'konselingPerKelas',
        'totalPelanggaran',
        'pelanggaranBerat',
        'pelanggaranSedang',
        'pelanggaranRingan',
        'pelanggaranPerKelas',
        'chartPelanggaranKategori',
        'chartTrenPelanggaran'
    ));
}

    public function pdf()
    {
        $konselings = Konseling::with(['siswa', 'gurubk'])
            ->latest()
            ->get();

        $pdf = Pdf::loadView('admin.laporan.konseling', compact('konselings'));

        return $pdf->download('laporan-konseling-admin.pdf');
    }
}