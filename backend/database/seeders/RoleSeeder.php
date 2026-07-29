<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::firstOrCreate(['name' => 'Administrator']);
        $operatorRole = Role::firstOrCreate(['name' => 'Operator']);
        $viewerRole = Role::firstOrCreate(['name' => 'Viewer']);

        // Create QA Accounts
        User::updateOrCreate(
            ['email' => 'admin@savarezhub.local'],
            ['name' => 'Admin User', 'password' => Hash::make('password'), 'role_id' => $adminRole->id]
        );

        User::updateOrCreate(
            ['email' => 'operator@savarezhub.local'],
            ['name' => 'Operator User', 'password' => Hash::make('password'), 'role_id' => $operatorRole->id]
        );

        User::updateOrCreate(
            ['email' => 'viewer@savarezhub.local'],
            ['name' => 'Viewer User', 'password' => Hash::make('password'), 'role_id' => $viewerRole->id]
        );

        // Assign default role (Viewer) to existing users if they don't have one
        User::whereNull('role_id')->update(['role_id' => $viewerRole->id]);
    }
}
