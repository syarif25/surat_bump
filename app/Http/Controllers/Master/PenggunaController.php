<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Master\StorePenggunaRequest;
use App\Http\Requests\Master\UpdatePenggunaRequest;
use App\Services\Master\PenggunaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PenggunaController extends Controller
{
    /**
     * Injeksi Service Class Pengguna sesuai arsitektur thin-controller.
     */
    public function __construct(
        protected PenggunaService $penggunaService
    ) {}

    /**
     * Tampilkan tabel daftar pengguna dari database.
     */
    public function index(): View
    {
        $users = $this->penggunaService->getAllPengguna();
        $jabatanList = $this->penggunaService->getAvailableJabatan();

        // Format data untuk Alpine.js
        $formattedUsers = $users->map(fn($user) => [
            'id' => $user->id,
            'id_pengguna' => $user->id_pengguna,
            'username' => $user->username,
            'name' => $user->name,
            'password' => '••••••••', // Masked for security
            'id_jabatan' => $user->id_jabatan,
            'level' => $user->nama_jabatan,
            'created_at' => $user->created_at ? $user->created_at->format('d M Y') : '-',
        ])->values()->all();

        return view('master.pengguna.index', [
            'users' => $formattedUsers,
            'penggunaList' => $formattedUsers,
            'jabatanList' => $jabatanList,
            'nextId' => $this->penggunaService->generateIdPengguna(),
        ]);
    }

    /**
     * Simpan data pengguna baru ke database melalui Service.
     */
    public function store(StorePenggunaRequest $request): RedirectResponse|JsonResponse
    {
        $user = $this->penggunaService->createPengguna($request->validated());

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Pengguna [{$user->username}] ({$user->id_pengguna}) berhasil ditambahkan ke database.",
                'data' => [
                    'id' => $user->id,
                    'id_pengguna' => $user->id_pengguna,
                    'username' => $user->username,
                    'name' => $user->name,
                    'password' => '••••••••',
                    'id_jabatan' => $user->id_jabatan,
                    'level' => $user->nama_jabatan,
                    'created_at' => $user->created_at ? $user->created_at->format('d M Y') : '-',
                ],
                'nextId' => $this->penggunaService->generateIdPengguna(),
            ]);
        }

        return redirect()
            ->route('pengguna.index')
            ->with('success', "Pengguna [{$user->username}] ({$user->id_pengguna}) berhasil ditambahkan ke database.");
    }

    /**
     * Perbarui data pengguna di database melalui Service.
     */
    public function update(UpdatePenggunaRequest $request, string $id): RedirectResponse|JsonResponse
    {
        $user = $this->penggunaService->updatePengguna($id, $request->validated());

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Data pengguna [{$user->username}] berhasil diperbarui.",
                'data' => [
                    'id' => $user->id,
                    'id_pengguna' => $user->id_pengguna,
                    'username' => $user->username,
                    'name' => $user->name,
                    'password' => '••••••••',
                    'id_jabatan' => $user->id_jabatan,
                    'level' => $user->nama_jabatan,
                    'created_at' => $user->created_at ? $user->created_at->format('d M Y') : '-',
                ],
            ]);
        }

        return redirect()
            ->route('pengguna.index')
            ->with('success', "Data pengguna [{$user->username}] berhasil diperbarui.");
    }

    /**
     * Hapus data pengguna dari database melalui Service.
     */
    public function destroy(Request $request, string $id): RedirectResponse|JsonResponse
    {
        $user = $this->penggunaService->findPengguna($id);
        $username = $user ? $user->username : $id;

        $this->penggunaService->deletePengguna($id);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Pengguna [{$username}] berhasil dihapus dari database.",
                'id' => $id,
            ]);
        }

        return redirect()
            ->route('pengguna.index')
            ->with('success', "Pengguna [{$username}] berhasil dihapus dari database.");
    }
}
