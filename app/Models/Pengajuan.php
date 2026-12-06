<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengajuan extends Model
{
    use HasFactory;

    /**
     * Nama tabel terkait di database.
     *
     * @var string
     */
    protected $table = 'pengajuan_surat';

    /**
     * Atribut yang dapat diisi massal.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'no_pengajuan',
        'nomor_surat',
        'perihal',
        'tujuan',
        'kode_jenis_surat',
        'jenis_surat',
        'posisi',
        'posisi_badge',
        'tgl_kirim',
        'file1_path',
        'file1_name',
        'file1_size',
        'file2_path',
        'file2_name',
        'file2_size',
        'tracking',
        'user_id',
        'id_sipasti',
        'sipasti_status',
        'sipasti_synced_at',
        'catatan_revisi',
    ];

    /**
     * Tipe casting data atribut.
     *
     * @var array<string, string>
     */
    public function logs(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(LogPengajuan::class, 'pengajuan_id')->orderBy('id');
    }

    protected $casts = [
        'tracking' => 'array',
    ];

    /**
     * Atribut dinamis yang disertakan saat serialisasi JSON.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'file1',
        'file2',
    ];

    /**
     * Relasi ke user pembuat pengajuan.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Accessor untuk format tgl_kirim agar sesuai dengan template (contoh: 28 Nov 2026).
     */
    public function getTglKirimAttribute($value): string
    {
        if (! $value) {
            return '';
        }
        try {
            if (strlen((string) $value) <= 10 && $this->created_at) {
                return $this->created_at->timezone('Asia/Jakarta')->translatedFormat('d M Y H:i:s');
            }

            return Carbon::parse($value)->timezone('Asia/Jakarta')->translatedFormat('d M Y H:i:s');
        } catch (\Throwable $e) {
            return (string) $value;
        }
    }

    /**
     * Accessor untuk nama file 1.
     */
    public function getFile1Attribute(): ?string
    {
        return $this->file1_name ?? ($this->file1_path ? basename($this->file1_path) : null);
    }

    /**
     * Accessor untuk nama file 2.
     */
    public function getFile2Attribute(): ?string
    {
        return $this->file2_name ?? ($this->file2_path ? basename($this->file2_path) : null);
    }
}
