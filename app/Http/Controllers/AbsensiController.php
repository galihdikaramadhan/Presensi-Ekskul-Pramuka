<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Absensi;
use App\Models\Siswa;
use Carbon\Carbon;

class AbsensiController extends Controller
{
    public function index()
    {
        return view('absensi.rfid');
    }

    public function store(Request $request)
    {
        $request->validate([
            'rfid_id' => 'required',
            'nama' => 'required',
            'kelas' => 'required',
            'nomor_sangga' => 'required',
        ]);

        // Cegah absen dobel
        $cek = Absensi::where('rfid_id', $request->rfid_id)
            ->whereDate('tanggal', Carbon::today())
            ->exists();

        if ($cek) {
            return response()->json(['error' => 'Sudah absen hari ini']);
        }

        Absensi::create([
            'rfid_id' => $request->rfid_id,
            'nama' => $request->nama,
            'kelas' => $request->kelas,
            'nomor_sangga' => $request->nomor_sangga,
            'tanggal' => Carbon::now(),
            'status' => 'Hadir'
        ]);

        return response()->json(['success' => true]);
    }

    public function getSiswaByRFID($id)
    {
        $siswa = Siswa::where('rfid_id', $id)->first();

        if ($siswa) {
            return response()->json([
                'nama' => $siswa->nama,
                'kelas' => $siswa->kelas,
                'nomor_sangga' => $siswa->nomor_sangga,
                'foto' => asset('storage/foto_siswa/' . $siswa->foto)
            ]);
        } else {
            return response()->json(['error' => 'Siswa tidak ditemukan'], 404);
        }
    }
}
