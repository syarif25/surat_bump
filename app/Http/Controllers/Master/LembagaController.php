<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Master\StoreLembagaRequest;
use App\Http\Requests\Master\UpdateLembagaRequest;
use App\Services\Master\LembagaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LembagaController extends Controller
{
    /**
     * Konstruktor dengan Dependency Injection Service Lembaga.
     */
    public function __construct(
        protected LembagaService $lembagaService
    ) {}

    /**
     * Tampilkan tabel daftar lembaga.
     */
    public function index(): View
    {
        $lembagaList = $this->lembagaService->getAllLembaga();
        $bidangList = $this->lembagaService->getAllBidang();
        $nextId = $this->lembagaService->generateIdLembaga();

        return view('master.lembaga.index', [
            'lembagaList' => $lembagaList,
            'bidangList' => $bidangList,
            'nextId' => $nextId,
        ]);
    }

    /**
     * Simpan data lembaga baru.
     */
    public function store(StoreLembagaRequest $request): JsonResponse|RedirectResponse
    {
        $lembaga = $this->lembagaService->createLembaga($request->validated());
        $nextId = $this->lembagaService->generateIdLembaga();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Lembaga [{$lembaga->nama_lembaga}] berhasil ditambahkan.",
                'data' => $lembaga,
                'nextId' => $nextId,
            ], 201);
        }

        return redirect()->route('lembaga.index')->with('success', "Lembaga [{$lembaga->nama_lembaga}] berhasil ditambahkan.");
    }

    /**
     * Perbarui data lembaga yang sudah ada.
     */
    public function update(UpdateLembagaRequest $request, string $id): JsonResponse|RedirectResponse
    {
        $lembaga = $this->lembagaService->updateLembaga($id, $request->validated());

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Data lembaga [{$id}] berhasil diperbarui.",
                'data' => $lembaga,
            ]);
        }

        return redirect()->route('lembaga.index')->with('success', "Data lembaga [{$id}] berhasil diperbarui.");
    }

    /**
     * Hapus data lembaga.
     */
    public function destroy(string $id): JsonResponse|RedirectResponse
    {
        $deleted = $this->lembagaService->deleteLembaga($id);

        if (request()->wantsJson()) {
            if ($deleted) {
                return response()->json([
                    'success' => true,
                    'message' => "Lembaga [{$id}] berhasil dihapus.",
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => "Data lembaga [{$id}] tidak ditemukan.",
            ], 404);
        }

        return redirect()->route('lembaga.index')->with('success', "Lembaga [{$id}] berhasil dihapus.");
    }
}
