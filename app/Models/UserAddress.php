<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Address;

class UserAddress extends Model
{
     use HasFactory;

    protected $table = 'user_addresses';

    protected $fillable = [
        'is_primary',
        'relationship_type',
        'user_id',
        'address_id',
    ];

    /*
       *** Relations ***
    */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function address()
    {
        return $this->belongsTo(Address::class);
    }
}

