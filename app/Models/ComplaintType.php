<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ComplaintType extends Model
{
    use HasFactory;

    protected $fillable = [
        'government_agency_id',
        'name',
        'is_other_option',
    ];

    public function agency()
    {
        return $this->belongsTo(GovernmentAgency::class, 'government_agency_id');
    }

    public function complaints()
    {
        return $this->hasMany(Complaint::class);
    }
}
