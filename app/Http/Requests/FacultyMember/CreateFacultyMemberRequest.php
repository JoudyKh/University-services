<?php

namespace App\Http\Requests\FacultyMember;

use Illuminate\Foundation\Http\FormRequest;

class CreateFacultyMemberRequest extends FormRequest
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
        return [
            'number' => 'required|unique:employees|string|max:255',
            'name' => 'required|string|max:255',
            'phone' => 'required|unique:employees|numeric',
            'email' => 'email|unique:employees',
            'status' => 'required|string',
            'password' => 'required|regex:/[a-z]/|regex:/[A-Z]/|regex:/[0-9]/|min:8'
        ];
    }
}
