<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Transaksi\PengajuanService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SipastiWebhookController extends Controller
{
    public function __construct(
        protected PengajuanService $pengajuanService
    ) {}

    /**
     * Menerima webhook update posisi, ACC, atau revisi dari SIPASTI.
     * POST /api/integrasi/webhook-sipasti
     */
    public function handle(Request $request): JsonResponse
    {
        $secret = (string) config('integrasi.webhook_secret');
        $signature = (string) $request->header('X-Signature');
        $rawPayload = $request->getContent();

        if (empty($secret) || empty($signature)) {
            return response()->json(['success' => false, 'message' => 'Unauthorized: Missing signature'], 401);
        }

        $expectedSignature = hash_hmac('sha256', $rawPayload, $secret);
        if (! hash_equals($expectedSignature, $signature)) {
            return response()->json(['success' => false, 'message' => 'Unauthorized: Invalid signature'], 401);
        }

        $validated = $request->validate([
            'external_ref' => ['required', 'string'],
            'event' => ['required', 'string', 'in:posisi_diperbarui,surat_selesai,surat_revisi'],
            'posisi' => ['nullable', 'string'],
            'jabatan' => ['nullable', 'string'],
            'catatan' => ['nullable', 'string'],
            'waktu' => ['nullable', 'string'],
        ]);

        $pengajuan = $this->pengajuanService->handleSipastiWebhook($validated);

        return response()->json([
            'success' => true,
            'message' => 'Status pengajuan berhasil diperbarui dari SIPASTI.',
            'no_pengajuan' => $pengajuan->no_pengajuan,
            'posisi' => $pengajuan->posisi,
        ]);
    }
}
