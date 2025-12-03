<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Employee; //import the model

use App\Models\User;
use App\Models\Role;

use App\Http\Resources\EmployeeResource;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;


use App\Http\Requests\Employee\StoreEmployeeRequest;
use App\Http\Requests\Employee\UpdateEmployeeRequest;

use App\Models\Department;

class EmployeeController extends Controller
{
    //
    public function index(Request $request)
    {
        // 1) return Employee::orderBy('id', 'desc')->get();
        //2)))) return EmployeeResource::collection(
        //     Employee::with('user')->orderBy('id', 'desc')->get() //Without with('user'), JSON will be identical, but each user_name will trigger an extra query per employee (lazy loading, slower).
        //     //here this 'user' is the function name we defined in model/Employee.php
        // );
        //3))))))))) $employees = Employee::with('user')->latest()->paginate(2);
        // return EmployeeResource::collection($employees);

        $query = Employee::with('user')->orderBy('id', 'desc');

        // Search by name or phone
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'ILIKE', "%{$search}%")
                    ->orWhere('phone', 'ILIKE', "%{$search}%");
            });
        }

        // Filter by department
        if ($request->filled('department')) {
            $query->where('department', $request->department);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Created by (user)
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Date range filter
        if ($request->filled('from') && $request->filled('to')) {
            $query->whereBetween('join_date', [
                $request->from,
                $request->to
            ]);
        }

        $employees = $query->paginate(10);

        return EmployeeResource::collection($employees);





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


        //step1:  Ensure department exists (or create it)
        $department = Department::firstOrCreate([
            // 'name' => $request->department
            'department_name' => $validated['department'] //fro the request
        ]);

        // Step 2: Create the user for login
        $user = User::create([
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
            'name' => $validated['name'], // optional if User has name field
        ]);


        // // 2️⃣ Assign the currently authenticated user/admin as the owner
        // $validated['user_id'] = auth()->id();  // automatic owner assignment

        // Step 3: Assign default role 'employee'
        $employeeRole = Role::firstWhere('name', 'employee');
        $user->roles()->attach($employeeRole->id, ['assigned_at' => now()]);

        // 4️⃣ Prepare employee data
        $validated['department_id'] = $department->id; // assign FK
        $validated['user_id'] = $user->id; // assign FK to the newly created user

        // Step 3: Remove the 'department' key so Employee::create doesn't try to insert it
        unset($validated['department']);
        unset($validated['email']);      // remove email & password so Employee::create works
        unset($validated['password']);

        // 4 Create the employee record
        $employee = Employee::create($validated);



        // return response()->json($employee, 201);
        return new EmployeeResource($employee);
    }

    public function show($id)
    {
        // return Employee::findOrFail($id);
        return new EmployeeResource(
            Employee::with('user')->findOrFail($id)
            // here this 'user' is the function name we defined in model/Employee.php
        );
    }

    public function update(UpdateEmployeeRequest  $request, $id)
    {
        $employee = Employee::findOrFail($id);
        $employee->update($request->validated());

        $user = $employee->user; //it gives you the user linked to that employee via user_id, not the currently logged-in user.

        if ($user) {
            $data = [];
            if ($request->has('email')) {
                $data['email'] = $request->email;
            }
            if ($request->has('password')) {
                $data['password'] = bcrypt($request->password);
            }
            $user->update($data);
        }


        // return response()->json([
        //     'message' => 'Employee updated successfully',
        //     'data' => $employee
        // ]);

        return new EmployeeResource($employee);
    }

    public function destroy($id)
    {
        $employee = Employee::findOrFail($id);
        $user = $employee->user; // get the linked user first

        $employee->delete();

        if ($user) {
            $user->delete();
        }

        return response()->json(['message' => 'Deleted']);
    }
}





####Laravel Eloquent vs Express.js ORM
// Laravel Eloquent	Express.js (Sequelize/Mongoose)	What it does
// Employee::with('user')->get()	Employee.findAll({ include: User }) (Sequelize) or Employee.find().populate('user') (Mongoose)	Fetch all employees, include their related user
// Employee::find($id)	Employee.findByPk(id) (Sequelize) or Employee.findById(id) (Mongoose)	Fetch one employee by ID
// Employee::first()	Employee.findOne({ where: {...} }) (Sequelize)	Fetch first matching employee
// Employee::count()	Employee.count({ where: {...} }) (Sequelize)	Count number of matching employees