<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDepartmentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {

        // Get the department ID from the URL route parameter
        // --------------------------------------------------
        // When using Route::apiResource('departments', DepartmentController::class),
        // Laravel automatically names the route parameter after the singular form of the resource,
        // so the URL looks like /departments/{department}.
        // Even though our database column is 'id', we use 'department' here because that's the
        // name of the route parameter in the URL.
        // This value is still the ID of the department, and we need it for the unique validation rule.
        $id = $this->route('department');

        return [
            'department_name' => "required|string|max:100|unique:departments,department_name,{$id}",
            'description' => 'nullable|string|max:255',
        ];
    }
}
