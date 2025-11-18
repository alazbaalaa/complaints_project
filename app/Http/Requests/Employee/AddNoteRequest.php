<?php

namespace App\Http\Requests\Employee;

use Illuminate\Foundation\Http\FormRequest;

class AddNoteRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user()->hasRole('employee');
    }

    public function rules()
    {
        return [
            'note' => 'required|string'
        ];
    }
}
