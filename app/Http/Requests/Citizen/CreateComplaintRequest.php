<?php

namespace App\Http\Requests\Citizen;

use Illuminate\Foundation\Http\FormRequest;

class CreateComplaintRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user()->hasRole('citizen');
    }

    public function rules()
    {
        return [
            'agency_id'            => 'required|integer|exists:government_agencies,id',//             'complaint_type' => 'required|string|max:200',     // اسم النوع من القائمة
            'complaint_type'       => 'required|string|max:200',
            'other_complaint_type' => 'nullable|string|max:200',
            'description'          => 'required|string',
            'latitude'             => 'required|numeric',
            'longitude'            => 'required|numeric',
            'files.*'              => 'nullable|file|max:10240|mimes:jpg,jpeg,png,pdf,doc,docx',
        ];
    }
}

// namespace App\Http\Requests\Citizen;

// use Illuminate\Foundation\Http\FormRequest;

// class CreateComplaintRequest extends FormRequest
// {
//     public function authorize()
//     {
//         return $this->user()->hasRole('citizen');
//     }

//     public function rules()
//     {
//         return [
//             'complaint_type' => 'required|string|max:200',     // اسم النوع من القائمة
//             'other_type' => 'nullable|string|max:200', //'other_complaint_type' => 'nullable|string|max:200',
//             'description' => 'required|string',
//             'latitude' => 'required|numeric',
//             'longitude' => 'required|numeric',
//             'files.*' => 'nullable|file|max:10240|mimes:jpg,jpeg,png,pdf,doc,docx',
//         ];
//     }
// }
