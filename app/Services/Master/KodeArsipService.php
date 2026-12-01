<?php

namespace App\Services\Master;

use App\Models\KodeArsip;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class KodeArsipService
{
    /**
     * Ambil seluruh data kode arsip yang diurutkan berdasarkan kode.
     */
    public function getAllKodeArsip(): Collection
    {
        return KodeArsip::orderBy('kode_arsip', 'asc')->get();
    }

    /**
     * Temukan data kode arsip berdasarkan kode_arsip.
     */
    public function findKodeArsip(string $kodeArsip): ?KodeArsip
    {
        return KodeArsip::where('kode_arsip', $kodeArsip)->first();
    }

    /**
     * Simpan data kode arsip baru.
     */
    public function createKodeArsip(array $data): KodeArsip
    {
        return DB::transaction(function () use ($data) {
            return KodeArsip::create([
                'kode_arsip' => trim($data['kode_arsip']),
                'nama_arsip' => trim($data['nama_arsip']),
                'jenis' => $data['jenis'],
                'status' => $data['status'],
            ]);
        });
    }

    /**
     * Perbarui data kode arsip.
     */
    public function updateKodeArsip(string $kodeArsip, array $data): KodeArsip
    {
        return DB::transaction(function () use ($kodeArsip, $data) {
            $arsip = KodeArsip::where('kode_arsip', $kodeArsip)->firstOrFail();

            $arsip->update([
                'nama_arsip' => trim($data['nama_arsip']),
                'jenis' => $data['jenis'],
                'status' => $data['status'],
            ]);

            return $arsip->fresh();
        });
    }

    /**
     * Hapus data kode arsip.
     */
    public function deleteKodeArsip(string $kodeArsip): bool
    {
        return DB::transaction(function () use ($kodeArsip) {
            $arsip = KodeArsip::where('kode_arsip', $kodeArsip)->first();

            if (! $arsip) {
                return false;
            }

            return (bool) $arsip->delete();
        });
    }
}
