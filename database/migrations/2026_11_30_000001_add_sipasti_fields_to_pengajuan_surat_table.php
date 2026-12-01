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
        Schema::table('pengajuan_surat', function (Blueprint $table) {
            $table->string('id_sipasti', 50)->nullable()->index()->after('user_id');
            $table->string('sipasti_status', 50)->nullable()->index()->after('id_sipasti');
            $table->timestamp('sipasti_synced_at')->nullable()->after('sipasti_status');
            $table->text('catatan_revisi')->nullable()->after('sipasti_synced_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pengajuan_surat', function (Blueprint $table) {
            $table->dropColumn(['id_sipasti', 'sipasti_status', 'sipasti_synced_at', 'catatan_revisi']);
        });
    }
};
