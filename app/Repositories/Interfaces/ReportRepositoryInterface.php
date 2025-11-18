<?php

namespace App\Repositories\Interfaces;

interface ReportRepositoryInterface
{
    public function create(array $data);
    public function all();
}
