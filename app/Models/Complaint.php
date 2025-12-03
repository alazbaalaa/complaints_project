<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference_code',
        'description',
        'latitude',
        'longitude',
        'status',
        'locked_by',
        'assigned_to',
        'user_id',
        'complaint_type_id',
        'government_agency_id',
        'other_complaint_type',
    ];

    public function citizen()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function lockedBy()
    {
        return $this->belongsTo(User::class, 'locked_by');
    }

    public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function type()
    {
        return $this->belongsTo(ComplaintType::class, 'complaint_type_id');
    }

    public function agency()
    {
        return $this->belongsTo(GovernmentAgency::class, 'government_agency_id');
    }

    public function media()
    {
        return $this->hasMany(Media::class);
    }

    public function histories()
    {
        return $this->hasMany(ComplaintHistory::class);
    }

    public function complaintType()
   {
        return $this->belongsTo(ComplaintType::class, 'complaint_type_id');
   }


   public function governmentAgency()
    {
        return $this->belongsTo(GovernmentAgency::class, 'government_agency_id'); 
    }


    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function extraInfo()
    {
    return $this->hasMany(\App\Models\ComplaintExtraInfo::class, 'complaint_id');
    }

    public function history()
    {
    return $this->hasMany(ComplaintHistory::class, 'complaint_id');
    }

    public function notes()
    {
    return $this->hasMany(ComplaintNote::class);
    }

}


