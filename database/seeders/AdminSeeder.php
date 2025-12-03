<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {
        //1) create admin user
        // $admin = User::first(); // or create a new admin user if none exists

        // if (!$admin) {
        //     $admin = User::create([
        //         'name' => 'Admin',
        //         'email' => 'admin@example.com',
        //         'password' => bcrypt('password'), // always hash passwords
        //     ]);
        // };
        // Ensure admin user exists
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => bcrypt('password'),
            ]
        );
        // 2️⃣ Create roles
        $roles = [
            ['name' => 'admin', 'description' => 'Administrator'],
            ['name' => 'employee', 'description' => 'Default employee role'],
            ['name' => 'hr', 'description' => 'Human Resources'],
            ['name' => 'manager', 'description' => 'Manager role'],
        ];

        foreach ($roles as $roleData) {
            Role::firstOrCreate(
                ['name' => $roleData['name']],
                ['description' => $roleData['description']]
            );
        }



        // Assign the admin role
        $adminRole = Role::where('name', 'admin')->first();
        // $admin->roles()->attach($adminRole->id, ['assigned_at' => now()]);
        $admin->roles()->syncWithoutDetaching([
            $adminRole->id => ['assigned_at' => now()]
        ]);



        // attach() adds a new record to the pivot table (usually role_user).

        // $adminRole->id is the ID of the role you want to assign.

        // ['assigned_at' => now()] sets extra data in the pivot table column assigned_at for that relationship.
    }
}
