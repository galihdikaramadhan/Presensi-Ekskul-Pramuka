<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;

class SiswaController extends Controller
{
    // Tampilkan form tambah data
    public function create()
    {
        return view('siswa.create');
    }

    // Simpan data dari form
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'nama' => 'required|string|max:255',
            'kelas' => 'required|string|max:100',
            'sangga' => 'required|string|max:100',
            'rfid'  => 'required|string|unique:siswas,rfid',
        ]);

        // Simpan ke database
        Siswa::create([
            'nama' => $request->nama,
            'kelas' => $request->kelas,
            'sangga' => $request->sangga,
            'rfid' => $request->rfid,
        ]);

        return redirect()->route('siswa.create')->with('success', 'Data siswa berhasil ditambahkan!');
    }
}
