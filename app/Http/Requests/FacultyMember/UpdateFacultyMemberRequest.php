<?php

namespace App\Http\Requests\FacultyMember;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\User;
use App\Models\Employee;

class UpdateFacultyMemberRequest extends FormRequest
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
        $user = User::findOrFail($this->id);
        $employee = Employee::where('user_id', $user->id)->first();

        return [
            'number' => [
                'required',
                Rule::unique('employees')->ignore($employee->id),
                'string',
                'max:255'
            ],
            'name' => 'required|string|max:255',
            'phone' => [
                'required',
                Rule::unique('employees')->ignore($employee->id),
                'numeric',
            ],
            'email' => [
                'required',
                Rule::unique('employees')->ignore($employee->id),
                'email',
            ],
            'status' => 'required|string',
        ];
    }
}
