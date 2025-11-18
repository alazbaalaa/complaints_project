<?php

namespace App\Http\Requests\Employee;

use Illuminate\Foundation\Http\FormRequest;

class LockComplaintRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user()->hasRole('employee');
    }

    public function rules()
    {
        return [
            // لا يوجد حقول — الطلب فارغ
        ];
    }
}
