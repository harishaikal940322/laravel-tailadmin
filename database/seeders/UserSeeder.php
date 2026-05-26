<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $superAdmin = User::firstOrCreate(
            ['email' => 'superadmin@example.com'],
            [
                'name'      => 'Super Admin',
                'password'  => Hash::make('password'),
                'is_active' => true,
            ]
        );
        $superAdmin->syncRoles('super_admin');

        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name'      => 'Admin User',
                'password'  => Hash::make('password'),
                'is_active' => true,
            ]
        );
        $admin->syncRoles('admin');

        $user = User::firstOrCreate(
            ['email' => 'user@example.com'],
            [
                'name'      => 'Regular User',
                'password'  => Hash::make('password'),
                'is_active' => true,
            ]
        );
        $user->syncRoles('user');

        $this->command->info('Users seeded: superadmin@example.com / admin@example.com / user@example.com (password: password)');
    }
}
