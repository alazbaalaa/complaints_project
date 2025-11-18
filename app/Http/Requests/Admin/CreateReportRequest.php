<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class CreateReportRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user()->hasRole('admin');
    }

    public function rules()
    {
        return [
            'government_agency_id' => 'required|exists:government_agencies,id',
            'report_type' => 'required|in:system,agency,complaint_statistics',
            'statistic_type' => 'required|in:count_of_users,count_of_complaints,count_of_rejected_complaints,count_of_resolved_complaints',
            'date' => 'required|date',
        ];
    }
}
