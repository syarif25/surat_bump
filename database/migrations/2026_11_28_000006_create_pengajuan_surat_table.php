<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pengajuan_surat', function (Blueprint $table) {
            $table->id();
            $table->string('no_pengajuan', 50)->unique()->index();
            $table->text('perihal');
            $table->string('tujuan', 100)->index();
            $table->string('kode_jenis_surat', 20)->nullable()->index();
            $table->string('jenis_surat', 255)->index();
            $table->string('posisi', 100)->default('Verifikasi Kasubag Umum')->index();
            $table->string('posisi_badge', 100)->default('bg-warning-lt text-warning');
            $table->date('tgl_kirim')->index();
            $table->string('file1_path')->nullable();
            $table->string('file1_name')->nullable();
            $table->string('file1_size', 50)->nullable();
            $table->string('file2_path')->nullable();
            $table->string('file2_name')->nullable();
            $table->string('file2_size', 50)->nullable();
            $table->json('tracking')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengajuan_surat');
    }
};
