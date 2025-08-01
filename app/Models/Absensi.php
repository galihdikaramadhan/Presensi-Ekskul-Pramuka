<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    // Nama tabel (opsional jika nama tabel sesuai aturan Laravel: 'absensis')
    // protected $table = 'absensis';

    // Kolom yang boleh diisi
    protected $fillable = [
        'nama',
        'kelas',
        'tanggal',
        'status',
    ];
}
