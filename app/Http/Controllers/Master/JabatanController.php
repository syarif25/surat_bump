<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Master\StoreJabatanRequest;
use App\Http\Requests\Master\UpdateJabatanRequest;
use App\Services\Master\JabatanService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class JabatanController extends Controller
{
    /**
     * Konstruktor dengan Dependency Injection Service Jabatan.
     */
    public function __construct(
        protected JabatanService $jabatanService
    ) {}

    /**
     * Tampilkan tabel daftar jabatan.
     */
    public function index(): View
    {
        $jabatanList = $this->jabatanService->getAllJabatan();
        $nextId = $this->jabatanService->generateIdJabatan();

        return view('master.jabatan.index', [
            'jabatanList' => $jabatanList,
            'nextId' => $nextId,
        ]);
    }

    /**
     * Simpan data jabatan baru.
     */
    public function store(StoreJabatanRequest $request): JsonResponse|RedirectResponse
    {
        $jabatan = $this->jabatanService->createJabatan($request->validated());
        $nextId = $this->jabatanService->generateIdJabatan();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Jabatan [{$jabatan->nama_jabatan}] berhasil ditambahkan.",
                'data' => $jabatan,
                'nextId' => $nextId,
            ], 201);
        }

        return redirect()->route('jabatan.index')->with('success', "Jabatan [{$jabatan->nama_jabatan}] berhasil ditambahkan.");
    }

    /**
     * Perbarui data jabatan yang sudah ada.
     */
    public function update(UpdateJabatanRequest $request, string $id): JsonResponse|RedirectResponse
    {
        $jabatan = $this->jabatanService->updateJabatan($id, $request->validated());

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Data jabatan [{$id}] berhasil diperbarui.",
                'data' => $jabatan,
            ]);
        }

        return redirect()->route('jabatan.index')->with('success', "Data jabatan [{$id}] berhasil diperbarui.");
    }

    /**
     * Hapus data jabatan.
     */
    public function destroy(string $id): JsonResponse|RedirectResponse
    {
        $deleted = $this->jabatanService->deleteJabatan($id);

        if (request()->wantsJson()) {
            if ($deleted) {
                return response()->json([
                    'success' => true,
                    'message' => "Jabatan [{$id}] berhasil dihapus.",
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => "Data jabatan [{$id}] tidak ditemukan.",
            ], 404);
        }

        return redirect()->route('jabatan.index')->with('success', "Jabatan [{$id}] berhasil dihapus.");
    }
}
