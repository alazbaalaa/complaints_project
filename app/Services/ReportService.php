<?php

namespace App\Services;

use App\Repositories\Interfaces\ReportRepositoryInterface;

class ReportService
{
    protected $reports;

    public function __construct(ReportRepositoryInterface $reports)
    {
        $this->reports = $reports;
    }

    public function create(array $data)
    {
        return $this->reports->create($data);
    }

    public function all()
    {
        return $this->reports->all();
    }
}
