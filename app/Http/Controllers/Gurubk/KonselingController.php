<?php

namespace App\Http\Controllers\Gurubk;
use App\Http\Controllers\Controller;
use App\Models\Konseling;
use App\Models\Gurubk;
use Illuminate\Http\Request;

class KonselingController extends Controller
{
public function index()
{
    $user = auth()->user();
    $gurubkId = $user->gurubk->id;

        $konselings = Konseling::with('siswa')
        ->latest()
        ->get();

    // COUNT SESUAI GURU LOGIN
    $totalKonseling = Konseling::where('gurubk_id', $gurubkId)->count();

    $konselingPending = Konseling::where('gurubk_id', $gurubkId)
        ->where('status_pengajuan', 'pending')
        ->count();

    $konselingDiterima = Konseling::where('gurubk_id', $gurubkId)
        ->where('status_pengajuan', 'diterima')
        ->count();

    $konselingSelesai = Konseling::where('gurubk_id', $gurubkId)
        ->where('status_pengajuan', 'selesai')
        ->count();

    return view('guru-bk.konseling.index', compact(
        'konselings',
        'totalKonseling',
        'konselingPending',
        'konselingDiterima',
        'konselingSelesai'
    ));
}


        public function updateStatus(Request $request, $id)
        {
            $user = auth()->user();

            $konseling = Konseling::findOrFail($id);

            // kalau belum ada guru, langsung claim
            if (!$konseling->gurubk_id) {
                $konseling->update([
                    'gurubk_id' => $user->gurubk->id
                ]);
            }

            // kalau udah ada tapi bukan dia → block
            if ($konseling->gurubk_id != $user->gurubk->id) {
                abort(403);
            }

            $request->validate([
                'status_pengajuan' => 'required|in:pending,diterima,ditolak,selesai'
            ]);

            $konseling->update([
                'status_pengajuan' => $request->status_pengajuan
            ]);

            return back()->with('success', 'Status berhasil diupdate');
        }

    // =========================
    // PRIVATE HELPER
    // =========================
    private function authorizeGuru()
    {
        if (auth()->user()->role != 'guru_bk') {
            abort(403, 'Akses ditolak');
        }
    }

public function show($id)
{
    $konseling = Konseling::with('siswa')
        ->where('id', $id)
        ->firstOrFail();

    return view('guru-bk.konseling.show', compact('konseling'));
}

public function destroy($id)
{
    $konseling = Konseling::findOrFail($id);
    $konseling->delete();

    return redirect()->back()->with('success', 'Data berhasil dihapus');
}

}