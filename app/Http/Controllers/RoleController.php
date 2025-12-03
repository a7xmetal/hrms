<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;

class RoleController extends Controller
{
    //
    public function assign(Request $request)
    {
        //validating input
        //         This ensures the request has user_id and role_id.
        // 'required' → The field must be present.
        // 'exists:users,id' → The user_id must exist in the users table.
        // 'exists:roles,id' → The role_id must exist in the roles table.
        // If validation fails, Laravel automatically returns an error response.
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'role_id' => 'required|exists:roles,id'
        ]);

        $user = User::find($request->user_id); //This looks for the user in the users table with the given user_id.   ///////Stores the user in the $user variable.

        $user->roles()->syncWithoutDetaching([
            $request->role_id => ['assigned_at' => now()]
        ]);
        //1)$user->roles() → This is a many-to-many relationship between users and roles (defined in your User model, like public function roles() { return $this->belongsToMany(Role::class)->withPivot('assigned_at'); }).
        //2)syncWithoutDetaching([...]) → Adds the new role without removing existing roles.
        //a)The array key is the role_id.
        //b)The array value is extra data for the pivot table (assigned_at timestamp here).

        return response()->json(['message' => 'Role assigned']);
        //Sends a JSON response back to the client: { "message": "Role assigned" }.
    }
}
