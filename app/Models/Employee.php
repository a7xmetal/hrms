<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    //
    protected $fillable = [
        'name',
        'phone',
        'department',
        'join_date',
        'status',
        'user_id',
    ];
}
