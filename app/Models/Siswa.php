<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $table = 'siswa';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'nis','nama_siswa','id_kelas','id_jurusan','sekolah_id',
        'jenis_kelamin','tempat_lahir','tanggal_lahir',
        'alamat','no_hp_ortu','foto'
    ];

    public function presensi()
    {
        return $this->hasMany(Presensi::class, 'nis', 'nis');
    }
}
