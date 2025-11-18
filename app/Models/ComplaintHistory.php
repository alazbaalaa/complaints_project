<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\User;
use App\Models\Complaint;

class ComplaintHistory extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'action',
        'old_value',
        'new_value',
        'note',
        'complaint_id',
        'performed_by',
        'created_at'
    ];

    public function complaint()
    {
        return $this->belongsTo(Complaint::class);
    }

    public function performedBy()
    {
        return $this->belongsTo(User::class, 'performed_by');
    }
}
