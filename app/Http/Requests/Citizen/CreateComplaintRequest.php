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
            'title' => 'required|string|max:200',
            'description' => 'required|string',
            'priority' => 'required|in:LOW,MEDIUM,HIGH',
            //'complaint_type_id' => 'nullable|exists:complaint_types,id',
            //'government_agency_id' => 'required|exists:government_agencies,id',
            'latitude' => 'required',// خط العرض 
            'longitude' => 'required'// خط الطول 
        ];
    }
}
