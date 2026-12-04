<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArsipSuratMasuk extends Model
{
    protected $table = 'arsip_surat_masuk';

    protected $fillable = [
        'pengirim',
        'jenis_surat',
        'perihal',
        'sifat',
        'file_path',
        'file_name',
    ];
}
