<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Models\Complaint;

class ComplaintType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
    ];

    public function complaints()
    {
        return $this->hasMany(Complaint::class);
    }
}
