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
        Schema::table('programs', function (Blueprint $table): void {
            $table->unsignedBigInteger('id_unit')->nullable()->change();
            $table->foreignId('id_unit_induk')->nullable()->constrained('uids')->nullOnDelete();
        });

        DB::table('programs')->update([
            'id_unit_induk' => DB::table('units')->select('id_unit_induk')->whereColumn('units.id', 'programs.id_unit'),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('programs', function (Blueprint $table): void {
            $table->unsignedBigInteger('id_unit')->nullable(false)->change();
            $table->dropConstrainedForeignId('id_unit_induk');
        });
    }
};
