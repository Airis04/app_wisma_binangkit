<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create roles if not exist
        $roles = ['super_admin', 'admin', 'user'];
        foreach ($roles as $roleName) {
            Role::firstOrCreate(
                ['name' => $roleName, 'guard_name' => 'web']
            );
        }

        // Create super admin user
        $admin = User::firstOrCreate(
            ['email' => 'admin@wismabinangkit.com'],
            [
                'name' => 'Super Admin',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
            ]
        );

        if (!$admin->hasRole('super_admin')) {
            $admin->assignRole('super_admin');
        }

        // Create test user
        $testUser = User::firstOrCreate(
            ['email' => 'user@test.com'],
            [
                'name' => 'Test User',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
                'phone' => '081234567890',
            ]
        );

        if (!$testUser->hasRole('user')) {
            $testUser->assignRole('user');
        }

        $this->command->info('✅ Users created successfully!');
        $this->command->info('Admin - Email: admin@wismabinangkit.com, Password: password');
        $this->command->info('User - Email: user@test.com, Password: password');
    }
}
