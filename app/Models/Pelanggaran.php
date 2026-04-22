<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggaran extends Model
{
    protected $fillable = [
    'gurubks_id',
    'siswas_id',
    'walikelas_id',
    'nama_siswa',
    'kelas',
    'jurusan',
    'jk',
    'no_hp_siswa',
    'jenis_pelanggaran',
    'point_pelanggaran',
    'no_hp_ortu',
];
}