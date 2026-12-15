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
        Schema::table('users', function (Blueprint $table): void {
            $table->foreignId('id_unit_induk')->nullable()->after('updated_at')->constrained('uids')->nullOnDelete();
        });

        DB::table('users')->whereNotNull('id_unit')->update([
            'id_unit_induk' => DB::table('units')->select('id_unit_induk')->whereColumn('units.id', 'users.id_unit'),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('id_unit_induk');
        });
    }
};
