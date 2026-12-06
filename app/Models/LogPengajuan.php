<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LogPengajuan extends Model
{
    protected $table = 'log_pengajuan';

    protected $fillable = [
        'pengajuan_id',
        'posisi',
        'jabatan',
        'tanggal_posisi',
        'catatan',
        'file1',
        'file2',
        'status',
    ];

    protected $casts = [
        'tanggal_posisi' => 'datetime',
    ];

    public function pengajuan(): BelongsTo
    {
        return $this->belongsTo(Pengajuan::class, 'pengajuan_id');
    }
}
