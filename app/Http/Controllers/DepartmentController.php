<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Department;
use App\Http\Resources\DepartmentResource;
use App\Http\Requests\StoreDepartmentRequest;
use App\Http\Requests\updateDepartmentRequest;


class DepartmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Department::query()->orderBy('id', 'desc'); // order by newest departments first

        if ($request->filled('search')) { // check if search input is not empty
            $query->where('department_name', 'ILIKE', "%{$request->search}%"); //filter departments by search term //ILIKE makes it case-insensitive (PostgreSQL only).
        }

        $departments = $query->withCount('employees')->paginate(10); //executes that query with the number of row present in employess table
        //withCount('employees') adds a column employees_count to each department, counting related employees.
        // paginate(10) executes the query and limits results to 10 per page.
        //so we make fake/virtual field where we get all employess number for that particualr department

        return DepartmentResource::collection($departments);
        // Wrapping with ::collection() tells Laravel:
        // “Apply this resource formatting to every item in the collection
    }

    public function store(StoreDepartmentRequest $request)
    {
        $department = Department::create($request->validated());
        return new DepartmentResource($department);
    }

    public function show($id)
    {
        $department = Department::withCount('employees')->findOrFail($id);
        return new DepartmentResource($department);

        $department = Department::find($id);
        if (!$department) {
            return response()->json(['message' => 'Department not found'], 404);
        }
        return new DepartmentResource($department);
    }

    public function update(UpdateDepartmentRequest $request, $id)
    {
        $department = Department::findOrFail($id);
        $department->update($request->validated());

        return new DepartmentResource($department);
    }

    public function destroy($id)
    {
        $department = Department::findOrFail($id);
        $department->delete();

        return response()->json(['message' => 'Department deleted']);
    }
}
