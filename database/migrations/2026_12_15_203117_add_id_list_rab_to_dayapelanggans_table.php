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
        Schema::table('dayapelanggans', function (Blueprint $table): void {
            $table->foreignId('id_list_rab')->nullable()->constrained('listrabs')->nullOnDelete();
        });

        DB::table('dayapelanggans')->update([
            'id_list_rab' => DB::table('listrabs')->selectRaw('MIN(id)')
                ->whereColumn('listrabs.id_pelanggan', 'dayapelanggans.id_pelanggan')
                ->groupBy('listrabs.id_pelanggan')->havingRaw('COUNT(*) = 1'),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('dayapelanggans', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('id_list_rab');
        });
    }
};
