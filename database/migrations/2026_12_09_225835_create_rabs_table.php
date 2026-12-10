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
        Schema::create('rabs', function (Blueprint $table) {
            $table->id();

            $table->bigInteger('id_list_rab')->unsigned();
            $table->foreign('id_list_rab')->references('id')->on('listrabs')->onDelete('cascade');

            $table->bigInteger('id_item')->unsigned();
            $table->foreign('id_item')->references('id')->on('items')->onDelete('cascade');

            $table->bigInteger('id_prk')->unsigned();
            $table->foreign('id_prk')->references('id')->on('prks')->onDelete('cascade');

            $table->bigInteger('id_kontrak')->unsigned();
            $table->foreign('id_kontrak')->references('id')->on('kontraks')->onDelete('cascade');

            $table->double('volume_pagu_template');
            $table->double('volume_pagu_satuan');
            $table->double('volume_khs_template');
            $table->double('volume_khs_satuan');
            $table->double('total_volume_khs');
            $table->double('volume_kontrak_template');
            $table->double('volume_kontrak_satuan');
            $table->double('total_volume_kontrak');
            $table->double('volume_wo_template');
            $table->double('volume_wo_satuan');
            $table->double('total_volume_wo');
            $table->double('volume_realisasi_template');
            $table->double('volume_realisasi_satuan');
            $table->double('total_realisasi');
            $table->double('jumlah_harga');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rabs');
    }
};
