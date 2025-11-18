<?php

namespace App\Repositories\Interfaces;

interface AgencyRepositoryInterface
{
    public function all();
    public function findById($id);
}
