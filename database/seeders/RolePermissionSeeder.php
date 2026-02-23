<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // ==================== CREATE PERMISSIONS ====================
        $permissions = [
            // Lead Permissions
            'view leads',
            'view all leads',
            'create leads',
            'edit leads',
            'edit own leads',
            'delete leads',
            'delete own leads',
            'convert leads',

            // Customer Permissions
            'view customers',
            'view all customers',
            'create customers',
            'edit customers',
            'edit own customers',
            'delete customers',
            'delete own customers',

            // User Management Permissions
            'view users',
            'create users',
            'edit users',
            'delete users',

            // Activity Permissions
            'manage activities',
            'manage own activities',

            // File Permissions
            'manage attachments',
            'manage own attachments',

            // Task Permissions
            'manage tasks',
            'manage own tasks',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // ==================== CREATE ROLES & ASSIGN PERMISSIONS ====================

        // ADMIN - Full Access
        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $admin->givePermissionTo(Permission::all());

        // MANAGER - Can view all, manage most things
        $manager = Role::firstOrCreate(['name' => 'manager', 'guard_name' => 'web']);
        $manager->givePermissionTo([
            'view leads',
            'view all leads',
            'create leads',
            'edit leads',
            'delete leads',
            'convert leads',

            'view customers',
            'view all customers',
            'create customers',
            'edit customers',
            'delete customers',

            'view users', // Can view but not create/edit/delete users

            'manage activities',
            'manage attachments',
            'manage tasks',
        ]);

        // AGENT - Can only manage their own
        $agent = Role::firstOrCreate(['name' => 'agent', 'guard_name' => 'web']);
        $agent->givePermissionTo([
            'view leads',
            'create leads',
            'edit own leads',
            'delete own leads',
            'convert leads',

            'view customers',
            'create customers',
            'edit own customers',
            'delete own customers',

            'manage own activities',
            'manage own attachments',
            'manage own tasks',
        ]);

        $this->command->info('Roles and Permissions created successfully!');
    }
}
