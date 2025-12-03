<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;


class UserRole extends Pivot
{
    //// Tell Laravel which table this model uses. Usually not needed if the table name matches the model.


    protected $table = 'role_user'; // explicitly set the table name


    protected $fillable = [
        'user_id',
        'role_id',
        'assigned_at'
    ];

    // Turn off automatic created_at and updated_at columns. 
    // Pivot tables often don’t need them because we track timestamps manually.
    public $timestamps = false;
}
