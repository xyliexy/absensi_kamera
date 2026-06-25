<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $table = 'siswa';

    protected $fillable = [
        'kelas_id',
        'nama',
        'nis',
        'foto_wajah',
        'face_encoding'
    ];

    public function orangTua()
    {
        return $this->hasOne(OrangTua::class);
    }

    public function absensi()
    {
        return $this->hasMany(Absensi::class);
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }
}
