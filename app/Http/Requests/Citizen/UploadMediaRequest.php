<?php

namespace App\Http\Requests\Citizen;

use Illuminate\Foundation\Http\FormRequest;

class UploadMediaRequest extends FormRequest
{
    public function authorize()
    {
        return true; 
    }

    public function rules()
    {
        return [
            'file' => 'required|file|max:5000|mimes:jpg,jpeg,png,pdf,doc,docx'
        ];
    }
}
