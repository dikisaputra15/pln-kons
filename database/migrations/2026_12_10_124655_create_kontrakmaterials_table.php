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
        Schema::create('kontrakmaterials', function (Blueprint $table) {
            $table->id();

            $table->bigInteger('id_material')->unsigned();
            $table->foreign('id_material')->references('id')->on('stokmaterials')->onDelete('cascade');

            $table->bigInteger('id_pelaksana')->unsigned();
            $table->foreign('id_pelaksana')->references('id')->on('pelaksanas')->onDelete('cascade');

            $table->bigInteger('id_satuan')->unsigned();
            $table->foreign('id_satuan')->references('id')->on('satuans')->onDelete('cascade');

            $table->double('volume');
            $table->date('tgl_aktif');
            $table->date('tgl_berakhir');
            $table->date('tgl_terkirim');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kontrakmaterials');
    }
};
