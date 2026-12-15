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
        Schema::table('prks', function (Blueprint $table): void {
            $table->foreignId('id_unit_induk')->nullable()->constrained('uids')->nullOnDelete();
            $table->foreignId('id_unit')->nullable()->constrained('units')->nullOnDelete();
        });

        DB::table('prks')->update([
            'id_unit' => DB::table('programs')->select('id_unit')->whereColumn('programs.id', 'prks.id_program'),
            'id_unit_induk' => DB::table('programs')
                ->join('units', 'units.id', '=', 'programs.id_unit')
                ->select('units.id_unit_induk')
                ->whereColumn('programs.id', 'prks.id_program'),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('prks', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('id_unit');
            $table->dropConstrainedForeignId('id_unit_induk');
        });
    }
};
