<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user()->hasRole('admin');
    }

    public function rules()
    {
        return [
            'first_name' => 'sometimes|string',
            'middle_name' => 'sometimes|string',
            'last_name' => 'sometimes|string',
            'phone' => 'sometimes|string|unique:users,phone,' . $this->id,
            'email' => 'sometimes|email|unique:users,email,' . $this->id,
            'identity_number' => 'sometimes|string|unique:users,identity_number,' . $this->id,
            'government_agency_id' => 'nullable|exists:government_agencies,id',
            'role' => 'nullable|in:employee,admin',
        ];
    }
}
