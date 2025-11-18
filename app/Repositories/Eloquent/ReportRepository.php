<?php

namespace App\Repositories\Eloquent;

use App\Models\Report;
use App\Repositories\Interfaces\ReportRepositoryInterface;

class ReportRepository implements ReportRepositoryInterface
{
    public function create(array $data)
    {
        return Report::create($data);
    }

    public function all()
    {
        return Report::all();
    }
}
