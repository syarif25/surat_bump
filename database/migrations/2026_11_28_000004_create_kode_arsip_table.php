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
        Schema::create('kode_arsip', function (Blueprint $table) {
            $table->id();
            $table->string('kode_arsip', 20)->unique()->index();
            $table->string('nama_arsip', 255)->index();
            $table->string('jenis', 20)->default('Masuk')->index();
            $table->string('status', 20)->default('Aktif')->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kode_arsip');
    }
};
