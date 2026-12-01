<?php

namespace App\Services\Master;

use App\Models\Lembaga;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class LembagaService
{
    /**
     * Ambil seluruh data lembaga yang diurutkan berdasarkan ID.
     */
    public function getAllLembaga(): Collection
    {
        return Lembaga::orderBy('id_lembaga', 'asc')->get();
    }

    /**
     * Ambil daftar bidang unik yang sudah ada di sistem.
     *
     * @return array<int, string>
     */
    public function getAllBidang(): array
    {
        return Lembaga::select('bidang')
            ->distinct()
            ->whereNotNull('bidang')
            ->where('bidang', '!=', '')
            ->orderBy('bidang', 'asc')
            ->pluck('bidang')
            ->toArray();
    }

    /**
     * Temukan data lembaga berdasarkan ID Lembaga (string kode, e.g. LMB-001).
     */
    public function findLembaga(string $idLembaga): ?Lembaga
    {
        return Lembaga::where('id_lembaga', $idLembaga)->first();
    }

    /**
     * Generate ID Lembaga otomatis dengan format LMB-XXX (contoh: LMB-009).
     */
    public function generateIdLembaga(): string
    {
        $lastLembaga = Lembaga::orderBy('id', 'desc')->first();

        if (! $lastLembaga) {
            return 'LMB-001';
        }

        if (preg_match('/LMB-(\d+)/', $lastLembaga->id_lembaga, $matches)) {
            $nextNumber = (int) $matches[1] + 1;
            return sprintf('LMB-%03d', $nextNumber);
        }

        return sprintf('LMB-%03d', $lastLembaga->id + 1);
    }

    /**
     * Simpan data lembaga baru ke database.
     */
    public function createLembaga(array $data): Lembaga
    {
        return DB::transaction(function () use ($data) {
            if (empty($data['id_lembaga'])) {
                $data['id_lembaga'] = $this->generateIdLembaga();
            }

            return Lembaga::create([
                'id_lembaga' => $data['id_lembaga'],
                'nama_lembaga' => trim($data['nama_lembaga']),
                'bidang' => trim($data['bidang']),
            ]);
        });
    }

    /**
     * Perbarui data lembaga yang sudah ada.
     */
    public function updateLembaga(string $idLembaga, array $data): Lembaga
    {
        return DB::transaction(function () use ($idLembaga, $data) {
            $lembaga = Lembaga::where('id_lembaga', $idLembaga)->firstOrFail();

            $lembaga->update([
                'nama_lembaga' => trim($data['nama_lembaga']),
                'bidang' => trim($data['bidang']),
            ]);

            return $lembaga->fresh();
        });
    }

    /**
     * Hapus data lembaga dari database.
     */
    public function deleteLembaga(string $idLembaga): bool
    {
        return DB::transaction(function () use ($idLembaga) {
            $lembaga = Lembaga::where('id_lembaga', $idLembaga)->first();

            if (! $lembaga) {
                return false;
            }

            return (bool) $lembaga->delete();
        });
    }
}
