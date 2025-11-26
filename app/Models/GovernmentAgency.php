<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GovernmentAgency extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'agency_name',
        'email',
        'phone',
        'description',
        'is_active',
        'address_id',
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function address()
    {
        return $this->belongsTo(Address::class);
    }

    public function complaintTypes()
    {
        return $this->hasMany(ComplaintType::class, 'government_agency_id');
    }

    public function complaints()
    {
        return $this->hasMany(Complaint::class);
    }
}
