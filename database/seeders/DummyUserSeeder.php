<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DummyUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (! app()->environment('local', 'testing')) {
            return;
        }

        // Reset cache role & permission Spatie sebelum seeding
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // 1. Buat role 'admin' (aman jika sudah ada)
        $adminRole = Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'web',
        ]);

        // 2. Buat atau ambil user admin
        $user = User::query()->firstOrCreate(
            ['email' => 'admin@gmail.com'],
            ['username' => 'admin', 'name' => 'Admin', 'password' => 'admin12345'],
        );

        // 3. Assign role 'admin' ke user
        $user->assignRole($adminRole);
    }
}
