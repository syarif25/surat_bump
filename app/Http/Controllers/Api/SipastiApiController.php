<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LogPengajuan;
use App\Models\Pengajuan;
use App\Services\Transaksi\PengajuanService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SipastiApiController extends Controller
{
    public function __construct(
        protected PengajuanService $pengajuanService
    ) {}

    /**
     * Verifikasi signature HMAC-SHA256 dari backend SIPASTI.
     */
    protected function verifyRequest(Request $request): ?JsonResponse
    {
        $secret = (string) config('integrasi.webhook_secret');
        $token = (string) $request->header('X-Integrasi-Secret');

        if (empty($secret) || ! hash_equals($secret, $token)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized: Invalid integration secret.',
            ], 401);
        }

        return null;
    }

    /**
     * Konversi ID format SIPASTI (BMP2026001) atau PGJ-2026-001 ke model Pengajuan BUMP.
     */
    protected function resolvePengajuan(string $ref): ?Pengajuan
    {
        if (str_starts_with($ref, 'BMP')) {
            $digits = substr($ref, 3);
            $noPengajuan = strlen($digits) >= 7
                ? 'PGJ-' . substr($digits, 0, 4) . '-' . substr($digits, 4)
                : $ref;

            return Pengajuan::where('no_pengajuan', $noPengajuan)->first();
        }

        return Pengajuan::where('no_pengajuan', $ref)->orWhere('id', $ref)->first();
    }

    /**
     * Format satu Pengajuan BUMP ke struktur JSON yang dipakai PengajuanBumpView.vue di SIPASTI.
     */
    protected function formatForSipasti(Pengajuan $p): array
    {
        $idPengajuan = 'BMP' . str_replace(['PGJ-', '-'], '', $p->no_pengajuan);
        $latestLog = $p->logs->last();

        $file1Url = $p->file1_path ? route('pengajuan.preview', ['id' => $p->id, 'fileType' => 'file1']) : '';
        $file2Url = $p->file2_path ? route('pengajuan.preview', ['id' => $p->id, 'fileType' => 'file2']) : '';

        return [
            'id_pengajuan' => $idPengajuan,
            'external_ref' => $p->no_pengajuan,
            'nomor_surat' => $p->nomor_surat,
            'perihal' => $p->perihal,
            'tujuan' => $p->tujuan,
            'jenis_surat' => $p->jenis_surat,
            'tgl_upload' => $p->created_at ? $p->created_at->timezone('Asia/Jakarta')->format('Y-m-d H:i:s') : $p->getRawOriginal('tgl_kirim'),
            'status' => $p->sipasti_status === 'selesai' ? 'Selesai' : 'Dalam Proses',
            'latest_log' => $latestLog ? [
                'id_log' => $latestLog->id,
                'id_pengajuan' => $idPengajuan,
                'posisi' => $latestLog->posisi,
                'jabatan' => $latestLog->jabatan,
                'tanggal_posisi' => $latestLog->tanggal_posisi ? $latestLog->tanggal_posisi->format('Y-m-d H:i:s') : null,
                'catatan' => $latestLog->catatan ?? '',
                'status' => $latestLog->status ?? '',
                'file1' => $file1Url,
                'file2' => $file2Url,
            ] : [
                'id_log' => null,
                'id_pengajuan' => $idPengajuan,
                'posisi' => 'Sekretariat',
                'jabatan' => 'Administrator',
                'tanggal_posisi' => $p->created_at?->timezone('Asia/Jakarta')->format('Y-m-d H:i:s'),
                'catatan' => '',
                'status' => '',
                'file1' => $file1Url,
                'file2' => $file2Url,
            ],
        ];
    }

    /**
     * GET /api/integrasi/sipasti/pengajuan
     * Mengambil daftar pengajuan aktif BUMP langsung dari DB surat_bump.
     */
    public function index(Request $request): JsonResponse
    {
        if ($err = $this->verifyRequest($request)) {
            return $err;
        }

        $lembagaFilter = trim((string) $request->query('lembaga', ''));
        $level = (string) $request->query('level', '');

        $list = Pengajuan::with('logs')
            ->where(function ($q) {
                $q->whereNull('sipasti_status')
                    ->orWhereNotIn('sipasti_status', ['selesai', 'revisi']);
            })
            ->orderBy('id', 'desc')
            ->get()
            ->map(fn (Pengajuan $p) => $this->formatForSipasti($p))
            ->filter(function (array $item) use ($lembagaFilter, $level) {
                $posisiLog = strtolower((string) ($item['latest_log']['posisi'] ?? ''));
                if ($posisiLog === 'pengirim') {
                    return false;
                }
                // Superadmin (98) melihat semua
                if ($level === '98' || $lembagaFilter === '') {
                    return true;
                }

                return strtolower($lembagaFilter) === $posisiLog;
            })
            ->values();

        return response()->json($list);
    }

    /**
     * GET /api/integrasi/sipasti/pengajuan/{ref}/log
     * Mengambil log riwayat pengajuan langsung dari tabel log_pengajuan di surat_bump.
     */
    public function logs(Request $request, string $ref): JsonResponse
    {
        if ($err = $this->verifyRequest($request)) {
            return $err;
        }

        $pengajuan = $this->resolvePengajuan($ref);
        if (! $pengajuan) {
            return response()->json(['success' => false, 'message' => 'Pengajuan tidak ditemukan di BUMP.'], 404);
        }

        $logs = LogPengajuan::where('pengajuan_id', $pengajuan->id)
            ->orderBy('tanggal_posisi', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $formattedLogs = $logs->values()->map(function (LogPengajuan $log, int $idx) use ($logs) {
            if ($idx === 0) {
                $durasi = '-';
            } else {
                $prevDate = Carbon::parse($logs[$idx - 1]->tanggal_posisi);
                $currDate = Carbon::parse($log->tanggal_posisi);
                $diff = $prevDate->diff($currDate);

                $parts = [];
                if ($diff->d > 0) {
                    $parts[] = $diff->d . ' hari';
                }
                if ($diff->h > 0) {
                    $parts[] = $diff->h . ' jam';
                }
                if ($diff->i > 0) {
                    $parts[] = $diff->i . ' menit';
                }
                $durasi = empty($parts) ? '0 menit' : implode(' ', $parts);
            }

            $posisi = $log->posisi ?? '-';
            $jabatan = $log->jabatan ?? '';
            $status = $log->status ?? '';

            $keteranganAksi = match (true) {
                $posisi === 'Pengirim' || $status === 'KMB' => 'Surat Telah Kembali ke Pengirim',
                strtolower(trim($jabatan)) === 'pengasuh' => 'Surat Dihaturkan Ke Admin Pengasuh Pesantren',
                $status === 'FN' => str_contains(strtolower($jabatan . ' ' . $posisi), 'pengasuh')
                    ? 'Surat Telah di ACC Pengasuh dan dikirimkan Kembali ke Pengirim'
                    : "Surat Telah di ACC {$posisi}",
                $status === 'k' => "Surat Dilanjutkan Ke {$posisi}" . ($jabatan ? " ({$jabatan})" : ''),
                $status === 't' => "Surat Telah diterima {$posisi}" . ($jabatan ? " ({$jabatan})" : ''),
                default => "Surat berada di {$posisi}" . ($jabatan ? " ({$jabatan})" : ''),
            };

            return [
                'id_log' => $log->id,
                'posisi' => $posisi,
                'jabatan' => $jabatan,
                'tanggal_posisi' => $log->tanggal_posisi ? $log->tanggal_posisi->format('Y-m-d H:i:s') : '-',
                'catatan' => $log->catatan ?? '',
                'status' => $status,
                'durasi' => $durasi,
                'keterangan_aksi' => $keteranganAksi,
            ];
        });

        $totalDurasi = '-';
        if ($logs->count() > 1) {
            $diffTotal = Carbon::parse($logs->first()->tanggal_posisi)->diff(Carbon::parse($logs->last()->tanggal_posisi));
            $totalParts = [];
            if ($diffTotal->d > 0) {
                $totalParts[] = $diffTotal->d . ' hari';
            }
            if ($diffTotal->h > 0) {
                $totalParts[] = $diffTotal->h . ' jam';
            }
            if ($diffTotal->i > 0) {
                $totalParts[] = $diffTotal->i . ' menit';
            }
            $totalDurasi = empty($totalParts) ? '0 menit' : implode(' ', $totalParts);
        }

        return response()->json([
            'pengajuan' => $this->formatForSipasti($pengajuan->load('logs')),
            'logs' => $formattedLogs,
            'total_durasi' => $totalDurasi,
        ]);
    }

    /**
     * POST /api/integrasi/sipasti/pengajuan/{ref}/terima
     */
    public function terima(Request $request, string $ref): JsonResponse
    {
        if ($err = $this->verifyRequest($request)) {
            return $err;
        }

        $pengajuan = $this->resolvePengajuan($ref);
        if (! $pengajuan) {
            return response()->json(['success' => false, 'message' => 'Pengajuan tidak ditemukan di BUMP.'], 404);
        }

        $latest = $pengajuan->logs()->reorder('id', 'desc')->first();
        $posisi = $request->input('posisi') ?: ($latest?->posisi ?: 'Sekretariat');
        $jabatan = $request->input('jabatan') ?: 'Administrator';

        DB::transaction(function () use ($pengajuan, $posisi, $jabatan) {
            LogPengajuan::create([
                'pengajuan_id' => $pengajuan->id,
                'posisi' => $posisi,
                'jabatan' => $jabatan,
                'tanggal_posisi' => now('Asia/Jakarta'),
                'catatan' => '',
                'file1' => $pengajuan->file1_path,
                'file2' => $pengajuan->file2_path,
                'status' => 't',
            ]);

            $pengajuan->posisi = "{$posisi} ({$jabatan})";
            $pengajuan->posisi_badge = 'bg-warning-lt text-warning';
            $pengajuan->sipasti_status = 'diproses';
            $pengajuan->sipasti_synced_at = now();
            $pengajuan->save();

            $this->pengajuanService->syncTrackingFromLogs($pengajuan);
        });

        return response()->json(['success' => true, 'message' => 'Berkas berhasil diterima.']);
    }

    /**
     * POST /api/integrasi/sipasti/pengajuan/{ref}/lanjut
     */
    public function lanjut(Request $request, string $ref): JsonResponse
    {
        if ($err = $this->verifyRequest($request)) {
            return $err;
        }

        $pengajuan = $this->resolvePengajuan($ref);
        if (! $pengajuan) {
            return response()->json(['success' => false, 'message' => 'Pengajuan tidak ditemukan di BUMP.'], 404);
        }

        $posisi = $request->input('posisi', 'Sekretariat');
        $jabatan = $request->input('jabatan', 'Administrator');
        $catatan = (string) $request->input('catatan', '');

        DB::transaction(function () use ($pengajuan, $posisi, $jabatan, $catatan) {
            LogPengajuan::create([
                'pengajuan_id' => $pengajuan->id,
                'posisi' => $posisi,
                'jabatan' => $jabatan,
                'tanggal_posisi' => now('Asia/Jakarta'),
                'catatan' => $catatan,
                'file1' => $pengajuan->file1_path,
                'file2' => $pengajuan->file2_path,
                'status' => 'k',
            ]);

            $pengajuan->posisi = "{$posisi} ({$jabatan})";
            $pengajuan->posisi_badge = 'bg-warning-lt text-warning';
            $pengajuan->sipasti_status = 'diproses';
            $pengajuan->sipasti_synced_at = now();
            $pengajuan->save();

            $this->pengajuanService->syncTrackingFromLogs($pengajuan);
        });

        return response()->json(['success' => true, 'message' => 'Surat berhasil dilanjutkan.']);
    }

    /**
     * POST /api/integrasi/sipasti/pengajuan/{ref}/kembalikan
     */
    public function kembalikan(Request $request, string $ref): JsonResponse
    {
        if ($err = $this->verifyRequest($request)) {
            return $err;
        }

        $pengajuan = $this->resolvePengajuan($ref);
        if (! $pengajuan) {
            return response()->json(['success' => false, 'message' => 'Pengajuan tidak ditemukan di BUMP.'], 404);
        }

        $catatan = (string) $request->input('catatan', '');

        DB::transaction(function () use ($pengajuan, $catatan) {
            LogPengajuan::create([
                'pengajuan_id' => $pengajuan->id,
                'posisi' => 'Pengirim',
                'jabatan' => 'Pengirim',
                'tanggal_posisi' => now('Asia/Jakarta'),
                'catatan' => $catatan,
                'file1' => $pengajuan->file1_path,
                'file2' => $pengajuan->file2_path,
                'status' => 'KMB',
            ]);

            $pengajuan->posisi = 'Pengirim';
            $pengajuan->posisi_badge = 'bg-danger-lt text-danger';
            $pengajuan->sipasti_status = 'revisi';
            $pengajuan->catatan_revisi = $catatan;
            $pengajuan->sipasti_synced_at = now();
            $pengajuan->save();

            $this->pengajuanService->syncTrackingFromLogs($pengajuan);
        });

        return response()->json(['success' => true, 'message' => 'Surat berhasil dikembalikan ke BUMP untuk revisi.']);
    }

    /**
     * POST /api/integrasi/sipasti/pengajuan/{ref}/finish
     */
    public function finish(Request $request, string $ref): JsonResponse
    {
        if ($err = $this->verifyRequest($request)) {
            return $err;
        }

        $pengajuan = $this->resolvePengajuan($ref);
        if (! $pengajuan) {
            return response()->json(['success' => false, 'message' => 'Pengajuan tidak ditemukan di BUMP.'], 404);
        }

        $posisi = $request->input('posisi', 'Sekretariat');
        $jabatan = $request->input('jabatan', 'Pengasuh');
        $catatan = (string) $request->input('catatan', '');

        DB::transaction(function () use ($request, $pengajuan, $posisi, $jabatan, $catatan) {
            if ($request->hasFile('file1')) {
                if ($pengajuan->file1_path && Storage::disk('local')->exists($pengajuan->file1_path)) {
                    Storage::disk('local')->delete($pengajuan->file1_path);
                }
                $f1 = $request->file('file1');
                $pengajuan->file1_path = $f1->store('pengajuan/' . date('Y/m'), 'local');
                $pengajuan->file1_name = $f1->getClientOriginalName();
                $pengajuan->file1_size = $this->pengajuanService->formatFileSize($f1->getSize());
            }

            if ($request->hasFile('file2')) {
                if ($pengajuan->file2_path && Storage::disk('local')->exists($pengajuan->file2_path)) {
                    Storage::disk('local')->delete($pengajuan->file2_path);
                }
                $f2 = $request->file('file2');
                $pengajuan->file2_path = $f2->store('pengajuan/' . date('Y/m'), 'local');
                $pengajuan->file2_name = $f2->getClientOriginalName();
                $pengajuan->file2_size = $this->pengajuanService->formatFileSize($f2->getSize());
            }

            LogPengajuan::create([
                'pengajuan_id' => $pengajuan->id,
                'posisi' => $posisi,
                'jabatan' => $jabatan,
                'tanggal_posisi' => now('Asia/Jakarta'),
                'catatan' => $catatan,
                'file1' => $pengajuan->file1_path,
                'file2' => $pengajuan->file2_path,
                'status' => 'FN',
            ]);

            $pengajuan->posisi = 'Pengirim (Administrator)';
            $pengajuan->posisi_badge = 'bg-success-lt text-success';
            $pengajuan->sipasti_status = 'selesai';
            $pengajuan->sipasti_synced_at = now();
            $pengajuan->save();

            $this->pengajuanService->syncTrackingFromLogs($pengajuan);
        });

        return response()->json(['success' => true, 'message' => 'Surat telah di-ACC dan diselesaikan.']);
    }
}
