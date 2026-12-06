<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('log_pengajuan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengajuan_id')->constrained('pengajuan_surat')->cascadeOnDelete();
            $table->string('waktu')->nullable();
            $table->string('tahap');
            $table->string('petugas')->nullable();
            $table->text('keterangan')->nullable();
            $table->string('durasi')->nullable();
            $table->string('status', 30)->default('done');
            $table->string('color', 60)->nullable();
            $table->timestamps();
        });

        // Backfill existing tracking JSON entries into log_pengajuan
        if (Schema::hasTable('pengajuan_surat')) {
            $rows = DB::table('pengajuan_surat')->select('id', 'tracking')->get();
            foreach ($rows as $row) {
                $tracking = json_decode($row->tracking ?? '[]', true);
                if (! is_array($tracking)) {
                    continue;
                }
                foreach ($tracking as $log) {
                    DB::table('log_pengajuan')->insert([
                        'pengajuan_id' => $row->id,
                        'waktu' => $log['waktu'] ?? null,
                        'tahap' => $log['tahap'] ?? '-',
                        'petugas' => $log['petugas'] ?? null,
                        'keterangan' => $log['keterangan'] ?? null,
                        'durasi' => $log['durasi'] ?? null,
                        'status' => $log['status'] ?? 'done',
                        'color' => $log['color'] ?? null,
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
