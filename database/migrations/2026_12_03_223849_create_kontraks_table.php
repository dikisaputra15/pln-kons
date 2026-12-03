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
        Schema::create('kontraks', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('id_khs')->unsigned();
            $table->foreign('id_khs')->references('id')->on('khs')->onDelete('cascade');
            $table->string('uraian_kontrak');
            $table->string('jenis_kontrak');
            $table->double('nilai_kontrak');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kontraks');
    }
};
