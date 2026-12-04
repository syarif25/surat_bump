<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use App\Models\ArsipSuratMasuk;
use App\Models\JenisSurat;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ArsipSuratMasukController extends Controller
{
    public function index(): View
    {
        $items = ArsipSuratMasuk::latest()->get();
        $jenisSuratList = JenisSurat::orderBy('kode_jenis_surat')->get();

        return view('transaksi.arsip_masuk.index', [
            'items' => $items,
            'jenisSuratList' => $jenisSuratList,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'pengirim' => ['required', 'string', 'max:255'],
            'jenis_surat' => ['required', 'string', 'max:255'],
            'perihal' => ['required', 'string', 'max:500'],
            'sifat' => ['required', Rule::in(['Biasa', 'Rahasia'])],
            'file' => ['required', 'file', 'mimes:pdf', 'max:20480'],
        ]);

        $file = $request->file('file');
        $path = $file->store('arsip_masuk/' . date('Y/m'), 'local');

        $item = ArsipSuratMasuk::create([
            'pengirim' => trim($validated['pengirim']),
            'jenis_surat' => trim($validated['jenis_surat']),
            'perihal' => trim($validated['perihal']),
            'sifat' => $validated['sifat'],
            'file_path' => $path,
            'file_name' => $file->getClientOriginalName(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Arsip surat masuk berhasil disimpan.',
            'data' => $item,
        ], 201);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $item = ArsipSuratMasuk::findOrFail($id);

        $validated = $request->validate([
            'pengirim' => ['required', 'string', 'max:255'],
            'jenis_surat' => ['required', 'string', 'max:255'],
            'perihal' => ['required', 'string', 'max:500'],
            'sifat' => ['required', Rule::in(['Biasa', 'Rahasia'])],
            'file' => ['nullable', 'file', 'mimes:pdf', 'max:20480'],
        ]);

        $updateData = [
            'pengirim' => trim($validated['pengirim']),
            'jenis_surat' => trim($validated['jenis_surat']),
            'perihal' => trim($validated['perihal']),
            'sifat' => $validated['sifat'],
        ];

        if ($request->hasFile('file')) {
            if ($item->file_path && Storage::disk('local')->exists($item->file_path)) {
                Storage::disk('local')->delete($item->file_path);
            }
            $file = $request->file('file');
            $updateData['file_path'] = $file->store('arsip_masuk/' . date('Y/m'), 'local');
            $updateData['file_name'] = $file->getClientOriginalName();
        }

        $item->update($updateData);

        return response()->json([
            'success' => true,
            'message' => 'Arsip surat masuk berhasil diperbarui.',
            'data' => $item->fresh(),
        ]);
    }

    public function destroy(string $id): JsonResponse
    {
        $item = ArsipSuratMasuk::findOrFail($id);

        if ($item->file_path && Storage::disk('local')->exists($item->file_path)) {
            Storage::disk('local')->delete($item->file_path);
        }

        $item->delete();

        return response()->json([
            'success' => true,
            'message' => 'Arsip surat masuk berhasil dihapus.',
        ]);
    }

    public function preview(string $id): StreamedResponse
    {
        $item = ArsipSuratMasuk::findOrFail($id);

        if (! $item->file_path || ! Storage::disk('local')->exists($item->file_path)) {
            abort(404, 'File tidak ditemukan.');
        }

        return Storage::disk('local')->response($item->file_path, $item->file_name, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $item->file_name . '"',
        ]);
    }
}
