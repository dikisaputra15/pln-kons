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
        Schema::table('kontraks', function (Blueprint $table): void {
            $table->string('no_kontrak')->nullable()->unique();
            $table->string('nama_pelaksana')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kontraks', function (Blueprint $table): void {
            $table->dropUnique(['no_kontrak']);
            $table->dropColumn(['no_kontrak', 'nama_pelaksana']);
        });
    }
};
