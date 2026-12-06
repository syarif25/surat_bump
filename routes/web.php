<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Master\JabatanController;
use App\Http\Controllers\Master\JenisSuratController;
use App\Http\Controllers\Master\KodeArsipController;
use App\Http\Controllers\Master\LembagaController;
use App\Http\Controllers\Master\PenggunaController;
use App\Http\Controllers\Transaksi\PengajuanController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - e-Surat BUMP (UI Prototype)
|--------------------------------------------------------------------------
*/

// Redirect root to login page
Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Dashboard Mockup
Route::get('/dashboard', function (\Illuminate\Http\Request $request) {
    $startDate = $request->query('start_date');
    $endDate = $request->query('end_date');

    $query = \App\Models\Pengajuan::query()->latest();
    if ($startDate) {
        $query->whereDate('created_at', '>=', $startDate);
    }
    if ($endDate) {
        $query->whereDate('created_at', '<=', $endDate);
    }

    $all = $query->get();
    $totalPengajuan = $all->count();
    $selesaiCount = $all->filter(fn ($p) => $p->sipasti_status === 'selesai' || str_contains($p->posisi ?? '', 'Selesai'))->count();
    $revisiCount = $all->filter(fn ($p) => $p->sipasti_status === 'revisi' || str_contains($p->posisi ?? '', 'Revisi'))->count();
    $prosesCount = max(0, $totalPengajuan - $selesaiCount - $revisiCount);

    $sekretariatCount = $all->filter(fn ($p) => stripos($p->posisi ?? '', 'Sekretariat') !== false)->count();
    $bpk2mCount = $all->filter(fn ($p) => stripos($p->posisi ?? '', 'BPK2M') !== false)->count();
    $bendaharaCount = $all->filter(fn ($p) => stripos($p->posisi ?? '', 'Bendahara') !== false)->count();

    return view('dashboard', [
        'stats' => [
            'total' => $totalPengajuan,
            'proses' => $prosesCount,
            'revisi' => $revisiCount,
            'selesai' => $selesaiCount,
            'sekretariat' => $sekretariatCount,
            'bpk2m' => $bpk2mCount,
            'bendahara' => $bendaharaCount,
        ],
        'recentPengajuan' => $all->take(5),
        'startDate' => $startDate,
        'endDate' => $endDate,
    ]);
})->name('dashboard');

// Master Data Routes
Route::prefix('master')->group(function () {
    // Master > Pengguna
    Route::name('pengguna.')->group(function () {
        Route::get('/pengguna', [PenggunaController::class, 'index'])->name('index');
        Route::post('/pengguna', [PenggunaController::class, 'store'])->name('store');
        Route::put('/pengguna/{id}', [PenggunaController::class, 'update'])->name('update');
        Route::delete('/pengguna/{id}', [PenggunaController::class, 'destroy'])->name('destroy');
    });

    // Master > Lembaga
    Route::name('lembaga.')->group(function () {
        Route::get('/lembaga', [LembagaController::class, 'index'])->name('index');
        Route::post('/lembaga', [LembagaController::class, 'store'])->name('store');
        Route::put('/lembaga/{id}', [LembagaController::class, 'update'])->name('update');
        Route::delete('/lembaga/{id}', [LembagaController::class, 'destroy'])->name('destroy');
    });

    // Master > Jabatan
    Route::name('jabatan.')->group(function () {
        Route::get('/jabatan', [JabatanController::class, 'index'])->name('index');
        Route::post('/jabatan', [JabatanController::class, 'store'])->name('store');
        Route::put('/jabatan/{id}', [JabatanController::class, 'update'])->name('update');
        Route::delete('/jabatan/{id}', [JabatanController::class, 'destroy'])->name('destroy');
    });

    // Master > Kode Arsip
    Route::name('kode_arsip.')->group(function () {
        Route::get('/kode-arsip', [KodeArsipController::class, 'index'])->name('index');
        Route::post('/kode-arsip', [KodeArsipController::class, 'store'])->name('store');
        Route::put('/kode-arsip/{id}', [KodeArsipController::class, 'update'])->name('update');
        Route::delete('/kode-arsip/{id}', [KodeArsipController::class, 'destroy'])->name('destroy');
    });

    // Master > Jenis Surat
    Route::name('jenis_surat.')->group(function () {
        Route::get('/jenis-surat', [JenisSuratController::class, 'index'])->name('index');
        Route::post('/jenis-surat', [JenisSuratController::class, 'store'])->name('store');
        Route::put('/jenis-surat/{id}', [JenisSuratController::class, 'update'])->name('update');
        Route::delete('/jenis-surat/{id}', [JenisSuratController::class, 'destroy'])->name('destroy');
    });
});

// Transaksi Persuratan Routes
Route::prefix('transaksi')->name('pengajuan.')->group(function () {
    Route::get('/pengajuan', [PengajuanController::class, 'index'])->name('index');
    Route::post('/pengajuan', [PengajuanController::class, 'store'])->name('store');
    Route::put('/pengajuan/{id}', [PengajuanController::class, 'update'])->name('update');
    Route::delete('/pengajuan/{id}', [PengajuanController::class, 'destroy'])->name('destroy');
    Route::get('/pengajuan/{id}/download/{fileType}', [PengajuanController::class, 'download'])->name('download');
    Route::get('/pengajuan/{id}/preview/{fileType}', [PengajuanController::class, 'preview'])->name('preview');
    Route::post('/pengajuan/{id}/revisi', [PengajuanController::class, 'revisi'])->name('revisi');
    Route::get('/arsip', [PengajuanController::class, 'arsip'])->name('arsip');
    Route::get('/arsip-surat-masuk', [\App\Http\Controllers\Transaksi\ArsipSuratMasukController::class, 'index'])->name('arsip_masuk');
    Route::post('/arsip-surat-masuk', [\App\Http\Controllers\Transaksi\ArsipSuratMasukController::class, 'store'])->name('arsip_masuk.store');
    Route::put('/arsip-surat-masuk/{id}', [\App\Http\Controllers\Transaksi\ArsipSuratMasukController::class, 'update'])->name('arsip_masuk.update');
    Route::delete('/arsip-surat-masuk/{id}', [\App\Http\Controllers\Transaksi\ArsipSuratMasukController::class, 'destroy'])->name('arsip_masuk.destroy');
    Route::get('/arsip-surat-masuk/{id}/preview', [\App\Http\Controllers\Transaksi\ArsipSuratMasukController::class, 'preview'])->name('arsip_masuk.preview');
    Route::get('/manajemen-pengajuan', [PengajuanController::class, 'manajemen'])->name('manajemen');
    Route::get('/manajemen-log', [PengajuanController::class, 'manajemenLog'])->name('log');
    Route::post('/manajemen-log', [PengajuanController::class, 'storeLog'])->name('log.store');
    Route::put('/manajemen-log/{logId}', [PengajuanController::class, 'updateLog'])->name('log.update');
    Route::delete('/manajemen-log/{id}/{index}', [PengajuanController::class, 'destroyLog'])->name('log.destroy');
});

// Alias shortcut for /pengajuan
Route::redirect('/pengajuan', '/transaksi/pengajuan');

// Webhook Integrasi dari SIPASTI (Proteksi HMAC-SHA256)
Route::post('/api/integrasi/webhook-sipasti', [\App\Http\Controllers\Api\SipastiWebhookController::class, 'handle'])
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class])
    ->name('integrasi.webhook_sipasti');

// API Single Source of Truth untuk SIPASTI (Seluruh data BUMP hanya disimpan di DB surat_bump)
Route::prefix('api/integrasi/sipasti')
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class])
    ->group(function () {
        Route::get('/pengajuan', [\App\Http\Controllers\Api\SipastiApiController::class, 'index']);
        Route::get('/pengajuan/{ref}/log', [\App\Http\Controllers\Api\SipastiApiController::class, 'logs']);
        Route::post('/pengajuan/{ref}/terima', [\App\Http\Controllers\Api\SipastiApiController::class, 'terima']);
        Route::post('/pengajuan/{ref}/lanjut', [\App\Http\Controllers\Api\SipastiApiController::class, 'lanjut']);
        Route::post('/pengajuan/{ref}/kembalikan', [\App\Http\Controllers\Api\SipastiApiController::class, 'kembalikan']);
        Route::post('/pengajuan/{ref}/finish', [\App\Http\Controllers\Api\SipastiApiController::class, 'finish']);
    });
