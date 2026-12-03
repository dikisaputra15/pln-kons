<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        foreach (DB::table('users')->select('id', 'username')->lazyById() as $user) {
            $username = Str::lower(trim((string) $user->username));

            if ($username === '' || DB::table('users')->where('id', '<', $user->id)->where('username', $username)->exists()) {
                $username = $this->availableUsername($user->id);
            }

            if ($username !== $user->username) {
                DB::table('users')->where('id', $user->id)->update(['username' => $username]);
            }
        }

        Schema::table('users', function (Blueprint $table): void {
            $table->string('username')->nullable(false)->change();
            $table->unique('username');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropUnique(['username']);
            $table->string('username')->nullable()->change();
        });
    }

    private function availableUsername(int $id): string
    {
        $base = 'user-'.$id;
        $username = $base;
        $suffix = 1;

        while (DB::table('users')->whereRaw('LOWER(TRIM(username)) = ?', [$username])->exists()) {
            $username = $base.'-'.$suffix++;
        }

        return $username;
    }
};
