<?php

namespace App\Repositories\Eloquent;

use App\Models\GovernmentAgency;
use App\Repositories\Interfaces\AgencyRepositoryInterface;

class AgencyRepository implements AgencyRepositoryInterface
{
    public function all()
    {
        return GovernmentAgency::where('is_active', true)->get();
    }

    public function findById($id)
    {
        return GovernmentAgency::find($id);
    }
}
