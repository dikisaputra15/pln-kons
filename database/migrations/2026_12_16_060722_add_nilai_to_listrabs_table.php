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
        Schema::table('listrabs', function (Blueprint $table): void {
            $table->decimal('nilai_mdu', 15, 2)->default(0);
            $table->decimal('nilai_nmdu', 15, 2)->default(0);
            $table->decimal('nilai_jasa', 15, 2)->default(0);
            $table->decimal('nilai_total', 16, 2)->virtualAs('nilai_mdu + nilai_nmdu + nilai_jasa');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('listrabs', function (Blueprint $table): void {
            $table->dropColumn('nilai_total');
            $table->dropColumn(['nilai_mdu', 'nilai_nmdu', 'nilai_jasa']);
        });
    }
};
