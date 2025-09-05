<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run()
    {
        // Permissions
        $permissions = [
            // Admin
            'view users', 'add roles', 'view roles', 'add permissions', 'view permissions', 'approve posts', 'view all posts', 'view categories',
            // Author
            'create post', 'create category', 'view own posts', 'request approval',
            // User
            'view featured posts', 'view nonfeatured posts', 'comment', 'like post',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm]);
        }

        // Roles
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $author = Role::firstOrCreate(['name' => 'author']);
        $user = Role::firstOrCreate(['name' => 'user']);

        // Assign permissions to roles
        $admin->syncPermissions([
            'view users', 'add roles', 'view roles', 'add permissions', 'view permissions', 'approve posts', 'view all posts', 'view categories'
        ]);

        $author->syncPermissions([
            'create post', 'create category', 'view own posts', 'request approval'
        ]);

        $user->syncPermissions([
            'view featured posts', 'view nonfeatured posts', 'comment', 'like post'
        ]);
    }
}
