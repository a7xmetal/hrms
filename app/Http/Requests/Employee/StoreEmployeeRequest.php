<?php

namespace App\Http\Requests\Employee;

use Illuminate\Foundation\Http\FormRequest;

class StoreEmployeeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // For now, allow all authenticated users
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'       => 'required|string|max:255',
            'phone'      => 'nullable|string|max:20|unique:employees,phone',
            'department' => 'required|string|max:255',
            'join_date'  => 'required|date',
            'status'     => 'nullable|string|max:50',
            'email'      => 'required|email|unique:users,email',
            'password'   => 'required|string|min:6',
        ];
    }
}
