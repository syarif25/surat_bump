<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use App\Http\Requests\Transaksi\RevisiPengajuanRequest;
use App\Http\Requests\Transaksi\StorePengajuanRequest;
use App\Http\Requests\Transaksi\UpdatePengajuanRequest;
use App\Models\JenisSurat;
use App\Services\Transaksi\PengajuanService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PengajuanController extends Controller
{
    /**
     * Injeksi Service Class Pengajuan.
     */
    public function __construct(
        protected PengajuanService $pengajuanService
    ) {}

    /**
     * Tampilkan tabel daftar pengajuan surat dinas.
     */
    public function index(): View
    {
        $pengajuanList = collect($this->pengajuanService->getAllPengajuan())
            ->reject(fn ($item) => ($item['sipasti_status'] ?? '') === 'selesai' || str_contains($item['posisi'] ?? '', 'Selesai'))
            ->values()
            ->all();
        $jenisSuratList = JenisSurat::orderBy('kode_jenis_surat')->get();
        $tujuanOptions = ['Pengasuh', 'Ketua Yayasan', 'BPK2M', 'Bendahara'];

        return view('transaksi.pengajuan.index', [
            'pengajuanList' => $pengajuanList,
            'jenisSuratList' => $jenisSuratList,
            'tujuanOptions' => $tujuanOptions,
        ]);
    }

    /**
     * Tampilkan daftar arsip dokumen surat yang sudah selesai / finish.
     */
    public function arsip(): View
    {
        $arsipList = collect($this->pengajuanService->getAllPengajuan())
            ->filter(fn ($item) => ($item['sipasti_status'] ?? '') === 'selesai' || str_contains($item['posisi'] ?? '', 'Selesai'))
            ->values()
            ->all();

        $jenisSuratList = JenisSurat::orderBy('kode_jenis_surat')->get();
        $tujuanOptions = ['Pengasuh', 'Ketua Yayasan', 'BPK2M', 'Bendahara'];

        return view('transaksi.arsip.index', [
            'arsipList' => $arsipList,
            'jenisSuratList' => $jenisSuratList,
            'tujuanOptions' => $tujuanOptions,
        ]);
    }

    /**
     * Tampilkan halaman Manajemen Pengajuan (Administrator) di bawah Master Data.
     */
    public function manajemen(): View
    {
        $pengajuanList = $this->pengajuanService->getAllPengajuan();
        $jenisSuratList = JenisSurat::orderBy('kode_jenis_surat')->get();
        $tujuanOptions = ['Pengasuh', 'Ketua Yayasan', 'BPK2M', 'Bendahara'];

        return view('master.manajemen_pengajuan.index', [
            'pengajuanList' => $pengajuanList,
            'jenisSuratList' => $jenisSuratList,
            'tujuanOptions' => $tujuanOptions,
        ]);
    }

    /**
     * Tampilkan halaman Manajemen Log Riwayat Pengajuan (Administrator).
     */
    public function manajemenLog(): View
    {
        $logList = collect($this->pengajuanService->getAllPengajuan())
            ->flatMap(function ($item) {
                $tracking = is_array($item['tracking'] ?? null) ? $item['tracking'] : [];
                return collect($tracking)->map(function ($log, $idx) use ($item) {
                    return [
                        'uid' => $item['id'] . '-' . $idx,
                        'pengajuan_id' => $item['id'],
                        'log_index' => $idx,
                        'no_pengajuan' => $item['no_pengajuan'] ?? '-',
                        'perihal' => $item['perihal'] ?? '-',
                        'waktu' => $log['waktu'] ?? '-',
                        'tahap' => $log['tahap'] ?? '-',
                        'petugas' => $log['petugas'] ?? '-',
                        'keterangan' => $log['keterangan'] ?? '-',
                        'durasi' => $log['durasi'] ?? '-',
                    ];
                });
            })
            ->values()
            ->all();

        return view('master.manajemen_log.index', [
            'logList' => $logList,
        ]);
    }

    /**
     * Hapus entri log tracking tertentu dari pengajuan.
     */
    public function destroyLog(string $id, int $index): JsonResponse
    {
        $pengajuan = \App\Models\Pengajuan::findOrFail($id);
        $tracking = is_array($pengajuan->tracking) ? $pengajuan->tracking : [];

        if (! array_key_exists($index, $tracking)) {
            return response()->json(['success' => false, 'message' => 'Log tidak ditemukan.'], 404);
        }

        array_splice($tracking, $index, 1);
        $pengajuan->tracking = array_values($tracking);
        $pengajuan->save();

        return response()->json(['success' => true, 'message' => 'Log riwayat berhasil dihapus.']);
    }

    /**
     * Simpan data pengajuan surat baru beserta unggahan file PDF.
     */
    public function store(StorePengajuanRequest $request): JsonResponse|RedirectResponse
    {
        $pengajuan = $this->pengajuanService->createPengajuan(
            $request->validated(),
            $request->file('file1'),
            $request->file('file2')
        );

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Pengajuan surat [{$pengajuan->no_pengajuan}] dengan tujuan [{$pengajuan->tujuan}] berhasil diajukan.",
                'data' => $pengajuan,
            ], 201);
        }

        return redirect()->route('pengajuan.index')->with('success', "Pengajuan surat [{$pengajuan->no_pengajuan}] dengan tujuan [{$pengajuan->tujuan}] berhasil diajukan.");
    }

    /**
     * Perbarui data pengajuan surat.
     */
    public function update(UpdatePengajuanRequest $request, string $id): JsonResponse|RedirectResponse
    {
        $pengajuan = $this->pengajuanService->updatePengajuan(
            $id,
            $request->validated(),
            $request->file('file1'),
            $request->file('file2')
        );

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Pengajuan surat [{$pengajuan->no_pengajuan}] berhasil diperbarui.",
                'data' => $pengajuan,
            ]);
        }

        return redirect()->route('pengajuan.index')->with('success', "Pengajuan surat [{$pengajuan->no_pengajuan}] berhasil diperbarui.");
    }

    /**
     * Batalkan / hapus data pengajuan surat.
     */
    public function destroy(string $id): JsonResponse|RedirectResponse
    {
        $deleted = $this->pengajuanService->deletePengajuan($id);

        if (request()->wantsJson()) {
            if ($deleted) {
                return response()->json([
                    'success' => true,
                    'message' => "Pengajuan surat [{$id}] berhasil dibatalkan / dihapus.",
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => "Data pengajuan [{$id}] tidak ditemukan.",
            ], 404);
        }

        return redirect()->route('pengajuan.index')->with('success', "Pengajuan surat [{$id}] berhasil dibatalkan / dihapus.");
    }

    /**
     * Unduh file naskah (file1) atau lampiran (file2) dari private disk.
     */
    public function download(string $id, string $fileType): StreamedResponse
    {
        return $this->pengajuanService->downloadFile($id, $fileType);
    }

    /**
     * Tampilkan pratinjau (inline) file PDF di browser.
     */
    public function preview(string $id, string $fileType): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        return $this->pengajuanService->previewFile($id, $fileType);
    }

    /**
     * Kirim ulang berkas revisi PDF dari BUMP ke SIPASTI.
     */
    public function revisi(RevisiPengajuanRequest $request, string $id): JsonResponse
    {
        $pengajuan = $this->pengajuanService->submitRevisi(
            $id,
            $request->validated(),
            $request->file('file1'),
            $request->file('file2')
        );

        return response()->json([
            'success' => true,
            'message' => "Berkas revisi untuk [{$pengajuan->no_pengajuan}] berhasil dikirim ulang ke SIPASTI.",
            'data' => $pengajuan,
        ]);
    }
}
