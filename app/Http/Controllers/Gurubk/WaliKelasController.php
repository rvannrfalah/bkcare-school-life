<?php

namespace App\Http\Controllers\Gurubk;
use App\Http\Controllers\Controller;
use App\Models\WaliKelas;
use Illuminate\Http\Request;

class WaliKelasController extends Controller
{
        public function index(Request $request)
        {
            $query = WaliKelas::query();

            // FILTER JK
            if ($request->jk) {
                $query->where('jk', $request->jk);
            }

            // SEARCH
            if ($request->search) {
                $query->where(function ($q) use ($request) {
                    $q->where('nama_guru', 'like', '%' . $request->search . '%')
                    ->orWhere('nip', 'like', '%' . $request->search . '%')
                    ->orWhere('email', 'like', '%' . $request->search . '%');
                });
            }

            $walikelas = $query->get();
            $totalWaliKelas = $walikelas->count();

            return view('guru-bk.data-wali-kelas.index', compact('walikelas', 'totalWaliKelas'));
        }


    public function edit($id)
    {
        $walikelas = WaliKelas::findOrFail($id);
        return view('guru-bk.data-wali-kelas.edit', compact('walikelas'));
    }


public function update(Request $request, $id)
{
    $walikelas = WaliKelas::findOrFail($id);

    $request->validate([
        'nama_guru' => 'required',
        'nip' => 'required',
        'no_hp' => 'required',
        'email' => 'required|email',
        'alamat' => 'required',
        'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        'jk' => 'required'
    ]);

    $data = $request->except('image');

    if ($request->hasFile('image')) {
        $data['image'] = $request->file('image')->store('walikelas', 'public');
    }


    $walikelas->update($data);

    return redirect()->route('guru-bk.data-wali-kelas.index')
        ->with('success', 'Data Wali Kelas berhasil diupdate!');
}

    // DETAIL
    public function show($id)
{
    $walikelas = \App\Models\WaliKelas::findOrFail($id);
    return view('guru-bk.data-wali-kelas.detail', compact('walikelas'));
}

}