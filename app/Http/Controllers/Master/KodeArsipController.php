<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Master\StoreKodeArsipRequest;
use App\Http\Requests\Master\UpdateKodeArsipRequest;
use App\Services\Master\KodeArsipService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class KodeArsipController extends Controller
{
    /**
     * Injeksi Service Class Kode Arsip.
     */
    public function __construct(
        protected KodeArsipService $kodeArsipService
    ) {}

    /**
     * Tampilkan tabel daftar kode arsip.
     */
    public function index(): View
    {
        $kodeArsipList = $this->kodeArsipService->getAllKodeArsip();

        return view('master.kode_arsip.index', [
            'kodeArsipList' => $kodeArsipList,
        ]);
    }

    /**
     * Simpan data kode arsip baru.
     */
    public function store(StoreKodeArsipRequest $request): JsonResponse|RedirectResponse
    {
        $arsip = $this->kodeArsipService->createKodeArsip($request->validated());

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Kode arsip [{$arsip->kode_arsip} - {$arsip->nama_arsip}] berhasil ditambahkan.",
                'data' => $arsip,
            ], 201);
        }

        return redirect()->route('kode_arsip.index')->with('success', "Kode arsip [{$arsip->kode_arsip} - {$arsip->nama_arsip}] berhasil ditambahkan.");
    }

    /**
     * Perbarui data kode arsip.
     */
    public function update(UpdateKodeArsipRequest $request, string $id): JsonResponse|RedirectResponse
    {
        $arsip = $this->kodeArsipService->updateKodeArsip($id, $request->validated());

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Kode arsip [{$id}] berhasil diperbarui.",
                'data' => $arsip,
            ]);
        }

        return redirect()->route('kode_arsip.index')->with('success', "Kode arsip [{$id}] berhasil diperbarui.");
    }

    /**
     * Hapus data kode arsip.
     */
    public function destroy(string $id): JsonResponse|RedirectResponse
    {
        $deleted = $this->kodeArsipService->deleteKodeArsip($id);

        if (request()->wantsJson()) {
            if ($deleted) {
                return response()->json([
                    'success' => true,
                    'message' => "Kode arsip [{$id}] berhasil dihapus.",
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => "Kode arsip [{$id}] tidak ditemukan.",
            ], 404);
        }

        return redirect()->route('kode_arsip.index')->with('success', "Kode arsip [{$id}] berhasil dihapus.");
    }
}
