<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModulPembelajaran extends Model
{
    protected $primaryKey = 'id_modul';

    protected $fillable = [
        'gambar',
        'judul_modul',
        'mata_kuliah',
        'jenjang',
        'file',
        'tahun_terbit',
    ];
}
