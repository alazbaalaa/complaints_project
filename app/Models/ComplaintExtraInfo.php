<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ComplaintExtraInfo extends Model
{
    protected $table = 'complaint_extra_info';
    protected $fillable = ['complaint_id','sender_id','sender_type','text','files'];

    protected $casts = [
        'files' => 'array'
    ];

    public function complaint()
    {
        return $this->belongsTo(Complaint::class);
    }

    public function sender()
    {
        return $this->belongsTo(\App\Models\User::class, 'sender_id');
    }
}
