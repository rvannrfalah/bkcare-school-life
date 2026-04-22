<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\WaliKelas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Hash;

class SiswaController extends Controller
{
        public function index(Request $request)
        {
            $query = Siswa::query();

            // FILTER KELAS (X, XI, XII)
            if ($request->kelas) {
                $query->where('kelas', 'like', $request->kelas);
            }

            // FILTER JURUSAN
            if ($request->jurusan) {
                $query->where('jurusan', 'like', '% ' . $request->jurusan . ' %');
            }

            // SEARCH
            if ($request->search) {
                $query->where(function ($q) use ($request) {
                    $q->where('nama_siswa', 'like', '%' . $request->search . '%')
                    ->orWhere('nipd', 'like', '%' . $request->search . '%')
                    ->orWhere('nisn', 'like', '%' . $request->search . '%')
                    ->orWhere('kelas', 'like', '%' . $request->search . '%');
                });
            }

            $siswa = $query->get();
            $totalSiswa = $siswa->count();

            return view('admin.data-siswa.index', compact('siswa', 'totalSiswa'));
        }

    public function create()
    {
        $walikelas = WaliKelas::all();
        $users = User::where('role', 'siswa')->get(); 

        return view('admin.data-siswa.tambah', compact('walikelas', 'users'));
    }

public function store(Request $request)
{
    $request->validate([
        'walikelas_id' => 'required|exists:walikelas,id',
        'nama_siswa' => 'required',
        'nipd' => 'required|string|unique:siswas,nipd',
        'nisn' => 'required|string|unique:siswas,nisn',
        'kelas' => 'required',
        'jurusan' => 'required',
        'alamat' => 'required',
        'email' => 'required|email',
        'no_hp' => 'required',
        'no_hp_ortu' => 'required',
        'tempat_lahir' => 'required',
        'tanggal_lahir' => 'required|date',
        'jk' => 'required|in:L,P',
    ]);

    // username dari nama
    $username = Str::slug($request->nama_siswa);

    // anti duplikat username
    while (User::where('username', $username)->exists()) {
        $username = Str::slug($request->nama_siswa) . rand(100,999);
    }

    // password random
    $plainPassword = Str::random(8);

    // simpan user
    $user = User::create([
        'username' => $username,
        'password' => Hash::make($plainPassword),
        'role' => 'siswa'
    ]);

    // simpan siswa
    $siswa = Siswa::create([
        'user_id' => $user->id,
        'walikelas_id' => $request->walikelas_id,
        'nama_siswa' => $request->nama_siswa,
        'nipd' => $request->nipd,
        'nisn' => $request->nisn,
        'kelas' => $request->kelas,
        'jurusan' => $request->jurusan,
        'jk' => $request->jk,
        'tempat_lahir' => $request->tempat_lahir,
        'tanggal_lahir' => $request->tanggal_lahir,
        'email' => $request->email,
        'no_hp' => $request->no_hp,
        'no_hp_ortu' => $request->no_hp_ortu,
        'alamat' => $request->alamat,
        'password_plain' => $plainPassword
    ]);

    return redirect()->route('data-siswa.index')
        ->with('success', "Data siswa berhasil ditambahkan!");
}

        public function edit($id)
        {
            $siswa = Siswa::findOrFail($id);
            $walikelas = WaliKelas::all();

            return view('admin.data-siswa.edit', compact('siswa', 'walikelas'));
        }

public function update(Request $request, $id)
{
    $siswa = Siswa::findOrFail($id);

    $request->validate([
        'walikelas_id' => 'required|exists:walikelas,id',
        'nama_siswa' => 'required',
        'nipd' => 'required|unique:siswas,nipd,' . $id,
        'nisn' => 'required|unique:siswas,nisn,' . $id,
        'kelas' => 'required',
        'jurusan' => 'required',
        'alamat' => 'required',
        'email' => 'required|email',
        'no_hp' => 'required',
        'no_hp_ortu' => 'required',
        'tempat_lahir' => 'required',
        'tanggal_lahir' => 'required|date',
        'jk' => 'required|in:L,P',
    ]);

    // update
    $siswa->update([
        'walikelas_id' => $request->walikelas_id,
        'nama_siswa' => $request->nama_siswa,
        'nipd' => $request->nipd,
        'nisn' => $request->nisn,
        'kelas' => $request->kelas,
        'jurusan' => $request->jurusan,
        'alamat' => $request->alamat,
        'email' => $request->email,
        'no_hp' => $request->no_hp,
        'no_hp_ortu' => $request->no_hp_ortu,
        'tempat_lahir' => $request->tempat_lahir,
        'tanggal_lahir' => $request->tanggal_lahir,
        'jk' => $request->jk,
    ]);

    // update username
    $user = User::find($siswa->user_id);

    if ($user) {
        $username = Str::slug($request->nama_siswa);

        // anti duplikat
        while (User::where('username', $username)
            ->where('id', '!=', $user->id)
            ->exists()) {
            $username = Str::slug($request->nama_siswa) . rand(100,999);
        }

        $user->update([
            'username' => $username
        ]);
    }

    return redirect()->route('data-siswa.index')
        ->with('success', 'Data Siswa berhasil diupdate!');
}

public function show($id)
{
    $siswa = Siswa::with('user', 'walikelas')->findOrFail($id);
    return view('admin.data-siswa.detail', compact('siswa'));
}

    public function destroy($id)
    {
        Siswa::destroy($id);

        return redirect()->route('data-siswa.index')
            ->with('success', 'Data Siswa berhasil dihapus!');
    }



public function exportPdf($id)
{
    $siswa = Siswa::with('user')->findOrFail($id);

    $pdf = Pdf::loadView('admin.data-siswa.pdf', compact('siswa'))
        ->setPaper('A4', 'portrait');

    return $pdf->download('akun_siswa_'.$siswa->nama_siswa.'.pdf');
}
}