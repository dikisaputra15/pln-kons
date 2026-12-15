<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('kontraks', function (Blueprint $table): void {
            $table->unsignedBigInteger('id_khs')->nullable()->change();
            $table->foreignId('id_program')->nullable()->constrained('programs')->nullOnDelete();
            $table->foreignId('id_prk')->nullable()->constrained('prks')->nullOnDelete();
        });

        DB::table('kontraks')->where('jenis_kontrak', 'NON KHS')->update(['id_khs' => null]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kontraks', function (Blueprint $table): void {
            $table->unsignedBigInteger('id_khs')->nullable(false)->change();
            $table->dropConstrainedForeignId('id_prk');
            $table->dropConstrainedForeignId('id_program');
        });
    }
};
