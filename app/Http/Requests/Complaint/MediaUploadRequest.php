<?php

namespace App\Http\Requests\Complaint;

use Illuminate\Foundation\Http\FormRequest;

class MediaUploadRequest extends FormRequest
{
    public function authorize()
    {
        return true; // يسمح للمواطن أو الموظف
    }

    public function rules()
    {
        return [
            'file' => 'required|file|max:10240|mimes:jpg,jpeg,png,pdf,doc,docx'
        ];
    }
}
