<?php

namespace App\Services\Transaksi;

use App\Models\JenisSurat;
use App\Models\LogPengajuan;
use App\Models\Pengajuan;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log as SystemLog;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PengajuanService
{
    /**
     * Ambil seluruh data pengajuan surat diurutkan berdasarkan yang terbaru.
     */
    public function getAllPengajuan(): Collection
    {
        return Pengajuan::with('user')->orderBy('id', 'desc')->get();
    }

    /**
     * Cari pengajuan berdasarkan ID internal atau Nomor Pengajuan.
     */
    public function findPengajuan(string|int $id): ?Pengajuan
    {
        return Pengajuan::where('id', $id)
            ->orWhere('no_pengajuan', $id)
            ->first();
    }

    /**
     * Generate Nomor Pengajuan otomatis dengan format PGJ-YYYY-XXX (contoh: PGJ-2026-001).
     */
    public function generateNoPengajuan(): string
    {
        $year = date('Y');
        $prefix = "PGJ-{$year}-";

        $allPengajuan = Pengajuan::where('no_pengajuan', 'like', "{$prefix}%")
            ->pluck('no_pengajuan')
            ->toArray();

        $maxNum = 0;
        foreach ($allPengajuan as $no) {
            if (preg_match("/PGJ-{$year}-(\d+)/", $no, $matches)) {
                $num = (int) $matches[1];
                if ($num > $maxNum) {
                    $maxNum = $num;
                }
            }
        }

        $nextNum = $maxNum + 1;
        return sprintf("PGJ-%s-%03d", $year, $nextNum);
    }

    /**
     * Format ukuran berkas dalam bentuk ramah pengguna (KB atau MB).
     */
    public function formatFileSize(int $bytes): string
    {
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 1) . ' MB';
        }

        return max(1, round($bytes / 1024)) . ' KB';
    }

    /**
     * Buat riwayat log aktual awal sesuai 3 jalur lembaga SIPASTI
     * (Bendahara, BPK2M, atau Sekretariat untuk Pengasuh / Ketua Yayasan).
     */
    public function createInitialTracking(string $tujuan = 'Sekretariat'): array
    {
        $userName = auth()->user()?->name ?? 'Admin BUMP';
        $waktuSekarang = now('Asia/Jakarta')->translatedFormat('d M Y H:i');

        $lembagaTujuan = match ($tujuan) {
            'Bendahara' => 'Bendahara',
            'BPK2M' => 'BPK2M',
            default => 'Sekretariat',
        };

        $jabatanAwal = match ($lembagaTujuan) {
            'Bendahara' => 'Admin Bendahara',
            'BPK2M' => 'Admin BPK2M',
            default => 'Admin Sekretariat',
        };

        return [
            [
                'waktu' => $waktuSekarang,
                'tahap' => "Surat Dilanjutkan Ke {$lembagaTujuan} ({$jabatanAwal})",
                'petugas' => $userName,
                'keterangan' => '',
                'durasi' => '-',
                'status' => 'current',
                'color' => 'bg-warning-lt text-warning',
            ],
        ];
    }

    /**
     * Simpan data pengajuan surat baru dan simpan file PDF ke private disk.
     */
    public function createPengajuan(array $data, ?UploadedFile $file1 = null, ?UploadedFile $file2 = null): Pengajuan
    {
        return DB::transaction(function () use ($data, $file1, $file2) {
            $noPengajuan = $this->generateNoPengajuan();
            $jenisSurat = trim($data['jenis_surat']);

            // Cari kode_jenis_surat dari database jika ada
            $masterJenis = JenisSurat::where('jenis_surat', $jenisSurat)->first();
            $kodeJenis = $masterJenis ? $masterJenis->kode_jenis_surat : null;

            // Simpan File 1 di private storage (storage/app/private/pengajuan/...)
            $file1Path = null;
            $file1Name = null;
            $file1Size = null;

            if ($file1) {
                $file1Path = $file1->store('pengajuan/' . date('Y/m'), 'local');
                $file1Name = $file1->getClientOriginalName();
                $file1Size = $this->formatFileSize($file1->getSize());
            }

            // Simpan File 2 di private storage jika ada
            $file2Path = null;
            $file2Name = null;
            $file2Size = null;

            if ($file2) {
                $file2Path = $file2->store('pengajuan/' . date('Y/m'), 'local');
                $file2Name = $file2->getClientOriginalName();
                $file2Size = $this->formatFileSize($file2->getSize());
            }

            $tujuan = trim($data['tujuan']);
            $posisiAwal = match ($tujuan) {
                'Bendahara' => 'Bendahara (Administrator)',
                'BPK2M' => 'BPK2M (Administrator)',
                default => 'Sekretariat (Administrator)',
            };

            $lembagaAwal = match ($tujuan) {
                'Bendahara' => 'Bendahara',
                'BPK2M' => 'BPK2M',
                default => 'Sekretariat',
            };
            $jabatanAwal = match ($lembagaAwal) {
                'Bendahara' => 'Admin Bendahara',
                'BPK2M' => 'Admin BPK2M',
                default => 'Admin Sekretariat',
            };

            $pengajuan = Pengajuan::create([
                'no_pengajuan' => $noPengajuan,
                'nomor_surat' => trim($data['nomor_surat']),
                'perihal' => trim($data['perihal']),
                'tujuan' => $tujuan,
                'kode_jenis_surat' => $kodeJenis,
                'jenis_surat' => $jenisSurat,
                'posisi' => $posisiAwal,
                'posisi_badge' => 'bg-warning-lt text-warning',
                'tgl_kirim' => now()->toDateString(), // Otomatis sesuai tanggal insert data
                'file1_path' => $file1Path,
                'file1_name' => $file1Name,
                'file1_size' => $file1Size,
                'file2_path' => $file2Path,
                'file2_name' => $file2Name,
                'file2_size' => $file2Size,
                'tracking' => $this->createInitialTracking($tujuan),
                'user_id' => auth()->id(),
            ]);

            LogPengajuan::create([
                'pengajuan_id' => $pengajuan->id,
                'posisi' => $lembagaAwal,
                'jabatan' => 'Administrator',
                'tanggal_posisi' => now('Asia/Jakarta'),
                'catatan' => '',
                'file1' => $file1Path,
                'file2' => $file2Path,
                'status' => '',
            ]);
            $this->syncTrackingFromLogs($pengajuan);

            return $pengajuan->fresh();
        });
    }

    /**
     * Perbarui data pengajuan surat dan perbarui berkas jika ada berkas baru.
     */
    public function updatePengajuan(string|int $id, array $data, ?UploadedFile $file1 = null, ?UploadedFile $file2 = null): Pengajuan
    {
        return DB::transaction(function () use ($id, $data, $file1, $file2) {
            $pengajuan = $this->findPengajuan($id);

            if (! $pengajuan) {
                throw new \InvalidArgumentException("Data pengajuan [{$id}] tidak ditemukan.");
            }

            $jenisSurat = trim($data['jenis_surat']);
            $masterJenis = JenisSurat::where('jenis_surat', $jenisSurat)->first();

            $updateData = [
                'nomor_surat' => array_key_exists('nomor_surat', $data) && $data['nomor_surat'] !== null ? trim($data['nomor_surat']) : $pengajuan->nomor_surat,
                'perihal' => trim($data['perihal']),
                'tujuan' => trim($data['tujuan']),
                'jenis_surat' => $jenisSurat,
                'kode_jenis_surat' => $masterJenis ? $masterJenis->kode_jenis_surat : $pengajuan->kode_jenis_surat,
            ];

            if ($file1) {
                if ($pengajuan->file1_path && Storage::disk('local')->exists($pengajuan->file1_path)) {
                    Storage::disk('local')->delete($pengajuan->file1_path);
                }
                $updateData['file1_path'] = $file1->store('pengajuan/' . date('Y/m'), 'local');
                $updateData['file1_name'] = $file1->getClientOriginalName();
                $updateData['file1_size'] = $this->formatFileSize($file1->getSize());
            }

            if ($file2) {
                if ($pengajuan->file2_path && Storage::disk('local')->exists($pengajuan->file2_path)) {
                    Storage::disk('local')->delete($pengajuan->file2_path);
                }
                $updateData['file2_path'] = $file2->store('pengajuan/' . date('Y/m'), 'local');
                $updateData['file2_name'] = $file2->getClientOriginalName();
                $updateData['file2_size'] = $this->formatFileSize($file2->getSize());
            }

            $pengajuan->update($updateData);

            return $pengajuan->fresh();
        });
    }

    /**
     * Hapus berkas dan data pengajuan surat.
     */
    public function deletePengajuan(string|int $id): bool
    {
        return DB::transaction(function () use ($id) {
            $pengajuan = $this->findPengajuan($id);

            if (! $pengajuan) {
                return false;
            }

            if ($pengajuan->file1_path && Storage::disk('local')->exists($pengajuan->file1_path)) {
                Storage::disk('local')->delete($pengajuan->file1_path);
            }

            if ($pengajuan->file2_path && Storage::disk('local')->exists($pengajuan->file2_path)) {
                Storage::disk('local')->delete($pengajuan->file2_path);
            }

            return (bool) $pengajuan->delete();
        });
    }

    /**
     * Unduh berkas dokumen dari private storage.
     */
    public function downloadFile(string|int $id, string $fileType): StreamedResponse
    {
        $pengajuan = $this->findPengajuan($id);

        if (! $pengajuan) {
            abort(404, 'Data pengajuan tidak ditemukan.');
        }

        $path = $fileType === 'file2' ? $pengajuan->file2_path : $pengajuan->file1_path;
        $name = $fileType === 'file2' ? $pengajuan->file2_name : $pengajuan->file1_name;

        if (! $path || ! Storage::disk('local')->exists($path)) {
            abort(404, 'Berkas dokumen PDF tidak ditemukan di server.');
        }

        return Storage::disk('local')->download($path, $name ?? 'dokumen.pdf');
    }

    /**
     * Tampilkan berkas dokumen PDF secara inline (pratinjau) dari private storage.
     */
    public function previewFile(string|int $id, string $fileType): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        $pengajuan = $this->findPengajuan($id);

        if (! $pengajuan) {
            abort(404, 'Data pengajuan tidak ditemukan.');
        }

        $path = $fileType === 'file2' ? $pengajuan->file2_path : $pengajuan->file1_path;
        $name = $fileType === 'file2' ? $pengajuan->file2_name : $pengajuan->file1_name;

        if (! $path || ! Storage::disk('local')->exists($path)) {
            abort(404, 'Berkas dokumen PDF tidak ditemukan di server.');
        }

        return response()->file(Storage::disk('local')->path($path), [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . ($name ?? 'dokumen.pdf') . '"',
        ]);
    }

    /**
     * Kirim metadata pengajuan dan URL PDF aman ke aplikasi SIPASTI.
     */
    public function sendToSipasti(Pengajuan $pengajuan): void
    {
        $sipastiUrl = rtrim((string) config('integrasi.sipasti_api_url'), '/');
        $secret = (string) config('integrasi.webhook_secret');

        if (empty($sipastiUrl) || empty($secret)) {
            return;
        }

        $payload = [
            'external_ref' => $pengajuan->no_pengajuan,
            'nomor_surat' => $pengajuan->nomor_surat,
            'perihal' => $pengajuan->perihal,
            'tujuan' => $pengajuan->tujuan,
            'jenis_surat' => $pengajuan->jenis_surat,
            'kode_jenis_surat' => $pengajuan->kode_jenis_surat,
            'tgl_kirim' => $pengajuan->getRawOriginal('tgl_kirim') ?? now()->toDateString(),
            'file1_url' => $pengajuan->file1_path ? route('pengajuan.preview', ['id' => $pengajuan->id, 'fileType' => 'file1']) : null,
            'file1_name' => $pengajuan->file1_name,
            'file2_url' => $pengajuan->file2_path ? route('pengajuan.preview', ['id' => $pengajuan->id, 'fileType' => 'file2']) : null,
            'file2_name' => $pengajuan->file2_name,
        ];

        $jsonPayload = json_encode($payload);
        $signature = hash_hmac('sha256', $jsonPayload, $secret);

        try {
            $response = Http::timeout(5)
                ->withHeaders([
                    'X-Signature' => $signature,
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                ])
                ->withBody($jsonPayload, 'application/json')
                ->post("{$sipastiUrl}/integrasi/bump/pengajuan");

            if ($response->successful()) {
                $body = $response->json();
                $pengajuan->update([
                    'id_sipasti' => $body['id_pengajuan'] ?? null,
                    'sipasti_status' => 'terkirim',
                    'sipasti_synced_at' => now(),
                ]);
            } else {
                $pengajuan->update(['sipasti_status' => 'gagal']);
                SystemLog::warning("Gagal sinkron ke SIPASTI untuk {$pengajuan->no_pengajuan}: HTTP {$response->status()}");
            }
        } catch (\Throwable $e) {
            $pengajuan->update(['sipasti_status' => 'gagal']);
            SystemLog::warning("Koneksi ke SIPASTI gagal untuk {$pengajuan->no_pengajuan}: {$e->getMessage()}");
        }
    }

    /**
     * Tangani pembaruan status, posisi jabatan, ACC, atau revisi dari webhook SIPASTI.
     */
    public function handleSipastiWebhook(array $payload): Pengajuan
    {
        $externalRef = $payload['external_ref'] ?? null;
        $pengajuan = Pengajuan::where('no_pengajuan', $externalRef)->firstOrFail();

        $event = $payload['event'] ?? 'posisi_diperbarui';
        $posisiBaru = $payload['posisi'] ?? $pengajuan->posisi;
        $jabatan = $payload['jabatan'] ?? $posisiBaru;
        $catatan = $payload['catatan'] ?? '';
        $waktu = $payload['waktu'] ?? now()->translatedFormat('d M Y H:i');

        $tracking = is_array($pengajuan->tracking) ? $pengajuan->tracking : [];
        foreach ($tracking as &$step) {
            if (($step['status'] ?? '') === 'current') {
                $step['status'] = 'done';
                $step['color'] = 'bg-green-lt text-green';
                $step['waktu'] = $waktu;
            }
        }
        unset($step);

        if ($event === 'surat_selesai') {
            $pengajuan->posisi = 'Pengirim (Administrator)';
            $pengajuan->posisi_badge = 'bg-success-lt text-success';
            $pengajuan->sipasti_status = 'selesai';
            $tahapAcc = str_contains(strtolower($jabatan . ' ' . $posisiBaru), 'pengasuh')
                ? 'Surat Telah di ACC Pengasuh dan dikirimkan Kembali ke Pengirim'
                : "Surat Telah di ACC {$posisiBaru}";
            $tracking[] = [
                'waktu' => $waktu,
                'tahap' => $tahapAcc,
                'petugas' => $jabatan,
                'keterangan' => $catatan,
                'durasi' => $payload['durasi'] ?? '0 menit',
                'status' => 'done',
                'color' => 'bg-success-lt text-success',
            ];
        } elseif ($event === 'surat_revisi') {
            $pengajuan->posisi = 'Pengirim';
            $pengajuan->posisi_badge = 'bg-danger-lt text-danger';
            $pengajuan->sipasti_status = 'revisi';
            $pengajuan->catatan_revisi = $catatan;
            $tracking[] = [
                'waktu' => $waktu,
                'tahap' => "Terdapat Catatan Revisi / Dikembalikan ke {$posisiBaru}",
                'petugas' => $jabatan,
                'keterangan' => $catatan,
                'durasi' => $payload['durasi'] ?? '0 menit',
                'status' => 'current',
                'color' => 'bg-danger-lt text-danger',
            ];
        } elseif ($event === 'surat_diterima') {
            $pengajuan->posisi = "{$posisiBaru} ({$jabatan})";
            $pengajuan->posisi_badge = 'bg-warning-lt text-warning';
            $pengajuan->sipasti_status = 'diproses';
            $tracking[] = [
                'waktu' => $waktu,
                'tahap' => "Surat Telah diterima {$posisiBaru} ({$jabatan})",
                'petugas' => $jabatan,
                'keterangan' => $catatan,
                'durasi' => $payload['durasi'] ?? '0 menit',
                'status' => 'current',
                'color' => 'bg-warning-lt text-warning',
            ];
        } else {
            $pengajuan->posisi = "{$posisiBaru} ({$jabatan})";
            $pengajuan->posisi_badge = 'bg-warning-lt text-warning';
            $pengajuan->sipasti_status = 'diproses';
            $tahapPosisi = strtolower(trim($jabatan)) === 'pengasuh'
                ? 'Surat Dihaturkan Ke Admin Pengasuh Pesantren'
                : "Surat berada di {$posisiBaru} ({$jabatan})";
            $tracking[] = [
                'waktu' => $waktu,
                'tahap' => $tahapPosisi,
                'petugas' => $jabatan,
                'keterangan' => $catatan,
                'durasi' => $payload['durasi'] ?? '0 menit',
                'status' => 'current',
                'color' => 'bg-warning-lt text-warning',
            ];
        }

        $kodeStatusLog = match ($event) {
            'surat_selesai' => 'FN',
            'surat_revisi' => 'KMB',
            'surat_diterima' => 't',
            default => '',
        };

        LogPengajuan::create([
            'pengajuan_id' => $pengajuan->id,
            'posisi' => $event === 'surat_revisi' ? 'Pengirim' : $posisiBaru,
            'jabatan' => $jabatan,
            'tanggal_posisi' => now('Asia/Jakarta'),
            'catatan' => $catatan,
            'file1' => $pengajuan->file1_path,
            'file2' => $pengajuan->file2_path,
            'status' => $kodeStatusLog,
        ]);

        $pengajuan->sipasti_synced_at = now();
        $pengajuan->save();
        $this->syncTrackingFromLogs($pengajuan);

        return $pengajuan->fresh();
    }

    /**
     * Unggah berkas revisi dari BUMP dan kirim ulang ke antrean SIPASTI.
     */
    public function submitRevisi(string|int $id, array $data, ?UploadedFile $file1 = null, ?UploadedFile $file2 = null): Pengajuan
    {
        return DB::transaction(function () use ($id, $data, $file1, $file2) {
            $pengajuan = $this->findPengajuan($id);

            if (! $pengajuan) {
                throw new \InvalidArgumentException("Data pengajuan [{$id}] tidak ditemukan.");
            }

            if (! empty($data['nomor_surat'])) {
                $pengajuan->nomor_surat = trim($data['nomor_surat']);
            }
            if (! empty($data['jenis_surat'])) {
                $pengajuan->jenis_surat = trim($data['jenis_surat']);
            }
            if (! empty($data['perihal'])) {
                $pengajuan->perihal = trim($data['perihal']);
            }
            if (! empty($data['tujuan'])) {
                $pengajuan->tujuan = trim($data['tujuan']);
            }

            if ($file1) {
                if ($pengajuan->file1_path && Storage::disk('local')->exists($pengajuan->file1_path)) {
                    Storage::disk('local')->delete($pengajuan->file1_path);
                }
                $pengajuan->file1_path = $file1->store('pengajuan/' . date('Y/m'), 'local');
                $pengajuan->file1_name = $file1->getClientOriginalName();
                $pengajuan->file1_size = $this->formatFileSize($file1->getSize());
            }

            if ($file2) {
                if ($pengajuan->file2_path && Storage::disk('local')->exists($pengajuan->file2_path)) {
                    Storage::disk('local')->delete($pengajuan->file2_path);
                }
                $pengajuan->file2_path = $file2->store('pengajuan/' . date('Y/m'), 'local');
                $pengajuan->file2_name = $file2->getClientOriginalName();
                $pengajuan->file2_size = $this->formatFileSize($file2->getSize());
            }

            $lembagaTujuan = match ($pengajuan->tujuan) {
                'Bendahara' => 'Bendahara',
                'BPK2M' => 'BPK2M',
                default => 'Sekretariat',
            };
            $jabatanAwal = match ($lembagaTujuan) {
                'Bendahara' => 'Admin Bendahara',
                'BPK2M' => 'Admin BPK2M',
                default => 'Admin Sekretariat',
            };

            $pengajuan->posisi = "{$lembagaTujuan} (Administrator)";
            $pengajuan->posisi_badge = 'bg-warning-lt text-warning';
            $pengajuan->sipasti_status = 'diproses';

            LogPengajuan::create([
                'pengajuan_id' => $pengajuan->id,
                'posisi' => $lembagaTujuan,
                'jabatan' => 'Administrator',
                'tanggal_posisi' => now('Asia/Jakarta'),
                'catatan' => trim($data['catatan'] ?? ''),
                'file1' => $pengajuan->file1_path,
                'file2' => $pengajuan->file2_path,
                'status' => '',
            ]);

            $pengajuan->save();
            $this->syncTrackingFromLogs($pengajuan);

            return $pengajuan->fresh();
        });
    }

    /**
     * Sinkronisasi kolom tracking dari tabel log_pengajuan beserta kalkulasi durasi otomatis ala SIPASTI.
     */
    public function syncTrackingFromLogs(Pengajuan $pengajuan): void
    {
        $logs = LogPengajuan::where('pengajuan_id', $pengajuan->id)
            ->orderBy('tanggal_posisi', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        if ($logs->isEmpty()) {
            return;
        }

        $totalCount = $logs->count();
        $tracking = [];

        foreach ($logs as $idx => $log) {
            if ($idx === 0) {
                $durasi = '-';
            } else {
                $prevDate = \Carbon\Carbon::parse($logs[$idx - 1]->tanggal_posisi);
                $currDate = \Carbon\Carbon::parse($log->tanggal_posisi);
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

            $tahap = match (true) {
                $posisi === 'Pengirim' || $status === 'KMB' => 'Surat Telah Kembali ke Pengirim',
                strtolower(trim($jabatan)) === 'pengasuh' => 'Surat Dihaturkan Ke Admin Pengasuh Pesantren',
                $status === 'FN' => str_contains(strtolower($jabatan . ' ' . $posisi), 'pengasuh')
                    ? 'Surat Telah di ACC Pengasuh dan dikirimkan Kembali ke Pengirim'
                    : "Surat Telah di ACC {$posisi}",
                $status === 'k' => "Surat Dilanjutkan Ke {$posisi}" . ($jabatan ? " ({$jabatan})" : ''),
                $status === 't' => "Surat Telah diterima {$posisi}" . ($jabatan ? " ({$jabatan})" : ''),
                default => "Surat berada di {$posisi}" . ($jabatan ? " ({$jabatan})" : ''),
            };

            $isLast = ($idx === $totalCount - 1);
            $stepStatus = ($isLast && $status !== 'FN') ? 'current' : 'done';
            $color = match (true) {
                $status === 'FN' => 'bg-success-lt text-success',
                $status === 'KMB' || $posisi === 'Pengirim' => 'bg-danger-lt text-danger',
                $stepStatus === 'current' => 'bg-warning-lt text-warning',
                default => 'bg-green-lt text-green',
            };

            $tracking[] = [
                'waktu' => $log->tanggal_posisi ? $log->tanggal_posisi->translatedFormat('d M Y H:i') : '-',
                'tahap' => $tahap,
                'petugas' => $jabatan ?: 'SIPASTI',
                'keterangan' => $log->catatan ?? '',
                'durasi' => $durasi,
                'status' => $stepStatus,
                'color' => $color,
            ];
        }

        $pengajuan->tracking = $tracking;
        $pengajuan->saveQuietly();
    }
}
