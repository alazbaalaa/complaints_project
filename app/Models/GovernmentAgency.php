<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\User;
use App\Models\Address;
use App\Models\Complaint;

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

    public function complaints()
    {
        return $this->hasMany(Complaint::class);
    }
}
