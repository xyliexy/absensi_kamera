<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    protected $table = 'absensi';

    protected $fillable = [
        'siswa_id',
        'tanggal',
        'jam_masuk',
        'status',
        'notif_terkirim',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function kamera()
    {
        $siswa = Siswa::whereNotNull('foto_wajah')->get();
        return view('absensi.kamera', compact('siswa'));
    }
}
