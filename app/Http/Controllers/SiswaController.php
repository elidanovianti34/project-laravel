<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;

class SiswaController extends Controller
{
    // =====================
    // TAMPIL DATA SISWA
    // =====================
    public function index()
    {
        $data = Siswa::all();
        return view('siswa.index', compact('data'));
    }

    // =====================
    // FORM TAMBAH SISWA
    // =====================
    public function create()
    {
        return view('siswa.create');
    }

    // =====================
    // SIMPAN DATA SISWA
    // =====================
    public function store(Request $request)
    {
        Siswa::create([
            'nis'            => $request->nis,
            'id_kelas'       => $request->id_kelas,
            'nama'           => $request->nama,
            'jenis_kelamin'  => $request->jenis_kelamin,
            'alamat'         => $request->alamat,
            'no_telp'        => $request->no_telp,
        ]);

        return redirect()->route('siswa.index')
            ->with('success', 'Data siswa berhasil ditambahkan');
    }

    // =====================
    // FORM EDIT SISWA
    // =====================
    public function edit($id)
    {
        $siswa = Siswa::findOrFail($id);
        return view('siswa.edit', compact('siswa'));
    }

    // =====================
    // UPDATE DATA SISWA
    // =====================
    public function update(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);

        $siswa->update([
            'nis'            => $request->nis,
            'id_kelas'       => $request->id_kelas,
            'nama'           => $request->nama,
            'jenis_kelamin'  => $request->jenis_kelamin,
            'alamat'         => $request->alamat,
            'no_telp'        => $request->no_telp,
        ]);

        return redirect()->route('siswa.index')
            ->with('success', 'Data siswa berhasil diupdate');
    }

    // =====================
    // HAPUS DATA SISWA
    // =====================
    public function destroy($id)
    {
        Siswa::findOrFail($id)->delete();

        return redirect()->route('siswa.index')
            ->with('success', 'Data siswa berhasil dihapus');
    }
}
