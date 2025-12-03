<?php

namespace App\Http\Requests\Employee;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEmployeeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Later we can restrict based on user
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'       => 'sometimes|required|string|max:255',
            'phone'      => 'sometimes|nullable|string|max:20',
            'department' => 'sometimes|required|string|max:255',
            'join_date'  => 'sometimes|required|date',
            'status'     => 'sometimes|nullable|string|max:50',

            //this both doesnt exist in employee table we write this coz we create user from employee controller and we update user from employee controller
            'email'    => 'sometimes|required|email', // for updating the linked User model, not in employees table
            'password' => 'sometimes|required|string|min:8', // only if updating User's password

        ];
        //sometimes means the field is optional during update, but if present, it must pass validation.
    }
}
