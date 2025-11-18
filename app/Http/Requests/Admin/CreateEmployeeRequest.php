<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class CreateEmployeeRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user()->hasRole('admin');
    }

    public function rules()
    {
        return [
            'first_name' => 'required|string',
            'last_name' => 'required|string',

            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',

            'government_agency_id' => 'required|exists:government_agencies,id'
        ];
    }
}
