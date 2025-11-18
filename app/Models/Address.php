<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use App\Models\User;
use App\Models\GovernmentAgency;

class Address extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'city',
        'area',
        'street',
        'floor',
        'near',
        'longitude',
        'latitude',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function governmentAgency()
    {
        return $this->hasOne(GovernmentAgency::class, 'address_id');
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_addresses')
            ->withPivot(['is_primary', 'relationship_type'])
            ->withTimestamps();
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function deletedBy()
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }
}
