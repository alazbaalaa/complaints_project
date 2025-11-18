<?php

namespace App\Http\Requests\Employee;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStatusRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user()->hasRole('employee');
    }

    public function rules()
    {
        return [
            'status' => 'required|in:new,in_progress,done,rejected'
        ];
    }
}
