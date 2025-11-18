<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class CreateUserRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user()->hasRole('admin');
    }

    public function rules()
    {
        return [
            'first_name' => 'required|string',
            'middle_name' => 'nullable|string',
            'last_name' => 'required|string',
            'phone' => 'required|string|unique:users,phone',
            'email' => 'required|email|unique:users,email',
            'identity_number' => 'nullable|string|unique:users,identity_number',
            'government_agency_id' => 'nullable|exists:government_agencies,id',
            'role' => 'required|in:employee,admin',
            'password' => 'required|min:6'
        ];
    }
}
