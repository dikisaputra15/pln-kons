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
        Schema::create('trafogis', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('id_gi')->unsigned();
            $table->foreign('id_gi')->references('id')->on('gis')->onDelete('cascade');
            $table->string('nama_trafo_gi');
            $table->double('kapasitas_ampere');
            $table->decimal('kapasitas_mva');
            $table->double('beban_tertinggi_ampere');
            $table->decimal('hasil_beban_tertinggi_ampere');
            $table->double('beban_rata_ampere');
            $table->decimal('hasil_beban_rata_ampere');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trafogis');
    }
};
