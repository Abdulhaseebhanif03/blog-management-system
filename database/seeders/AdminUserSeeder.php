<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user create karein (agar already na ho)
        $admin = User::firstOrCreate(
            ['email' => 'admin@admin.com'], // unique check
            [
                'name' => 'Admin',
                'password' => bcrypt('admin@admin.com'), // password
            ]
        );

        // Role assign karein
        $admin->assignRole('admin');
    }
}
