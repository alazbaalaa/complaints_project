<?php

namespace App\Services;

use App\Repositories\Interfaces\AgencyRepositoryInterface;

class AgencyService
{
    protected $agencies;

    public function __construct(AgencyRepositoryInterface $agencies)
    {
        $this->agencies = $agencies;
    }

    public function all()
    {
        return $this->agencies->all();
    }
}
