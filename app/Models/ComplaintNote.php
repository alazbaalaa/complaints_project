<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ComplaintNote extends Model
{
    //
    protected $fillable = ['complaint_id', 'employee_id', 'note'];

    public function complaint()
    {
        return $this->belongsTo(Complaint::class);
    }

    public function employee()
    {
        return $this->belongsTo(User::class, 'employee_id');
    }
}
