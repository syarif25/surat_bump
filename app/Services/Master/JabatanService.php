<?php

namespace App\Services\Master;

use App\Models\Jabatan;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class JabatanService
{
    /**
     * Ambil seluruh data jabatan yang diurutkan berdasarkan ID.
     */
    public function getAllJabatan(): Collection
    {
        return Jabatan::orderBy('id_jabatan', 'asc')->get();
    }

    /**
     * Temukan data jabatan berdasarkan ID Jabatan (e.g. JBT-001).
     */
    public function findJabatan(string $idJabatan): ?Jabatan
    {
        return Jabatan::where('id_jabatan', $idJabatan)->first();
    }

    /**
     * Generate ID Jabatan otomatis dengan format JBT-XXX (contoh: JBT-009).
     */
    public function generateIdJabatan(): string
    {
        $lastJabatan = Jabatan::orderBy('id', 'desc')->first();

        if (! $lastJabatan) {
            return 'JBT-001';
        }

        if (preg_match('/JBT-(\d+)/', $lastJabatan->id_jabatan, $matches)) {
            $nextNumber = (int) $matches[1] + 1;
            return sprintf('JBT-%03d', $nextNumber);
        }

        return sprintf('JBT-%03d', $lastJabatan->id + 1);
    }

    /**
     * Simpan data jabatan baru ke database.
     */
    public function createJabatan(array $data): Jabatan
    {
        return DB::transaction(function () use ($data) {
            if (empty($data['id_jabatan'])) {
                $data['id_jabatan'] = $this->generateIdJabatan();
            }

            return Jabatan::create([
                'id_jabatan' => $data['id_jabatan'],
                'nama_jabatan' => trim($data['nama_jabatan']),
            ]);
        });
    }

    /**
     * Perbarui data jabatan yang sudah ada.
     */
    public function updateJabatan(string $idJabatan, array $data): Jabatan
    {
        return DB::transaction(function () use ($idJabatan, $data) {
            $jabatan = Jabatan::where('id_jabatan', $idJabatan)->firstOrFail();

            $jabatan->update([
                'nama_jabatan' => trim($data['nama_jabatan']),
            ]);

            return $jabatan->fresh();
        });
    }

    /**
     * Hapus data jabatan dari database.
     */
    public function deleteJabatan(string $idJabatan): bool
    {
        return DB::transaction(function () use ($idJabatan) {
            $jabatan = Jabatan::where('id_jabatan', $idJabatan)->first();

            if (! $jabatan) {
                return false;
            }

            return (bool) $jabatan->delete();
        });
    }
}
