<?php

namespace App\Services\Auth;

use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    public function register(array $data): User
    //this code does following:
    //1)After registration → create the user.
    //2)Find the "employee" role.
    //3)Assign that role to the user using the pivot table.
    //4)Save the timestamp of when the role was assigned
    //Purpose: Automatically give every new user a default role so your authorization system works properly.

    {
        // $data['password'] = bcrypt($data['password']);
        $data['password'] = Hash::make($data['password']); // Hash the password
        //         More flexible: It will work if $data contains additional fields (like name, role, etc.) beyond just email and password.

        // Uses Hash::make() (preferred over bcrypt() directly, as Hash allows more flexibility with hashing algorithms if you change Laravel’s configuration later).
        // Step 1: Create user
        $user =  User::create($data);

        // default role = employee
        // Step 2: Get default role (employee)
        $role = Role::where('name', 'employee')->first();
        // $user->roles()->attach($role->id, ['assigned_at' => now()]);
        // Step 3: Assign role safely
        if ($role) {
            $user->roles()->syncWithoutDetaching([
                $role->id => ['assigned_at' => now()]
            ]);
        }



        // $user->roles()->attach($role->id, ['assigned_at' => now()]);
        // Step 1: $user->roles()
        // This calls the roles() method on your User model.

        // In Laravel, this is usually a many-to-many relationship defined like this:

        // php
        // Copy code
        // class User extends Model {
        //     public function roles() {
        //         return $this->belongsToMany(Role::class)->withPivot('assigned_at');
        //     }
        // // }
        // roles() doesn’t return a list of roles yet—it returns a relationship object that allows you to attach, detach, or query roles related to this user.

        // Step 2: ->attach($role->id, ['assigned_at' => now()])
        // attach() is a Laravel method for many-to-many relationships.

        // Think of attach() as saying:

        // “Link this user to this role in the pivot table.”

        // $role->id → the ID of the role we want to assign to the user.

        // ['assigned_at' => now()] → any extra data we want to store in the pivot table. In this case, it records when the role was assigned.

        // Step 3: What happens in the database
        // Suppose your pivot table is called role_user with these columns:

        // user_id	role_id	assigned_at

        // Before attaching, the table might be empty or have other roles:

        // user_id	role_id	assigned_at

        // After this line runs, it will add a row:

        // user_id	role_id	assigned_at
        // 1	2	2025-12-02 14:45:00

        //summary:
        //1)$role = Role::where('name', 'employee')->first();  //This fetches the Role model whose name is "employee".
        //2)$user->roles()->attach($role->id, ['assigned_at' => now()]);  //$user->roles() calls the roles() relationship on the User model.   //That relationship is defined as a belongsToMany relationship using the user_roles pivot table:
        //3)when you call $user->roles()->attach() //you are telling eloquent ://Insert a row into the user_roles pivot table with user_id, role_id, and the additional pivot data
        //Because:
        // $role->id comes from the first line
        // assigned_at comes from your pivot data array
        // user_id is automatically inferred from $user

        return $user;

        //important to know
        //1)$user->roles //get all the roles of user.
        //         [
        //   Role { id: 1, name: 'employee' },
        //   Role { id: 2, name: 'manager' }
        // ]
        //2))))so if you want to get roles id we do like
        //     //foreach ($user->roles as $role) {
        // echo $role->id;
        //3)3. Get pivot table values
        //     foreach ($user->roles as $role) {
        //     echo $role->pivot->role_id;       // role_id from pivot
        //     echo $role->pivot->assigned_at;   // pivot column
        // 

    }


    public function createToken(User $user, string $name = 'api-token'): string
    {
        return $user->createToken($name)->accessToken; // Returns access token
    }

    public function revokeCurrentToken($request): void
    {
        $token = $request->user()->token();  // Get current token
        if ($token) {
            $token->revoke(); // Revoke token
        }
    }
}
