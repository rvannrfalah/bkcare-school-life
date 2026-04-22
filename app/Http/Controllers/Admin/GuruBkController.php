<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Gurubk;
use Barryvdh\DomPDF\Facade\Pdf;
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

                $gurubk = $query->paginate(10);
                $totalGuruBk = Gurubk::count();

            return view('admin.data-guru.index', compact('gurubk', 'totalGuruBk'));
        }
        
    public function create()
    {
        return view('admin.data-guru.tambah');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_gurubk' => 'required',
            'nip' => 'required',
            'no_hp' => 'required',
            'email' => 'required|email|unique:gurubks,email',
            'jk' => 'required',
            'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required',
            'pendidikan_terakhir' => 'required'
        ]);
        // upload gambar
        $image = 'default.jpg';
        if ($request->hasFile('image')) {
            $image = $request->file('image')->store('gurubk', 'public');
        }

        // buat username
        $username = Str::slug($request->nama_gurubk) . rand(1000,9999);

        // password random
        $passwordPlain = 'guru' . rand(1000,9999);

        // simpan ke users
        $user = User::create([
            'username' => $username,
            'password' => Hash::make($passwordPlain),
            'role' => 'guru_bk'
        ]);

        // simpan ke gurubk
        Gurubk::create([
            'user_id' => $user->id,
            'nama_gurubk' => $request->nama_gurubk,
            'nip' => $request->nip,
            'no_hp' => $request->no_hp,
            'email' => $request->email,
            'jk' => $request->jk,
            'image' => $image,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'alamat' => $request->alamat,
            'pendidikan_terakhir' => $request->pendidikan_terakhir,
            'password_plain' => $passwordPlain 
        ]);

        return redirect()->route('data-guru.index')
            ->with('success', 'Data Guru BK berhasil ditambahkan!')
            ->with('akun', [
                'username' => $username,
                'password' => $passwordPlain
            ]);

    }

    public function edit($id)
    {
        $gurubk = Gurubk::findOrFail($id);
        return view('admin.data-guru.edit', compact('gurubk'));
    }


    public function update(Request $request, $id)
    {
        $gurubk = Gurubk::findOrFail($id);

        $request->validate([
            'nama_gurubk' => 'required',
            'nip' => 'required',
            'no_hp' => 'required',
            'email' => 'required|email|unique:gurubks,email,' . $gurubk->id,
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

        if ($gurubk->user) {

            // generate username baru dari nama
            $username = Str::slug($request->nama_gurubk) . rand(1000,9999);

            // generate password baru
            $passwordPlain = 'guru' . rand(1000,9999);

            // update ke tabel users
            $gurubk->user->update([
                'username' => $username,
                'password' => Hash::make($passwordPlain)
            ]);

            // simpan password asli (biar bisa ditampilkan di PDF)
            $gurubk->update([
                'password_plain' => $passwordPlain
            ]);
        }

        return redirect()->route('data-guru.index')
            ->with('success', 'Data Guru BK berhasil diupdate!');
    }

    // DETAIL
    public function show($id)
{
    $gurubk = \App\Models\Gurubk::findOrFail($id);
    return view('admin.data-guru.detail', compact('gurubk'));
}

    //  HAPUS
    public function destroy($id)
    {
        $gurubk = Gurubk::findOrFail($id);

        if ($gurubk->user) {
            $gurubk->user->delete();
        }

        $gurubk->delete();

        return redirect()->route('data-guru.index')
            ->with('success', 'Data Guru BK berhasil dihapus!');
    }

        public function cetakPdf($id)
        {
            $gurubk = Gurubk::with('user')->findOrFail($id);

            $pdf = Pdf::loadView('admin.data-guru.pdf', compact('gurubk'));

            return $pdf->download('data-guru-'.$gurubk->nama_gurubk.'.pdf');
        }

}