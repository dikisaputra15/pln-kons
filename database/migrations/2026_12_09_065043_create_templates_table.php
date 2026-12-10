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
        Schema::create('templates', function (Blueprint $table) {
            $table->id();

            $table->bigInteger('id_list_template')->unsigned();
            $table->foreign('id_list_template')->references('id')->on('listtemplates')->onDelete('cascade');

            $table->bigInteger('id_item')->unsigned();
            $table->foreign('id_item')->references('id')->on('items')->onDelete('cascade');

            $table->decimal('koefisien');
            $table->decimal('harga_satuan_item');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('templates');
    }
};
