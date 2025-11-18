<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles; // ← مهم جداً

use App\Models\OtpCode;
use App\Models\Complaint;
use App\Models\ComplaintHistory;
use App\Models\Notification;
use App\Models\Address;
use App\Models\GovernmentAgency;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'first_name',
        'middle_name',
        'last_name',
        'phone',
        'email',
        'identity_number',
        'is_active',
        'last_login_at',
        'government_agency_id',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'last_login_at'     => 'datetime',
        'email_verified_at' => 'datetime',
        'is_active'         => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */
    public function governmentAgency()
    {
        return $this->belongsTo(GovernmentAgency::class);
    }

    public function otpCodes()
    {
        return $this->hasMany(OtpCode::class);
    }

    public function complaints()
    {
        return $this->hasMany(Complaint::class);
    }

    public function assignedComplaints()
    {
        return $this->hasMany(Complaint::class, 'assigned_to');
    }

    public function lockedComplaints()
    {
        return $this->hasMany(Complaint::class, 'locked_by');
    }

    public function complaintHistories()
    {
        return $this->hasMany(ComplaintHistory::class, 'performed_by');
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class, 'user_id');
    }

    public function addresses()
    {
        return $this->belongsToMany(Address::class, 'user_addresses')
            ->withPivot(['is_primary', 'relationship_type'])
            ->withTimestamps();
    }
}
