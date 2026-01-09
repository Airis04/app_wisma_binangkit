<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create roles
        $superAdmin = Role::firstOrCreate(['name' => 'super_admin']);
        $admin = Role::firstOrCreate(['name' => 'admin']);
        
        // Create permissions
        $permissions = [
            'view_homestays',
            'create_homestays',
            'edit_homestays',
            'delete_homestays',
            'view_bookings',
            'edit_bookings',
            'delete_bookings',
            'view_users',
            'create_users',
            'edit_users',
            'delete_users',
            'manage_roles',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Assign all permissions to super_admin
        $superAdmin->syncPermissions($permissions);

        // Assign limited permissions to admin
        $admin->syncPermissions([
            'view_homestays',
            'create_homestays',
            'edit_homestays',
            'view_bookings',
            'edit_bookings',
            'view_users',
        ]);

        // Create super admin user
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@wismabinangkit.com'],
            [
                'name' => 'Super Admin',
                'password' => bcrypt('password'),
            ]
        );

        $adminUser->assignRole('super_admin');

        $this->command->info('Admin user created: admin@wismabinangkit.com / password');
    }
}
