<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize()
    {
        return true; 
    }

    public function rules()
    {
        return [
            'email' => 'required|email|exists:users,email',
            'password' => 'required|string|min:6'
        ];
    }

    public function messages()
    {
        return [
            'email.required' => ' Email address required ',
            'email.email' => ' Email format is incorrect ',
            'email.exists' => ' This email address is not registered ',
            'password.required' => ' No password required',
        ];
    }
}
