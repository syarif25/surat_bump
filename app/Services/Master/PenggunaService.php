<?php

namespace App\Services\Master;

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PenggunaService
{
    /**
     * Ambil daftar jabatan yang aktif dari master jabatan untuk pilihan level pengguna.
     *
     * @return array<int, array{id_jabatan: string, nama_jabatan: string}>
     */
    public function getAvailableJabatan(): array
    {
        return \App\Models\Jabatan::orderBy('nama_jabatan', 'asc')
            ->get(['id_jabatan', 'nama_jabatan'])
            ->toArray();
    }

    /**
     * Ambil semua data pengguna beserta relasi jabatan untuk ditampilkan di master pengguna.
     *
     * @return Collection<int, User>
     */
    public function getAllPengguna(): Collection
    {
        return User::with('jabatan')->orderBy('id', 'asc')->get();
    }

    /**
     * Cari pengguna berdasarkan ID internal atau kode id_pengguna.
     */
    public function findPengguna(string|int $id): ?User
    {
        return User::where('id_pengguna', $id)->orWhere('id', $id)->first();
    }

    /**
     * Generate ID Pengguna otomatis jika tidak disediakan (format: USR-001, USR-002, dst).
     */
    public function generateIdPengguna(): string
    {
        $allIds = User::where('id_pengguna', 'like', 'USR-%')
            ->pluck('id_pengguna')
            ->toArray();

        $maxNumber = 0;
        foreach ($allIds as $idStr) {
            if (preg_match('/USR-(\d+)/', $idStr, $matches)) {
                $num = (int) $matches[1];
                if ($num > $maxNumber) {
                    $maxNumber = $num;
                }
            }
        }

        $nextNumber = $maxNumber + 1;

        return sprintf('USR-%03d', $nextNumber);
    }

    /**
     * Buat data pengguna baru di database.
     */
    public function createPengguna(array $data): User
    {
        $idPengguna = !empty($data['id_pengguna']) ? trim($data['id_pengguna']) : $this->generateIdPengguna();
        $name = !empty($data['name']) ? trim($data['name']) : ucfirst($data['username']);

        $idJabatan = $data['id_jabatan'] ?? null;
        $level = $data['level'] ?? null;

        if ($idJabatan) {
            $jabatan = \App\Models\Jabatan::where('id_jabatan', $idJabatan)->first();
            if ($jabatan) {
                $level = $jabatan->nama_jabatan;
            }
        }

        return User::create([
            'id_pengguna' => $idPengguna,
            'name' => $name,
            'username' => trim($data['username']),
            'password' => $data['password'], // Eloquent cast 'password' => 'hashed' hashes automatically
            'id_jabatan' => $idJabatan,
            'level' => $level ?? 'Staf',
            'email' => !empty($data['email']) ? trim($data['email']) : ($data['username'] . '@suratbump.local'),
        ]);
    }

    /**
     * Perbarui data pengguna di database.
     */
    public function updatePengguna(string|int $id, array $data): User
    {
        $user = $this->findPengguna($id);

        if (!$user) {
            abort(404, 'Pengguna tidak ditemukan.');
        }

        $updateData = [
            'username' => trim($data['username']),
        ];

        if (!empty($data['id_jabatan'])) {
            $updateData['id_jabatan'] = $data['id_jabatan'];
            $jabatan = \App\Models\Jabatan::where('id_jabatan', $data['id_jabatan'])->first();
            if ($jabatan) {
                $updateData['level'] = $jabatan->nama_jabatan;
            }
        } elseif (!empty($data['level'])) {
            $updateData['level'] = $data['level'];
        }

        if (!empty($data['name'])) {
            $updateData['name'] = trim($data['name']);
        }

        if (!empty($data['password'])) {
            $updateData['password'] = $data['password'];
        }

        $user->update($updateData);

        return $user->fresh(['jabatan']);
    }

    /**
     * Hapus data pengguna dari database.
     */
    public function deletePengguna(string|int $id): bool
    {
        $user = $this->findPengguna($id);

        if (!$user) {
            abort(404, 'Pengguna tidak ditemukan.');
        }

        return (bool) $user->delete();
    }
}
