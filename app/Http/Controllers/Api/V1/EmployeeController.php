<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Employee; //import the model
use App\Http\Resources\EmployeeResource;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;


use App\Http\Requests\Employee\StoreEmployeeRequest;
use App\Http\Requests\Employee\UpdateEmployeeRequest;

class EmployeeController extends Controller
{
    //
    public function index()
    {
        // return Employee::orderBy('id', 'desc')->get();
        return EmployeeResource::collection(
            Employee::with('user')->orderBy('id', 'desc')->get() //Without with('user'), JSON will be identical, but each user_name will trigger an extra query per employee (lazy loading, slower).
            //here this 'user' is the function name we defined in model/Employee.php
        );


        //         🟥 1. If you DO NOT use with('user')



        // Employee::orderBy('id', 'desc')->get();


        // Your resource tries to access:

        // 'user_name' => $this->user?->name

        // What happens?

        // Laravel will use lazy loading → it loads the user one employee at a time.

        // Response will be correct, same output, BUT:

        // ❌ Your app will make 1 extra database query PER employee.
        // ❌ Very slow if you have many employees (N+1 problem).

        // 🟩 2. If you DO use with('user')

        // Your code:

        // Employee::with('user')->orderBy('id', 'desc')->get();


        // Now the user relationship is already loaded in memory.

        // Response will look the same, BUT:

        // ✔ Only 2 database queries (fast, optimized)
        // ✔ No N+1 problem
        // ✔ Recommended best practice
        //     
    }

    public function store(StoreEmployeeRequest $request)
    {

        $validated = $request->validated(); //validated() is a method that exists only on Form Request classes(the classes you generated using php artisan make:request).
        $validated['user_id'] = auth()->id();  // automatic owner assignment


        $employee = Employee::create($validated);

        // return response()->json($employee, 201);
        return new EmployeeResource($employee);
    }

    public function show($id)
    {
        // return Employee::findOrFail($id);
        return new EmployeeResource(
            Employee::with('user')->findOrFail($id)
        );
    }

    public function update(UpdateEmployeeRequest  $request, $id)
    {
        $employee = Employee::findOrFail($id);
        $employee->update($request->validated());

        // return response()->json([
        //     'message' => 'Employee updated successfully',
        //     'data' => $employee
        // ]);

        return new EmployeeResource($employee);
    }

    public function destroy($id)
    {
        $employee = Employee::findOrFail($id);
        $employee->delete();

        return response()->json(['message' => 'Deleted']);
    }
}





####Laravel Eloquent vs Express.js ORM
// Laravel Eloquent	Express.js (Sequelize/Mongoose)	What it does
// Employee::with('user')->get()	Employee.findAll({ include: User }) (Sequelize) or Employee.find().populate('user') (Mongoose)	Fetch all employees, include their related user
// Employee::find($id)	Employee.findByPk(id) (Sequelize) or Employee.findById(id) (Mongoose)	Fetch one employee by ID
// Employee::first()	Employee.findOne({ where: {...} }) (Sequelize)	Fetch first matching employee
// Employee::count()	Employee.count({ where: {...} }) (Sequelize)	Count number of matching employees