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
        Schema::table('keluarmasukmaterials', function (Blueprint $table) {
            $table->foreignId('id_kontrak_material')->constrained('kontrakmaterials')->cascadeOnDelete();
            $table->foreignId('id_list_rab')->constrained('listrabs')->cascadeOnDelete();
            $table->foreignId('id_satuan')->constrained('satuans')->cascadeOnDelete();
            $table->string('jenis');
            $table->double('volume');
            $table->string('keluar_masuk');
            $table->date('tgl_keluar_masuk');
        });
    }

    public function down(): void
    {
        Schema::table('keluarmasukmaterials', function (Blueprint $table) {
            $table->dropConstrainedForeignId('id_kontrak_material');
            $table->dropConstrainedForeignId('id_list_rab');
            $table->dropConstrainedForeignId('id_satuan');
            $table->dropColumn(['jenis', 'volume', 'keluar_masuk', 'tgl_keluar_masuk']);
        });
    }
};
