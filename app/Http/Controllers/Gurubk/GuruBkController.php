<?php

namespace App\Http\Controllers\Gurubk;
use App\Http\Controllers\Controller;
use App\Models\Gurubk;
use Illuminate\Http\Request;

class GuruBkController extends Controller
{
        public function index(Request $request)
        {
            $query = Gurubk::query();

            // FILTER JK
            if ($request->jk) {
                $query->where('jk', $request->jk);
            }

            // SEARCH
            if ($request->search) {
                $query->where(function ($q) use ($request) {
                    $q->where('nama_gurubk', 'like', '%' . $request->search . '%')
                    ->orWhere('nip', 'like', '%' . $request->search . '%')
                    ->orWhere('email', 'like', '%' . $request->search . '%');
                });
            }

            $gurubk = $query->get();
            $totalGuruBk = $gurubk->count();

            return view('guru-bk.data-guru.index', compact('gurubk', 'totalGuruBk'));
        }

    public function edit($id)
    {
        $gurubk = Gurubk::findOrFail($id);
        return view('guru-bk.data-guru.edit', compact('gurubk'));
    }


public function update(Request $request, $id)
{
    $gurubk = Gurubk::findOrFail($id);

    $request->validate([
        'nama_gurubk' => 'required',
        'nip' => 'required',
        'no_hp' => 'required',
        'email' => 'required|email',
        'jk' => 'required',
        'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        'tempat_lahir' => 'required',
        'tanggal_lahir' => 'required|date',
        'alamat' => 'required',
        'pendidikan_terakhir' => 'required'
    ]);

    $data = $request->except('image');

    if ($request->hasFile('image')) {
        $data['image'] = $request->file('image')->store('gurubk', 'public');
    }

    $gurubk->update($data);

    return redirect()->route('guru-bk.data-guru.index')
        ->with('success', 'Data Guru BK berhasil diupdate!');
}

    // DETAIL
    public function show($id)
{
    $gurubk = \App\Models\Gurubk::findOrFail($id);
    return view('guru-bk.data-guru.detail', compact('gurubk'));
}

}