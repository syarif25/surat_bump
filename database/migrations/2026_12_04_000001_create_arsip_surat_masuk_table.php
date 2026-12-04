<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('arsip_surat_masuk', function (Blueprint $table) {
            $table->id();
            $table->string('pengirim');
            $table->string('jenis_surat');
            $table->string('perihal', 500);
            $table->string('sifat', 20)->default('Biasa');
            $table->string('file_path');
            $table->string('file_name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('arsip_surat_masuk');
    }
};
