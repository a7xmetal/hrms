<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    //


    protected $fillable = [
        'name',
        'phone',
        'department_id',
        'join_date',
        'status',
        'user_id',
    ];


    // Define the relationship to User
    public function user()
    {
        return $this->belongsTo(User::class); // Laravel assumes 'user_id' is the foreign key

        return $this->belongsTo(User::class);

        // belongsTo() tells Laravel: “Each Employee belongs to one User.”

        // Laravel assumes:
        // The foreign key in the employees table is user_id (matches your table).
        // The primary key in the users table is id.


        //         So it’s equivalent to:

        // $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }
}
