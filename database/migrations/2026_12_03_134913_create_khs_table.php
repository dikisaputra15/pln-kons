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
        Schema::create('khs', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('id_pelaksana')->unsigned();
            $table->foreign('id_pelaksana')->references('id')->on('pelaksanas')->onDelete('cascade');
            $table->string('nama_khs');
            $table->double('pagu_khs');
            $table->double('total_nilai_kontrak');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('khs');
    }
};
