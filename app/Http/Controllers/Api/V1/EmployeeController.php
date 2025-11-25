<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Employee; //import the model


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    //
    public function index()
    {
        return Employee::orderBy('id', 'desc')->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'phone' => 'nullable',
            'department' => 'nullable',
            'join_date' => 'nullable|date',
            'status' => 'nullable',
            'user_id' => 'nullable|exists:users,id'
        ]);

        $validated['user_id'] = auth()->id();  // automatic owner assignment


        $employee = Employee::create($validated);

        return response()->json($employee, 201);
    }

    public function show($id)
    {
        return Employee::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $employee = Employee::findOrFail($id);
        $employee->update($request->all());

        return $employee;
    }

    public function destroy($id)
    {
        $employee = Employee::findOrFail($id);
        $employee->delete();

        return response()->json(['message' => 'Deleted']);
    }
}
