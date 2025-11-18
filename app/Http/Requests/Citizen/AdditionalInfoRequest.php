<?php

namespace App\Http\Requests\Citizen;

use Illuminate\Foundation\Http\FormRequest;

class AdditionalInfoRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user()->hasRole('citizen');
    }

    public function rules()
    {
        return [
            'message' => 'required|string',
            'files.*' => 'nullable|file|max:10240'
        ];
    }
}
