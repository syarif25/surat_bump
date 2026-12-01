<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Master\StoreJenisSuratRequest;
use App\Http\Requests\Master\UpdateJenisSuratRequest;
use App\Services\Master\JenisSuratService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class JenisSuratController extends Controller
{
    /**
     * Injeksi Service Class Jenis Surat.
     */
    public function __construct(
        protected JenisSuratService $jenisSuratService
    ) {}

    /**
     * Tampilkan tabel daftar jenis surat.
     */
    public function index(): View
    {
        $jenisSuratList = $this->jenisSuratService->getAllJenisSurat();
        $nextKode = $this->jenisSuratService->generateKodeJenisSurat();

        return view('master.jenis_surat.index', [
            'jenisSuratList' => $jenisSuratList,
            'nextKode' => $nextKode,
        ]);
    }

    /**
     * Simpan data jenis surat baru.
     */
    public function store(StoreJenisSuratRequest $request): JsonResponse|RedirectResponse
    {
        $jenisSurat = $this->jenisSuratService->createJenisSurat($request->validated());
        $nextKode = $this->jenisSuratService->generateKodeJenisSurat();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Jenis surat [{$jenisSurat->kode_jenis_surat} - {$jenisSurat->jenis_surat}] berhasil ditambahkan.",
                'data' => $jenisSurat,
                'nextKode' => $nextKode,
            ], 201);
        }

        return redirect()->route('jenis_surat.index')->with('success', "Jenis surat [{$jenisSurat->kode_jenis_surat} - {$jenisSurat->jenis_surat}] berhasil ditambahkan.");
    }

    /**
     * Perbarui data jenis surat.
     */
    public function update(UpdateJenisSuratRequest $request, string $id): JsonResponse|RedirectResponse
    {
        $jenisSurat = $this->jenisSuratService->updateJenisSurat($id, $request->validated());

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Data jenis surat [{$id}] berhasil diperbarui.",
                'data' => $jenisSurat,
            ]);
        }

        return redirect()->route('jenis_surat.index')->with('success', "Data jenis surat [{$id}] berhasil diperbarui.");
    }

    /**
     * Hapus data jenis surat.
     */
    public function destroy(string $id): JsonResponse|RedirectResponse
    {
        $deleted = $this->jenisSuratService->deleteJenisSurat($id);

        if (request()->wantsJson()) {
            if ($deleted) {
                return response()->json([
                    'success' => true,
                    'message' => "Jenis surat [{$id}] berhasil dihapus.",
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => "Data jenis surat [{$id}] tidak ditemukan.",
            ], 404);
        }

        return redirect()->route('jenis_surat.index')->with('success', "Jenis surat [{$id}] berhasil dihapus.");
    }
}
