<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\User;
use App\Models\GovernmentAgency;

class Report extends Model
{
    use HasFactory;

    protected $fillable = [
        'government_agency_id',
        'report_type',
        'statistic_type',
        'date',
        'value',
        'metadata',
        'generated_by',
    ];

    protected $casts = [
        'metadata' => 'array',
        'date' => 'date'
    ];

    public function governmentAgency()
    {
        return $this->belongsTo(GovernmentAgency::class);
    }

    public function generatedBy()
    {
        return $this->belongsTo(User::class, 'generated_by');
    }
}
