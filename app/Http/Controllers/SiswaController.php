<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index()
    {
        $siswa = Siswa::all();
        return view('siswa.index', compact('siswa'));
    }

    public function create()
    {
        $kelas = \App\Models\Kelas::all();
        return view('siswa.create', compact('kelas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nis'       => 'required|unique:siswa,nis',
            'nama'      => 'required',
            'kelas_id'  => 'required',
            'foto_wajah' => 'nullable|image|max:2048',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto_wajah')) {
            $fotoPath = $request->file('foto_wajah')->store('foto_siswa', 'public');
        }

        Siswa::create([
            'nis'          => $request->nis,
            'nama'         => $request->nama,
            'kelas_id'     => $request->kelas_id,
            'foto_wajah'   => $fotoPath,
            'face_encoding' => '',
        ]);

        return redirect()->route('siswa.index')->with('success', 'Siswa berhasil ditambahkan!');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $siswa = Siswa::findOrFail($id);
        $kelas = \App\Models\Kelas::all();
        return view('siswa.edit', compact('siswa', 'kelas'));
    }


    public function update(Request $request, string $id)
    {
        $siswa = Siswa::findOrFail($id);

        $request->validate([
            'nis'        => 'required|unique:siswa,nis,' . $id,
            'nama'       => 'required',
            'kelas_id'   => 'required',
            'foto_wajah' => 'nullable|image|max:2048',
        ]);

        $fotoPath = $siswa->foto_wajah;
        if ($request->hasFile('foto_wajah')) {
            $fotoPath = $request->file('foto_wajah')->store('foto_siswa', 'public');
        }

        $siswa->update([
            'nis'        => $request->nis,
            'nama'       => $request->nama,
            'kelas_id'   => $request->kelas_id,
            'foto_wajah' => $fotoPath,
        ]);

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil diupdate!');
    }

    public function destroy(string $id)
    {
        $siswa = Siswa::findOrFail($id);
        $siswa->delete();

        return redirect()->route('siswa.index')->with('success', 'Siswa berhasil dihapus!');
    }

    public function daftarWajah()
    {
        $siswa = Siswa::all();
        return view('siswa.daftar-wajah', compact('siswa'));
    }

    public function simpanEncoding(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);
        $siswa->face_encoding = json_encode($request->encoding);
        $siswa->save();

        return response()->json(['success' => true]);
    }

    public function getEncodings()
    {
        $siswa = Siswa::whereNotNull('face_encoding')
            ->where('face_encoding', '!=', '')
            ->get(['id', 'nama', 'face_encoding']);
        return response()->json($siswa);
    }
}
