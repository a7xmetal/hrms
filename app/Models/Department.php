<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{

    protected $table = 'departments';
    protected $fillable = [
        'department_name',
        'description',
    ];


    public function employees()
    {
        return $this->hasMany(Employee::class);
        //defines the 1:N department → employees relationship.
    }
}
