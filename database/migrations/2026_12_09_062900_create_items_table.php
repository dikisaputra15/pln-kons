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
        Schema::create('items', function (Blueprint $table) {
            $table->id();

            $table->bigInteger('id_jenis')->unsigned();
            $table->foreign('id_jenis')->references('id')->on('jenis')->onDelete('cascade');

            $table->bigInteger('id_satuan')->unsigned();
            $table->foreign('id_satuan')->references('id')->on('satuans')->onDelete('cascade');

            $table->bigInteger('id_jenis_pekerjaan')->unsigned();
            $table->foreign('id_jenis_pekerjaan')->references('id')->on('jenispekerjaans')->onDelete('cascade');

            $table->bigInteger('id_sub_jenis_pekerjaan')->unsigned();
            $table->foreign('id_sub_jenis_pekerjaan')->references('id')->on('subjenispekerjaans')->onDelete('cascade');

            $table->bigInteger('id_jenis_pengadaan')->unsigned();
            $table->foreign('id_jenis_pengadaan')->references('id')->on('jenispengadaans')->onDelete('cascade');

            $table->bigInteger('id_unit')->unsigned();
            $table->foreign('id_unit')->references('id')->on('units')->onDelete('cascade');

            $table->bigInteger('id_khs')->unsigned();
            $table->foreign('id_khs')->references('id')->on('khs')->onDelete('cascade');

            $table->decimal('harga_satuan_analisa');
            $table->decimal('harga_satuan_kontrak');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
