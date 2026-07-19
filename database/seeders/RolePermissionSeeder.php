<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();

        $resources = ['services', 'solutions', 'clients', 'partners', 'projects', 'posts', 'categories', 'tags', 'page-sections'];
        $actions = ['list', 'create', 'edit', 'delete'];

        $permissions = [];
        foreach ($resources as $resource) {
            foreach ($actions as $action) {
                $permissions[] = Permission::firstOrCreate(['name' => "{$resource}.{$action}"]);
            }
        }

        foreach (['messages.list', 'messages.show', 'messages.delete', 'settings.manage', 'users.list', 'users.create', 'users.edit', 'users.delete', 'roles.manage', 'logs.view', 'comments.list', 'comments.approve', 'comments.delete', 'visits.view'] as $name) {
            $permissions[] = Permission::firstOrCreate(['name' => $name]);
        }

        $superAdmin = Role::firstOrCreate(['name' => 'Super Admin']);
        $superAdmin->givePermissionTo(Permission::all());

        $admin = Role::firstOrCreate(['name' => 'Admin']);
        $admin->givePermissionTo(Permission::all()->where('name', '!=', 'roles.manage'));

        $editor = Role::firstOrCreate(['name' => 'Editor']);
        $editor->givePermissionTo([
            'projects.list', 'projects.create', 'projects.edit', 'projects.delete',
            'posts.list', 'posts.create', 'posts.edit', 'posts.delete',
            'categories.list', 'categories.create', 'categories.edit', 'categories.delete',
            'tags.list', 'tags.create', 'tags.edit', 'tags.delete',
            'messages.list', 'messages.show',
        ]);

        $viewer = Role::firstOrCreate(['name' => 'Viewer']);
        $viewer->givePermissionTo([
            'services.list', 'solutions.list', 'clients.list', 'partners.list', 'projects.list',
            'posts.list', 'categories.list', 'tags.list', 'messages.list', 'messages.show',
            'comments.list',
            'logs.view',
            'visits.view',
        ]);
    }
}
