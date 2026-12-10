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
        Schema::create('stokmaterials', function (Blueprint $table) {
            $table->id();

            $table->bigInteger('id_satuan')->unsigned();
            $table->foreign('id_satuan')->references('id')->on('satuans')->onDelete('cascade');

            $table->string('nama_material');
            $table->string('stok_sap')->nullable();
            $table->string('stok_fisik')->nullable();
            $table->string('kebutuhan_jangka_panjang')->nullable();
            $table->string('kebutuhan_jangka_pendek')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stokmaterials');
    }
};
