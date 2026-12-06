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
        $logList = \App\Models\LogPengajuan::with('pengajuan')
            ->latest('id')
            ->get()
            ->map(function ($log) {
                return [
                    'uid' => 'log-' . $log->id,
                    'log_id' => $log->id,
                    'pengajuan_id' => $log->pengajuan_id,
                    'log_index' => $log->id,
                    'no_pengajuan' => $log->pengajuan->no_pengajuan ?? '-',
                    'perihal' => $log->pengajuan->perihal ?? '-',
                    'waktu' => $log->tanggal_posisi ? $log->tanggal_posisi->translatedFormat('d M Y H:i') : '-',
                    'tanggal_raw' => $log->tanggal_posisi ? $log->tanggal_posisi->format('Y-m-d\TH:i') : '',
                    'tahap' => $log->posisi ?? '-',
                    'petugas' => $log->jabatan ?? '-',
                    'keterangan' => $log->catatan ?? '-',
                    'status' => $log->status ?? '',
                    'durasi' => '-',
                ];
            })
            ->values()
            ->all();

        $pengajuanOptions = \App\Models\Pengajuan::orderBy('id', 'desc')->get(['id', 'no_pengajuan', 'perihal']);

        return view('master.manajemen_log.index', [
            'logList' => $logList,
            'pengajuanOptions' => $pengajuanOptions,
        ]);
    }

    /**
     * Tambah entri log riwayat baru di tabel log_pengajuan.
     */
    public function storeLog(\Illuminate\Http\Request $request): JsonResponse
    {
        $validated = $request->validate([
            'pengajuan_id' => ['required', 'exists:pengajuan_surat,id'],
            'posisi' => ['required', 'string', 'max:255'],
            'jabatan' => ['nullable', 'string', 'max:255'],
            'tanggal_posisi' => ['required', 'date'],
            'catatan' => ['nullable', 'string'],
            'status' => ['nullable', 'string', 'max:30'],
        ]);

        $pengajuan = \App\Models\Pengajuan::findOrFail($validated['pengajuan_id']);
        $log = \App\Models\LogPengajuan::create([
            'pengajuan_id' => $pengajuan->id,
            'posisi' => trim($validated['posisi']),
            'jabatan' => trim($validated['jabatan'] ?? '') ?: 'Administrator',
            'tanggal_posisi' => \Carbon\Carbon::parse($validated['tanggal_posisi'], 'Asia/Jakarta'),
            'catatan' => $validated['catatan'] ?? '',
            'file1' => $pengajuan->file1_path,
            'file2' => $pengajuan->file2_path,
            'status' => $validated['status'] ?? '',
        ]);

        $this->pengajuanService->syncTrackingFromLogs($pengajuan);

        return response()->json([
            'success' => true,
            'message' => 'Log riwayat berhasil ditambahkan.',
            'data' => [
                'uid' => 'log-' . $log->id,
                'log_id' => $log->id,
                'pengajuan_id' => $log->pengajuan_id,
                'log_index' => $log->id,
                'no_pengajuan' => $pengajuan->no_pengajuan,
                'perihal' => $pengajuan->perihal,
                'waktu' => $log->tanggal_posisi->translatedFormat('d M Y H:i'),
                'tanggal_raw' => $log->tanggal_posisi->format('Y-m-d\TH:i'),
                'tahap' => $log->posisi,
                'petugas' => $log->jabatan,
                'keterangan' => $log->catatan ?: '-',
                'status' => $log->status ?? '',
                'durasi' => '-',
            ],
        ], 201);
    }

    /**
     * Perbarui entri log riwayat di tabel log_pengajuan.
     */
    public function updateLog(\Illuminate\Http\Request $request, string $logId): JsonResponse
    {
        $log = \App\Models\LogPengajuan::with('pengajuan')->findOrFail($logId);

        $validated = $request->validate([
            'posisi' => ['required', 'string', 'max:255'],
            'jabatan' => ['nullable', 'string', 'max:255'],
            'tanggal_posisi' => ['required', 'date'],
            'catatan' => ['nullable', 'string'],
            'status' => ['nullable', 'string', 'max:30'],
        ]);

        $log->update([
            'posisi' => trim($validated['posisi']),
            'jabatan' => trim($validated['jabatan'] ?? '') ?: 'Administrator',
            'tanggal_posisi' => \Carbon\Carbon::parse($validated['tanggal_posisi'], 'Asia/Jakarta'),
            'catatan' => $validated['catatan'] ?? '',
            'status' => $validated['status'] ?? '',
        ]);

        if ($log->pengajuan) {
            $this->pengajuanService->syncTrackingFromLogs($log->pengajuan);
        }

        return response()->json([
            'success' => true,
            'message' => 'Log riwayat berhasil diperbarui.',
            'data' => [
                'uid' => 'log-' . $log->id,
                'log_id' => $log->id,
                'pengajuan_id' => $log->pengajuan_id,
                'log_index' => $log->id,
                'no_pengajuan' => $log->pengajuan->no_pengajuan ?? '-',
                'perihal' => $log->pengajuan->perihal ?? '-',
                'waktu' => $log->tanggal_posisi->translatedFormat('d M Y H:i'),
                'tanggal_raw' => $log->tanggal_posisi->format('Y-m-d\TH:i'),
                'tahap' => $log->posisi,
                'petugas' => $log->jabatan,
                'keterangan' => $log->catatan ?: '-',
                'status' => $log->status ?? '',
                'durasi' => '-',
            ],
        ]);
    }

    /**
     * Hapus entri log tracking tertentu dari tabel log_pengajuan.
     */
    public function destroyLog(string $id, int $index): JsonResponse
    {
        $pengajuan = \App\Models\Pengajuan::findOrFail($id);
        $log = \App\Models\LogPengajuan::where('pengajuan_id', $pengajuan->id)
            ->where('id', $index)
            ->first();

        if (! $log) {
            return response()->json(['success' => false, 'message' => 'Log tidak ditemukan.'], 404);
        }

        $log->delete();
        $this->pengajuanService->syncTrackingFromLogs($pengajuan);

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
