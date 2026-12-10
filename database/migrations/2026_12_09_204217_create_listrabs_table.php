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
        Schema::create('listrabs', function (Blueprint $table) {
            $table->id();

            $table->bigInteger('id_unit')->unsigned();
            $table->foreign('id_unit')->references('id')->on('units')->onDelete('cascade');

            $table->bigInteger('id_kontrak')->unsigned();
            $table->foreign('id_kontrak')->references('id')->on('kontraks')->onDelete('cascade');

            $table->bigInteger('id_khs')->unsigned();
            $table->foreign('id_khs')->references('id')->on('khs')->onDelete('cascade');

            $table->bigInteger('id_program')->unsigned();
            $table->foreign('id_program')->references('id')->on('programs')->onDelete('cascade');

            $table->bigInteger('id_penyulang')->unsigned();
            $table->foreign('id_penyulang')->references('id')->on('penyulangs')->onDelete('cascade');

            $table->string('id_pelanggan');
            $table->string('id_wo');
            $table->string('nama_pelanggan');
            $table->text('alamat');
            $table->integer('jumlah');
            $table->double('delta_daya');
            $table->string('jenis_permohonan');
            $table->string('nomor_pic');
            $table->string('peruntukan');
            $table->string('status');
            $table->string('jenis');
            $table->string('status_anggaran');
            $table->date('tgl_permohonan');
            $table->date('tgl_nodin_sar');
            $table->date('tgl_survey');
            $table->date('tgl_reksis');
            $table->date('tgl_wo');
            $table->date('tgl_penyalaan');
            $table->string('no_nodin_sar');
            $table->string('no_wo');
            $table->string('no_kontrak');
            $table->double('npv');
            $table->double('irr');
            $table->double('pbp');
            $table->double('bcr');

            $table->string('pdf_gambar_denah')->nullable();
            $table->string('pdf_sld')->nullable();
            $table->string('pdf_dokumentasi')->nullable();
            $table->string('pdf_hasil_kurban')->nullable();
            $table->string('pdf_inspeksi_gardu')->nullable();
            $table->string('pdf_nodin_sar')->nullable();
            $table->string('pdf_surat_plg')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('listrabs');
    }
};
