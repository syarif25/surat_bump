<?php

namespace App\Services\Master;

use App\Models\JenisSurat;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class JenisSuratService
{
    /**
     * Ambil semua data jenis surat diurutkan berdasarkan kode.
     */
    public function getAllJenisSurat(): Collection
    {
        return JenisSurat::orderBy('kode_jenis_surat', 'asc')->get();
    }

    /**
     * Cari jenis surat berdasarkan kode_jenis_surat.
     */
    public function findJenisSurat(string $kode): ?JenisSurat
    {
        return JenisSurat::where('kode_jenis_surat', $kode)->first();
    }

    /**
     * Generate Kode Jenis Surat otomatis dengan format KD01, KD02, dst.
     */
    public function generateKodeJenisSurat(): string
    {
        $allCodes = JenisSurat::pluck('kode_jenis_surat')->toArray();

        $maxNumber = 0;
        foreach ($allCodes as $code) {
            if (preg_match('/(?:KD|kd)[-_]?(\d+)/i', $code, $matches)) {
                $num = (int) $matches[1];
                if ($num > $maxNumber) {
                    $maxNumber = $num;
                }
            }
        }

        $nextNumber = $maxNumber + 1;
        return sprintf('KD%02d', $nextNumber);
    }

    /**
     * Simpan data jenis surat baru.
     */
    public function createJenisSurat(array $data): JenisSurat
    {
        return DB::transaction(function () use ($data) {
            $kode = !empty($data['kode_jenis_surat'])
                ? strtoupper(trim($data['kode_jenis_surat']))
                : $this->generateKodeJenisSurat();

            return JenisSurat::create([
                'kode_jenis_surat' => $kode,
                'jenis_surat' => trim($data['jenis_surat']),
            ]);
        });
    }

    /**
     * Perbarui data jenis surat.
     */
    public function updateJenisSurat(string $kode, array $data): JenisSurat
    {
        return DB::transaction(function () use ($kode, $data) {
            $jenisSurat = JenisSurat::where('kode_jenis_surat', $kode)->firstOrFail();

            $jenisSurat->update([
                'jenis_surat' => trim($data['jenis_surat']),
            ]);

            return $jenisSurat->fresh();
        });
    }

    /**
     * Hapus data jenis surat.
     */
    public function deleteJenisSurat(string $kode): bool
    {
        return DB::transaction(function () use ($kode) {
            $jenisSurat = JenisSurat::where('kode_jenis_surat', $kode)->first();

            if (! $jenisSurat) {
                return false;
            }

            return (bool) $jenisSurat->delete();
        });
    }
}
