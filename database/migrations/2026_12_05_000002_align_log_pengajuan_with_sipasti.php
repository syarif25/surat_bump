<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('log_pengajuan');

        Schema::create('log_pengajuan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengajuan_id')->constrained('pengajuan_surat')->cascadeOnDelete();
            $table->string('posisi')->nullable();
            $table->string('jabatan')->nullable();
            $table->dateTime('tanggal_posisi');
            $table->text('catatan')->nullable();
            $table->string('file1')->nullable();
            $table->string('file2')->nullable();
            $table->string('status', 30)->nullable();
            $table->timestamps();

            $table->index(['pengajuan_id', 'tanggal_posisi'], 'idx_log_pengajuan_tanggal');
        });

        // Backfill existing tracking JSON entries into log_pengajuan
        if (Schema::hasTable('pengajuan_surat')) {
            $rows = DB::table('pengajuan_surat')->select('id', 'tracking', 'file1_path', 'file2_path', 'created_at')->get();
            foreach ($rows as $row) {
                $tracking = json_decode($row->tracking ?? '[]', true);
                if (! is_array($tracking)) {
                    continue;
                }
                foreach ($tracking as $log) {
                    $tanggal = now('Asia/Jakarta');
                    if (! empty($log['waktu'])) {
                        try {
                            $tanggal = \Carbon\Carbon::parse($log['waktu'], 'Asia/Jakarta');
                        } catch (\Throwable) {
                            $tanggal = $row->created_at ? \Carbon\Carbon::parse($row->created_at) : now('Asia/Jakarta');
                        }
                    }

                    DB::table('log_pengajuan')->insert([
                        'pengajuan_id' => $row->id,
                        'posisi' => $log['tahap'] ?? '-',
                        'jabatan' => $log['petugas'] ?? null,
                        'tanggal_posisi' => $tanggal->format('Y-m-d H:i:s'),
                        'catatan' => $log['keterangan'] ?? null,
                        'file1' => $row->file1_path ?? null,
                        'file2' => $row->file2_path ?? null,
                        'status' => $log['status'] ?? 'k',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('log_pengajuan');
    }
};
